<?php

namespace Tests\Feature;

use App\Filament\Pages\Settings;
use App\Models\Media;
use App\Models\Section;
use Livewire\Livewire;

class MediaPickerPreviewTest extends CmsTestCase
{
    public function test_section_image_field_previews_the_chosen_image_and_still_stores_the_media_id(): void
    {
        $this->actingAs($this->admin());
        $section = Section::whereHas('page', fn ($q) => $q->where('slug', '/'))->where('key', 'block-9')->firstOrFail();
        $current = Media::findOrFail($section->content['i1']);
        $other = Media::where('mime', 'like', 'image/%')->whereKeyNot($current->id)->orderBy('id')->firstOrFail();

        $component = $this->editBlock($section)
            ->assertSeeHtml('alt="Pratinjau '.e($current->name).'"')
            ->assertSee('Pilih dari pustaka');

        $component->set('data.content.i1', (string) $other->id)
            ->assertSeeHtml('alt="Pratinjau '.e($other->name).'"')
            ->call('sync')->assertHasNoFormErrors([], 'blockForm')->callAction('publish');

        $this->assertSame($other->id, (int) $section->fresh()->content['i1']);
    }

    public function test_a_file_of_the_wrong_type_or_a_deleted_one_is_refused(): void
    {
        $this->actingAs($this->admin());

        foreach ([Media::where('mime', 'like', 'video/%')->value('id'), 999999, 'bukan-id'] as $wrong) {
            Livewire::test(Settings::class)->set('data.logo_media_id', $wrong)->call('save')->assertHasFormErrors(['logo_media_id']);
        }
    }

    public function test_empty_logo_field_previews_the_default_logo(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(Settings::class)
            ->set('data.logo_media_id', null)
            ->assertSeeHtml('alt="Pratinjau gambar bawaan"')
            ->assertSeeHtml(e(asset('assets/images/nusamba-x4000-1-small.png')))
            ->assertSee('Kosongkan untuk memakai logo bawaan.');
    }
}
