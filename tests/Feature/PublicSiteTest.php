<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Support\Cms;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Once;

class PublicSiteTest extends CmsTestCase
{
    public function test_nicepage_and_jquery_runtime_assets_are_removed(): void
    {
        foreach ([
            'assets/nicepage.css',
            'assets/nicepage.js',
            'assets/jquery.js',
            'assets/motion.js',
            'assets/site.js',
        ] as $legacyAsset) {
            $this->assertFileDoesNotExist(public_path($legacyAsset));
        }
    }

    public function test_every_page_renders_without_placeholder_leaks(): void
    {
        foreach (Page::pluck('slug') as $slug) {
            $response = $this->get($slug === '/' ? '/' : "/$slug")->assertOk();
            $html = $response->getContent();
            $this->assertStringNotContainsString('nicepage', strtolower($html), $slug);
            $this->assertStringNotContainsString('jquery', strtolower($html), $slug);
            $this->assertDoesNotMatchRegularExpression('/\bu-[a-z0-9-]+\b/', $html, $slug);
            $this->assertDoesNotMatchRegularExpression('/data-(?:u|animation)-[a-z0-9-]+/', $html);
            $this->assertStringNotContainsString('%%', $html, $slug);
            $this->assertDoesNotMatchRegularExpression('/(src|href)="[^"]*\.html"/', $html, $slug);
            $response->assertSee('rel="canonical"', false)->assertSee('og:title', false);
        }
    }

    public function test_old_html_urls_redirect_permanently(): void
    {
        $this->get('/LAYANAN-kredit.html')->assertStatus(301)->assertRedirect('/layanan/kredit');
        $this->get('/PUBLIKASI-laporan-GCG.html')->assertStatus(301)->assertRedirect('/publikasi/laporan-gcg');
        $this->get('/RIPLAY.html')->assertStatus(301)->assertRedirect('/publikasi/riplay');
        $this->get('/blog/post-3.html')->assertStatus(301)->assertRedirect('/berita');
        $this->get('/HOME.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/does-not-exist.html')->assertNotFound();

        foreach (Page::whereNotNull('legacy_file')->get() as $page) {
            $this->get("/{$page->legacy_file}.html")->assertStatus(301)->assertRedirect($page->path());
        }
    }

    public function test_menu_matches_requested_structure(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $publikasi = MenuItem::where('label', 'Publikasi')->first();

        $this->assertSame(['Laporan Publikasi', 'Laporan GCG', 'Laporan RAKB', 'Piagam Audit Internal', 'RIPLAY'], $publikasi->children->pluck('label')->all());
        $this->assertStringNotContainsString('Lelang', $html);
        $this->assertSame('/marketing', MenuItem::whereNull('parent_id')->where('label', 'Marketing')->whereHas('menu', fn ($q) => $q->where('location', 'header'))->first()->targetPath());
        $this->assertStringContainsString(url('/marketing'), $html);
        $this->assertStringContainsString(url('/berita'), $html);
    }

    public function test_all_menu_links_resolve_and_active_state_is_set(): void
    {
        foreach (MenuItem::with('page')->where('is_active', true)->get() as $item) {
            if ($path = $item->targetPath()) {
                $this->get($path)->assertOk();
            }
        }

        $this->get('/layanan/kredit')->assertSee('aria-current="page"', false);
    }

    public function test_drafts_are_hidden_until_published(): void
    {
        $this->assertSame(6, Post::where('status', 'draft')->count());
        $post = Post::first();

        $this->get('/berita')->assertOk()->assertDontSee($post->title);
        $this->get($post->url())->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($post->slug);

        $post->update(['status' => 'published']);
        $this->assertNotNull($post->published_at);

        $this->get('/berita')->assertSee($post->title);
        $this->get($post->url())->assertOk()->assertSee($post->title);
        $this->get('/sitemap.xml')->assertSee($post->slug);
    }

    public function test_future_dated_post_stays_hidden(): void
    {
        $post = Post::first();
        $post->update(['status' => 'published', 'published_at' => now()->addDay()]);

        $this->get($post->url())->assertNotFound();
    }

