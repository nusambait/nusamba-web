<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource\Pages\EditPageContent;
use App\Models\BlockDefinition;
use App\Models\Media;
use App\Models\Page;
use App\Models\Section;
use App\Support\BlockRegistry;
use App\Support\GeneralBlocks;
use App\Support\PageCopier;
use Livewire\Livewire;

/** General blocks defined in code, usable on any page (Block Library category "Umum"). */
class GeneralBlocksTest extends CmsTestCase
{
    private function add(Page $page, string $name): Section
    {
        $section = (new BlockRegistry)->createInstance($page, BlockDefinition::where('key', GeneralBlocks::PREFIX.$name)->firstOrFail());
        $section->update(['is_active' => true]);

        return $section;
    }

    public function test_every_general_block_is_in_the_library_and_renders_on_a_new_page(): void
    {
        $this->assertSame(10, BlockDefinition::where('category', GeneralBlocks::CATEGORY)->count());
        (new BlockRegistry)->syncGeneralBlocks();
        $this->assertSame(10, BlockDefinition::where('category', GeneralBlocks::CATEGORY)->count(), 'sync is idempotent');

        $page = PageCopier::create('Blok Umum', 'blok-umum');
        $page->update(['is_active' => true]);

        foreach (array_keys(GeneralBlocks::all()) as $name) {
            $this->add($page, $name);
        }

        $html = $this->get('/blok-umum')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'css/blocks.css'), 'one stylesheet for all general blocks');
        foreach (array_keys(GeneralBlocks::all()) as $name) {
            $this->assertStringContainsString('class="blk blk-'.$name, $html, $name);
        }
        $this->assertStringContainsString('Keunggulan ketiga', $html, 'starting cards are created');
        $this->assertStringContainsString('Tulis pertanyaan kedua', $html, 'starting questions are created');

        $this->get('/kontak')->assertOk()->assertDontSee('css/blocks.css');
    }

    public function test_a_new_block_starts_from_its_defaults_not_from_another_page(): void
    {
        $first = $this->add(Page::where('slug', 'kontak')->firstOrFail(), 'kartu');
        $first->update(['content' => ['judul' => 'Sudah diedit'] + $first->content]);
        $first->items()->delete();

        $second = $this->add(Page::where('slug', 'marketing')->firstOrFail(), 'kartu');
        $this->assertSame('Keunggulan Kami', $second->content['judul']);
        $this->assertSame(3, $second->items()->count());
        $this->assertArrayNotHasKey('_items', $second->content);
        $this->assertNull($second->layout_settings);
    }

    public function test_formatted_text_is_cleaned_when_saved_and_when_shown(): void
    {
        $this->actingAs($this->editor());
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $section = $this->add($page, 'teks');

        $this->editBlock($section)
            ->set('data.content.isi', '<p onclick="x()">Halo <a href="javascript:alert(1)">a</a> <a href="/kontak">b</a></p><script>alert(1)</script>')
            ->call('sync')->assertHasNoFormErrors()->callAction('publish');

        $stored = $section->refresh()->content['isi'];
        $this->assertStringNotContainsString('script', $stored);
        $this->assertStringNotContainsString('onclick', $stored);
        $this->assertStringNotContainsString('javascript:', $stored);
        $this->assertStringContainsString('href="/kontak"', $stored);

        // Content written around the form (import, old data) is cleaned again when the page is shown.
        $section->update(['content' => ['isi' => '<p>Aman</p><img src=x onerror="alert(1)"><script>alert(2)</script>'] + $section->content]);
        $html = $this->get('/kontak')->assertOk()->getContent();
        $this->assertStringContainsString('<p>Aman</p>', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringNotContainsString('alert(2)', $html);
    }

    public function test_editor_adds_a_general_block_from_the_page(): void
    {
        $this->actingAs($this->editor());
        $page = Page::where('slug', 'marketing')->firstOrFail();
        $faq = BlockDefinition::where('key', GeneralBlocks::PREFIX.'faq')->firstOrFail();

        $component = Livewire::test(EditPageContent::class, ['record' => $page->id])
            ->call('insert', $faq->id)->assertSet('selected', 'faq')->assertSee('Pertanyaan');

        $this->assertStringNotContainsString('blk-faq', $this->get('/marketing')->getContent(), 'a new block waits in the draft');
        $component->callAction('publish');
        $this->assertStringContainsString('blk-faq', $this->get('/marketing')->getContent());
        $this->assertSame(1, $page->sections()->where('view', GeneralBlocks::PREFIX.'faq')->count());
    }

    public function test_images_in_general_blocks_count_as_used(): void
    {
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $section = $this->add($page, 'gambar-teks');
        $media = Media::where('mime', 'like', 'image/%')->firstOrFail();
        $section->update(['content' => ['i1' => $media->id] + $section->content]);

        $this->assertContains($page->title.' › '.$section->label, $media->usedIn());
        $this->assertStringContainsString($media->url(), $this->get('/kontak')->getContent());
    }

    public function test_only_youtube_links_become_embedded_videos(): void
    {
        foreach (['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'https://youtu.be/dQw4w9WgXcQ?t=10', 'https://youtube.com/shorts/dQw4w9WgXcQ', 'https://www.youtube.com/watch?feature=x&v=dQw4w9WgXcQ'] as $url) {
            $this->assertSame('dQw4w9WgXcQ', GeneralBlocks::youtubeId($url), $url);
        }
        foreach (['javascript:alert(1)', 'https://evil.example/watch?v=dQw4w9WgXcQ', 'https://www.youtube.com/watch?v=short', 'https://www.youtube.com.evil.example/watch?v=dQw4w9WgXcQ', ''] as $url) {
            $this->assertNull(GeneralBlocks::youtubeId($url), $url);
        }

        $page = Page::where('slug', 'kontak')->firstOrFail();
        $section = $this->add($page, 'video');
        $section->update(['content' => ['youtube' => 'https://youtu.be/dQw4w9WgXcQ'] + $section->content]);
        $this->assertStringContainsString('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $this->get('/kontak')->getContent());
    }
}
