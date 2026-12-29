<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Setting;
use App\Providers\Filament\AdminPanelProvider;
use Filament\Facades\Filament;

/** The admin uses the website's blue, logo and favicon, and stays light and neutral otherwise. */
class AdminBrandingTest extends CmsTestCase
{
    public function test_primary_shades_come_from_the_site_tokens(): void
    {
        $tokens = (string) file_get_contents(resource_path('css/tokens.css'));
        $token = fn (string $name): ?string => preg_match('/--'.$name.':\s*(#[0-9a-f]{6})/i', $tokens, $m) ? strtolower($m[1]) : null;

        $this->assertSame($token('c-blue'), AdminPanelProvider::PRIMARY_SHADES[500]);
        $this->assertSame($token('c-blue-hover'), AdminPanelProvider::PRIMARY_SHADES[600]);

        $primary = Filament::getPanel('admin')->getColors()['primary'];
        foreach (AdminPanelProvider::PRIMARY_SHADES as $shade => $hex) {
            $this->assertSame($hex, $primary[$shade]);
        }
    }

    public function test_white_text_on_the_primary_shades_meets_aa(): void
    {
        foreach (AdminPanelProvider::PRIMARY_SHADES as $shade => $hex) {
            $ratio = 1.05 / ($this->luminance($hex) + 0.05);
            $this->assertGreaterThanOrEqual(4.5, $ratio, "Shade {$shade} ({$hex}): ".round($ratio, 2).':1');
        }
    }

    public function test_login_and_dashboard_show_the_site_logo_favicon_and_admin_css(): void
    {
        $this->assertFileExists(public_path('images/admin-favicon.png'));

        $expected = ['assets/images/nusamba-x4000-1-small.png', 'images/admin-favicon.png', 'css/admin.css?v='];

        $this->get('/admin/login')->assertOk()->assertSee($expected, false);
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee($expected, false);
    }

    public function test_admin_logo_follows_the_logo_in_site_settings(): void
    {
        $media = Media::query()->where('mime', 'like', 'image/%')->where('path', 'not like', '%nusamba-x4000-1-small%')->firstOrFail();
        Setting::saveMany(['logo_media_id' => $media->id]);

        $this->assertSame($media->url(), Filament::getPanel('admin')->getBrandLogo());
    }

    public function test_admin_is_light_only(): void
    {
        $this->assertFalse(Filament::getPanel('admin')->hasDarkMode());
    }

    public function test_the_public_site_does_not_load_admin_css(): void
    {
        $this->get('/')->assertOk()->assertDontSee('css/admin.css', false)->assertDontSee('admin-favicon', false);
    }

    private function luminance(string $hex): float
    {
        [$r, $g, $b] = array_map(function (string $part): float {
            $value = hexdec($part) / 255;

            return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }
}
