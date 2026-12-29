<?php

namespace Tests\Feature;

use App\Filament\Resources\BlockDefinitions\Pages\CreateBlockDefinition;
use App\Filament\Resources\BlockDefinitions\Pages\EditBlockDefinition;
use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Models\Page;
use App\Models\Section;
use App\Models\User;
use App\Support\BlockRegistry;
use App\Support\PageCopier;
use App\Support\Preview;
use Livewire\Livewire;

/** Developer block screens: drafts, publishing (admin only), preview, deletion. */
class CustomBlockAdminTest extends CmsTestCase
{
    private const HTML = '<div class="promo"><h2>[[judul]]</h2><a href="[[tautan]]">Lihat</a></div>';

    private function developer(bool $active = true): User
    {
        return User::create(['name' => 'Dev', 'username' => 'dev', 'email' => 'dev@example.com', 'password' => 'Secret!2026', 'role' => 'developer', 'is_active' => $active]);
    }

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Promo Tabungan',
            'category' => 'Developer',
            'description' => 'Kotak promo',
            'draft_html' => self::HTML,
            'draft_css' => '.promo { padding: 2rem } .promo h2 { color: #1b75bc }',
            'draft_fields' => [
                ['key' => 'judul', 'label' => 'Judul', 'type' => 'text', 'default' => 'Promo bulan ini'],
                ['key' => 'tautan', 'label' => 'Tautan', 'type' => 'link', 'default' => '/kontak'],
            ],
        ];
    }

    private function createAs(User $user, array $overrides = []): BlockDefinition
    {
        $this->actingAs($user);
        Livewire::test(CreateBlockDefinition::class)->fillForm($this->form($overrides))->call('create')->assertHasNoFormErrors();

        return BlockDefinition::where('is_custom', true)->latest('id')->firstOrFail();
    }

    private function pageUsing(BlockDefinition $block): Page
    {
        $page = PageCopier::create('Promo', 'promo-b2');
        $page->update(['is_active' => true]);
        Section::create(['page_id' => $page->id, 'key' => 'promo-1', 'label' => 'Promo', 'view' => 'sections.custom.block', 'schema' => [],
            'content' => [], 'is_active' => true, 'sort_order' => 1, 'block_definition_id' => $block->id, 'block_key' => $block->key]);

        return $page;
    }

    public function test_only_active_developers_and_admins_reach_the_block_library(): void
    {
        $this->actingAs($this->developer())->get('/admin/block-definitions')->assertOk()->assertSee('Buat blok developer');
        $this->get('/admin/block-definitions/create')->assertOk();

        $this->flushSession();
        $this->actingAs($this->admin())->get('/admin/block-definitions/create')->assertOk();

        // flushSession(): one test session shared by several users would be logged out (password hash check).
        $this->flushSession();
        $this->actingAs($this->editor())->get('/admin/block-definitions')->assertForbidden();
        $this->get('/admin/block-definitions/create')->assertForbidden();

        User::where('username', 'dev')->update(['is_active' => false]);
        $this->flushSession();
        $this->actingAs(User::where('username', 'dev')->first())->get('/admin/block-definitions')->assertForbidden();
    }

    public function test_a_developer_creates_a_draft_that_is_not_published(): void
    {
        $block = $this->createAs($this->developer());

        $this->assertSame('dev-promo-tabungan', $block->key);
        $this->assertTrue($block->is_custom);
        $this->assertNull($block->currentVersion);
        $draft = $block->versions()->sole();
        $this->assertSame(['1', 'draft', false], [$draft->version, $draft->status, $draft->is_current]);
        $this->assertSame(['judul' => 'Promo bulan ini', 'tautan' => '/kontak'], $draft->defaults_json);
        $this->assertSame(User::where('username', 'dev')->value('id'), $draft->created_by);

        $this->assertStringNotContainsString('Promo bulan ini', $this->get('/'.$this->pageUsing($block)->slug)->getContent(), 'drafts are not shown');
    }

    public function test_unsafe_code_and_bad_fields_are_refused_on_save(): void
    {
        $this->actingAs($this->developer());

        Livewire::test(CreateBlockDefinition::class)->fillForm($this->form([
            'draft_html' => self::HTML.'[[harga]]',
            'draft_css' => '.promo { position: fixed; inset: 0 }',
            'draft_fields' => [
                ['key' => 'judul', 'label' => 'Judul', 'type' => 'text'],
                ['key' => 'tautan', 'label' => 'Tautan', 'type' => 'link'],
                ['key' => 'foto', 'label' => 'Foto', 'type' => 'image'],
            ],
        ]))->call('create')->assertHasFormErrors(['draft_html', 'draft_css', 'draft_fields']);

        $this->assertSame(0, BlockDefinition::where('is_custom', true)->count());
    }

    public function test_only_admins_publish_and_published_versions_never_change(): void
    {
        $block = $this->createAs($this->developer());
        $page = $this->pageUsing($block);

        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->assertActionHidden('terbitkan');

        $this->actingAs($this->admin());
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])
            ->assertActionVisible('terbitkan')
            ->callAction('terbitkan')->assertNotified('Versi 1 terbit');

        $block->refresh();
        $this->assertNotNull($block->approved_at);
        $this->assertSame('1', $block->currentVersion->version);
        $this->assertStringContainsString('<h2>Promo bulan ini</h2>', $this->get('/'.$page->slug)->getContent());

        // Saving unchanged code does not open a draft.
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->call('save')->assertHasNoFormErrors();
        $this->assertSame(1, $block->versions()->count());

        // A change becomes draft 2; the page keeps showing version 1 until it is published.
        $this->actingAs(User::where('username', 'dev')->first());
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])
            ->fillForm(['draft_html' => str_replace('<h2>', '<h2 class="baru">', self::HTML)])
            ->call('save')->assertHasNoFormErrors();

        $this->assertSame(['1' => 'published', '2' => 'draft'], $block->versions()->reorder('id')->pluck('status', 'version')->all());
        $this->assertSame(self::HTML, $block->versions()->where('version', '1')->value('template_html'), 'version 1 unchanged');
        $this->assertStringNotContainsString('class="baru"', $this->get('/'.$page->slug)->getContent());

        $this->actingAs($this->admin());
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->callAction('terbitkan');
        $this->assertSame('2', $block->fresh()->currentVersion->version);
        $this->assertSame(1, $block->versions()->where('is_current', true)->count());
        $this->assertStringContainsString('<h2 class="baru">Promo bulan ini</h2>', $this->get('/'.$page->slug)->getContent());
    }

    public function test_publishing_rechecks_the_draft(): void
    {
        $block = $this->createAs($this->admin());
        $block->versions()->update(['template_css' => '.promo{position:fixed}']);

        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->callAction('terbitkan')->assertNotified('Belum bisa diterbitkan');
        $this->assertNull($block->fresh()->currentVersion);
    }

    public function test_removed_html_is_reported_on_save(): void
    {
        $block = $this->createAs($this->developer(), ['draft_html' => '<div class="promo" onclick="x()"><h2>[[judul]]</h2><a href="[[tautan]]">Lihat</a><script>y()</script></div>']);

        $this->assertEqualsCanonicalizing(['div onclick', '<script>'], $block->versions()->sole()->security_metadata['removed']);
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->assertSee('div onclick');
    }

    public function test_developers_cannot_switch_blocks_off_or_delete_them(): void
    {
        $block = $this->createAs($this->developer());

        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])
            ->assertActionHidden('delete')
            ->fillForm(['is_active' => false])->call('save');
        $this->assertTrue($block->fresh()->is_active, 'the disabled toggle is not saved');

        $this->actingAs($this->admin());
        $this->pageUsing($block);
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->assertActionHidden('delete');

        Section::where('block_definition_id', $block->id)->delete();
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->callAction('delete');
        $this->assertNull(BlockDefinition::find($block->id));
        $this->assertSame(0, BlockVersion::where('block_definition_id', $block->id)->count());
    }

    public function test_preview_shows_the_saved_draft_to_block_managers_only(): void
    {
        $block = $this->createAs($this->developer());

        $this->get(Preview::url($block))->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<h2>Promo bulan ini</h2>', false)
            ->assertSee('.xb-dev-promo-tabungan .promo {padding: 2rem}', false);

        $this->actingAs($this->editor())->get(Preview::url($block))->assertForbidden();

        $this->actingAs($this->admin())->get(Preview::url(BlockDefinition::where('is_custom', false)->first()))->assertNotFound();
    }

    public function test_resyncing_the_block_library_leaves_developer_blocks_alone(): void
    {
        $block = $this->createAs($this->admin());
        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->callAction('terbitkan');
        $page = $this->pageUsing($block);

        (new BlockRegistry)->syncExistingSections();

        $this->assertSame($block->id, Section::where('page_id', $page->id)->value('block_definition_id'));
        $this->assertFalse(BlockDefinition::where('key', 'sections.custom.block')->exists());
        $this->assertStringContainsString('<h2>Promo bulan ini</h2>', $this->get('/'.$page->slug)->getContent());
    }

    public function test_blocks_defined_in_code_keep_their_simple_form(): void
    {
        $this->actingAs($this->admin());
        $block = BlockDefinition::where('is_custom', false)->firstOrFail();
        $versions = $block->versions()->count();

        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])
            ->assertDontSee('Kode blok')
            ->assertActionHidden('terbitkan')->assertActionHidden('pratinjau')->assertActionHidden('delete')
            ->fillForm(['name' => 'Nama baru'])->call('save')->assertHasNoFormErrors();

        $this->assertSame('Nama baru', $block->fresh()->name);
        $this->assertSame($versions, $block->versions()->count());
    }
}
