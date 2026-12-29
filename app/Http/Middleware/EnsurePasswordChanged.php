<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->must_change_password && ! $request->routeIs('filament.admin.auth.logout') && $request->url() !== Filament::getProfileUrl()) {
            return redirect()->to(Filament::getProfileUrl());
        }

        return $next($request);
    }
}
