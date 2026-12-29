<?php

namespace Tests\Feature;

use App\Filament\Resources\BlockDefinitions\Pages\EditBlockDefinition;
use App\Filament\Resources\BlockDefinitions\Pages\ListBlockDefinitions;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Models\BlockDefinition;
use App\Models\Page;
use Livewire\Livewire;

/** Unused or out-of-scope admin controls stay hidden. */
class AdminScopeTest extends CmsTestCase
{
    public function test_block_library_never_offers_javascript(): void
    {
        // Developer blocks have HTML and CSS only; the old JS toggle is gone.
        $this->actingAs($this->admin());
        $block = BlockDefinition::query()->firstOrFail();
        $block->forceFill(['is_custom' => true, 'allows_custom_js' => true])->save();

        Livewire::test(EditBlockDefinition::class, ['record' => $block->id])->assertOk()
            ->assertSee('Kode blok')
            ->assertDontSee('JavaScript')
            ->assertDontSee('Sandbox custom block');

        Livewire::test(ListBlockDefinitions::class)->assertOk()->assertDontSee('JavaScript');
    }

    public function test_unused_template_field_is_hidden_and_saving_keeps_its_value(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'kontak')->firstOrFail();
        $page->forceFill(['template_key' => 'default'])->save();

        Livewire::test(EditPage::class, ['record' => $page->id])
            ->assertDontSee('Kosongkan untuk template default.')
            ->set('data.title', 'Hubungi Kami Baru')
            ->call('save')->assertHasNoFormErrors();

        $page->refresh();
        $this->assertSame('Hubungi Kami Baru', $page->title);
        $this->assertSame('default', $page->template_key);
    }
}
