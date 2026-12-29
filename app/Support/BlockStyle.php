<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Section;
use Illuminate\Support\Str;

/**
 * Lets a section keep its look on another page: its root gets a data-style attribute that the scoped stylesheets match.
 * The scoped rules use :where(), which adds no specificity, so the cascade is unchanged.
 */
class BlockStyle
{
    /** Stylesheet the original design used for this page (relative to public/css/pages). */
    public static function pageCssFile(Page $page): ?string
    {
        if ($page->slug === '/') {
            return 'index.css';
        }

        return $page->legacy_file ? $page->legacy_file.'.css' : null;
    }

    /** Short style source name of a stylesheet file, e.g. KONTAK.css => kontak. */
    public static function sourceOf(?string $cssFile): ?string
    {
        return $cssFile ? Str::slug(Str::beforeLast($cssFile, '.css')) : null;
    }

    public static function pageSource(Page $page): ?string
    {
        return static::sourceOf(static::pageCssFile($page));
    }

    /** The scoped page stylesheet, if it has been generated; otherwise the original one. */
    public static function pageStylesheet(Page $page): ?string
    {
        $file = static::pageCssFile($page);

        if ($file && is_file(public_path('css/pages/scoped/'.$file))) {
            return 'scoped/'.$file;
        }

        return $file;
    }

    /** Source whose styles this section uses: the one it was added from, or the page's own. */
    public static function sourceFor(Section $section, Page $page): ?string
    {
        $explicit = $section->layout_settings['style'] ?? null;

        return is_string($explicit) && preg_match('/^[a-z0-9-]+$/', $explicit) ? $explicit : static::pageSource($page);
    }

    /** Key for one top-level section class: kontak + cms-section-2 => kontak-s2. */
    public static function key(string $source, int $section): string
    {
        return $source.'-s'.$section;
    }

    /**
     * Adds data-style to the section's root element (the first tag, when it carries a cms-section-N class).
     *
     * @return array{0: string, 1: ?string} the marked HTML and the style key (null when nothing was marked)
     */
    public static function mark(string $html, ?string $source): array
    {
        if (! $source || ! preg_match('/<([a-z][a-z0-9]*)\b([^>]*)>/i', $html, $tag, PREG_OFFSET_CAPTURE)) {
            return [$html, null];
        }

        [$whole, $offset] = $tag[0];
        $attributes = $tag[2][0];

        if (str_contains($attributes, 'data-style=')
            || ! preg_match('/\bclass\s*=\s*"[^"]*\bcms-section-(\d+)(?![\w-])/', $attributes, $class)) {
            return [$html, null];
        }

        $key = static::key($source, (int) $class[1]);
        $marked = '<'.$tag[1][0].' data-style="'.e($key).'"'.$attributes.'>';

        return [substr_replace($html, $marked, $offset, strlen($whole)), $key];
    }

    /** Whether a section view can carry its styles to another page: its root element has a cms-section-N class. */
    public static function portable(string $view): bool
    {
        $path = resource_path('views/'.str_replace('.', '/', $view).'.blade.php');

        if (! is_file($path)) {
            return false;
        }

        // General blocks (App\Support\GeneralBlocks) are styled by public/css/blocks.css on every page;
        // developer blocks carry their own scoped CSS (App\Support\CustomBlockRenderer).
        if (GeneralBlocks::isGeneral($view) || $view === CustomBlockDrafts::VIEW) {
            return true;
        }

        // Blade blocks that print nothing in place (pushed styles, PHP setup) do not count as the root element.
        $source = preg_replace('/@push(?:Once)?\b.*?@endpush(?:Once)?|@php\b.*?@endphp|\{\{--.*?--\}\}/si', '', (string) file_get_contents($path));

        return static::mark(ltrim((string) $source), 'x')[1] !== null;
    }

    /** Per-section stylesheet for a section shown away from its source page, if it exists. */
    public static function sectionStylesheet(string $key): ?string
    {
        $source = Str::beforeLast($key, '-s');
        $path = 'css/pages/scoped/'.$source.'/'.$key.'.css';

        return is_file(public_path($path)) ? $path : null;
    }
}
