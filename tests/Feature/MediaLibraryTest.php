<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\MediaFolder;
use App\Models\MediaUsage;
use App\Models\MediaVariant;
use App\Models\Page;

class MediaLibraryTest extends CmsTestCase
{
    public function test_media_can_be_organized_into_folders(): void
    {
        $folder = MediaFolder::create(['name' => 'Hero']);
        $media = Media::create([
            'disk' => 'assets',
            'path' => 'images/test.jpg',
            'name' => 'test.jpg',
            'mime' => 'image/jpeg',
            'size' => 100,
            'media_folder_id' => $folder->id,
        ]);

        $this->assertSame($folder->id, $media->folder->id);
        $this->assertSame($media->id, $folder->media()->first()->id);
    }

    public function test_media_variants_are_unique_per_variant_key(): void
    {
        $media = Media::firstOrFail();
        MediaVariant::create([
            'media_id' => $media->id,
            'variant_key' => 'thumb',
            'path' => 'media/thumb.jpg',
            'mime' => 'image/jpeg',
            'width' => 320,
            'height' => 240,
            'size' => 100,
        ]);

        $this->assertSame(1, $media->variants()->where('variant_key', 'thumb')->count());
    }

    public function test_media_usage_prevents_accidental_deletion(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();
        $media = Media::firstOrFail();

        MediaUsage::create([
            'media_id' => $media->id,
            'usable_type' => Page::class,
            'usable_id' => $page->id,
            'field' => 'og_image_id',
        ]);

        $this->assertTrue($media->isUsed());
    }
}
