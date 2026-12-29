<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Support\Preview;
use App\View\Composers\SiteComposer;
use Livewire\Livewire;

/** One "Tampil di situs" switch for pages, admin preview, menu, scheduled posts. */
class PublishingTest extends CmsTestCase
{
    /** @return array{header: list<string>, footer: list<string>} labels the site would render */
    private function menuLabels(): array
    {
        $view = view()->make('layouts.app');
        (new SiteComposer)->compose($view);
        $data = $view->getData();
        $labels = fn ($items) => $items->flatMap(fn (MenuItem $i) => [$i->label, ...$i->children->pluck('label')])->values()->all();

        return ['header' => $labels($data['headerMenu']), 'footer' => $labels($data['footerMenu'])];
    }

    public function test_hidden_page_is_404_and_left_out_of_sitemap_and_menus(): void
    {
        $this->assertContains('Hubungi Kami', $this->menuLabels()['header']);
        $this->assertContains('Tabungan', $this->menuLabels()['header']);

        Page::where('slug', 'kontak')->firstOrFail()->update(['is_active' => false]);
        Page::where('slug', 'layanan/tabungan')->firstOrFail()->update(['is_active' => false]);

        $this->get('/kontak')->assertNotFound();
        $this->assertStringNotContainsString('/kontak<', $this->get('/sitemap.xml')->getContent());

        $menus = $this->menuLabels();
        $this->assertNotContains('Hubungi Kami', $menus['header']);
        $this->assertNotContains('Kontak', $menus['footer']);
        $this->assertNotContains('Tabungan', $menus['header']);
        $this->assertContains('Kredit', $menus['header'], 'siblings of a hidden child stay');
        $this->assertContains('Produk & Layanan', $menus['header'], 'parents without a page stay');
    }

    public function test_signed_in_users_can_preview_a_hidden_page_and_it_is_never_indexed(): void
    {
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $page->update(['is_active' => false]);
        $this->freezeSecond();
        $url = Preview::url($page);

        $this->get($url)->assertRedirect('/login');

        $this->actingAs($this->editor())->get($url)->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);

        $this->assertSame($url, PageResource::viewUrl($page));
        $page->update(['is_active' => true]);
        $this->assertSame(url('/kontak'), PageResource::viewUrl($page));
    }

    public function test_page_form_has_one_visibility_switch_and_keeps_hidden_status_values(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $page->forceFill(['publication_status' => 'scheduled', 'scheduled_for' => now()->addDay(), 'published_at' => now()->subDay()])->save();

        Livewire::test(EditPage::class, ['record' => $page->id])->assertOk()
            ->assertSee('Tampil di situs')
            ->assertDontSee('Status publikasi')
            ->assertDontSee('Jadwal terbit')
            ->set('data.title', 'Kontak Baru')
            ->call('save')->assertHasNoFormErrors();

        $page->refresh();
        $this->assertSame('Kontak Baru', $page->title);
        $this->assertSame('scheduled', $page->publication_status);
        $this->assertNotNull($page->scheduled_for);
        $this->assertNotNull($page->published_at);
        $this->assertTrue($page->is_active);
    }

    public function test_scheduled_posts_are_labelled_and_filterable_in_the_admin(): void
    {
        $this->actingAs($this->admin());
        $make = fn (string $slug, string $status, $at) => Post::create(['title' => $slug, 'slug' => $slug, 'status' => $status, 'published_at' => $at]);
        $draft = $make('uji-draft', 'draft', null);
        $live = $make('uji-terbit', 'published', now()->subDay());
        $later = $make('uji-terjadwal', 'published', now()->addDay());

        Livewire::test(ListPosts::class)->assertSee('Terjadwal')
            ->filterTable('status', 'scheduled')
            ->assertCanSeeTableRecords([$later])->assertCanNotSeeTableRecords([$live, $draft])
            ->filterTable('status', 'published')
            ->assertCanSeeTableRecords([$live])->assertCanNotSeeTableRecords([$later, $draft]);
    }
}
