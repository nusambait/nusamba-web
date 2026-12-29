<?php

namespace Tests\Feature;

use App\Models\Section;
use App\Support\BlockRegistry;
use App\Support\FieldLabels;

/** Editors see plain names; stored names and public pages stay as they are. */
class FieldLabelsTest extends CmsTestCase
{
    public function test_every_block_has_a_name_that_says_something(): void
    {
        $sections = Section::with('page')->get();
        $this->assertGreaterThan(100, $sections->count());

        foreach ($sections as $section) {
            $this->assertDoesNotMatchRegularExpression('/^bagian \d+$|^\d+$|lorem|^$/i', $section->displayName(), $section->page->slug.' '.$section->key);
        }

        $this->assertSame('Daftar lowongan', Section::where('view', 'sections.special.jobs')->firstOrFail()->displayName());
        $this->assertSame('Bagian 1', Section::where('view', 'sections.riplay.block-1')->where('label', 'like', 'Bagian%')->firstOrFail()->label, 'the stored name is untouched');

        foreach ((new BlockRegistry)->choices() as $blocks) {
            foreach ($blocks as $block) {
                $this->assertDoesNotMatchRegularExpression('/^bagian \d+$|^\d+$|lorem/i', $block['name']);
            }
        }
    }

    public function test_field_names_are_unique_in_a_form_and_free_of_technical_text(): void
    {
        foreach (Section::with('page')->get() as $section) {
            $forms = [FieldLabels::fields($section->schema['fields'] ?? [], $section->content ?? [])];
            foreach ($section->schema['repeaters'] ?? [] as $repeater) {
                $forms[] = FieldLabels::fields($repeater['fields']);
            }

            foreach ($forms as $fields) {
                $labels = array_column($fields, 'label');
                $where = $section->page->slug.' '.$section->key;
                $this->assertSame($labels, array_values(array_unique($labels)), $where);
                $this->assertDoesNotMatchRegularExpression('/cms-|[a-z][A-Z]|Input|Slider|Nilai bawaan/', implode(' | ', preg_grep('/^Tautan/', $labels, PREG_GREP_INVERT)), $where);
            }
        }
    }

    public function test_names_an_editor_chose_are_kept(): void
    {
        $this->assertSame('Promo Ramadan', FieldLabels::section('sections.index.block-8', 'Promo Ramadan'));
        $this->assertSame('Logo mitra (Salinan)', FieldLabels::section('sections.marketing.block-6', 'Bagian 4 (Salinan)'));
        $this->assertSame('Tautan: Buka Sekarang', FieldLabels::fields([
            ['key' => 'l1', 'label' => 'Tautan', 'type' => 'link'], ['key' => 't1', 'label' => 'Teks tombol', 'type' => 'text'],
        ], ['t1' => "  Buka\n Sekarang "])[0]['label']);
    }
}
