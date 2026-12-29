<?php

namespace App\Http\Controllers;

use App\Models\BlockDefinition;
use App\Models\DocumentGroup;
use App\Models\JobPosting;
use App\Models\Media;
use App\Models\Page;
use App\Models\Section;
use App\Support\BlockRenderer;
use App\Support\BlockStyle;
use App\Support\CanonicalUrl;
use App\Support\Cms;
use App\Support\CustomBlockDrafts;
use App\Support\PageBlocks;
use App\Support\SiteData;
use App\Support\TemplateResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function show(TemplateResolver $templates, BlockRenderer $renderer, string $path = '/'): View
    {
        $page = Cms::remember('page.'.md5($path), fn () => Page::query()
            ->where('slug', $path)->where('is_active', true)
            ->with(['sections' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'), 'sections.items'])
            ->first());

        abort_unless($page, 404);

        return $this->render($page, $templates, $renderer);
    }

    /**
     * Shows a hidden or unpublished page to signed-in users, including draft changes. Never indexed.
     */
    public function preview(Request $request, TemplateResolver $templates, BlockRenderer $renderer, Page $page): Response
    {
        $page->setRelation('sections', PageBlocks::sections($page)->where('is_active', true)->values());
        $html = $this->render($page, $templates, $renderer, noindex: true)->render();

        // In the editor's frame the scroll-in animations would replay after every change.
        return response($request->boolean('editor') ? str_replace(' data-reveal', ' data-static-reveal', $html) : $html);
    }

    /** A developer block's saved draft (or published version) alone on the public layout, with its default values. */
    public function blockPreview(TemplateResolver $templates, BlockRenderer $renderer, CustomBlockDrafts $drafts, BlockDefinition $block): Response
    {
        abort_unless($block->is_custom, 404);
        $version = $drafts->working($block) ?? abort(404);

        $page = new Page(['title' => 'Pratinjau blok: '.$block->name, 'slug' => 'pratinjau-blok', 'is_active' => false]);
        $section = (new Section(['key' => 'pratinjau', 'label' => $block->name, 'view' => CustomBlockDrafts::VIEW, 'content' => [], 'is_active' => true]))
            ->forceFill(['id' => 0])
            ->setRelation('blockDefinition', $block)
            ->setRelation('items', collect());
        $page->setRelation('sections', collect([$section]));

        return response($this->render($page, $templates, $renderer, noindex: true, extra: ['xbPreview' => $version]));
    }

    private function render(Page $page, TemplateResolver $templates, BlockRenderer $renderer, bool $noindex = false, array $extra = []): View
    {
        $views = $page->sections->pluck('view');
        $needsJobs = $page->slug === 'karir';
        $needsDocs = $views->contains('sections.special.documents') || $views->contains('sections.special.riplay');

        $sectionViews = $page->sections->mapWithKeys(
            fn ($section) => [$section->id => $renderer->viewFor($section)]
        )->all();

        $data = [
            'page' => $page,
            'layout' => $templates->layoutFor($page),
            'sectionViews' => $sectionViews,
            'groups' => $needsDocs ? Cms::remember("docs.{$page->id}", fn () => DocumentGroup::query()
                ->where('page_id', $page->id)->orderBy('sort_order')
                ->with(['documents' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])->get()) : collect(),
            'jobs' => $needsJobs ? Cms::remember('jobs', fn () => JobPosting::query()->open()->get()) : collect(),
            'metaTitle' => $this->title($page),
            'metaDescription' => $page->meta_description ?: (new SiteData)->get('default_meta_description'),
            'canonical' => CanonicalUrl::to($page->path()),
            'ogImage' => Media::resolveUrl($page->og_image_id),
            'nativeCssFile' => BlockStyle::pageStylesheet($page),
            'bodyClass' => $page->slug === '/' ? 'cms-body cms-clearfix cms-xxl-mode' : 'cms-body cms-clearfix cms-overlap cms-xxl-mode',
        ];

        return view('pages.show', ($noindex ? $data + ['noindex' => true] : $data) + $extra);
    }

    private function title(Page $page): string
    {
        return ($page->meta_title ?: $page->title).' | '.(new SiteData)->get('site_name');
    }
}
