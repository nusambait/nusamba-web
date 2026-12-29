<?php

namespace Tests\Feature;

use App\Filament\Resources\MediaResource\Pages\ListMedia;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\EditPageContent;
use App\Models\ActivityLog;
use App\Models\BlockDefinition;
use App\Models\Media;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Support\CustomBlockDrafts;
use App\Support\MediaUsageMap;
use App\Support\PageBlocks;
use App\Support\Preview;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/** The visual page editor works on a draft; visitors see it after "Terbitkan". */
class VisualEditorTest extends CmsTestCase
{
    private function page(string $slug = 'kontak'): Page
    {
        return Page::where('slug', $slug)->firstOrFail();
    }

    private function open(string $slug = 'kontak', string $key = 'block-3'): Testable
    {
        return $this->editBlock($this->page($slug)->sections()->where('key', $key)->firstOrFail());
    }

    /** Page HTML without the form token, the robots tag of previews and the mark on the current menu item (it follows the address). */
    private function html(string $url): string
    {
        return (string) preg_replace(['/(name="_token" value=")[^"]*/', '/<meta name="robots"[^>]*>/', '/\s+(aria-current="page"|data-nav-active)/', '/\s+/', '/> </'], ['$1', '', '', ' ', '><'], $this->get($url)->assertOk()->getContent());
    }

    private function keys(Page $page): array
    {
        return array_column(PageBlocks::current($page->fresh()), 'key');
    }

    public function test_changes_wait_in_the_draft_until_they_are_published(): void
    {
        $this->actingAs($this->editor());
        $page = $this->page();
        $ids = $page->sections()->pluck('id', 'key')->all();
        $before = $this->html('/kontak');
        $updated = $page->updated_at;
        $this->travel(5)->minutes();

        $editor = $this->open()->assertSee('Sama dengan situs')->assertActionExists('publish')
            ->set('data.content.t1', 'Kontak Baru')->call('sync')->assertHasNoFormErrors([], 'blockForm')
            ->assertDispatched('nsb-page-changed')->assertSee('Ada perubahan belum terbit');

        $this->assertSame($before, $this->html('/kontak'), 'the draft does not reach visitors');
        $this->assertStringNotContainsString('Kontak Baru', $this->get('/sitemap.xml')->getContent());
        $this->assertEquals($updated, $page->fresh()->updated_at, 'a draft is not a change of the page');
        $this->assertStringContainsString('Kontak Baru', $this->get(Preview::url($page))->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->getContent());
        $this->assertSame(0, ActivityLog::where('subject_type', 'Page')->count());
        $this->get(PageResource::getUrl('index'))->assertSee('Belum terbit');

        $editor->callAction('publish')->assertNotified('Perubahan sudah terbit.')->assertSee('Sama dengan situs');

        $this->assertStringContainsString('Kontak Baru', $this->html('/kontak'));
        $page->refresh();
        $this->assertNull($page->draft_sections);
        $this->assertTrue($page->updated_at->gt($updated));
        $this->assertSame($ids, $page->sections()->pluck('id', 'key')->all(), 'blocks keep their database rows');
        $this->assertSame(1, ActivityLog::where('subject_type', 'Page')->count(), 'one line in "Perubahan terbaru"');
        $this->assertSame(['Diterbitkan', 'Versi awal'], $page->revisions()->pluck('label')->all());
    }

    public function test_typing_the_old_text_back_leaves_no_draft(): void
    {
        $this->actingAs($this->editor());
        $editor = $this->open();
        $old = $editor->get('data.content.t1');

        $editor->set('data.content.t1', 'Sementara')->call('sync');
        $this->assertNotNull($this->page()->draft_sections);
        $editor->set('data.content.t1', $old)->call('sync')->assertSee('Sama dengan situs');
        $this->assertNull($this->page()->draft_sections);
    }

    public function test_opening_every_block_changes_nothing(): void
    {
        $this->actingAs($this->editor());

        foreach (Page::with('sections')->get() as $page) {
            $editor = Livewire::test(EditPageContent::class, ['record' => $page->id]);
            foreach ($page->sections as $section) {
                $editor->call('select', $section->key)->call('sync')->assertSet('invalid', false)->assertSet('conflict', false);
            }
            $this->assertNull($page->fresh()->draft_sections, $page->slug);
        }
    }

