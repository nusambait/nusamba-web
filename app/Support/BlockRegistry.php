<?php

namespace App\Support;

use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlockRegistry
{
    public function syncExistingSections(): void
    {
        DB::transaction(function () {
            Section::query()->with('items')->orderBy('id')->get()
                ->groupBy('view')
                ->each(function ($sections, string|int|null $view) {
                    // General blocks are defined in code (syncGeneralBlocks), not learnt from a section using them.
                    // Developer blocks share one view and keep their own definition: never regroup them.
                    if (! is_string($view) || $view === '' || GeneralBlocks::isGeneral($view) || $view === CustomBlockDrafts::VIEW) {
                        return;
                    }

                    $first = $sections->first();
                    $definition = BlockDefinition::query()->updateOrCreate(
                        ['key' => $view],
                        [
                            'name' => $first->label ?: $view,
                            'description' => null,
                            'category' => 'legacy',
                            'thumbnail' => null,
                            'is_custom' => false,
                            'is_active' => true,
                        ],
                    );

                    $version = BlockVersion::query()->updateOrCreate(
                        [
                            'block_definition_id' => $definition->id,
                            'version' => '1.0.0',
                        ],
                        [
                            'schema_json' => $first->schema ?? [],
                            'defaults_json' => $first->content ?? [],
                            'view' => $view,
                            'template_html' => null,
                            'template_css' => null,
                            'template_js' => null,
                            'status' => 'published',
                            'is_current' => true,
                            'published_at' => now(),
                        ],
                    );

                    BlockVersion::query()
                        ->where('block_definition_id', $definition->id)
                        ->whereKeyNot($version->id)
                        ->update(['is_current' => false]);

                    $sections->each(function (Section $section) use ($definition, $version) {
                        $section->forceFill([
                            'block_definition_id' => $definition->id,
                            'block_version_id' => $version->id,
                            'block_key' => $definition->key,
                            'schema_version' => $version->version,
                        ])->saveQuietly();
                    });
                });
        });
    }

    /** Writes the code-defined general blocks into the Block Library (idempotent). @return int blocks synced */
    public function syncGeneralBlocks(): int
    {
        $blocks = GeneralBlocks::all();

        DB::transaction(function () use ($blocks) {
            $order = 0;

            foreach ($blocks as $name => $block) {
                $definition = BlockDefinition::query()->updateOrCreate(
                    ['key' => GeneralBlocks::PREFIX.$name],
                    [
                        'name' => $block['name'],
                        'description' => $block['description'],
                        'category' => GeneralBlocks::CATEGORY,
                        'is_custom' => false,
                        'is_active' => true,
                        'sort_order' => $order++,
                    ],
                );

                $version = BlockVersion::query()->updateOrCreate(
                    ['block_definition_id' => $definition->id, 'version' => GeneralBlocks::VERSION],
                    [
                        'schema_json' => $block['schema'],
                        'defaults_json' => $block['defaults'] + ['_items' => $block['items'] ?? []],
                        'view' => GeneralBlocks::PREFIX.$name,
                        'status' => 'published',
                        'is_current' => true,
                        'published_at' => now(),
                    ],
                );

                BlockVersion::query()->where('block_definition_id', $definition->id)->whereKeyNot($version->id)
                    ->update(['is_current' => false]);
            }
        });

        return count($blocks);
    }

    public function resolve(Section $section): ?BlockVersion
    {
        if ($section->block_version_id) {
            return $section->blockVersion()->where('is_current', true)->first();
        }

        $definition = BlockDefinition::query()->where('key', $section->view)->where('is_active', true)->first();

        return $definition?->currentVersion()->first();
    }

    /**
     * A new block as a row for the visual editor (App\Support\PageBlocks), with a key not in $taken.
     *
     * @param  list<string>  $taken
     * @return array<string, mixed>
     */
    public function newRow(BlockDefinition $definition, array $taken): array
    {
        $version = $definition->currentVersion()->firstOrFail();

        // Developer blocks are added only once an admin has published them.
        if ($definition->is_custom && ($version->status !== 'published' || ! $definition->is_active)) {
            throw new \InvalidArgumentException('Blok developer ini belum terbit atau tidak tersedia.');
        }

        // A general block always starts from its defaults, never from a copy already edited on another page.
        // Developer blocks too: they all share one view, so "a section with this view" could be another block.
        $template = GeneralBlocks::isGeneral((string) $version->view) || $definition->is_custom ? null : Section::query()
            ->where('view', $version->view)
            ->whereNotNull('block_definition_id')
            ->with(['items', 'page'])
            ->orderBy('id')
            ->first();

        // General blocks carry their starting repeater items in the defaults (see syncGeneralBlocks).
        $defaults = $version->defaults_json ?? [];
        $startItems = $defaults['_items'] ?? [];
        unset($defaults['_items']);
        $items = $template ? $template->toSnapshot()['items'] : [];

        if (! $template) {
            foreach ($startItems as $group => $rows) {
                foreach (array_values($rows) as $i => $row) {
                    $items[] = ['group' => $group, 'template' => 0, 'content' => $row, 'is_active' => true, 'sort_order' => $i];
                }
            }
        }

        // Keep the look of the page the block comes from (see App\Support\BlockStyle).
        $source = $template?->page ? BlockStyle::sourceFor($template, $template->page) : null;

        return [
            'key' => $this->freeKey($definition->is_custom ? $definition->key : Str::afterLast((string) $version->view, '.'), $taken),
            'label' => $definition->is_custom || GeneralBlocks::isGeneral($definition->key)
                ? $definition->name : FieldLabels::section($definition->key, $definition->name),
            'view' => $version->view,
            'schema' => $version->schema_json ?? [],
            'content' => $defaults,
            'is_active' => true,
            'block_definition_id' => $definition->id,
            'block_version_id' => $version->id,
            'block_key' => $definition->key,
            'schema_version' => $version->version,
            'layout_settings' => $source ? ['style' => $source] : null,
            'items' => $items,
        ];
    }

    /** Adds a block straight to the stored page, hidden. The admin adds blocks to the draft instead (EditPageContent). */
    public function createInstance(Page $page, BlockDefinition $definition): Section
    {
        $row = $this->newRow($definition, $page->sections()->pluck('key')->all());

        return DB::transaction(function () use ($page, $row) {
            // A new block starts hidden, so an unfinished block never goes live by accident.
            $section = Section::create([
                'page_id' => $page->id,
                'is_active' => false,
                'sort_order' => (int) ($page->sections()->max('sort_order') ?? -1) + 1,
            ] + Arr::except($row, 'items'));

            foreach ($row['items'] as $item) {
                SectionItem::create(['section_id' => $section->id] + $item);
            }

            $page->touch();

            return $section;
        });
    }

    /**
     * Blocks an editor can add: general blocks, published developer blocks, then sections of other pages.
     *
     * @return array<string, array<int, array{name: string, description: string}>> group => definition ID => texts
     */
    public function choices(): array
    {
        $blocks = BlockDefinition::query()
            ->where('is_active', true)
            ->where('key', 'not like', 'sections.special.%')
            ->with('currentVersion')
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            // Only blocks that keep their look on any page (the home carousel does not yet).
            // Developer blocks only once an admin has published them.
            ->filter(fn (BlockDefinition $block) => $block->is_custom
                ? $block->currentVersion?->status === 'published'
                : BlockStyle::portable($block->key));

        [$developer, $blocks] = $blocks->partition(fn (BlockDefinition $block) => $block->is_custom);
        [$general, $fromPages] = $blocks->partition(fn (BlockDefinition $block) => GeneralBlocks::isGeneral($block->key));
        $origins = Section::query()->with('page:id,title')->whereIn('view', $fromPages->pluck('key'))->orderBy('id')
            ->get(['id', 'page_id', 'label', 'view'])->unique('view')->keyBy('view');

        $texts = fn (BlockDefinition $block) => [$block->id => ['name' => $block->name, 'description' => (string) $block->description]];

        return array_filter([
            'Blok umum' => $general->mapWithKeys($texts)->all(),
            'Blok developer' => $developer->mapWithKeys($texts)->all(),
            'Dari halaman lain' => $fromPages->mapWithKeys(fn (BlockDefinition $block) => [$block->id => [
                'name' => ($origins[$block->key] ?? null)?->displayName() ?? FieldLabels::section($block->key, $block->name),
                'description' => ($title = ($origins[$block->key] ?? null)?->page?->title) ? 'Dari halaman '.$title : '',
            ]])->all(),
        ]);
    }

    /** @param list<string> $taken */
    public function freeKey(string $baseKey, array $taken): string
    {
        $key = Str::slug($baseKey, '-') ?: 'block';
        $candidate = $key;

        for ($suffix = 2; in_array($candidate, $taken, true); $suffix++) {
            $candidate = $key.'-'.$suffix;
        }

        return $candidate;
    }
}
