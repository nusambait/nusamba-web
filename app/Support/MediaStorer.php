<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/** Shrinks oversized uploaded images and collects the metadata stored with a Media row. */
class MediaStorer
{
    private const MIMES = [
        'image' => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'],
        'video' => ['video/mp4' => 'mp4'],
    ];

    public function prepare(string $path): array
    {
        $disk = Storage::disk('public');
        $mime = $disk->mimeType($path);

        if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            // GD needs about 5 bytes per pixel; large photos exceed the usual 128M limit.
            ini_set('memory_limit', '512M');
            $absolute = $disk->path($path);
            $image = (new ImageManager(new Driver))->decodePath($absolute);

            if ($image->width() > config('cms.upload.image_max_width')) {
                $image->scaleDown(width: config('cms.upload.image_max_width'))->save($absolute);
            }
        }

        return $this->describe($path);
    }

    /** The Media row of a file on the public disk. @return array<string, mixed> */
    public function describe(string $path, ?string $name = null): array
    {
        $disk = Storage::disk('public');

        return ['disk' => 'public', 'path' => $path, 'name' => Str::limit($name ?? basename($path), 190, ''), 'mime' => $disk->mimeType($path), 'size' => $disk->size($path)];
    }

    /** Checks and stores a file from the media window; the type is read from its content. @return array<string, mixed> */
    public function upload(UploadedFile $file, string $type): array
    {
        $extension = self::MIMES[$type][$file->getMimeType()]
            ?? throw ValidationException::withMessages(['uploads' => $type === 'video' ? 'bukan video MP4.' : 'bukan gambar JPG, PNG, atau WebP.']);
        $max = (int) config("cms.upload.{$type}_max_kb");

        if ($file->getSize() > $max * 1024) {
            throw ValidationException::withMessages(['uploads' => 'terlalu besar. Paling besar '.intdiv($max, 1024).' MB.']);
        }
        if ($type === 'image' && ! @getimagesize($file->getRealPath())) {
            throw ValidationException::withMessages(['uploads' => 'gambar rusak.']);
        }

        $path = $file->storeAs('media', Str::ulid().'.'.$extension, 'public');

        return ['name' => Str::limit($file->getClientOriginalName(), 190, '')] + $this->prepare($path);
    }
}
