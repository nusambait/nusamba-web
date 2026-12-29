<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\EditPageContent;
use App\Models\BlockDefinition;
use App\Models\Page;
use App\Support\BlockRegistry;
use App\Support\CustomBlockDrafts;
use App\Support\PageCopier;
use Livewire\Livewire;

/** Editors put published developer blocks on pages and fill them in. */
class CustomBlockPageTest extends CmsTestCase
{
    private const FIELDS = [
        ['key' => 'judul', 'label' => 'Judul promo', 'type' => 'text', 'default' => 'Promo bulan ini'],
        ['key' => 'tautan', 'label' => 'Tautan tombol', 'type' => 'link', 'default' => '/kontak'],
    ];

    private function block(string $name, bool $publish = true): BlockDefinition
    {
        $drafts = app(CustomBlockDrafts::class);
        $block = $drafts->create([
            'name' => $name,
            'draft_html' => '<div class="promo"><h2>[[judul]]</h2><a href="[[tautan]]">Lihat</a></div>',
            'draft_css' => '.promo { padding: 2rem }',
            'draft_fields' => self::FIELDS,
        ], $this->admin()->id);

        if ($publish) {
            $drafts->publish($block, $this->admin()->id);
        }

        return $block->refresh();
    }

    private function addBlock(Page $page, BlockDefinition $block)
    {
        return Livewire::test(EditPageContent::class, ['record' => $page->id])->call('insert', $block->id);
    }

    public function test_editor_adds_a_published_developer_block_and_fills_it_in(): void
    {
        $block = $this->block('Promo Deposito');
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $this->actingAs($this->editor());

        $component = $this->addBlock($page, $block)->assertSet('selected', 'dev-promo-deposito')
            ->assertSee('Judul promo')->assertSee('Tautan tombol')->assertDontSee('[[judul]]');
        $this->assertStringNotContainsString('Promo bulan ini', $this->get('/kontak')->getContent(), 'new blocks wait in the draft');

        $component->callAction('publish');
        $section = $page->sections()->where('block_definition_id', $block->id)->sole();
        $this->assertSame(['sections.custom.block', 'dev-promo-deposito', true], [$section->view, $section->key, $section->is_active]);
        $this->assertSame(['judul' => 'Promo bulan ini', 'tautan' => '/kontak'], $section->content, 'starts from the defaults');
        $this->assertSame($block->currentVersion->id, $section->block_version_id);

        $this->editBlock($section)
            ->set('data.content.judul', 'Bunga <b>6%</b>')->set('data.content.tautan', 'javascript:alert(1)')
            ->call('sync')->assertHasFormErrors(['content.tautan'], 'blockForm')
            ->set('data.content.tautan', '/layanan/deposito')
            ->call('sync')->assertHasNoFormErrors([], 'blockForm')->callAction('publish');

        $html = $this->get('/kontak')->assertOk()->getContent();
        $this->assertStringContainsString('<h2>Bunga &lt;b&gt;6%&lt;/b&gt;</h2>', $html);
        $this->assertStringContainsString('href="/layanan/deposito"', $html);
    }

    public function test_only_published_active_developer_blocks_can_be_added(): void
    {
        $draftOnly = $this->block('Masih Draf', publish: false);
        $switchedOff = $this->block('Dimatikan');
        $switchedOff->update(['is_active' => false]);
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $this->actingAs($this->editor());

        $options = $this->addBlockChoices();
        $this->assertArrayNotHasKey($draftOnly->id, $options['Blok developer'] ?? []);
        $this->assertArrayNotHasKey($switchedOff->id, $options['Blok developer'] ?? []);

        foreach ([$draftOnly, $switchedOff] as $block) {
            $this->addBlock($page, $block)->assertStatus(422);
        }
        $this->assertNull($page->fresh()->draft_sections);

        $this->expectException(\InvalidArgumentException::class);
        (new BlockRegistry)->createInstance($page, $switchedOff);
    }

    public function test_the_add_block_list_groups_developer_blocks(): void
    {
        $this->block('Promo Deposito');
        $this->actingAs($this->editor());

        $options = $this->addBlockChoices();
        $this->assertSame(['Blok umum', 'Blok developer', 'Dari halaman lain'], array_keys($options));
        $this->assertContains('Promo Deposito', $options['Blok developer']);
        $this->assertNotContains('Promo Deposito', $options['Dari halaman lain']);
    }

    /** The grouped choices of "Tambah blok": group => definition ID => name. */
    private function addBlockChoices(): array
    {
        return array_map(fn (array $blocks) => array_map(fn (array $block) => $block['name'], $blocks), (new BlockRegistry)->choices());
    }

    public function test_publishing_a_new_version_updates_the_editor_form_of_pages_using_it(): void
    {
        $block = $this->block('Promo Deposito');
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $section = (new BlockRegistry)->createInstance($page, $block);

        $drafts = app(CustomBlockDrafts::class);
        $drafts->saveDraft($block, $drafts->payload([
            'draft_html' => '<div class="promo"><h2>[[judul]]</h2><p>[[catatan]]</p><a href="[[tautan]]">Lihat</a></div>',
            'draft_css' => '.promo { padding: 2rem }',
            'draft_fields' => [...self::FIELDS, ['key' => 'catatan', 'label' => 'Catatan kecil', 'type' => 'long']],
        ]), null);

        $this->assertSame(2, count($section->fresh()->schema['fields']), 'drafts do not touch pages');
        $drafts->publish($block, $this->admin()->id);

        $section->refresh();
        $this->assertSame(['judul', 'tautan', 'catatan'], array_column($section->schema['fields'], 'key'));
        $this->assertSame('2', $section->schema_version);
        $this->actingAs($this->editor())->get(PageResource::getUrl('isi', ['record' => $page, 'bagian' => $section->key]))->assertOk()->assertSee('Catatan kecil');
    }

    public function test_pages_with_developer_blocks_can_be_duplicated_and_sections_copied(): void
    {
        $block = $this->block('Promo Deposito');
        $page = PageCopier::create('Promo', 'promo-b3');
        $page->update(['is_active' => true]);
        $section = (new BlockRegistry)->createInstance($page, $block);
        $section->update(['is_active' => true, 'content' => ['judul' => 'Asli'] + $section->content]);

        $this->actingAs($this->editor());
        $this->editBlock($section)->call('duplicate', $section->key)->callAction('publish');
        $this->assertSame(2, substr_count($this->get('/promo-b3')->getContent(), '<h2>Asli</h2>'), 'duplicated section renders');

        $this->assertTrue(PageCopier::canCopy($page->fresh('sections')));
        $copy = PageCopier::create('Promo Salinan', 'promo-b3-salinan', $page);
        $copy->update(['is_active' => true]);

        $this->assertSame(2, $copy->sections()->where('block_definition_id', $block->id)->count());
        $this->assertSame(2, substr_count($this->get('/promo-b3-salinan')->getContent(), '<h2>Asli</h2>'));
    }
}
