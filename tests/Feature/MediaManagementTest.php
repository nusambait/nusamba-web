<?php

namespace Tests\Feature;

use App\Filament\Resources\MediaResource\Pages\CreateMedia;
use App\Filament\Resources\MediaResource\Pages\EditMedia;
use App\Filament\Resources\MediaResource\Pages\ListMedia;
use App\Models\Media;
use App\Models\Page;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

/** Where media is used, safe delete, alt text on upload, upload from the picker. */
class MediaManagementTest extends CmsTestCase
{
    private function unused(): Media
    {
        return Media::create(['disk' => 'assets', 'path' => 'images/tidak-dipakai.png', 'name' => 'tidak-dipakai.png', 'mime' => 'image/png', 'size' => 1]);
    }

    public function test_logo_setting_counts_as_usage_and_blocks_delete(): void
    {
        $this->actingAs($this->admin());
        $logo = $this->unused();
        Setting::updateOrCreate(['key' => 'logo_media_id'], ['value' => (string) $logo->id]);

        $this->assertTrue($logo->isUsed());
        $this->assertSame(['Pengaturan Situs › Logo'], $logo->usedIn());

        Livewire::test(ListMedia::class)->callTableAction('hapus', $logo)->assertNotified('Media masih dipakai dan tidak bisa dihapus.');
        $this->assertModelExists($logo);
    }

    public function test_usage_names_the_page_and_section(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();
        $section = $page->sections()->where('key', 'block-9')->firstOrFail();
        $media = Media::findOrFail($section->content['i1']);

        $this->assertContains($page->title.' › '.$section->label, $media->usedIn());
    }

    public function test_list_shows_usage_and_filters_unused_and_missing_alt(): void
    {
        $this->actingAs($this->admin());
        $section = Page::where('slug', '/')->firstOrFail()->sections()->where('key', 'block-9')->firstOrFail();
        $used = Media::findOrFail($section->content['i1']);
        $used->update(['alt' => 'Foto kantor']);
        $unused = $this->unused();

        Livewire::test(ListMedia::class)
            ->assertSee('Dipakai di')->assertSee('Belum dipakai')
            ->filterTable('belum_dipakai')
            ->assertCanSeeTableRecords([$unused])->assertCanNotSeeTableRecords([$used])
            ->resetTableFilters()
            ->filterTable('tanpa_alt')
            ->assertCanSeeTableRecords([$unused])->assertCanNotSeeTableRecords([$used]);
    }

    public function test_alt_text_is_required_for_new_uploads_but_not_when_editing_old_media(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateMedia::class)
            ->fillForm(['path' => UploadedFile::fake()->image('baru.jpg', 400, 300), 'alt' => ''])
            ->call('create')->assertHasFormErrors(['alt' => 'required']);

        $old = $this->unused();
        Livewire::test(EditMedia::class, ['record' => $old->id])
            ->fillForm(['title' => 'Judul baru', 'alt' => ''])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('Judul baru', $old->fresh()->title);
    }

    public function test_a_used_file_is_never_deleted_whoever_asks(): void
    {
        $used = Media::findOrFail(Section::whereHas('page', fn ($q) => $q->where('slug', '/'))->where('key', 'block-9')->firstOrFail()->content['i1']);

        // Straight on the model, without the checks of the admin screen.
        $this->assertFalse($used->delete());
        $this->assertNotNull($used->fresh());
    }
}
