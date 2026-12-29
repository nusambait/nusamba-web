<?php

namespace App\Support;

use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The blocks of a page as one list for the visual editor. Changes wait in pages.draft_sections until "Terbitkan".
 * Visitors always read the sections table. A row's "key" is the block's id and its HTML anchor.
 */
final class PageBlocks
{
    public const VERSIONS_KEPT = 25;

    private const COLUMNS = [
        'key', 'label', 'view', 'schema', 'content', 'is_active',
        'block_definition_id', 'block_version_id', 'block_key', 'schema_version', 'layout_settings',
    ];

    public static function hasDraft(Page $page): bool
    {
        return $page->draft_sections !== null;
    }

    /** What visitors see. @return list<array<string, mixed>> */
    public static function live(Page $page): array
    {
        return self::rows($page->sectionsSnapshot());
    }

    /** The draft when there is one, otherwise what visitors see. @return list<array<string, mixed>> */
    public static function current(Page $page): array
    {
        return self::hasDraft($page) ? self::linked(self::rows($page->draft_sections)) : self::live($page);
    }

    /** @param list<array<string, mixed>> $rows */
    public static function hash(array $rows): string
    {
        return md5(CanonicalJson::of(self::rows($rows)));
    }

    /** Stores the list as the draft; a list equal to what visitors see is no draft. Not a change of the page itself. */
    public static function saveDraft(Page $page, array $rows): void
    {
        $rows = self::rows($rows);
        $page->draft_sections = self::hash($rows) === self::hash(self::live($page)) ? null : $rows;

        Page::withoutTimestamps(fn () => $page->saveQuietly());
    }

    /** Puts the draft on the site and keeps it as a version. */
    public static function publish(Page $page, User $user): void
    {
        DB::transaction(function () use ($page, $user) {
            $page = Page::query()->lockForUpdate()->findOrFail($page->id);

            if (! self::hasDraft($page)) {
                return;
            }

            $rows = self::current($page);

            if (! $page->revisions()->exists()) {
                $page->createRevision(null, 'Versi awal');
            }

            self::write($page, $rows);
            // One entry in "Perubahan terbaru" for the page, not one for every block.
            $page->forceFill(['draft_sections' => null])->save();
            $page->createRevision($user->id, 'Diterbitkan');
            $page->revisions()->skip(self::VERSIONS_KEPT)->take(PHP_INT_MAX)->pluck('id')
                ->chunk(500)->each(fn ($ids) => $page->revisions()->whereKey($ids)->delete());
        });

        Cms::bust();
        MediaUsageMap::forget();
        $page->refresh();
    }

    /** The list as section models, for the preview. Nothing is stored. @return Collection<int, Section> */
    public static function sections(Page $page): Collection
    {
        return collect(self::current($page))->map(function (array $row, int $i) use ($page) {
            $items = collect($row['items'])->map(fn (array $item, int $order) => new SectionItem($item + ['sort_order' => $order]));

            return (new Section(Arr::except($row, 'items')))->forceFill(['id' => -$i - 1, 'page_id' => $page->id, 'sort_order' => $i])
                ->setRelation('items', $items)->setRelation('page', $page);
        });
    }

    /** Blocks keep their database row as long as their key stays in the list. */
    private static function write(Page $page, array $rows): void
    {
        $existing = $page->sections()->with('items')->get()->keyBy('key');

        foreach ($rows as $order => $row) {
            $section = $existing->pull($row['key']) ?? new Section(['page_id' => $page->id]);
            $before = $section->exists ? self::rows([$section->toSnapshot()])[0]['items'] : [];
            $section->fill(Arr::except($row, 'items') + ['sort_order' => $order])->saveQuietly();

            if (CanonicalJson::of($before) !== CanonicalJson::of($row['items'])) {
                $section->items()->delete();
                foreach ($row['items'] as $i => $item) {
                    (new SectionItem($item + ['section_id' => $section->id, 'sort_order' => $i]))->saveQuietly();
                }
            }
        }

        $existing->each(function (Section $section) {
            $section->items()->delete();
            $section->deleteQuietly();
        });
    }

    /** Any stored list in the shape used here: ordered, without order numbers, every column present. */
    private static function rows(array $rows): array
    {
        return collect($rows)->sortBy('sort_order')->values()->map(fn (array $row) => [
            ...array_replace(array_fill_keys(self::COLUMNS, null), Arr::only($row, self::COLUMNS)),
            'schema' => $row['schema'] ?? [],
            'content' => $row['content'] ?? [],
            'is_active' => (bool) ($row['is_active'] ?? true),
            'items' => collect($row['items'] ?? [])->groupBy('group')->sortKeys()->flatMap(fn ($items) => $items->sortBy('sort_order')->values())->map(fn (array $item) => [
                'group' => $item['group'],
                'template' => (int) ($item['template'] ?? 0),
                'content' => $item['content'] ?? [],
                'is_active' => (bool) ($item['is_active'] ?? true),
            ])->values()->all(),
        ])->all();
    }

    /** A draft or an old version may point to a block version that has been replaced or removed since. */
    private static function linked(array $rows): array
    {
        $definitions = BlockDefinition::query()->with('currentVersion')
            ->whereKey(array_filter(array_column($rows, 'block_definition_id')))->get()->keyBy('id');
        $versions = BlockVersion::query()->whereKey(array_filter(array_column($rows, 'block_version_id')))->pluck('id')->flip();

        return array_map(function (array $row) use ($definitions, $versions) {
            $definition = $definitions[$row['block_definition_id']] ?? null;

            if (! $definition) {
                return ['block_definition_id' => null, 'block_version_id' => null] + $row;
            }

            // Pages always show the published version of a developer block, with its fields.
            if ($definition->is_custom && $definition->currentVersion) {
                return [
                    'schema' => $definition->currentVersion->schema_json ?? [],
                    'block_version_id' => $definition->currentVersion->id,
                    'schema_version' => $definition->currentVersion->version,
                ] + $row;
            }

            return $versions->has($row['block_version_id'] ?? 0) ? $row : ['block_version_id' => null] + $row;
        }, $rows);
    }
}
