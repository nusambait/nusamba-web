<?php

namespace App\Providers\Filament;

use App\Filament\Auth\EditProfile;
use App\Filament\Auth\Login;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Livewire\MediaBrowser;
use App\Support\SiteData;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    /**
     * Brand blue of the website (resources/css/tokens.css: --c-blue, --c-blue-hover). The generated shades are too
     * light for white text on buttons, so 500-700 are pinned. White text on them: 4.86:1, 5.78:1 and 7.12:1.
     */
    public const PRIMARY_SHADES = [500 => '#1b75bc', 600 => '#1869a9', 700 => '#155b93'];

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(EditProfile::class, isSimple: false)
            ->brandName('CMS Nusamba')
            ->font('Sora')
            // The logo visitors see (Pengaturan Situs > Logo).
            ->brandLogo(fn (): string => (new SiteData)->logo())
            ->brandLogoHeight('2.5rem')
            ->favicon(fn (): string => asset('images/admin-favicon.png'))
            // Light only: one look for every editor, whatever their computer is set to.
            ->darkMode(false)
            // Every resource needs a policy with every ability; a missing one is an error, not silent access.
            ->strictAuthorization()
            ->colors(['primary' => array_replace(Color::hex(self::PRIMARY_SHADES[500]), self::PRIMARY_SHADES)])
            // Plain CSS and JS in public/, so the website's Vite bundle stays as it is. The version follows the file.
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): HtmlString => new HtmlString(
                '<link rel="stylesheet" href="'.e(asset('css/admin.css').'?v='.filemtime(public_path('css/admin.css'))).'">'
                .'<script src="'.e(asset('js/admin.js').'?v='.filemtime(public_path('js/admin.js'))).'"></script>',
            ))
            // The media window behind every "Pilih dari pustaka" button.
            ->renderHook(PanelsRenderHook::BODY_END, fn (): string => auth()->user()?->accessRole() ? Blade::render('@livewire($component)', ['component' => MediaBrowser::class]) : '')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->pages([Dashboard::class])
            // Grouped by task. Dasbor, Lihat website and the inboxes sit above the groups.
            ->navigationGroups(['Konten', 'Publikasi & karir', 'Pengaturan'])
            ->navigationItems([
                NavigationItem::make('Lihat website')
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->sort(-1),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class, EnsurePasswordChanged::class]);
    }
}