    /** Saving through the editor must not change what is already on the site, on any page. */
    public function test_every_page_looks_the_same_in_the_preview_and_after_publishing_an_unchanged_draft(): void
    {
        $user = $this->editor();
        $this->actingAs($user);
        $pages = Page::where('is_active', true)->where('slug', '!=', 'berita')->get();
        $this->assertCount(23, $pages);

        foreach ($pages as $page) {
            $public = $this->html($page->path());
            $this->assertSame($public, $this->html(Preview::url($page)), $page->slug.' preview');

            $sections = $page->sectionsSnapshot();
            $page->forceFill(['draft_sections' => PageBlocks::live($page)])->saveQuietly();
            PageBlocks::publish($page, $user);

            $this->assertNull($page->fresh()->draft_sections);
            $this->assertEquals($sections, $page->fresh()->sectionsSnapshot(), $page->slug.' rows');
            $this->assertSame($public, $this->html($page->path()), $page->slug.' published');
        }
    }

    public function test_blocks_can_be_added_copied_moved_hidden_and_removed(): void
    {
        $this->actingAs($this->editor());
        $page = $this->page();
        $text = BlockDefinition::where('key', 'like', '%.teks')->firstOrFail();
        $this->assertSame(['block-1', 'block-2', 'block-3', 'block-4'], $this->keys($page));

        $editor = $this->open('kontak', 'block-2')->call('insert', $text->id, 'block-2')->assertSet('selected', 'teks');
        $this->assertSame(['block-1', 'block-2', 'teks', 'block-3', 'block-4'], $this->keys($page));

        $editor->call('duplicate', 'block-2')->assertSet('selected', 'block-2-copy');
        $editor->call('move', 'block-2-copy', -1)->call('move', 'block-1', -1);
        $this->assertSame(['block-1', 'block-2-copy', 'block-2', 'teks', 'block-3', 'block-4'], $this->keys($page));

        $editor->call('sort', ['block-4', 'tidak-ada', 'block-1']);
        $this->assertSame(['block-4', 'block-1', 'block-2-copy', 'block-2', 'teks', 'block-3'], $this->keys($page));

        $editor->call('toggleVisible', 'block-1')->call('remove', 'block-2-copy')->assertSet('selected', 'block-2');
        $editor->call('remove', 'block-3')->callAction('publish');

        $this->assertSame(['block-4', 'block-1', 'block-2', 'teks'], $page->sections()->pluck('key')->all());
        $this->assertSame([0, 1, 2, 3], $page->sections()->pluck('sort_order')->all());
        $html = $this->html('/kontak');
        $this->assertStringNotContainsString('id="block-1"', $html);
        $this->assertStringNotContainsString('id="block-3"', $html);
        $this->assertSame(0, SectionItem::whereNotIn('section_id', Section::pluck('id'))->count(), 'no rows left behind');

        foreach ($page->sections()->pluck('key') as $key) {
            $editor->call('remove', $key);
        }
        $editor->assertSet('selected', null)->assertSee('Halaman ini masih kosong');
    }

    public function test_a_new_block_does_not_take_the_key_of_one_that_is_still_on_the_site(): void
    {
        $this->actingAs($this->editor());
        $page = $this->page('layanan/kredit');
        $this->open('layanan/kredit', 'block-2')->call('remove', 'block-2')
            ->call('insert', BlockDefinition::where('key', 'sections.kontak.block-2')->firstOrFail()->id, null);

        $this->assertContains('block-2-2', $this->keys($page));
        $this->assertNotContains('block-2', $this->keys($page));
    }

    public function test_undo_and_redo_walk_through_the_steps(): void
    {
        $this->freezeSecond();
        $this->actingAs($this->editor());
        $editor = $this->open();
        $old = $editor->get('data.content.t1');

        // Typing within a few seconds is one step.
        $editor->set('data.content.t1', 'Satu')->call('sync')->set('data.content.t1', 'Satu dua')->call('sync');
        $this->travel(20)->seconds();
        $editor->set('data.content.t1', 'Tiga')->call('sync')->call('toggleVisible', 'block-1');

        $editor->call('undo')->assertSet('data.content.t1', 'Tiga');
        $this->assertTrue(PageBlocks::current($this->page())[0]['is_active']);
        $editor->call('undo')->assertSet('data.content.t1', 'Satu dua');
        $editor->call('undo')->assertSet('data.content.t1', $old);
        $this->assertNull($this->page()->draft_sections);
        $editor->call('undo')->assertSet('data.content.t1', $old);
        $editor->call('redo')->call('redo')->assertSet('data.content.t1', 'Tiga');

        $editor->set('data.content.t1', 'Empat')->call('sync')->call('redo')->assertSet('data.content.t1', 'Empat');
    }

