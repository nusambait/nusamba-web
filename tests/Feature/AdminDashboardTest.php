<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Filament\Widgets\LaunchChecklistWidget;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\RecentActivity;
use App\Filament\Widgets\StatsOverview;
use App\Models\Document;
use App\Models\DocumentGroup;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\Setting;
use App\Support\LaunchChecklist;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Livewire\Livewire;

/** Admin navigation order, Indonesian labels, dashboard shortcuts and go-live checks. */
class AdminDashboardTest extends CmsTestCase
{
    public function test_admin_menu_is_grouped_and_ordered_for_editors_first(): void
    {
        $this->actingAs($this->admin());

        $this->assertSame([
            '' => ['Dasbor', 'Lihat website', 'Pesan Masuk', 'Laporan Whistleblowing'],
            'Konten' => ['Halaman', 'Berita', 'Kategori Berita', 'Media'],
            'Publikasi & karir' => ['Publikasi', 'Lowongan', 'Lamaran'],
            'Pengaturan' => ['Pengaturan Situs', 'Menu', 'Pengguna', 'Pustaka Blok'],
        ], $this->menu());
    }

    public function test_editor_menu_shows_only_what_an_editor_may_open(): void
    {
        $this->actingAs($this->editor());

        $this->assertSame([
            '' => ['Dasbor', 'Lihat website', 'Pesan Masuk'],
            'Konten' => ['Halaman', 'Berita', 'Kategori Berita', 'Media'],
            'Publikasi & karir' => ['Publikasi', 'Lowongan'],
            'Pengaturan' => ['Menu'],
        ], $this->menu());
    }

    /** @return array<string, list<string>> group label => item labels, in sidebar order */
    private function menu(): array
    {
        return collect(Filament::getNavigation())
            ->mapWithKeys(fn (NavigationGroup $group) => [(string) $group->getLabel() => collect($group->getItems())
                ->map(fn (NavigationItem $item) => (string) $item->getLabel())->values()->all()])
            ->all();
    }

    public function test_editor_gets_content_shortcuts_but_no_admin_ones_or_launch_checks(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(QuickActions::class)->assertOk()
            ->assertSee(['Ubah Beranda', 'Tulis berita', 'Ubah halaman lain', 'Unggah media'])
            ->assertSeeHtml('href="'.PageResource::getUrl('edit', ['record' => Page::where('slug', '/')->firstOrFail()]).'"')
            // "Lihat website" is in the sidebar on every screen.
            ->assertDontSee(['Pengaturan situs', 'Lihat situs']);
        $this->assertFalse(LaunchChecklistWidget::canView());

        $this->get('/admin')->assertOk()->assertSee('Aksi cepat')->assertDontSee('app.filament.widgets.launch-checklist-widget');
    }

    public function test_admin_dashboard_shows_shortcuts_linked_stats_and_launch_checks(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(QuickActions::class)->assertSee('Pengaturan situs');
        Livewire::test(StatsOverview::class)->assertSeeHtml('href="'.PageResource::getUrl('index').'"');
        Livewire::test(LaunchChecklistWidget::class)->assertOk()
            ->assertSee(['Teks contoh (lorem ipsum)', 'File dokumen publikasi', 'Password bawaan', 'Mode debug']);

        $this->get('/admin')->assertOk()->assertSee(['Aksi cepat', 'app.filament.widgets.launch-checklist-widget']);
    }

    public function test_launch_checks_report_problems_and_clear_once_fixed(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        config(['app.debug' => true, 'app.url' => 'http://localhost']);
        Setting::query()->where('key', 'phone')->update(['value' => '']);

        $items = LaunchChecklist::items();
        $this->assertFalse($items['default_password']['ok']);
        $this->assertStringContainsString($admin->username, $items['default_password']['detail']);
        $this->assertFalse($items['contact']['ok']);
        $this->assertStringContainsString('telepon', $items['contact']['detail']);
        $this->assertFalse($items['debug']['ok']);
        $this->assertFalse($items['app_url']['ok']);

        $admin->update(['password' => 'Password-Baru!2027']);
        Setting::query()->where('key', 'phone')->update(['value' => '024-123']);
        config(['app.debug' => false, 'app.url' => 'https://www.nusamba.test']);

        $items = LaunchChecklist::items();
        $this->assertTrue($items['default_password']['ok']);
        $this->assertTrue($items['contact']['ok']);
        $this->assertTrue($items['debug']['ok']);
        $this->assertTrue($items['app_url']['ok']);
    }

    public function test_sample_text_check_counts_only_active_pages_with_lorem(): void
    {
        $this->actingAs($this->admin());
        Section::query()->update(['content' => json_encode(['t1' => 'Teks asli'])]);
        Section::query()->each(fn (Section $s) => $s->items()->update(['content' => json_encode(['t1' => 'Teks asli'])]));
        $this->assertTrue(LaunchChecklist::items()['sample_text']['ok']);

        $kontak = Page::where('slug', 'kontak')->firstOrFail();
        $kontak->sections()->firstOrFail()->update(['content' => ['t1' => 'Lorem ipsum dolor sit amet']]);
        $item = LaunchChecklist::items()['sample_text'];
        $this->assertFalse($item['ok']);
        $this->assertSame([$kontak->title], array_column($item['links'], 'label'));

        $kontak->update(['is_active' => false]);
        $this->assertTrue(LaunchChecklist::items()['sample_text']['ok']);
    }

