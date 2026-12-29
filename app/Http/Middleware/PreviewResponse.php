<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Previews need a valid signed address (App\Support\Preview) and are never indexed or cached. */
class PreviewResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $request->hasValidRelativeSignature() ? $next($request) : response()->view('filament.preview-expired', status: 403);

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
