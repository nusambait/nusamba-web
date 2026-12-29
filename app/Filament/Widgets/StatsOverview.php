<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\JobApplicationResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\Page;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $stats = [];

        if (PageResource::canAccess()) {
            $stats[] = Stat::make('Halaman', Page::count())->url(PageResource::getUrl('index'));
        }
        if (PostResource::canAccess()) {
            // The resource query, so authors count their own posts.
            $posts = fn () => PostResource::getEloquentQuery();
            $stats[] = Stat::make('Berita terbit', $posts()->published()->count())->description($posts()->where('status', 'draft')->count().' draft, '
                .$posts()->where('status', 'published')->where('published_at', '>', now())->count().' terjadwal')
                ->url(PostResource::getUrl('index'));
        }
        if (ContactMessageResource::canAccess()) {
            $stats[] = Stat::make('Pesan belum dibaca', ContactMessage::whereNull('read_at')->count())->url(ContactMessageResource::getUrl('index'));
        }
        if (JobApplicationResource::canAccess()) {
            $stats[] = Stat::make('Lamaran baru', JobApplication::whereNull('read_at')->count())->url(JobApplicationResource::getUrl('index'));
        }

        return $stats;
    }
}
