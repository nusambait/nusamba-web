<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use App\Support\Cms;
use App\Support\MediaUsageMap;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use TracksCmsChanges;

    protected $table = 'media';

    protected $guarded = [];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'media_folder_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MediaVariant::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MediaUsage::class);
    }

    protected static function booted(): void
    {
        // Content that shows this file would lose it, so a used file is never deleted, whoever asks.
        static::deleting(function (self $media) {
            MediaUsageMap::forget();

            return $media->isUsed() ? false : null;
        });
        // Original template assets stay on disk; only uploads are removed.
        static::deleted(fn (self $m) => $m->disk === 'public' ? Storage::disk('public')->delete($m->path) : null);
    }

    /**
     * Only disk, path and alt go into the shared cache. URLs are built per request,
     * so each visitor gets the host they used (www or not, LAN IP, another port).
     *
     * @return array<int, array{url: string, alt: ?string}>
     */
    public static function map(): array
    {
        return once(function () {
            $paths = Cms::remember('media.paths', fn () => static::query()->get(['id', 'disk', 'path', 'alt'])
                ->mapWithKeys(fn (self $m) => [$m->id => ['disk' => $m->disk, 'path' => $m->path, 'alt' => $m->alt]])
                ->all());

            return array_map(
                fn (array $m) => ['url' => static::urlFor($m['disk'], $m['path']), 'alt' => $m['alt']],
                $paths,
            );
        });
    }

    public static function resolveUrl(mixed $id): ?string
    {
        return is_numeric($id) ? (static::map()[(int) $id]['url'] ?? null) : null;
    }

    public static function resolveAlt(mixed $id): ?string
    {
        return is_numeric($id) ? (static::map()[(int) $id]['alt'] ?? null) : null;
    }

    public function url(): string
    {
        return static::urlFor($this->disk, $this->path);
    }

    private static function urlFor(string $disk, string $path): string
    {
        return $disk === 'assets' ? asset('assets/'.$path) : Storage::disk($disk)->url($path);
    }

    /** One string for columns that hold a path (posts.featured_image): "assets/…" is public/assets, the rest the public disk. */
    public function storagePath(): string
    {
        return $this->disk === 'assets' ? 'assets/'.$this->path : $this->path;
    }

    /** @return array{disk: string, path: string} */
    public static function fromStoragePath(string $path): array
    {
        return str_starts_with($path, 'assets/')
            ? ['disk' => 'assets', 'path' => substr($path, strlen('assets/'))]
            : ['disk' => 'public', 'path' => $path];
    }

    public static function urlForStoragePath(string $path): string
    {
        ['disk' => $disk, 'path' => $path] = static::fromStoragePath($path);

        return static::urlFor($disk, $path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    /** Referenced by a section, repeater item, page OG image, post, the logo setting, or a recorded usage row. */
    public function isUsed(): bool
    {
        return $this->usedIn() !== [] || $this->usages()->exists();
    }

    /** @return list<string> readable places, worked out from the content (includes the logo setting) */
    public function usedIn(): array
    {
        return MediaUsageMap::for($this->id);
    }
}
