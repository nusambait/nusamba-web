<?php

namespace App\Support;

use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Drafts and publishing of developer blocks. Published versions are never changed.
 * Checks run on save and again on publish.
 */
class CustomBlockDrafts
{
    public const VIEW = 'sections.custom.block';

    public const CATEGORY = 'Developer';

    public function __construct(private CustomBlockSanitizer $sanitizer) {}

    public function draft(BlockDefinition $block): ?BlockVersion
    {
        return $block->versions()->reorder()->where('status', 'draft')->latest('id')->first();
    }

    /** The draft when there is one, otherwise the published version. */
    public function working(BlockDefinition $block): ?BlockVersion
    {
        return $this->draft($block) ?? $block->currentVersion;
    }

    /** Form values (draft_html, draft_css, draft_fields) for a version. */
    public function formState(?BlockVersion $version): array
    {
        $defaults = $version?->defaults_json ?? [];

        return [
            'draft_html' => (string) $version?->template_html,
            'draft_css' => (string) $version?->template_css,
            'draft_fields' => array_map(fn (array $field) => [
                'key' => $field['key'] ?? '',
                'label' => $field['label'] ?? '',
                'type' => ($field['type'] ?? '') === 'text' && ! empty($field['long']) ? 'long' : ($field['type'] ?? 'text'),
                'default' => $defaults[$field['key'] ?? ''] ?? null,
            ], $version?->schema_json['fields'] ?? []),
        ];
    }

    /**
     * Form values to version columns. Field type "long" is a text field with several lines (SectionForm "long").
     *
     * @return array{template_html: string, template_css: string, schema_json: array, defaults_json: array}
     */
    public function payload(array $data): array
    {
        $fields = [];
        $defaults = [];

        foreach (array_values($data['draft_fields'] ?? []) as $row) {
            $key = trim((string) ($row['key'] ?? ''));
            $type = (string) ($row['type'] ?? '');
            $field = ['key' => $key, 'label' => trim((string) ($row['label'] ?? '')), 'type' => $type === 'long' ? 'text' : $type];

            if ($type === 'long') {
                $field['long'] = true;
            }

            $fields[] = $field;

            if (in_array($type, ['text', 'long', 'link'], true) && filled($row['default'] ?? null)) {
                $defaults[$key] = (string) $row['default'];
            }
        }

        return [
            'template_html' => (string) ($data['draft_html'] ?? ''),
            'template_css' => (string) ($data['draft_css'] ?? ''),
            'schema_json' => ['fields' => $fields],
            'defaults_json' => $defaults,
        ];
    }

    /** @return list<string> everything that stops a save or a publish */
    public function errors(array $payload): array
    {
        $fields = $payload['schema_json']['fields'] ?? [];

        return array_merge(
            $this->sanitizer->htmlErrors($payload['template_html']),
            $this->sanitizer->cssErrors($payload['template_css']),
            $this->sanitizer->fieldErrors($fields),
            $this->placeholderErrors($payload['template_html'], $fields),
        );
    }

    /** @return list<string> */
    public function placeholderErrors(string $html, array $fields): array
    {
        return array_map(fn (string $key) => "[[{$key}]] dipakai di HTML tetapi tidak ada isian dengan kunci itu.", $this->sanitizer->unknownPlaceholders($html, $fields));
    }

    /** What the HTML profile would take out of the template (placeholders stand in as plain values). @return list<string> */
    public function removed(string $html): array
    {
        return $this->sanitizer->htmlReport((string) preg_replace(CustomBlockRenderer::PLACEHOLDER, 'xb0', $html))['removed'];
    }

    public function create(array $data, ?int $userId): BlockDefinition
    {
        $payload = $this->payload($data);
        $this->guard($payload);

        return DB::transaction(function () use ($data, $payload, $userId) {
            $block = BlockDefinition::create([
                'key' => $this->uniqueKey((string) $data['name']),
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category' => filled($data['category'] ?? null) ? $data['category'] : self::CATEGORY,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_custom' => true,
                'is_active' => true,
                'owner_id' => $userId,
            ]);
            $this->saveDraft($block, $payload, $userId);

            return $block;
        });
    }

