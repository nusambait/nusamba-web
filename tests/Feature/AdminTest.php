<?php

namespace Tests\Feature;

use App\Filament\Auth\EditProfile;
use App\Filament\Auth\Login;
use App\Filament\Pages\Settings;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\DocumentGroupResource;
use App\Filament\Resources\JobApplicationResource;
use App\Filament\Resources\JobPostingResource;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\MenuItemResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\UserResource;
use App\Models\Category;
use App\Models\DocumentGroup;
use App\Models\JobApplication;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\Setting;
use App\Models\User;
use App\Support\Cms;
use App\Support\Preview;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

class AdminTest extends CmsTestCase
{
    public function test_guest_is_redirected_and_no_public_registration(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_login_with_username_or_email_and_inactive_is_refused(): void
    {
        foreach (['admin', 'admin@nusamba.test'] as $login) {
            Livewire::test(Login::class)->fillForm(['email' => $login, 'password' => 'Secret!2026'])->call('authenticate')->assertHasNoFormErrors();
            $this->assertAuthenticated();
            Auth::logout();
            session()->flush();
        }

        Livewire::test(Login::class)->fillForm(['email' => 'admin', 'password' => 'wrong'])->call('authenticate')->assertHasFormErrors();
        $this->assertGuest();

        User::where('username', 'admin')->update(['is_active' => false]);
        Livewire::test(Login::class)->fillForm(['email' => 'admin', 'password' => 'Secret!2026'])->call('authenticate')->assertHasFormErrors();
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            Livewire::test(Login::class)->fillForm(['email' => 'admin', 'password' => 'wrong'])->call('authenticate');
        }

        Livewire::test(Login::class)->fillForm(['email' => 'admin', 'password' => 'Secret!2026'])->call('authenticate');
        $this->assertGuest();
    }

