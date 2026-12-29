<?php

namespace App\View\Composers;

use App\Models\MenuItem;
use App\Support\Cms;
use App\Support\SiteData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class SiteComposer
{
    private ?array $shared = null;

    private ?int $version = null;

    public function compose(View $view): void
    {
        if ($this->shared === null || $this->version !== Cms::version()) {
            $this->version = Cms::version();
            $this->shared = [
                'site' => new SiteData,
                'headerMenu' => $this->menu('header'),
                'footerMenu' => $this->menu('footer'),
            ];
        }

        $view->with($this->shared);
    }

    private function menu(string $location)
    {
        // An item that links to a hidden page would lead to a 404, so it is left out.
        $shownPage = fn (Builder $q) => $q->whereNull('page_id')->orWhereHas('page', fn (Builder $p) => $p->where('is_active', true));

        return Cms::remember("menu.$location", fn () => MenuItem::query()
            ->whereHas('menu', fn ($q) => $q->where('location', $location))
            ->whereNull('parent_id')->where('is_active', true)->where($shownPage)->orderBy('sort_order')
            ->with(['page', 'children' => fn ($q) => $q->where($shownPage)->with('page')])->get());
    }
}
