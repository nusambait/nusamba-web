<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Support\Facades\DB;

/**
 * Creates a page, empty or as a copy. New pages start hidden and leave legacy_file empty, since it is unique.
 * Each copied section keeps its look through layout_settings.style (App\Support\BlockStyle).
 */
class PageCopier
{
    /** Pages whose address is served by a controller of its own, so a copy would not look the same. */
    private const ROUTE_OWNED = ['berita'];

    public static function canCopy(Page $page): bool
    {
        return ! in_array($page->slug, self::ROUTE_OWNED, true)
            && $page->sections->every(fn (Section $section) => BlockStyle::portable($section->view));
    }

    /** Addresses the public page route never reaches (see routes/web.php), or that belong to other routes. */
    public static function reservedSlug(string $slug): bool
    {
        return (bool) preg_match('/^(admin|livewire|filament|storage|assets|up)/', $slug)
            || in_array(explode('/', $slug)[0], ['berita', 'login'], true);
    }

    public static function create(string $title, string $slug, ?Page $source = null): Page
    {
        return DB::transaction(function () use ($title, $slug, $source) {
            $page = Page::create(['title' => $title, 'slug' => $slug, 'is_active' => false]);

            if (! $source) {
                return $page;
            }

            foreach ($source->sections()->with('items')->get() as $section) {
                $style = BlockStyle::sourceFor($section, $source);
                $copy = Section::create([
                    'page_id' => $page->id,
                    'layout_settings' => $style ? array_merge($section->layout_settings ?? [], ['style' => $style]) : $section->layout_settings,
                ] + $section->only([
                    'key', 'label', 'view', 'schema', 'content', 'is_active', 'sort_order',
                    'block_definition_id', 'block_version_id', 'block_key', 'schema_version',
                ]));

                foreach ($section->items as $item) {
                    SectionItem::create(['section_id' => $copy->id] + $item->only(['group', 'template', 'content', 'is_active', 'sort_order']));
                }
            }

            return $page;
        });
    }
}