    public function test_post_body_is_sanitized(): void
    {
        $post = Post::first();
        $post->update(['status' => 'published', 'body' => '<p>Aman</p><script>alert(1)</script><img src=x onerror=alert(1)>']);

        $this->get($post->url())->assertSee('Aman')->assertDontSee('alert(1)', false);
    }

    public function test_contact_form_stores_message_and_honeypot_blocks_bots(): void
    {
        $this->from('/kontak')->post('/kontak', ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo'])->assertRedirect();
        $this->assertSame(1, ContactMessage::count());

        $this->from('/kontak')->post('/kontak', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'x', 'website' => 'spam'])->assertSessionHasErrors('website');
        $this->from('/kontak')->post('/kontak', ['name' => '', 'email' => 'nope', 'message' => ''])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_a_new_install_has_the_whistleblowing_page_and_links_to_it(): void
    {
        $this->get('/whistleblowing')->assertOk()
            ->assertSee('Kerahasiaan Identitas Terjamin')
            ->assertSee('NUSAMBA-whistleblower-kerahasiaan3x.png', false)
            ->assertSee('Informasi Whistleblowing System');

        $this->get('/')->assertOk()->assertSee('href="/whistleblowing"', false);
    }

    public function test_whistleblowing_form_renders_and_stores_reports(): void
    {
        $page = Page::firstOrCreate(['slug' => 'whistleblowing'], ['title' => 'Whistleblowing', 'is_active' => true]);
        $page->sections()->firstOrCreate(
            ['view' => 'sections.whistleblowing.block-9'],
            ['key' => 'block-9', 'label' => 'Formulir', 'schema' => ['fields' => []], 'content' => [], 'is_active' => true],
        );
        $report = [
            'consent' => '1', 'reported_name' => 'Pihak Terlapor', 'contact_method' => 'Email', 'violation_type' => 'Lainnya',
            'certainty' => 'Informasi Awal', 'reported_to_superior' => 'Tidak', 'has_evidence' => 'Tidak',
        ];

        $this->get('/whistleblowing')->assertOk()->assertSee('action="'.route('whistleblowing.store').'"', false);

        $this->post('/whistleblowing', $report)->assertRedirect('/whistleblowing#block-9')->assertSessionHas('form_success');
        $this->assertDatabaseHas('whistleblowing_reports', ['reported_name' => 'Pihak Terlapor', 'reporter_name' => null, 'status' => 'baru']);

        $this->post('/whistleblowing', ['website' => 'spam'] + $report)->assertSessionHasErrors('website');
        $this->post('/whistleblowing', ['consent' => ''] + $report)->assertSessionHasErrors('consent');
        $this->assertDatabaseCount('whistleblowing_reports', 1);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/kontak', ['name' => 'B', 'email' => 'b@example.com', 'message' => 'x']);
        }

        $this->post('/kontak', ['name' => 'B', 'email' => 'b@example.com', 'message' => 'x'])->assertStatus(429);
    }

