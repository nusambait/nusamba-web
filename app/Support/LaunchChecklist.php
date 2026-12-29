<?php

namespace App\Support;

use App\Filament\Pages\Settings;
use App\Filament\Resources\DocumentGroupResource;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\UserResource;
use App\Models\Document;
use App\Models\Media;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Read-only checks shown on the admin dashboard before go-live.
 * Every check only counts; nothing here writes content.
 */
class LaunchChecklist
{
    /** WhatsApp numbers that are obviously examples (the design came with the first one). */
    private const SAMPLE_WHATSAPP = ['6281234567890', '081234567890', '62812345678', '628123456789'];

    /** @return array<string, array{ok: bool, label: string, detail: string, url: ?string, links: list<array{label: string, url: string}>}> */
    public static function items(): array
    {
        return [
            'sample_text' => static::sampleText(),
            'sample_documents' => static::sampleDocuments(),
            'documents' => static::documents(),
            'image_alt' => static::imageAlt(),
            'posts' => static::posts(),
            'contact' => static::contact(),
            'whatsapp' => static::whatsapp(),
            'uploads' => static::uploads(),
            'default_password' => static::defaultPassword(),
            'debug' => static::debug(),
            'app_url' => static::appUrl(),
        ];
    }

    private static function sampleText(): array
    {
        $found = PlaceholderScanner::content();

        return static::item($found === [], 'Teks contoh (lorem ipsum)',
            $found === [] ? 'Tidak ada teks contoh di halaman, berita, atau lowongan yang tampil.'
                : count($found).' konten yang tampil masih berisi teks contoh:',
            $found === [] ? PageResource::getUrl('index') : null, $found);
    }

    private static function sampleDocuments(): array
    {
        $found = PlaceholderScanner::documents();
        $places = collect($found)->map(fn (int $count, string $page) => "{$page} ({$count})")->implode(', ');

        return static::item($found === [], 'Judul dokumen contoh',
            $found === [] ? 'Tidak ada dokumen tampil yang berjudul contoh.'
                : array_sum($found)." dokumen yang tampil masih berjudul contoh: {$places}.",
            DocumentGroupResource::getUrl('index'));
    }

    private static function documents(): array
    {
        $total = Document::query()->where('is_active', true)->count();
        $missing = Document::query()->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('file_path')->orWhere('file_path', ''))->count();

        return static::item($missing === 0, 'File dokumen publikasi',
            $missing === 0 ? "Semua {$total} dokumen aktif punya file." : "{$missing} dari {$total} dokumen aktif belum punya file.",
            DocumentGroupResource::getUrl('index'));
    }

    private static function imageAlt(): array
    {
        $images = Media::query()->where('mime', 'like', 'image/%');
        $total = (clone $images)->count();
        $missing = $images->where(fn (Builder $q) => $q->whereNull('alt')->orWhere('alt', ''))->count();

        return static::item($missing === 0, 'Teks alternatif (alt) gambar',
            $missing === 0 ? "Semua {$total} gambar punya teks alt." : "{$missing} dari {$total} gambar belum punya teks alt.",
            MediaResource::getUrl('index'));
    }

    private static function posts(): array
    {
        $published = Post::query()->published()->count();
        $drafts = Post::query()->where('status', 'draft')->count();

        return static::item($published > 0, 'Berita terbit',
            $published > 0 ? "{$published} berita terbit." : "Belum ada berita terbit ({$drafts} draft).",
            PostResource::getUrl('index'));
    }

    private static function contact(): array
    {
        $settings = Setting::query()->pluck('value', 'key');
        $empty = collect(['address' => 'alamat', 'phone' => 'telepon', 'email' => 'email'])
            ->filter(fn (string $label, string $key) => blank($settings[$key] ?? null))->values();

        return static::item($empty->isEmpty(), 'Data kontak',
            $empty->isEmpty() ? 'Alamat, telepon, dan email sudah diisi.' : 'Belum diisi: '.$empty->implode(', ').'.',
            Settings::getUrl());
    }

    private static function whatsapp(): array
    {
        $number = (string) preg_replace('/\D/', '', (string) Setting::query()->where('key', 'whatsapp')->value('value'));
        $sample = in_array($number, self::SAMPLE_WHATSAPP, true);

        return static::item(! $sample, 'Nomor WhatsApp', match (true) {
            $sample => "Masih nomor contoh ({$number}). Pengunjung yang mengklik tombol WhatsApp akan salah sambung.",
            $number === '' => 'Kosong, jadi tombol WhatsApp tidak ditampilkan.',
            default => "Tombol WhatsApp memakai nomor {$number}.",
        }, Settings::getUrl());
    }

    /** Uploaded files are served through the public/storage link (php artisan storage:link). */
    private static function uploads(): array
    {
        $served = realpath(public_path('storage'));
        $ok = $served !== false && $served === realpath(storage_path('app/public'));

        return static::item($ok, 'Gambar dan file unggahan',
            $ok ? 'File yang diunggah bisa dibuka pengunjung.'
                : 'File yang diunggah tidak akan tampil di situs. Minta pengembang memperbaiki tautan public/storage (php artisan storage:link).', null);
    }

    /** Active accounts still using the password the first admin was seeded with (ADMIN_PASSWORD). */
    private static function defaultPassword(): array
    {
        $seeded = (string) config('cms.admin.password');

        // Hash checks are slow, so the result is cached; saving any user bumps the CMS cache version.
        $usernames = $seeded === '' ? [] : Cms::remember('launch.default-password-users', fn () => User::query()
            ->where('is_active', true)->orderBy('username')->get(['username', 'password'])
            ->filter(fn (User $user) => Hash::check($seeded, $user->password))
            ->pluck('username')->values()->all());

        return static::item($usernames === [], 'Password bawaan',
            $usernames === [] ? 'Tidak ada akun aktif yang memakai password bawaan.' : 'Masih memakai password bawaan: '.implode(', ', $usernames).'.',
            UserResource::canAccess() ? UserResource::getUrl('index') : null);
    }

    private static function debug(): array
    {
        $on = (bool) config('app.debug');

        return static::item(! $on, 'Mode debug', $on ? 'APP_DEBUG masih aktif. Matikan di server produksi.' : 'APP_DEBUG mati.', null);
    }

    private static function appUrl(): array
    {
        $url = (string) config('app.url');
        $ok = Str::startsWith($url, 'https://');

        return static::item($ok, 'Alamat situs (APP_URL)',
            $ok ? "APP_URL: {$url}" : "APP_URL belum https ({$url}). Sitemap dan canonical memakai alamat ini.", null);
    }

    /** @param list<array{label: string, url: string}> $links the places to fix, when there are several */
    private static function item(bool $ok, string $label, string $detail, ?string $url, array $links = []): array
    {
        return ['ok' => $ok, 'label' => $label, 'detail' => $detail, 'url' => $url, 'links' => $links];
    }
}