    /** Stores the payload as the draft. Returns null when nothing differs from the published version. */
    public function saveDraft(BlockDefinition $block, array $payload, ?int $userId): ?BlockVersion
    {
        $this->guard($payload);
        $draft = $this->draft($block);
        $current = $block->currentVersion;

        if (! $draft && $current && $this->same($current, $payload)) {
            return null;
        }

        $attributes = $payload + [
            'view' => self::VIEW,
            'created_by' => $userId,
            'security_metadata' => ['removed' => $this->removed($payload['template_html'])],
        ];

        if ($draft) {
            $draft->update($attributes);

            return $draft;
        }

        return $block->versions()->create($attributes + [
            'version' => $this->nextVersion($block),
            'status' => 'draft',
            'approval_status' => 'draft',
            'is_current' => false,
        ]);
    }

    public function publish(BlockDefinition $block, int $userId): BlockVersion
    {
        $draft = $this->draft($block) ?? throw new \InvalidArgumentException('Tidak ada draf untuk diterbitkan.');
        $this->guard([
            'template_html' => (string) $draft->template_html,
            'template_css' => (string) $draft->template_css,
            'schema_json' => $draft->schema_json ?? [],
        ]);

        DB::transaction(function () use ($block, $draft, $userId) {
            $block->versions()->where('is_current', true)->update(['is_current' => false]);
            $draft->update([
                'status' => 'published',
                'approval_status' => 'approved',
                'is_current' => true,
                'published_at' => now(),
                'security_metadata' => ($draft->security_metadata ?? []) + ['published_by' => $userId],
            ]);
            $block->forceFill(['approved_at' => now()])->save();
            // Sections using the block get the new fields, so the editor's form matches what is shown.
            Section::where('block_definition_id', $block->id)->update([
                'schema' => json_encode($draft->schema_json ?? []),
                'block_version_id' => $draft->id,
                'schema_version' => $draft->version,
            ]);
        });

        Cms::bust();

        return $draft->refresh();
    }

    /** "Page › section" for every section that uses the block. @return list<string> */
    public function usedIn(BlockDefinition $block): array
    {
        $drafts = Page::query()->whereNotNull('draft_sections')->orderBy('id')->get()
            ->filter(fn (Page $page) => in_array($block->id, array_column($page->draft_sections, 'block_definition_id')))
            ->map(fn (Page $page) => $page->title.' (draf)');

        return Section::where('block_definition_id', $block->id)->with('page')->orderBy('page_id')->orderBy('sort_order')->get()
            ->map(fn (Section $s) => ($s->page?->title ?? 'Halaman terhapus').' › '.$s->displayName().($s->is_active ? '' : ' (tersembunyi)'))
            ->concat($drafts)->all();
    }

    private function guard(array $payload): void
    {
        if (($errors = $this->errors($payload + ['template_css' => ''])) !== []) {
            throw new \InvalidArgumentException(implode(' ', $errors));
        }
    }

    private function same(BlockVersion $version, array $payload): bool
    {
        return (string) $version->template_html === $payload['template_html']
            && (string) $version->template_css === $payload['template_css']
            && ($version->schema_json ?? []) == $payload['schema_json']
            && ($version->defaults_json ?? []) == $payload['defaults_json'];
    }

    private function nextVersion(BlockDefinition $block): string
    {
        return (string) ($block->versions()->pluck('version')->map(fn ($v) => (int) $v)->max() + 1);
    }

    private function uniqueKey(string $name): string
    {
        $base = 'dev-'.(Str::slug($name) ?: 'blok');
        $key = $base;

        for ($i = 2; BlockDefinition::where('key', $key)->exists(); $i++) {
            $key = $base.'-'.$i;
        }

        return $key;
    }
}