    public function test_sample_text_check_links_each_place_and_ignores_letter_case(): void
    {
        $this->actingAs($this->admin());
        $this->clearSampleText();
        $kontak = Page::where('slug', 'kontak')->firstOrFail();
        $kontak->sections()->firstOrFail()->update(['content' => ['t1' => 'LOREM Ipsum dolor']]);
        Post::query()->firstOrFail()->update(['title' => 'Post 1 Headline', 'status' => 'published', 'published_at' => now()->subDay()]);

        $item = LaunchChecklist::items()['sample_text'];
        $this->assertFalse($item['ok']);
        $this->assertNull($item['url']); // each place has its own link, so the row itself is not one
        $this->assertSame([$kontak->title, 'Berita: Post 1 Headline'], array_column($item['links'], 'label'));

        Livewire::test(LaunchChecklistWidget::class)
            ->assertSeeHtml('<a href="'.PageResource::getUrl('isi', ['record' => $kontak]).'" class="nsb-link">'.e($kontak->title).'</a>');

        // Hidden sections are not shown to visitors.
        $kontak->sections()->firstOrFail()->update(['is_active' => false]);
        $this->assertSame(['Berita: Post 1 Headline'], array_column(LaunchChecklist::items()['sample_text']['links'], 'label'));
    }

    public function test_checklist_escapes_content_titles(): void
    {
        $this->actingAs($this->admin());
        Page::where('slug', 'kontak')->firstOrFail()->update(['title' => '<img src=x onerror=alert(1)> Lorem ipsum']);

        Livewire::test(LaunchChecklistWidget::class)->assertDontSeeHtml('<img src=x')->assertSeeHtml('&lt;img src=x onerror=alert(1)&gt;');
    }

    public function test_sample_document_titles_are_counted_per_shown_page(): void
    {
        $this->actingAs($this->admin());
        Document::query()->update(['title' => 'Laporan asli', 'description' => null]);
        $this->assertTrue(LaunchChecklist::items()['sample_documents']['ok']);

        $group = DocumentGroup::query()->with('page')->firstOrFail();
        $group->documents()->limit(2)->get()->each->update(['title' => 'Lorem ipsum dolor']);
        $item = LaunchChecklist::items()['sample_documents'];
        $this->assertFalse($item['ok']);
        $this->assertStringContainsString("2 dokumen yang tampil masih berjudul contoh: {$group->page->title} (2).", $item['detail']);

        $group->page->update(['is_active' => false]);
        $this->assertTrue(LaunchChecklist::items()['sample_documents']['ok']);
    }

    public function test_whatsapp_check_flags_only_the_example_number(): void
    {
        $this->actingAs($this->admin());

        foreach (['6281234567890' => false, '+62 812-3456-7890' => false, '6282133445566' => true, '' => true] as $number => $ok) {
            Setting::saveMany(['whatsapp' => (string) $number]);
            $this->assertSame($ok, LaunchChecklist::items()['whatsapp']['ok'], "Nomor: {$number}");
        }
    }

    public function test_uploads_check_follows_the_public_storage_link(): void
    {
        $this->actingAs($this->admin());
        $public = sys_get_temp_dir().'/nusamba-public-'.uniqid();
        mkdir($public);
        $this->app->usePublicPath($public);

        $this->assertFalse(LaunchChecklist::items()['uploads']['ok']);
        symlink($public.'/tidak-ada', $public.'/storage');
        $this->assertFalse(LaunchChecklist::items()['uploads']['ok']);
        unlink($public.'/storage');
        symlink(storage_path('app/public'), $public.'/storage');
        $this->assertTrue(LaunchChecklist::items()['uploads']['ok']);

        unlink($public.'/storage');
        rmdir($public);
    }

    public function test_recent_changes_are_readable_and_open_the_content(): void
    {
        $this->actingAs($this->admin());
        $section = Page::where('slug', 'kontak')->firstOrFail()->sections()->firstOrFail();
        $section->update(['label' => 'Bagian diubah']);
        $post = Post::query()->firstOrFail();
        $post->delete();

        Livewire::test(RecentActivity::class)
            ->assertSee(['Mengubah bagian halaman', $section->page->title.' › Bagian diubah', 'Menghapus berita', $post->title])
            ->assertSeeHtml('href="'.e(PageResource::getUrl('isi', ['record' => $section->page, 'bagian' => $section->key])).'"')
            ->assertDontSeeHtml('href="'.PostResource::getUrl('edit', ['record' => $post->id]).'"');
    }

    public function test_recent_changes_hide_card_rows_and_show_accounts_to_admins_only(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $admin->update(['name' => 'Akun Rahasia']);
        SectionItem::query()->firstOrFail()->update(['is_active' => false]);

        Livewire::test(RecentActivity::class)->assertSee('Mengubah pengguna')->assertDontSee('SectionItem');

        $this->flushSession();
        $this->actingAs($this->editor());
        Livewire::test(RecentActivity::class)->assertDontSee('Mengubah pengguna');
    }

    private function clearSampleText(): void
    {
        Section::query()->update(['content' => json_encode(['t1' => 'Teks asli'])]);
        SectionItem::query()->update(['content' => json_encode(['t1' => 'Teks asli'])]);
    }
}
