<?php

namespace App\Support;

/**
 * Plain names for fields and sections that came from the design export.
 * Used by the admin only: stored labels and public pages keep the original names.
 */
final class FieldLabels
{
    /** Start values of the simulators; the stored label carries the id of the input. */
    private const START_VALUES = [
        'amountInput' => 'Nominal awal (kotak isian)',
        'amountSlider' => 'Nominal awal (penggeser)',
        'interestInput' => 'Bunga awal dalam % (kotak isian)',
        'interestSlider' => 'Bunga awal dalam % (penggeser)',
        'jumlahPinjaman' => 'Jumlah pinjaman awal',
        'sukuBunga' => 'Suku bunga awal dalam %',
    ];

    /** Sections whose stored name says nothing ("Bagian 4", "36"), by the view that draws them. */
    private const SECTIONS = [
        'sections.index.block-8' => 'Kartu keunggulan',
        'sections.index.block-13' => 'Video',
        'sections.index.block-15' => 'Teks video profil perusahaan',
        'sections.layanan-kredit-pendaftaran.block-3' => 'Gambar langkah pendaftaran',
        'sections.layanan-tabungan.block-8' => 'Formulir setoran dan pengambilan',
        'sections.marketing.block-7' => 'Daftar tenaga marketing',
        'sections.riplay.block-3' => 'Keunggulan RIPLAY',
        'sections.special.documents' => 'Daftar dokumen',
        'sections.special.riplay' => 'Daftar RIPLAY',
        'sections.special.jobs' => 'Daftar lowongan',
    ];

    /** The name shown for a section in the admin: the stored one, unless it is only a number or sample text. */
    public static function section(?string $view, ?string $label): string
    {
        $label = trim((string) $label);
        $view = (string) $view;

        // The heading of the first job was stored as the name of the whole list.
        $generic = $label === '' || preg_match('/^(bagian \d+|\d+)( \(salinan\))?$|lorem ipsum/i', $label) === 1
            || ($view === 'sections.special.jobs' && $label === 'Account Officer');

        if (! $generic) {
            return $label;
        }

        $name = self::SECTIONS[$view] ?? match (true) {
            str_ends_with($view, '.block-1') => 'Gambar header',
            str_ends_with($view, '.block-3') && str_starts_with($view, 'sections.layanan-kredit-krd-') => 'Bunga, jangka waktu, dan tombol pendaftaran',
            str_ends_with($view, '.block-6') => 'Logo mitra',
            default => $label !== '' ? $label : 'Bagian halaman',
        };

        return str_ends_with($label, '(Salinan)') && ! str_ends_with($name, '(Salinan)') ? $name.' (Salinan)' : $name;
    }

    /**
     * Fields of one form with a name of their own: no CSS selectors, links named after what they open, repeats numbered.
     *
     * @param  list<array<string, mixed>>  $fields
     * @param  array<string, mixed>  $content  the texts now in the section, to name links ("Tautan: Tabunganku")
     * @return list<array<string, mixed>>
     */
    public static function fields(array $fields, array $content = []): array
    {
        $fields = array_values($fields);
        $labels = [];

        foreach ($fields as $i => $field) {
            $label = trim((string) $field['label']);

            $labels[$i] = match (true) {
                str_starts_with($label, 'Gambar latar:') => 'Gambar latar',
                str_starts_with($label, 'Nilai bawaan:') => self::START_VALUES[trim(substr($label, 13))] ?? 'Nilai awal',
                $field['type'] === 'link' => self::link($fields, $i, $content),
                default => $label,
            };
        }

        $totals = array_count_values($labels);
        $seen = [];

        foreach ($fields as $i => $field) {
            $label = $labels[$i];
            $seen[$label] = ($seen[$label] ?? 0) + 1;
            $fields[$i]['label'] = $totals[$label] > 1 ? $label.' '.$seen[$label] : $label;
        }

        return $fields;
    }

    /** The wording on a link is the field right after it in the exported schemas. */
    private static function link(array $fields, int $i, array $content): string
    {
        $label = trim((string) $fields[$i]['label']);
        $next = $fields[$i + 1] ?? null;
        $text = $next && $next['type'] === 'text' ? ($content[$next['key']] ?? null) : null;
        $text = is_string($text) ? trim((string) preg_replace('/\s+/u', ' ', strip_tags($text))) : '';

        return $text === '' ? $label : $label.': '.mb_strimwidth($text, 0, 40, '…');
    }
}
