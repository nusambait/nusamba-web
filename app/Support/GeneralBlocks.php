<?php

namespace App\Support;

/**
 * General blocks, written to the Block Library by `php artisan cms:sync-blocks`; views are in sections/umum.
 * Media fields must use the keys i1 and v1, or App\Support\MediaUsageMap does not count them as used.
 */
class GeneralBlocks
{
    public const CATEGORY = 'Umum';

    public const PREFIX = 'sections.umum.';

    public const VERSION = '1.0.0';

    private const BACKGROUND = ['key' => 'latar', 'type' => 'choice', 'label' => 'Latar', 'default' => 'putih',
        'options' => ['putih' => 'Putih', 'abu' => 'Abu muda', 'biru' => 'Biru gradasi']];

    public static function isGeneral(string $view): bool
    {
        return str_starts_with($view, self::PREFIX);
    }

    /** @return array<string, array{name: string, description: string, schema: array, defaults: array, items?: array}> */
    public static function all(): array
    {
        $title = ['key' => 'judul', 'type' => 'text', 'label' => 'Judul'];
        $intro = ['key' => 'pengantar', 'type' => 'text', 'label' => 'Teks pengantar (boleh kosong)', 'long' => true];

        return [
            'banner' => [
                'name' => 'Banner judul',
                'description' => 'Gambar lebar di bagian atas halaman, dengan judul dan subjudul di atasnya.',
                'schema' => ['fields' => [
                    ['key' => 'i1', 'type' => 'image', 'label' => 'Gambar banner'],
                    ['key' => 'judul', 'type' => 'text', 'label' => 'Judul (boleh kosong)'],
                    ['key' => 'subjudul', 'type' => 'text', 'label' => 'Subjudul (boleh kosong)', 'long' => true],
                ]],
                'defaults' => ['judul' => 'Judul halaman', 'subjudul' => ''],
            ],
            'teks' => [
                'name' => 'Teks',
                'description' => 'Judul dan teks berformat: tebal, miring, tautan, daftar.',
                'schema' => ['fields' => [
                    self::BACKGROUND,
                    ['key' => 'rata', 'type' => 'choice', 'label' => 'Perataan', 'default' => 'kiri', 'options' => ['kiri' => 'Kiri', 'tengah' => 'Tengah']],
                    $title,
                    ['key' => 'isi', 'type' => 'rich', 'label' => 'Isi'],
                ]],
                'defaults' => ['latar' => 'putih', 'rata' => 'kiri', 'judul' => 'Judul bagian', 'isi' => '<p>Tulis isi bagian ini.</p>'],
            ],
            'gambar-teks' => [
                'name' => 'Gambar + teks',
                'description' => 'Gambar di kiri atau kanan, dengan judul, teks, dan tombol.',
                'schema' => ['fields' => [
                    self::BACKGROUND,
                    ['key' => 'posisi', 'type' => 'choice', 'label' => 'Posisi gambar', 'default' => 'kiri', 'options' => ['kiri' => 'Kiri', 'kanan' => 'Kanan']],
                    ['key' => 'i1', 'type' => 'image', 'label' => 'Gambar'],
                    $title,
                    ['key' => 'isi', 'type' => 'rich', 'label' => 'Isi'],
                    ['key' => 'tombol', 'type' => 'text', 'label' => 'Teks tombol (kosong = tanpa tombol)'],
                    ['key' => 'tautan', 'type' => 'link', 'label' => 'Tujuan tombol'],
                ]],
                'defaults' => ['latar' => 'putih', 'posisi' => 'kiri', 'judul' => 'Judul bagian', 'isi' => '<p>Tulis isi bagian ini.</p>', 'tombol' => '', 'tautan' => ''],
            ],
            'kartu' => [
                'name' => 'Kartu keunggulan',
                'description' => 'Dua sampai enam kartu berisi gambar atau ikon, judul, teks, dan tautan.',
                'schema' => [
                    'fields' => [
                        self::BACKGROUND,
                        ['key' => 'gaya', 'type' => 'choice', 'label' => 'Gambar kartu', 'default' => 'ikon', 'options' => ['ikon' => 'Ikon kecil', 'foto' => 'Foto selebar kartu']],
                        $title, $intro,
                    ],
                    'repeaters' => ['kartu' => ['label' => 'Kartu', 'templates' => 1, 'min' => 1, 'max' => 6, 'fields' => [
                        ['key' => 'i1', 'type' => 'image', 'label' => 'Gambar atau ikon'],
                        ['key' => 'judul', 'type' => 'text', 'label' => 'Judul'],
                        ['key' => 'teks', 'type' => 'text', 'label' => 'Teks', 'long' => true],
                        ['key' => 'tautan_teks', 'type' => 'text', 'label' => 'Teks tautan (boleh kosong)'],
                        ['key' => 'tautan', 'type' => 'link', 'label' => 'Tujuan tautan'],
                    ]]],
                ],
                'defaults' => ['latar' => 'abu', 'gaya' => 'ikon', 'judul' => 'Keunggulan Kami', 'pengantar' => ''],
                'items' => ['kartu' => [
                    ['judul' => 'Keunggulan pertama', 'teks' => 'Jelaskan keunggulan ini dalam satu atau dua kalimat.'],
                    ['judul' => 'Keunggulan kedua', 'teks' => 'Jelaskan keunggulan ini dalam satu atau dua kalimat.'],
                    ['judul' => 'Keunggulan ketiga', 'teks' => 'Jelaskan keunggulan ini dalam satu atau dua kalimat.'],
                ]],
            ],
            'ajakan' => [
                'name' => 'Ajakan (tombol aksi)',
                'description' => 'Pita berwarna dengan judul, teks singkat, dan satu atau dua tombol.',
                'schema' => ['fields' => [
                    array_merge(self::BACKGROUND, ['default' => 'biru']),
                    $title,
                    ['key' => 'teks', 'type' => 'text', 'label' => 'Teks (boleh kosong)', 'long' => true],
                    ['key' => 'tombol', 'type' => 'text', 'label' => 'Teks tombol utama'],
                    ['key' => 'tautan', 'type' => 'link', 'label' => 'Tujuan tombol utama'],
                    ['key' => 'tombol2', 'type' => 'text', 'label' => 'Teks tombol kedua (boleh kosong)'],
                    ['key' => 'tautan2', 'type' => 'link', 'label' => 'Tujuan tombol kedua'],
                ]],
                'defaults' => ['latar' => 'biru', 'judul' => 'Siap mengajukan sekarang?', 'teks' => '', 'tombol' => 'Hubungi Kami', 'tautan' => '/kontak', 'tombol2' => '', 'tautan2' => ''],
            ],
            'faq' => [
                'name' => 'Tanya jawab (FAQ)',
                'description' => 'Daftar pertanyaan yang jawabannya terbuka saat diklik.',
                'schema' => [
                    'fields' => [self::BACKGROUND, $title, $intro],
                    'repeaters' => ['tanya' => ['label' => 'Pertanyaan', 'templates' => 1, 'min' => 1, 'max' => 30, 'fields' => [
                        ['key' => 'pertanyaan', 'type' => 'text', 'label' => 'Pertanyaan'],
                        ['key' => 'jawaban', 'type' => 'rich', 'label' => 'Jawaban'],
                    ]]],
                ],
                'defaults' => ['latar' => 'putih', 'judul' => 'Pertanyaan yang Sering Diajukan', 'pengantar' => ''],
                'items' => ['tanya' => [
                    ['pertanyaan' => 'Tulis pertanyaan pertama', 'jawaban' => '<p>Tulis jawabannya di sini.</p>'],
                    ['pertanyaan' => 'Tulis pertanyaan kedua', 'jawaban' => '<p>Tulis jawabannya di sini.</p>'],
                ]],
            ],
            'langkah' => [
                'name' => 'Langkah / syarat',
                'description' => 'Daftar bernomor (langkah) atau daftar centang (syarat).',
                'schema' => [
                    'fields' => [
                        self::BACKGROUND,
                        ['key' => 'gaya', 'type' => 'choice', 'label' => 'Tampilan', 'default' => 'nomor', 'options' => ['nomor' => 'Bernomor (langkah)', 'centang' => 'Centang (syarat)']],
                        $title, $intro,
                    ],
                    'repeaters' => ['langkah' => ['label' => 'Butir', 'templates' => 1, 'min' => 1, 'max' => 20, 'fields' => [
                        ['key' => 'judul', 'type' => 'text', 'label' => 'Judul'],
                        ['key' => 'teks', 'type' => 'text', 'label' => 'Penjelasan (boleh kosong)', 'long' => true],
                    ]]],
                ],
                'defaults' => ['latar' => 'putih', 'gaya' => 'nomor', 'judul' => 'Cara Mengajukan', 'pengantar' => ''],
                'items' => ['langkah' => [
                    ['judul' => 'Langkah pertama', 'teks' => ''],
                    ['judul' => 'Langkah kedua', 'teks' => ''],
                    ['judul' => 'Langkah ketiga', 'teks' => ''],
                ]],
            ],
            'tabel' => [
                'name' => 'Tabel bunga / biaya',
                'description' => 'Tabel dua kolom, misalnya tenor dan suku bunga, dengan catatan di bawahnya.',
                'schema' => [
                    'fields' => [
                        self::BACKGROUND, $title, $intro,
                        ['key' => 'kolom1', 'type' => 'text', 'label' => 'Judul kolom kiri'],
                        ['key' => 'kolom2', 'type' => 'text', 'label' => 'Judul kolom kanan'],
                        ['key' => 'catatan', 'type' => 'text', 'label' => 'Catatan di bawah tabel (boleh kosong)', 'long' => true],
                    ],
                    'repeaters' => ['baris' => ['label' => 'Baris', 'templates' => 1, 'min' => 1, 'max' => 40, 'fields' => [
                        ['key' => 'keterangan', 'type' => 'text', 'label' => 'Kolom kiri'],
                        ['key' => 'nilai', 'type' => 'text', 'label' => 'Kolom kanan'],
                    ]]],
                ],
                'defaults' => ['latar' => 'putih', 'judul' => 'Suku Bunga', 'pengantar' => '', 'kolom1' => 'Keterangan', 'kolom2' => 'Nilai', 'catatan' => ''],
                'items' => ['baris' => [
                    ['keterangan' => 'Isi keterangan', 'nilai' => 'Isi nilai'],
                    ['keterangan' => 'Isi keterangan', 'nilai' => 'Isi nilai'],
                ]],
            ],
            'galeri' => [
                'name' => 'Galeri foto',
                'description' => 'Dua sampai dua belas foto dalam grid, dengan keterangan.',
                'schema' => [
                    'fields' => [self::BACKGROUND, $title, $intro],
                    'repeaters' => ['foto' => ['label' => 'Foto', 'templates' => 1, 'min' => 1, 'max' => 12, 'fields' => [
                        ['key' => 'i1', 'type' => 'image', 'label' => 'Foto'],
                        ['key' => 'keterangan', 'type' => 'text', 'label' => 'Keterangan (boleh kosong)'],
                    ]]],
                ],
                'defaults' => ['latar' => 'putih', 'judul' => 'Galeri', 'pengantar' => ''],
            ],
            'video' => [
                'name' => 'Video',
                'description' => 'Video YouTube atau video dari Media, dengan judul dan teks.',
                'schema' => ['fields' => [
                    self::BACKGROUND, $title, $intro,
                    ['key' => 'youtube', 'type' => 'text', 'label' => 'Tautan YouTube', 'help' => 'Contoh: https://www.youtube.com/watch?v=… Kosongkan bila memakai video dari Media.'],
                    ['key' => 'v1', 'type' => 'video', 'label' => 'Atau video dari Media'],
                ]],
                'defaults' => ['latar' => 'putih', 'judul' => 'Video', 'pengantar' => '', 'youtube' => ''],
            ],
        ];
    }

    /** A stored choice, or the first allowed value when the stored one is missing or unknown. */
    public static function pick(string $value, array $allowed): string
    {
        return in_array($value, $allowed, true) ? $value : $allowed[0];
    }

    /** The YouTube video ID in a watch, share, shorts or embed link; null for anything else. */
    public static function youtubeId(string $url): ?string
    {
        return preg_match('~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#/].*)?$~', trim($url), $m)
            ? $m[1] : null;
    }
}
