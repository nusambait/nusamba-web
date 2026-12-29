<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;

class SeoPublishingVerificationTest extends CmsTestCase
{
    public function test_public_pages_have_canonical_and_robots_metadata(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('rel="canonical"', false)
            ->assertSee('og:title', false)
            ->assertSee('og:description', false);

        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /admin', false)
            ->assertSee('sitemap.xml', false);
    }

    public function test_sitemap_includes_active_pages_and_published_posts(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();
        $post = Post::published()->first();

        $html = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString(url($page->path()), $html);
        if ($post) {
            $this->assertStringContainsString(url($post->url()), $html);
        }
    }

    public function test_scheduled_post_stays_hidden_until_published_at_passes(): void
    {
        $post = Post::query()->firstOrFail();
        $post->update([
            'status' => 'published',
            'published_at' => now()->addHour(),
        ]);

        $this->get($post->url())->assertNotFound();

        $this->travel(2)->hours();

        $this->get($post->url())->assertOk();
    }

    public function test_page_publication_fields_are_stored_without_breaking_is_active(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();
        $page->update([
            'publication_status' => 'scheduled',
            'scheduled_for' => now()->addDay(),
            'template_key' => 'default',
        ]);

        $this->assertSame('scheduled', $page->fresh()->publication_status);
        $this->assertNotNull($page->fresh()->scheduled_for);
        $this->assertSame('default', $page->fresh()->template_key);
        $this->assertTrue($page->fresh()->is_active);
    }
}