    public function test_two_windows_do_not_overwrite_each_other(): void
    {
        $this->actingAs($this->editor());
        $first = $this->open();
        $second = $this->open();

        $first->set('data.content.t1', 'Dari jendela pertama')->call('sync');
        $second->set('data.content.t1', 'Dari jendela kedua')->call('sync')->assertSet('conflict', true)
            ->assertSee('diubah di jendela lain');
        $this->assertStringContainsString('Dari jendela pertama', json_encode($this->page()->draft_sections));

        // Nothing works on the old state, publishing included.
        $second->call('remove', 'block-1')->call('undo')->callAction('publish');
        $this->assertStringNotContainsString('Dari jendela', $this->html('/kontak'));
        $this->assertCount(4, $this->keys($this->page()));

        $second->call('reload')->assertSet('conflict', false)->assertSet('data.content.t1', 'Dari jendela pertama')
            ->set('data.content.t1', 'Bergantian')->call('sync')->assertSet('conflict', false)->callAction('publish');
        $this->assertStringContainsString('Bergantian', $this->html('/kontak'));
    }

    public function test_an_old_version_goes_to_the_draft_and_changes_can_be_thrown_away(): void
    {
        $this->actingAs($this->editor());
        $original = $this->html('/kontak');
        $editor = $this->open()->set('data.content.t1', 'Versi dua')->call('sync')->callAction('publish');
        $published = $this->html('/kontak');
        $first = $this->page()->revisions()->where('label', 'Versi awal')->firstOrFail();

        $editor->callAction('restore', arguments: ['revision' => $first->id])->assertNotified('Versi lama ada di draf.');
        $this->assertSame($published, $this->html('/kontak'));
        $this->assertSame($original, $this->html(Preview::url($this->page())));

        $editor->callAction('discard');
        $this->assertNull($this->page()->draft_sections);
        $editor->call('undo')->callAction('publish');
        $this->assertSame($original, $this->html('/kontak'));

        // A version of another page is not accepted.
        $other = $this->page('marketing')->createRevision(null, 'Lain');
        $this->expectException(ModelNotFoundException::class);
        $editor->callAction('restore', arguments: ['revision' => $other->id]);
    }

    public function test_only_the_last_versions_are_kept(): void
    {
        $user = $this->editor();
        $this->actingAs($user);
        $page = $this->page();

        for ($i = 1; $i <= PageBlocks::VERSIONS_KEPT + 3; $i++) {
            $rows = PageBlocks::live($page);
            $rows[2]['content']['t1'] = 'Versi '.$i;
            PageBlocks::saveDraft($page, $rows);
            PageBlocks::publish($page, $user);
        }

        $this->assertSame(PageBlocks::VERSIONS_KEPT, $page->revisions()->count());
        $this->assertStringContainsString('Versi '.($i - 1), $this->html('/kontak'));
    }

    public function test_a_form_with_errors_is_not_saved_and_blocks_publishing(): void
    {
        $this->actingAs($this->editor());
        $editor = $this->open()->call('toggleVisible', 'block-2')
            ->set('data.label', '')->set('data.content.t1', 'Tidak boleh masuk')->call('sync')
            ->assertHasFormErrors(['label'], 'blockForm')->assertSet('invalid', true)->assertSee('Belum tersimpan');

        $this->assertStringNotContainsString('Tidak boleh masuk', json_encode($this->page()->draft_sections));
        $editor->callAction('publish')->assertNotified('Belum bisa terbit');
        $this->assertNotNull($this->page()->draft_sections);
        $this->assertTrue($this->page()->sections()->where('key', 'block-2')->firstOrFail()->is_active);
    }

    public function test_publishing_warns_about_sample_text_and_buttons_without_a_target(): void
    {
        $this->actingAs($this->editor());

        $this->open('/', 'block-19')->set('data.content.l1', '#')->call('sync')->mountAction('publish')
            ->assertMountedActionModalSee(['Pengunjung langsung melihat versi ini.', 'Masih ada teks contoh di:', 'Kartu keunggulan', 'Tombol belum punya tujuan (#) di: Jaringan kami.']);

        $hidden = $this->page('kontak');
        $hidden->update(['is_active' => false]);
        $this->open()->call('toggleVisible', 'block-1')->mountAction('publish')->assertMountedActionModalSee('masih disembunyikan');
    }

