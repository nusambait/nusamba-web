<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentGroup;
use App\Models\JobPosting;
use App\Models\Media;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\Setting;
use App\Models\Template;
use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Imports the original site from data/site.json. Skipped when content exists, so admin edits survive re-seeding. */
class CmsContentSeeder extends Seeder
{
    private array $media = [];

    public function run(): void
    {
        if (Page::exists()) {
            $this->command?->warn('Content already present; skipping content import.');

            return;
        }

        $data = json_decode(File::get(database_path('seeders/data/site.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->seedMedia();
        $this->seedSettings();

        $theme = Theme::create([
            'key' => 'default',
            'name' => 'Default',
            'settings_json' => ['preserve_existing_styles' => true],
            'is_active' => true,
            'is_default' => true,
        ]);
        $template = Template::create([
            'key' => 'default',
            'name' => 'Default',
            'layout_view' => 'layouts.app',
            'settings_json' => [],
            'is_active' => true,
        ]);

        foreach ($data['pages'] as $row) {
            $this->seedPage($row);
        }

        Page::query()->update([
            'theme_id' => $theme->id,
            'template_id' => $template->id,
            'template_key' => 'default',
        ]);

        $berita = Page::create(['slug' => 'berita', 'title' => 'Media & Informasi', 'template' => 'blog', 'meta_description' => 'Berita dan informasi terbaru dari BPR Nusamba Cepiring.']);

        $this->seedPosts($data);
        $this->seedMenus($berita);
    }

    private function seedMedia(): void
    {
        foreach (['images', 'files'] as $dir) {
            foreach (File::files(public_path("assets/$dir")) as $file) {
                $path = "$dir/".$file->getFilename();
                $this->media[$path] = Media::create([
                    'disk' => 'assets', 'path' => $path, 'name' => $file->getFilename(),
                    'mime' => File::mimeType($file->getPathname()), 'size' => $file->getSize(),
                ])->id;
            }
        }
    }

    private function seedSettings(): void
    {
        Setting::saveMany([
            'site_name' => 'BPR Nusamba Cepiring',
            'address' => 'Jl. Raya Gondang No.30, Gondang, Kec. Cepiring, Kabupaten Kendal.',
            'phone' => '0294382234',
            'email' => 'info@nusambacepiring.com',
            'whatsapp' => '6281234567890',
            'whatsapp_label' => 'WhatsApp Sales',
            'whistleblowing_url' => '/whistleblowing',
            'maps_url' => '/kontak',
            'lps_url' => 'https://apps.lps.go.id/BankPesertaLPSRate',
            'legal_text' => 'PT. BPR. Nusamba Cepiring berizin dan diawasi oleh Otoritas Jasa Keuangan (OJK) serta merupakan peserta penjaminan Lembaga Penjamin Simpanan (LPS). Maksimum nilai simpanan yang dijamin LPS per nasabah per bank adalah Rp 2 miliar. Untuk mengetahui tingkat bunga Penjaminan LPS silahkan akses',
            'copyright' => 'Copyright © 2026. RICH-Creative All rights reserved.',
            'default_meta_description' => 'PT. BPR Nusamba Cepiring: kredit, tabungan, dan deposito yang berizin dan diawasi OJK.',
        ]);
    }

    private function seedPage(array $row): void
    {
        $page = Page::create([
            'slug' => $row['slug'], 'legacy_file' => $row['legacy_file'], 'title' => $row['title'],
            'meta_description' => $row['meta_description'],
        ]);

        foreach ($row['sections'] as $order => $sectionRow) {
            $schema = $sectionRow['schema'];
            $section = Section::create([
                'page_id' => $page->id, 'key' => $sectionRow['key'], 'label' => $sectionRow['label'], 'view' => $sectionRow['view'],
                'schema' => $schema, 'content' => $this->mapMedia($sectionRow['content'], $schema['fields']), 'sort_order' => $order,
            ]);

            foreach ($sectionRow['items'] as $itemOrder => $item) {
                SectionItem::create([
                    'section_id' => $section->id, 'group' => $item['group'], 'template' => $item['template'], 'sort_order' => $itemOrder,
                    'content' => $this->mapMedia($item['content'], $schema['repeaters'][$item['group']]['fields']),
                ]);
            }

            $this->seedExtract($page, $sectionRow['extract'] ?? []);
        }
    }

    private function mapMedia(array $content, array $fields): array
    {
        foreach ($fields as $field) {
            if (in_array($field['type'], ['image', 'video'], true) && isset($content[$field['key']])) {
                $content[$field['key']] = $this->media[$content[$field['key']]] ?? null;
            }
        }

        return $content;
    }

    private function seedExtract(Page $page, array $extract): void
    {
        foreach ($extract['groups'] ?? [] as $i => $group) {
            $model = DocumentGroup::create(['page_id' => $page->id, 'title' => $group['title'], 'sort_order' => $i]);

            foreach ($group['documents'] as $j => $doc) {
                Document::create(['document_group_id' => $model->id, 'title' => $doc['title'], 'description' => $doc['description'] ?? null, 'sort_order' => $j]);
            }
        }

        foreach ($extract['jobs'] ?? [] as $i => $job) {
            JobPosting::create($job + ['sort_order' => $i]);
        }
    }

    private function seedPosts(array $data): void
    {
        $categories = collect($data['categories'])->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name)])->id]);

        foreach ($data['posts'] as $row) {
            $post = Post::create([
                'title' => $row['title'], 'slug' => Str::slug($row['title']), 'excerpt' => $row['excerpt'],
                'body' => '<p>'.e($row['excerpt']).'</p>', 'featured_image' => $this->copyToPublicDisk($row['image']), 'status' => 'draft',
            ]);

            $post->categories()->sync($categories->only($row['categories'])->values());
        }
    }

    private function copyToPublicDisk(?string $asset): ?string
    {
        if (! $asset || ! File::exists(public_path("assets/$asset"))) {
            return null;
        }

        $path = 'posts/'.basename($asset);
        Storage::disk('public')->put($path, File::get(public_path("assets/$asset")));

        return $path;
    }

    private function seedMenus(Page $berita): void
    {
        $id = fn (string $slug) => Page::where('slug', $slug)->value('id');

        $header = Menu::create(['location' => 'header', 'name' => 'Menu Utama']);
        $tree = [
            ['Home', '/'],
            ['Tentang Kami', null, [['Sejarah, Visi Misi, Nilai Budaya', 'tentang/sejarah-visi-misi'], ['Struktur Organisasi, Marketing, Award', 'tentang/struktur-organisasi']]],
            ['Produk & Layanan', null, [['Kredit', 'layanan/kredit'], ['Tabungan', 'layanan/tabungan'], ['Deposito', 'layanan/deposito'], ['Layanan Pelatihan UMKM', 'layanan/pelatihan-umkm'], ['Layanan Digital', 'layanan/digital'], ['Layanan Kemitraan', 'layanan/kemitraan']]],
            ['Media & Informasi', 'berita'],
            ['Karir', 'karir'],
            ['Marketing', 'marketing'],
            ['Publikasi', null, [['Laporan Publikasi', 'publikasi/laporan-publikasi'], ['Laporan GCG', 'publikasi/laporan-gcg'], ['Laporan RAKB', 'publikasi/laporan-rakb'], ['Piagam Audit Internal', 'publikasi/piagam-audit-internal'], ['RIPLAY', 'publikasi/riplay'], ['Lelang', null, [], false]]],
            ['Hubungi Kami', 'kontak'],
        ];

        foreach ($tree as $i => $node) {
            $parent = MenuItem::create(['menu_id' => $header->id, 'label' => $node[0], 'page_id' => $node[1] ? $id($node[1]) : null, 'sort_order' => $i]);

            foreach ($node[2] ?? [] as $j => $child) {
                MenuItem::create([
                    'menu_id' => $header->id, 'parent_id' => $parent->id, 'label' => $child[0],
                    'page_id' => $child[1] ? $id($child[1]) : null, 'is_active' => $child[3] ?? true, 'sort_order' => $j,
                ]);
            }
        }

        $footer = Menu::create(['location' => 'footer', 'name' => 'Menu Footer']);
        foreach ([['Profile', 'tentang/sejarah-visi-misi'], ['Galeri', 'layanan/pelatihan-umkm'], ['Produk', 'layanan/kredit'], ['Marketing', 'marketing'], ['Media & Informasi', 'berita'], ['Kontak', 'kontak']] as $i => [$label, $slug]) {
            MenuItem::create(['menu_id' => $footer->id, 'label' => $label, 'page_id' => $id($slug), 'sort_order' => $i]);
        }
    }
}
