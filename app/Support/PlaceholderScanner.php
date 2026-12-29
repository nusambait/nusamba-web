<?php

namespace App\Support;

use App\Filament\Resources\JobPostingResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Models\Document;
use App\Models\DocumentGroup;
use App\Models\JobPosting;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;

/**
 * Finds sample text left from the design ("Lorem ipsum", "Post 1 Headline") in content visitors can see now.
 * Read-only. Text is matched in PHP, not SQL: LIKE on a JSON column is case-sensitive on MySQL but not on SQLite.
 */
class PlaceholderScanner
{
    public const PATTERN = '/lorem ipsum|sample (headline|small text|text)|\bpost \d+ headline/i';

    /** @return list<array{label: string, url: string}> shown pages, published posts and open jobs */
    public static function content(): array
    {
        $found = [];

        $pages = Page::query()->where('is_active', true)->orderBy('title')
            ->with(['sections' => fn ($q) => $q->where('is_active', true), 'sections.items' => fn ($q) => $q->where('is_active', true)])
            ->get();

        foreach ($pages as $page) {
            $texts = [$page->title, $page->meta_title, $page->meta_description];
            foreach ($page->sections as $section) {
                $texts[] = $section->content;
                $texts[] = $section->items->pluck('content')->all();
            }

            if (static::matches($texts)) {
                $found[] = ['label' => $page->title, 'url' => PageResource::getUrl('isi', ['record' => $page])];
            }
        }

        foreach (Post::query()->published()->orderBy('title')->get() as $post) {
            if (static::matches([$post->title, $post->excerpt, $post->body])) {
                $found[] = ['label' => 'Berita: '.$post->title, 'url' => PostResource::getUrl('edit', ['record' => $post])];
            }
        }

        foreach (JobPosting::query()->open()->get() as $job) {
            if (static::matches([$job->title, $job->description, $job->qualifications])) {
                $found[] = ['label' => 'Lowongan: '.$job->title, 'url' => JobPostingResource::getUrl('edit', ['record' => $job])];
            }
        }

        return $found;
    }

    /** @return array<string, int> title of a shown page => its shown documents that still carry sample text */
    public static function documents(): array
    {
        $found = [];

        $groups = DocumentGroup::query()->whereHas('page', fn (Builder $q) => $q->where('is_active', true))
            ->with(['page:id,title', 'documents' => fn ($q) => $q->where('is_active', true)])->orderBy('page_id')->get();

        foreach ($groups as $group) {
            $count = $group->documents->filter(fn (Document $document) => static::matches([$document->title, $document->description]))->count();

            if ($count > 0) {
                $found[$group->page->title] = ($found[$group->page->title] ?? 0) + $count;
            }
        }

        return $found;
    }

    /** Whether a text, or any text inside a list, is sample text. */
    public static function matches(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if (static::matches($item)) {
                    return true;
                }
            }

            return false;
        }

        return is_string($value) && preg_match(self::PATTERN, $value) === 1;
    }
}
