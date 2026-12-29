<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\Setting;

/**
 * Where each media item is used, worked out from the content in one pass per request.
 * Image and video fields are stored as media IDs under keys like i1, b2, v1 or bg.
 */
class MediaUsageMap
{
    private const MEDIA_KEY = '/^(i|v|b)\d+$|^bg$/';

    private const CACHE = 'cms.media.usage';

    /** @return array<int, list<string>> media ID => readable places, e.g. "Hubungi Kami › Bagian 2" */
    public static function all(): array
    {
        $cache = request()->attributes;

        if (! $cache->has(self::CACHE)) {
            $cache->set(self::CACHE, static::build());
        }

        return $cache->get(self::CACHE);
    }

    /** Forget the map for this request, after content that may reference media has changed. */
    public static function forget(): void
    {
        request()->attributes->remove(self::CACHE);
    }

    /** @return array<int, list<string>> */
    private static function build(): array
    {
        $map = [];
        $add = function (mixed $id, string $place) use (&$map) {
            if (is_numeric($id) && ! in_array($place, $map[(int) $id] ?? [], true)) {
                $map[(int) $id][] = $place;
            }
        };

        $sections = Section::query()->with('page:id,title')->get(['id', 'page_id', 'label', 'view', 'content'])->keyBy('id');
        $where = fn (?Section $s) => $s ? ($s->page?->title ?? 'Halaman').' › '.$s->displayName() : 'Bagian halaman';

        foreach ($sections as $section) {
            static::scan($section->content, fn ($id) => $add($id, $where($section)));
        }
        foreach (SectionItem::query()->get(['id', 'section_id', 'content']) as $item) {
            static::scan($item->content, fn ($id) => $add($id, $where($sections[$item->section_id] ?? null)));
        }
        // Pictures in unpublished changes of a page are in use too.
        foreach (Page::query()->whereNotNull('draft_sections')->get(['title', 'draft_sections']) as $page) {
            foreach ($page->draft_sections as $row) {
                $place = $page->title.' › '.FieldLabels::section($row['view'], $row['label']).' (draf)';
                foreach ([$row['content'], ...array_column($row['items'], 'content')] as $content) {
                    static::scan($content, fn ($id) => $add($id, $place));
                }
            }
        }
        foreach (Page::query()->whereNotNull('og_image_id')->get(['title', 'og_image_id']) as $page) {
            $add($page->og_image_id, $page->title.' › Gambar saat dibagikan');
        }
        $ids = Media::query()->get(['id', 'disk', 'path'])->mapWithKeys(fn (Media $m) => [$m->storagePath() => $m->id]);
        foreach (Post::query()->whereNotNull('featured_image')->get(['title', 'featured_image']) as $post) {
            $add($ids[$post->featured_image] ?? null, 'Berita › '.$post->title);
        }
        $add(Setting::query()->where('key', 'logo_media_id')->value('value'), 'Pengaturan Situs › Logo');

        return $map;
    }

    /** @return list<string> */
    public static function for(int $mediaId): array
    {
        return static::all()[$mediaId] ?? [];
    }

    private static function scan(mixed $content, callable $found): void
    {
        foreach ((array) $content as $key => $value) {
            if (preg_match(self::MEDIA_KEY, (string) $key)) {
                $found($value);
            }
        }
    }
}
