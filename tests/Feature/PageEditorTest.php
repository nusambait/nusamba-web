<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\EditPageContent;
use App\Models\Page;
use App\Support\Preview;
use Livewire\Livewire;

/** Responsive preview from the page and section editors, and a way back to the page. */
class PageEditorTest extends CmsTestCase
{
    public function test_page_editor_previews_the_saved_page_at_three_widths(): void
    {
        $this->freezeSecond();
        $this->actingAs($this->editor());
        $page = Page::where('slug', 'kontak')->firstOrFail();

        Livewire::test(EditPage::class, ['record' => $page->id])
            ->assertActionExists('pratinjau')
            ->mountAction('pratinjau')
            ->assertMountedActionModalSee(['Desktop', 'Tablet', 'HP', 'Pratinjau: '.$page->title])
            ->assertMountedActionModalSeeHtml('src="'.e(Preview::url($page)).'"');
    }

    public function test_page_settings_and_content_link_to_each_other_and_the_frame_shows_the_editor_preview(): void
    {
        $this->freezeSecond();
        $this->actingAs($this->editor());
        $page = Page::where('slug', 'kontak')->firstOrFail();

        Livewire::test(EditPage::class, ['record' => $page->id])->assertActionHasUrl('isi', PageResource::getUrl('isi', ['record' => $page]));
        $this->get(PageResource::getUrl('isi', ['record' => $page, 'bagian' => 'block-2']))->assertOk()
            ->assertSee('href="'.PageResource::getUrl('edit', ['record' => $page]).'"', false)
            ->assertSee('href="'.PageResource::getUrl('index').'"', false);

        Livewire::withQueryParams(['bagian' => 'block-2'])->test(EditPageContent::class, ['record' => $page->id])
            ->assertSet('selected', 'block-2')
            ->call('previewUrl')->assertReturned(Preview::url($page, ['editor' => 1]))
            ->call('previewUrl', false)->assertReturned(Preview::url($page));
    }
}
