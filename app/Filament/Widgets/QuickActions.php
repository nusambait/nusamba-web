<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\Settings;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Models\Page;
use Filament\Widgets\Widget;

/** Dashboard shortcuts; each one is shown only to users who may open its target. */
class QuickActions extends Widget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    protected string $view = 'filament.widgets.quick-actions';

    /** @return list<array{label: string, url: string, icon: string, color: string, newTab: bool}> */
    public function getActions(): array
    {
        $actions = [];

        $home = Page::query()->where('slug', '/')->first();
        if ($home && PageResource::canEdit($home)) {
            $actions[] = ['label' => 'Ubah Beranda', 'url' => PageResource::getUrl('edit', ['record' => $home]), 'icon' => 'heroicon-o-home', 'color' => 'primary', 'newTab' => false];
        }
        if (PostResource::canCreate()) {
            $actions[] = ['label' => 'Tulis berita', 'url' => PostResource::getUrl('create'), 'icon' => 'heroicon-o-pencil-square', 'color' => 'gray', 'newTab' => false];
        }
        if (PageResource::canAccess()) {
            $actions[] = ['label' => 'Ubah halaman lain', 'url' => PageResource::getUrl('index'), 'icon' => 'heroicon-o-document-text', 'color' => 'gray', 'newTab' => false];
        }
        if (MediaResource::canCreate()) {
            $actions[] = ['label' => 'Unggah media', 'url' => MediaResource::getUrl('create'), 'icon' => 'heroicon-o-photo', 'color' => 'gray', 'newTab' => false];
        }
        if (Settings::canAccess()) {
            $actions[] = ['label' => 'Pengaturan situs', 'url' => Settings::getUrl(), 'icon' => 'heroicon-o-cog-6-tooth', 'color' => 'gray', 'newTab' => false];
        }

        return $actions;
    }
}
