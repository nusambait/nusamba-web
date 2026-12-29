<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Models\Page;
use Livewire\Livewire;

/** Pages can be created in the admin, empty or as a copy of a page whose blocks can move. */
class PageCreationTest extends CmsTestCase
{
    public function test_editor_creates_an_empty_hidden_page(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ListPages::class)
            ->callAction('buat', data: ['title' => 'Promo Akhir Tahun', 'slug' => 'promo/akhir-tahun'])
            ->assertHasNoActionErrors()
            ->assertNotified('Halaman dibuat, masih tersembunyi');

        $page = Page::where('slug', 'promo/akhir-tahun')->firstOrFail();
        $this->assertFalse($page->is_active);
        $this->assertNull($page->legacy_file);
        $this->assertSame(0, $page->sections()->count());
        $this->get('/promo/akhir-tahun')->assertNotFound();
    }

    public function test_copy_keeps_the_sections_and_their_look(): void
    {
        $this->actingAs($this->editor());
        $kontak = Page::where('slug', 'kontak')->firstOrFail();

        Livewire::test(ListPages::class)
            ->callTableAction('duplikat', $kontak, data: ['title' => 'Kontak Cabang', 'slug' => 'kontak-cabang'])
            ->assertHasNoTableActionErrors();

        $copy = Page::where('slug', 'kontak-cabang')->firstOrFail();
        $this->assertFalse($copy->is_active);
        $this->assertNull($copy->legacy_file);
        $this->assertSame(
            $kontak->sections()->withCount('items')->get()->map->only(['key', 'view', 'content', 'is_active', 'sort_order', 'items_count'])->all(),
            $copy->sections()->withCount('items')->get()->map->only(['key', 'view', 'content', 'is_active', 'sort_order', 'items_count'])->all(),
        );
        $this->assertSame(['kontak'], $copy->sections()->get()->map(fn ($s) => $s->layout_settings['style'])->unique()->values()->all());

        $original = $this->get('/kontak')->assertOk()->getContent();
        $copy->update(['is_active' => true]);
        $html = $this->get('/kontak-cabang')->assertOk()->getContent();

        preg_match_all('/data-style="([^"]+)"/', $original, $keys);
        preg_match_all('/data-style="([^"]+)"/', $html, $copyKeys);
        $this->assertNotEmpty($keys[1]);
        $this->assertSame($keys[1], $copyKeys[1], 'same style keys as the original sections');
        foreach (array_unique($keys[1]) as $key) {
            $this->assertStringContainsString('css/pages/scoped/kontak/'.$key.'.css', $html);
        }

        $this->assertSame(1, Page::where('legacy_file', $kontak->legacy_file)->count(), 'old .html redirects still find one page');
    }

    public function test_pages_with_special_blocks_cannot_be_copied(): void
    {
        $this->actingAs($this->editor());
        $home = Page::where('slug', '/')->firstOrFail();
        $docs = Page::where('slug', 'publikasi/laporan-gcg')->firstOrFail();

        Livewire::test(ListPages::class)
            ->assertTableActionDisabled('duplikat', $home)
            ->assertTableActionDisabled('duplikat', $docs)
            ->assertTableActionEnabled('duplikat', Page::where('slug', 'layanan/tabungan')->first())
            ->callAction('buat', data: ['source_id' => $home->id, 'title' => 'Beranda 2', 'slug' => 'beranda-2'])
            ->assertHasActionErrors(['source_id']);

        $this->assertFalse(Page::where('slug', 'beranda-2')->exists());
    }

    public function test_addresses_the_site_cannot_serve_are_refused(): void
    {
        $this->actingAs($this->editor());

        foreach (['administrasi', 'update-produk', 'berita/promo', 'kontak', 'Huruf Besar'] as $slug) {
            Livewire::test(ListPages::class)
                ->callAction('buat', data: ['title' => 'X', 'slug' => $slug])
                ->assertHasActionErrors(['slug']);
        }

        $page = Page::where('slug', 'marketing')->firstOrFail();
        Livewire::test(EditPage::class, ['record' => $page->id])
            ->fillForm(['slug' => 'assets-baru'])
            ->call('save')
            ->assertHasFormErrors(['slug']);

        $this->assertSame(1, Page::where('slug', 'marketing')->count());
        $this->get(PageResource::getUrl('index'))->assertOk()->assertSee('Buat halaman');
    }
}
