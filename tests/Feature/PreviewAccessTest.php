<?php

namespace Tests\Feature;

use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Models\JobApplication;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Support\Preview;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/** Previews follow the same rule as the admin panel (active account with a CMS role). */
class PreviewAccessTest extends CmsTestCase
{
    public function test_deactivated_or_roleless_accounts_cannot_open_previews(): void
    {
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $post = Post::query()->firstOrFail();
        $inactive = User::create(['name' => 'Lama', 'username' => 'lama', 'email' => 'lama@example.com', 'password' => 'Secret!2026', 'role' => 'editor', 'is_active' => false]);
        $roleless = User::create(['name' => 'Tamu', 'username' => 'tamu', 'email' => 'tamu@example.com', 'password' => 'Secret!2026', 'role' => 'pengunjung']);

        foreach ([$inactive, $roleless] as $user) {
            $this->actingAs($user)->get(Preview::url($page))->assertForbidden();
            $this->actingAs($user)->get(Preview::url($post))->assertForbidden();
        }

        $editor = $this->editor();
        $this->actingAs($editor)->get(Preview::url($page))->assertOk();
        $this->actingAs($editor)->get(Preview::url($post))->assertOk();
    }

    public function test_preview_links_expire_and_cannot_be_changed(): void
    {
        [$post, $other] = Post::query()->limit(2)->get()->all();
        $url = Preview::url($post);
        $this->actingAs($this->editor());

        $this->get($url)->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('Cache-Control', 'no-store, private');

        $expired = 'Tautan pratinjau ini sudah kedaluwarsa';
        // Unsigned, signed for another record, and with a later expiry.
        $this->get(route('posts.preview', $post))->assertForbidden()->assertSee($expired);
        $this->get(str_replace("/berita/{$post->id}?", "/berita/{$other->id}?", $url))->assertForbidden()->assertSee($expired);
        $this->get(preg_replace('/expires=\d+/', 'expires='.now()->addYear()->timestamp, $url))->assertForbidden()->assertSee($expired);

        $this->travel(Preview::MINUTES + 1)->minutes();
        $this->get($url)->assertForbidden()->assertSee($expired)->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_author_sees_a_published_post_on_the_site_not_as_a_preview(): void
    {
        $author = User::create(['name' => 'Penulis', 'username' => 'penulis', 'email' => 'penulis@example.com', 'password' => 'Secret!2026', 'role' => 'author']);
        $post = Post::create(['title' => 'Tulisan', 'slug' => 'tulisan', 'status' => 'draft', 'author_id' => $author->id]);
        $this->freezeSecond();
        $this->actingAs($author);
        $url = Preview::url($post);

        Livewire::test(ListPosts::class)->assertTableActionHasUrl('pratinjau', $url, $post);
        $post->update(['status' => 'published', 'published_at' => now()->subMinute()]);
        Livewire::test(ListPosts::class)->assertTableActionHasUrl('pratinjau', $post->url(), $post);
        $this->get($url)->assertForbidden();
    }

    public function test_deactivated_admin_cannot_download_applicant_documents(): void
    {
        Storage::disk('local')->put('applications/cv.pdf', 'x');
        $application = JobApplication::create(['position_title' => 'AO', 'full_name' => 'S', 'email' => 's@example.com', 'phone' => '1', 'documents' => ['applications/cv.pdf'], 'consent_at' => now()]);
        $formerAdmin = User::create(['name' => 'Mantan', 'username' => 'mantan', 'email' => 'mantan@example.com', 'password' => 'Secret!2026', 'role' => 'admin', 'is_active' => false]);

        $this->actingAs($formerAdmin)->get(route('applications.document', [$application, 0]))->assertForbidden();
    }
}
