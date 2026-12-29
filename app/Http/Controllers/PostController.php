<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Support\CanonicalUrl;
use App\Support\SiteData;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $page = Page::where('slug', 'berita')->firstOrFail();
        $posts = Post::published()->latest('published_at')->with('categories')->paginate(9);
        $site = new SiteData;

        return view('blog.index', [
            'page' => $page,
            'posts' => $posts,
            'metaTitle' => ($page->meta_title ?: $page->title).' | '.$site->get('site_name'),
            'metaDescription' => $page->meta_description ?: $site->get('default_meta_description'),
            'canonical' => CanonicalUrl::to($posts->currentPage() > 1 ? '/berita?page='.$posts->currentPage() : '/berita'),
            'nativeCssFile' => 'Blog-Template.css',
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->with('categories')->firstOrFail();

        return $this->render($post);
    }

    /** Admin-only preview; works for drafts (see App\Support\Preview). */
    public function preview(Post $post): View
    {
        return $this->render($post, noindex: true);
    }

    private function render(Post $post, bool $noindex = false): View
    {
        $site = new SiteData;
        $data = [
            'post' => $post,
            'metaTitle' => ($post->meta_title ?: $post->title).' | '.$site->get('site_name'),
            'metaDescription' => $post->meta_description ?: ($post->excerpt ?: $site->get('default_meta_description')),
            'canonical' => CanonicalUrl::to(route('posts.show', $post->slug, false)),
            'ogImage' => $post->imageUrl(),
            'ogType' => 'article',
            'nativeCssFile' => 'Post-Template.css',
        ];

        return view('blog.show', $noindex ? $data + ['noindex' => true] : $data);
    }
}