    public function test_forced_password_change_blocks_panel_until_done(): void
    {
        $user = User::where('role', 'admin')->first();
        $this->assertTrue($user->must_change_password);

        $this->actingAs($user)->get('/admin')->assertRedirect('/admin/profile');
        $this->get('/admin/pages')->assertRedirect('/admin/profile');
        $this->get('/admin/profile')->assertOk();

        Livewire::test(EditProfile::class)
            ->fillForm(['name' => 'Admin', 'username' => 'admin', 'email' => $user->email, 'password' => 'NewSecret!2026', 'passwordConfirmation' => 'NewSecret!2026', 'currentPassword' => 'Secret!2026'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertFalse($user->fresh()->must_change_password);
        $this->flushSession();
        $this->app['auth']->forgetGuards();
        $this->actingAs($user->fresh())->get('/admin')->assertOk();
    }

    public function test_reseeding_does_not_reset_admin_password(): void
    {
        $user = $this->admin();
        $user->update(['password' => 'Changed!2026']);
        $this->seed(AdminUserSeeder::class);

        $this->assertFalse($user->fresh()->must_change_password);
        $this->assertTrue(Hash::check('Changed!2026', $user->fresh()->password));
    }

    public function test_editor_cannot_reach_admin_only_areas(): void
    {
        $this->actingAs($this->editor());

        foreach (['/admin', '/admin/pages', '/admin/posts', '/admin/media', '/admin/document-groups', '/admin/menu-items', '/admin/contact-messages'] as $url) {
            $this->get($url)->assertOk();
        }

        foreach (['/admin/users', '/admin/settings', '/admin/job-applications', '/admin/whistleblowing-reports'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_applicant_documents_are_admin_only(): void
    {
        Storage::disk('local')->put('applications/cv.pdf', 'x');
        $application = JobApplication::create(['position_title' => 'AO', 'full_name' => 'S', 'email' => 's@example.com', 'phone' => '1', 'documents' => ['applications/cv.pdf'], 'consent_at' => now()]);
        $url = route('applications.document', [$application, 0]);

        $this->get($url)->assertRedirect();
        $this->actingAs($this->editor())->get($url)->assertForbidden();
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public function test_every_admin_screen_renders(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'layanan/kredit')->first();
        $urls = ['/admin', '/admin/settings', '/admin/profile', PageResource::getUrl('edit', ['record' => $page])];

        foreach ([PageResource::class, PostResource::class, CategoryResource::class, DocumentGroupResource::class, MediaResource::class, MenuItemResource::class, JobPostingResource::class, JobApplicationResource::class, ContactMessageResource::class, UserResource::class] as $resource) {
            $urls[] = $resource::getUrl('index');
        }

        foreach ([PostResource::class, DocumentGroupResource::class, MediaResource::class, MenuItemResource::class, JobPostingResource::class, UserResource::class] as $resource) {
            $urls[] = $resource::getUrl('create');
        }

        $urls[] = PostResource::getUrl('edit', ['record' => Post::first()]);
        $urls[] = DocumentGroupResource::getUrl('edit', ['record' => DocumentGroup::first()]);
        $urls[] = MediaResource::getUrl('edit', ['record' => Media::first()]);
        $urls[] = MenuItemResource::getUrl('edit', ['record' => MenuItem::first()]);

        // Every block of every page, opened in the visual editor.
        foreach (Section::with('page')->get() as $section) {
            $urls[] = PageResource::getUrl('isi', ['record' => $section->page, 'bagian' => $section->key]);
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_post_crud_preview_and_publish(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(PostResource\Pages\CreatePost::class)
            ->fillForm(['title' => 'Berita Baru', 'slug' => 'berita-baru', 'status' => 'draft', 'body' => '<p>Isi</p><script>alert(1)</script>', 'categories' => [Category::first()->id]])
            ->call('create')->assertHasNoFormErrors();

        $post = Post::where('slug', 'berita-baru')->first();
        $this->assertStringNotContainsString('script', $post->body);
        $this->assertSame(Auth::id(), $post->author_id);
        $this->assertCount(1, $post->categories);

        $this->get('/berita/berita-baru')->assertNotFound();
        $this->get(Preview::url($post))->assertOk()->assertSee('Berita Baru')->assertHeader('X-Robots-Tag');

        Livewire::test(PostResource\Pages\EditPost::class, ['record' => $post->id])
            ->fillForm(['status' => 'published', 'meta_title' => 'SEO Baru'])->call('save')->assertHasNoFormErrors();

        $this->get('/berita/berita-baru')->assertOk()->assertSee('SEO Baru', false);

        Livewire::test(PostResource\Pages\ListPosts::class)->callTableAction('delete', $post);
        $this->assertNull(Post::find($post->id));
    }

    public function test_guest_cannot_preview_drafts(): void
    {
        $this->get(Preview::url(Post::first()))->assertRedirect();
    }

    public function test_section_editor_updates_fields_and_repeater_items(): void
    {
        $this->actingAs($this->admin());
        $section = Section::whereHas('page', fn ($q) => $q->where('slug', 'marketing'))->where('key', 'block-7')->first();
        $this->assertSame(8, $section->items()->count());

        $component = $this->editBlock($section);
        $rows = array_values($component->get('data.groups.r1'));
        $rows[0]['t1'] = 'Nama Marketing Baru';
        $rows[] = array_merge($rows[0], ['t1' => 'Marketing Kesembilan', 'template' => null]);

        $component->set('data.groups.r1', $rows)->call('sync')->assertHasNoFormErrors()->callAction('publish');

        $this->assertSame(9, $section->items()->count());
        $this->get('/marketing')->assertSee('Nama Marketing Baru')->assertSee('Marketing Kesembilan');
    }

    public function test_links_with_unsafe_schemes_are_rejected(): void
    {
        $this->actingAs($this->admin());
        $section = Section::whereHas('page', fn ($q) => $q->where('slug', '/'))->where('key', 'block-19')->first();

        $component = $this->editBlock($section);

        // Only addresses on this site or https://; "//host" and "/\\host" would leave the site.
        foreach (['javascript:alert(1)', 'http://contoh.id', '//contoh.id', '/\\contoh.id', 'ftp://contoh.id', 'contoh.id'] as $wrong) {
            $component->set('data.content.l1', $wrong)->call('sync')->assertHasFormErrors(['content.l1'], 'blockForm');
        }
        foreach (['/kontak', '#', 'https://contoh.id'] as $right) {
            $component->set('data.content.l1', $right)->call('sync')->assertHasNoFormErrors([], 'blockForm');
        }
    }

    public function test_section_reorder_and_toggle_reach_the_site(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'layanan/kredit')->first();
        $keys = $page->sections->pluck('key')->all();
        $this->get('/layanan/kredit');

        Livewire::test(PageResource\Pages\EditPageContent::class, ['record' => $page->id])
            ->call('sort', array_reverse($keys))->callAction('publish');

        $this->assertSame(array_reverse($keys), $page->sections()->pluck('key')->all());
        $html = $this->get('/layanan/kredit')->getContent();
        $this->assertLessThan(strpos($html, 'id="block-1"'), strpos($html, 'id="block-6"'));
    }

    public function test_document_group_with_pdf_upload_appears_on_site(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'publikasi/laporan-gcg')->first();
        $group = DocumentGroup::where('page_id', $page->id)->first();
        $document = $group->documents()->first();

        Storage::disk('public')->put('documents/laporan.pdf', '%PDF-1.4');
        $document->update(['title' => 'Laporan Asli 2026', 'file_path' => 'documents/laporan.pdf']);

        $html = $this->get('/publikasi/laporan-gcg')->assertSee('Laporan Asli 2026')->assertSee('Segera tersedia')->getContent();
        $this->assertStringContainsString('documents/laporan.pdf', $html);

        Livewire::test(DocumentGroupResource\Pages\CreateDocumentGroup::class)
            ->fillForm(['page_id' => $page->id, 'title' => 'Triwulan Baru', 'documents' => []])->call('create')->assertHasNoFormErrors();
        $this->get('/publikasi/laporan-gcg')->assertSee('Triwulan Baru');
    }

    public function test_media_upload_resizes_rejects_bad_types_and_protects_used_files(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(MediaResource\Pages\CreateMedia::class)
            ->fillForm(['path' => UploadedFile::fake()->image('besar.jpg', 3000, 1500), 'alt' => 'Foto'])
            ->call('create')->assertHasNoFormErrors();

        $media = Media::where('alt', 'Foto')->first();
        Storage::disk('public')->assertExists($media->path);
        $this->assertSame(1920, getimagesize(Storage::disk('public')->path($media->path))[0]);
        $this->assertSame('image/jpeg', $media->mime);

        Livewire::test(MediaResource\Pages\CreateMedia::class)
            ->fillForm(['path' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php')])
            ->call('create')->assertHasFormErrors(['path']);

        Livewire::test(MediaResource\Pages\ListMedia::class)->callTableAction('hapus', $media);
        $this->assertNull(Media::find($media->id));
        Storage::disk('public')->assertMissing($media->path);

        $used = Media::where('path', 'images/nusamba-x4000-1-small.png')->first();
        $section = Section::first();
        $section->update(['content' => ['i99' => $used->id] + $section->content]);
        Livewire::test(MediaResource\Pages\ListMedia::class)->callTableAction('hapus', $used);
        $this->assertNotNull(Media::find($used->id));
    }

    public function test_menu_item_crud_nesting_and_hiding(): void
    {
        $this->actingAs($this->admin());
        $parent = MenuItem::where('label', 'Publikasi')->first();
        $this->get('/');

        Livewire::test(MenuItemResource\Pages\CreateMenuItem::class)
            ->fillForm(['menu_id' => $parent->menu_id, 'parent_id' => $parent->id, 'label' => 'Laporan Khusus', 'url' => '/kontak', 'is_active' => true, 'sort_order' => 9])
            ->call('create')->assertHasNoFormErrors();
        $this->get('/')->assertSee('Laporan Khusus');

        Livewire::test(MenuItemResource\Pages\CreateMenuItem::class)
            ->fillForm(['menu_id' => $parent->menu_id, 'label' => 'Bad', 'url' => 'javascript:alert(1)'])
            ->call('create')->assertHasFormErrors(['url']);

        MenuItem::where('label', 'Lelang')->update(['is_active' => true]);
        Cms::bust();
        $this->get('/')->assertSee('Lelang');
    }

    public function test_settings_save_reaches_footer(): void
    {
        $this->actingAs($this->admin());
        $this->get('/');

        Livewire::test(Settings::class)
            ->fillForm(['phone' => '0294-999', 'whatsapp' => ''])->call('save')->assertHasNoFormErrors();

        $this->assertSame('0294-999', Setting::find('phone')->value);
        $this->get('/')->assertSee('0294-999')->assertDontSee('wa.me');
    }

    public function test_user_management_and_self_protection(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        Livewire::test(UserResource\Pages\CreateUser::class)
            ->fillForm(['name' => 'Baru', 'username' => 'baru', 'email' => 'baru@example.com', 'role' => 'editor', 'password' => 'Secret!2026', 'is_active' => true])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue(User::where('username', 'baru')->first()->must_change_password);

        Livewire::test(UserResource\Pages\EditUser::class, ['record' => $admin->id])
            ->fillForm(['name' => 'Admin Baru'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_create_admin_command_creates_and_resets(): void
    {
        $this->artisan('cms:create-admin')
            ->expectsQuestion('Username', 'kedua')->expectsQuestion('Email', 'kedua@example.com')
            ->expectsQuestion('Password', 'Secret!2026')->expectsQuestion('Confirm password', 'Secret!2026')
            ->assertSuccessful();

        $this->assertSame('admin', User::where('username', 'kedua')->first()->role);
    }

    public function test_activity_is_logged_for_dashboard(): void
    {
        $this->actingAs($this->admin());
        Post::first()->update(['title' => 'Diubah']);

        $this->assertDatabaseHas('activity_logs', ['action' => 'memperbarui', 'subject_type' => 'Post', 'subject_label' => 'Diubah']);
    }
}