    public function test_job_application_stores_documents_privately(): void
    {
        $job = JobPosting::first();

        $this->post('/karir/lamaran', [
            'job_posting_id' => $job->id, 'full_name' => 'Sari', 'email' => 's@example.com', 'phone' => '0812', 'consent' => '1',
            'documents' => [UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')],
        ])->assertRedirect();

        $application = JobApplication::first();
        $this->assertSame($job->title, $application->position_title);
        Storage::disk('local')->assertExists($application->documents[0]);
        Storage::disk('public')->assertMissing($application->documents[0]);
    }

    public function test_job_application_rejects_executable_uploads_and_missing_consent(): void
    {
        $job = JobPosting::first();

        $this->post('/karir/lamaran', [
            'job_posting_id' => $job->id, 'full_name' => 'S', 'email' => 's@example.com', 'phone' => '1', 'consent' => '1',
            'documents' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')],
        ])->assertSessionHasErrors('documents.0');

        $this->post('/karir/lamaran', ['job_posting_id' => $job->id, 'full_name' => 'S', 'email' => 's@example.com', 'phone' => '1'])
            ->assertSessionHasErrors('consent');

        $this->assertSame(0, JobApplication::count());
    }

    public function test_cms_edits_and_toggles_reach_the_public_page(): void
    {
        $section = Section::whereHas('page', fn ($q) => $q->where('slug', 'layanan/kredit'))->where('key', 'block-2')->first();
        $this->get('/layanan/kredit');

        $section->update(['content' => ['t1' => 'Judul Baru Dari CMS'] + $section->content]);
        $this->get('/layanan/kredit')->assertSee('Judul Baru Dari CMS');

        $section->update(['is_active' => false]);
        $this->get('/layanan/kredit')->assertDontSee('Judul Baru Dari CMS');
    }

    public function test_text_slots_are_escaped(): void
    {
        $section = Section::whereHas('page', fn ($q) => $q->where('slug', 'layanan/kredit'))->where('key', 'block-2')->first();
        $section->update(['content' => ['t1' => '<script>alert(9)</script>'] + $section->content]);

        $this->get('/layanan/kredit')->assertDontSee('<script>alert(9)</script>', false);
    }

    public function test_inactive_page_is_404_and_excluded_from_sitemap(): void
    {
        Page::where('slug', 'marketing')->update(['is_active' => false]);
        Cms::bust();

        $this->get('/marketing')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/marketing');
    }

    public function test_security_headers_and_robots(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Referrer-Policy');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('sitemap.xml');
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/layanan/kredit'));
    }

    /** The media cache is shared by every visitor, so it must not keep the host of whoever built it. */
    public function test_cached_image_urls_follow_the_host_of_each_request(): void
    {
        $this->get('http://localhost:8001/')->assertOk()->assertSee('http://localhost:8001/assets/images/', false);

        // A real second request starts with fresh PHP state; only the shared cache carries over.
        Once::flush();
        $html = $this->get('http://192.168.1.6/')->assertOk()->getContent();

        $this->assertStringContainsString('http://192.168.1.6/assets/images/', $html);
        $this->assertStringNotContainsString('localhost:8001', $html);
    }

    /** Search engines must always get the official address, whichever host built the cached sitemap. */
    public function test_sitemap_uses_app_url_whatever_host_requests_it(): void
    {
        config(['app.url' => 'https://www.nusamba.test']);
        Post::query()->firstOrFail()->update(['status' => 'published', 'published_at' => now()->subDay()]);

        $this->get('http://localhost:8001/sitemap.xml')->assertOk();
        $xml = $this->get('http://192.168.1.6/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString('<loc>https://www.nusamba.test/layanan/kredit</loc>', $xml);
        $this->assertStringContainsString('<loc>https://www.nusamba.test/</loc>', $xml);
        $this->assertStringContainsString('<loc>https://www.nusamba.test/berita/', $xml);
        $this->assertStringNotContainsString('localhost:8001', $xml);
        $this->assertStringNotContainsString('192.168.1.6', $xml);
    }

    /** Visitors on another host (no-www, LAN IP) must still point search engines at the official address. */
    public function test_canonical_og_url_and_robots_use_app_url(): void
    {
        config(['app.url' => 'https://www.nusamba.test']);
        $post = Post::query()->firstOrFail();
        $post->update(['status' => 'published', 'published_at' => now()->subDay()]);
        foreach (range(1, 9) as $i) {
            Post::create(['title' => "Berita $i", 'slug' => "berita-uji-$i", 'status' => 'published', 'published_at' => now()->subDays($i + 1)]);
        }

        $expect = [
            '/layanan/kredit' => 'https://www.nusamba.test/layanan/kredit',
            '/' => 'https://www.nusamba.test/',
            '/berita' => 'https://www.nusamba.test/berita',
            '/berita?page=2' => 'https://www.nusamba.test/berita?page=2',
            '/berita/'.$post->slug => 'https://www.nusamba.test/berita/'.$post->slug,
        ];

        foreach ($expect as $path => $canonical) {
            $this->get('http://192.168.1.6'.$path)->assertOk()
                ->assertSee('<link rel="canonical" href="'.e($canonical).'">', false)
                ->assertSee('<meta property="og:url" content="'.e($canonical).'">', false);
        }

        $this->get('http://192.168.1.6/robots.txt')->assertOk()
            ->assertSee('Sitemap: https://www.nusamba.test/sitemap.xml', false)
            ->assertDontSee('192.168.1.6', false);
    }
}
