<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\RedirectResponse;

/** Permanent redirects from the old exported *.html URLs. */
class LegacyRedirectController extends Controller
{
    public function __invoke(string $file): RedirectResponse
    {
        if (str_starts_with($file, 'blog/')) {
            return redirect('/berita', 301);
        }

        if ($file === 'HOME' || $file === 'index') {
            return redirect('/', 301);
        }

        $page = Page::where('legacy_file', $file)->first();

        abort_unless($page, 404);

        return redirect($page->path(), 301);
    }
}
