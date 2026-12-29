<?php

namespace Tests\Feature;

use App\Console\Commands\PurgeCoreCss;
use App\Models\Page;
use App\Support\CssScoper;

/** The trimmed core.css still holds every rule that can style a class the site renders. */
class CoreCssTest extends CmsTestCase
{
    public function test_trimmed_core_css_keeps_every_rule_for_rendered_classes(): void
    {
        $rendered = [];

        foreach (Page::query()->where('is_active', true)->get() as $page) {
            $html = $this->get($page->path())->assertOk()->getContent();
            preg_match_all('/class="([^"]*)"/', $html, $m);

            foreach ($m[1] as $list) {
                foreach (preg_split('/\s+/', trim($list)) as $class) {
                    $rendered[$class] = true;
                }
            }
        }

        $trimmed = $this->parts(CssScoper::parse(file_get_contents(public_path('css/core.css'))));
        $missing = [];

        foreach ($this->parts(CssScoper::parse(str_replace('@charset "UTF-8";', '', file_get_contents(base_path(PurgeCoreCss::SOURCE))))) as $part => $_) {
            $classes = CssScoper::classesOf(substr($part, strpos($part, '|') + 1));

            if ($classes !== [] && array_diff($classes, array_keys($rendered)) === [] && ! isset($trimmed[$part])) {
                $missing[] = $part;
            }
        }

        $this->assertSame([], array_slice($missing, 0, 10), count($missing).' rules missing: run php artisan cms:purge-core-css');
        $this->assertLessThan(filesize(base_path(PurgeCoreCss::SOURCE)) / 5, filesize(public_path('css/core.css')));
    }

    /** "@media prelude|selector part" => true, for every selector part. */
    private function parts(array $nodes, string $media = ''): array
    {
        $parts = [];

        foreach ($nodes as $node) {
            if ($node['type'] === 'media') {
                $parts += $this->parts($node['children'], $node['prelude']);
            } elseif ($node['type'] === 'rule') {
                foreach (CssScoper::splitList($node['selector']) as $part) {
                    $parts[$media.'|'.$part] = true;
                }
            }
        }

        return $parts;
    }
}
