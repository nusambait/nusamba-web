<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\Post;
use App\Support\MediaStorer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/** Post images uploaded before the media picker are files without a library entry. Adds entries only. */
class RegisterMedia extends Command
{
    protected $signature = 'cms:register-media';

    protected $description = 'Add post images that are not in the media library yet; changes no posts or files';

    public function handle(MediaStorer $store): int
    {
        $paths = Post::query()->whereNotNull('featured_image')->distinct()->pluck('featured_image')
            ->reject(fn (string $path) => $path === '' || Media::query()->where(Media::fromStoragePath($path))->exists());
        [$found, $missing] = $paths->partition(fn (string $path) => Storage::disk('public')->exists($path));

        $found->each(fn (string $path) => Media::query()->create($store->describe($path)));
        $this->info($found->count().' gambar berita ditambahkan ke Media.');
        $missing->each(fn (string $path) => $this->warn("File tidak ditemukan: {$path}"));

        return self::SUCCESS;
    }
}
