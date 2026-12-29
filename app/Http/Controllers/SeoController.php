<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Support\CanonicalUrl;
use App\Support\Cms;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cms::remember('sitemap', function () {
            $entries = collect();

            // Cached for every visitor, so URLs come from APP_URL, not from whoever built the cache.
            Page::where('is_active', true)->get()->each(function (Page $p) use ($entries) {
                $entries->push([
                    'loc' => CanonicalUrl::to($p->path()),
                    'lastmod' => $p->updated_at?->toAtomString(),
                ]);
            });

            Post::published()->get()->each(function (Post $p) use ($entries) {
                $entries->push([
                    'loc' => CanonicalUrl::to(route('posts.show', $p->slug, false)),
                    'lastmod' => $p->updated_at?->toAtomString(),
                ]);
            });

            $urls = $entries->map(function (array $entry) {
                $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lastmod = $entry['lastmod'] ? "\n        <lastmod>{$entry['lastmod']}</lastmod>" : '';

                return "    <url>\n        <loc>{$loc}</loc>{$lastmod}\n    </url>";
            })->implode("\n");

            return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
                ."<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
                ."{$urls}\n"
                .'</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\nSitemap: ".CanonicalUrl::to('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