    public function test_people_without_the_right_cannot_open_or_use_the_editor(): void
    {
        $page = $this->page();
        $url = PageResource::getUrl('isi', ['record' => $page]);
        $this->get($url)->assertRedirect();

        $user = $this->editor();

        // The right is taken away while the editor is open.
        foreach ([['select', 'block-1'], ['insert', 1], ['duplicate', 'block-1'], ['toggleVisible', 'block-1'], ['move', 'block-1', 1], ['sort', ['block-4']], ['remove', 'block-1'], ['undo'], ['reload'], ['previewUrl'], ['sync']] as $call) {
            $user->update(['role' => 'editor']);
            $this->actingAs($user->fresh());
            $editor = $this->open();
            $user->update(['role' => 'author']);
            $this->actingAs($user->fresh());
            $editor->call(...$call)->assertForbidden();
        }
        $this->get($url)->assertForbidden();
        $this->assertNull($page->fresh()->draft_sections);
    }

    public function test_values_the_browser_must_not_change_are_locked(): void
    {
        $this->actingAs($this->editor());
        $editor = $this->open();

        foreach (['selected' => 'block-1', 'draft' => 'x', 'conflict' => false, 'invalid' => false] as $property => $value) {
            try {
                $editor->set($property, $value);
                $this->fail($property.' can be changed');
            } catch (CannotUpdateLockedPropertyException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_pictures_and_developer_blocks_in_a_draft_count_as_used(): void
    {
        $this->actingAs($this->admin());
        $free = Media::where('mime', 'like', 'image/%')->get()->first(fn (Media $media) => MediaUsageMap::for($media->id) === []);
        $block = app(CustomBlockDrafts::class)->create(['name' => 'Promo', 'draft_html' => '<p>[[judul]]</p>', 'draft_css' => '', 'draft_fields' => [['key' => 'judul', 'label' => 'Judul', 'type' => 'text', 'default' => 'Halo']]], null);
        app(CustomBlockDrafts::class)->publish($block, $this->admin()->id);

        $this->open()->set('data.content.i1', $free->id)->call('sync')->call('insert', $block->id);

        MediaUsageMap::forget();
        $this->assertSame(['Hubungi Kami › Hubungi Kami (draf)'], MediaUsageMap::for($free->id));
        Livewire::test(ListMedia::class)->callTableAction('hapus', $free);
        $this->assertNotNull($free->fresh(), 'a picture used in a draft cannot be deleted');
        $this->assertSame(['Hubungi Kami (draf)'], app(CustomBlockDrafts::class)->usedIn($block));
    }

    public function test_a_draft_follows_a_developer_block_that_is_published_again_or_removed(): void
    {
        $this->actingAs($this->admin());
        $drafts = app(CustomBlockDrafts::class);
        $form = ['name' => 'Promo', 'draft_html' => '<p>[[judul]]</p>', 'draft_css' => '', 'draft_fields' => [['key' => 'judul', 'label' => 'Judul promo', 'type' => 'text', 'default' => 'Halo']]];
        $block = $drafts->create($form, null);
        $drafts->publish($block, $this->admin()->id);
        $this->open()->call('insert', $block->id)->assertSet('selected', 'dev-promo');

        $form['draft_fields'][0]['label'] = 'Judul baru';
        $drafts->saveDraft($block->fresh(), $drafts->payload($form), null);
        $drafts->publish($block->fresh(), $this->admin()->id);

        $row = collect(PageBlocks::current($this->page()))->firstWhere('key', 'dev-promo');
        $this->assertSame('Judul baru', $row['schema']['fields'][0]['label']);
        $this->assertSame($block->fresh()->currentVersion->id, $row['block_version_id']);

        $block->delete();
        PageBlocks::publish($this->page(), $this->admin());
        $this->assertNull($this->page()->sections()->where('key', 'dev-promo')->firstOrFail()->block_definition_id);
        $this->get('/kontak')->assertOk();
    }

    public function test_pictures_in_formatted_text_without_a_description_get_an_empty_one(): void
    {
        $this->assertStringContainsString('alt=""', clean('<p><img src="/storage/foto-kantor.jpg"></p>'));
        $this->assertStringContainsString('alt="Kantor pusat"', clean('<p><img src="/storage/foto-kantor.jpg" alt="Kantor pusat"></p>'));
    }
}
