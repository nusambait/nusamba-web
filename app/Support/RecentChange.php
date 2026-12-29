<?php

namespace App\Support;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\DocumentGroupResource;
use App\Filament\Resources\JobPostingResource;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\MenuItemResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\UserResource;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentGroup;
use App\Models\JobPosting;
use App\Models\Media;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** An activity log row in plain words, with the admin screen of its content when that still exists. */
class RecentChange
{
    /** class_basename stored by TracksCmsChanges => [name for editors, model]. */
    private const TYPES = [
        'Category' => ['Kategori berita', Category::class],
        'Document' => ['Dokumen', Document::class],
        'DocumentGroup' => ['Kelompok dokumen', DocumentGroup::class],
        'JobPosting' => ['Lowongan', JobPosting::class],
        'Media' => ['Media', Media::class],
        'Menu' => ['Menu', Menu::class],
        'MenuItem' => ['Menu', MenuItem::class],
        'Page' => ['Halaman', Page::class],
        'Post' => ['Berita', Post::class],
        'Section' => ['Bagian halaman', Section::class],
        'User' => ['Pengguna', User::class],
    ];

    private const ACTIONS = ['membuat' => 'Menambahkan', 'memperbarui' => 'Mengubah', 'menghapus' => 'Menghapus'];

    private function __construct(
        public readonly string $action,
        public readonly string $type,
        public readonly string $title,
        public readonly ?string $url,
    ) {}

    public static function from(ActivityLog $log): self
    {
        [$type, $model] = self::TYPES[$log->subject_type] ?? [(string) $log->subject_type, null];
        $record = $model ? $model::query()->find($log->subject_id) : null;

        return new self(
            self::ACTIONS[$log->action] ?? (string) $log->action,
            $type,
            static::title($record) ?? (filled($log->subject_label) ? (string) $log->subject_label : 'Tanpa nama'),
            static::url($record),
        );
    }

    /** The current name, so a renamed page is recognised; null when the record is gone. */
    private static function title(?Model $record): ?string
    {
        $title = match (true) {
            $record === null => null,
            $record instanceof Section => ($record->page ? $record->page->title.' › ' : '').$record->displayName(),
            default => $record->title ?? $record->name ?? $record->label ?? null,
        };

        return filled($title) ? (string) $title : null;
    }

    private static function url(?Model $record): ?string
    {
        $edit = fn (string $resource, Model $target): ?string => $resource::canAccess() && $resource::canEdit($target)
            ? $resource::getUrl('edit', ['record' => $target]) : null;
        $index = fn (string $resource): ?string => $resource::canAccess() ? $resource::getUrl('index') : null;

        return match (true) {
            $record instanceof Page => $edit(PageResource::class, $record),
            $record instanceof Section => $record->page && PageResource::canAccess() && PageResource::canEdit($record->page)
                ? PageResource::getUrl('isi', ['record' => $record->page, 'bagian' => $record->key]) : null,
            $record instanceof Post => $edit(PostResource::class, $record),
            $record instanceof Media => $edit(MediaResource::class, $record),
            $record instanceof JobPosting => $edit(JobPostingResource::class, $record),
            $record instanceof DocumentGroup => $edit(DocumentGroupResource::class, $record),
            $record instanceof Document => $record->document_group_id && ($group = DocumentGroup::query()->find($record->document_group_id))
                ? $edit(DocumentGroupResource::class, $group) : null,
            $record instanceof MenuItem => $edit(MenuItemResource::class, $record),
            $record instanceof User => $edit(UserResource::class, $record),
            $record instanceof Category => $index(CategoryResource::class),
            $record instanceof Menu => $index(MenuItemResource::class),
            default => null,
        };
    }
}
