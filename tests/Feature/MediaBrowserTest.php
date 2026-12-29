<?php

namespace Tests\Feature;

use App\Filament\Pages\Settings;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Livewire\MediaBrowser;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/** One media window behind every image field, posts included. */
class MediaBrowserTest extends CmsTestCase
{
    private function author(): User
    {
        return User::create(['name' => 'Penulis', 'username' => 'penulis', 'email' => 'penulis@example.com', 'password' => 'Secret!2026', 'role' => 'author']);
    }

    private function media(array $attributes = []): Media
    {
        return Media::create($attributes + ['disk' => 'assets', 'path' => 'images/pilihan.png', 'name' => 'pilihan.png', 'mime' => 'image/png', 'size' => 1]);
    }

    public function test_window_lists_images_searches_and_escapes_names(): void
    {
        $this->actingAs($this->admin());
        $this->media(['name' => '<b>logo</b>.png', 'path' => 'images/x.png']);
        $this->media(['alt' => 'Gedung kantor pusat']);
        $video = Media::where('mime', 'like', 'video/%')->firstOrFail();

        Livewire::test(MediaBrowser::class)->assertDontSee('pilihan.png')
            ->call('open', 'image')
            ->assertSeeHtml('&lt;b&gt;logo&lt;/b&gt;.png')->assertDontSeeHtml('<b>logo</b>')
            ->assertSee('pilihan.png')->assertDontSee($video->name)
            ->set('search', 'kantor pusat')->assertSee('pilihan.png')->assertDontSeeHtml('&lt;b&gt;logo')
            ->set('search', '%')->assertSee('Tidak ada file yang cocok.')
            ->call('open', 'video')->assertSee($video->name)->assertDontSee('pilihan.png');
    }

    public function test_uploaded_image_needs_alt_text_before_it_is_used(): void
    {
        $this->actingAs($this->admin());

        $window = Livewire::test(MediaBrowser::class)->call('open', 'image')
            ->set('uploads', [UploadedFile::fake()->image('Logo Baru.png', 300, 100)])
            ->assertHasNoErrors();
        $media = Media::latest('id')->firstOrFail();
        $this->assertSame(['Logo Baru.png', 'public', 'image/png'], [$media->name, $media->disk, $media->mime]);
        Storage::disk('public')->assertExists($media->path);

        $window->call('use')->assertHasErrors('alt')->assertNotDispatched('nsb-media-result')
            ->set('alt', 'Logo BPR Nusamba')->call('use')->assertDispatched('nsb-media-result', id: $media->id);
        $this->assertSame('Logo BPR Nusamba', $media->fresh()->alt);

        Livewire::test(Settings::class)->set('data.logo_media_id', $media->id)
            ->assertSeeHtml('alt="Pratinjau Logo Baru.png"')
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame(['Pengaturan Situs › Logo'], $media->fresh()->usedIn());
    }

    public function test_only_real_images_of_a_sane_size_are_stored(): void
    {
        $this->actingAs($this->admin());
        $before = Media::count();
        $max = config('cms.upload.image_max_kb');

        foreach ([
            UploadedFile::fake()->createWithContent('foto.jpg', '<?php echo 1;'),
            UploadedFile::fake()->createWithContent('gambar.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>1</script></svg>'),
            UploadedFile::fake()->image('besar.jpg', 10, 10)->size($max + 1),
        ] as $file) {
            Livewire::test(MediaBrowser::class)->call('open', 'image')->set('uploads', [$file])->assertHasErrors('uploads');
        }

        $this->assertSame($before, Media::count());
        $this->assertSame([], Storage::disk('public')->files('media'));
    }

    public function test_author_describes_own_upload_but_not_existing_images(): void
    {
        $existing = $this->media(['alt' => 'Asli']);
        $this->actingAs($this->author());

        $window = Livewire::test(MediaBrowser::class)->call('open', 'image')
            ->call('choose', $existing->id)->assertSee('Teks alternatif: Asli')
            ->set('alt', 'Diubah')->call('use')->assertDispatched('nsb-media-result', id: $existing->id);
        $this->assertSame('Asli', $existing->fresh()->alt);

        $window->call('open', 'image')->set('uploads', [UploadedFile::fake()->image('a.png', 20, 20)])->set('alt', 'Punya saya')->call('use');
        $this->assertSame('Punya saya', Media::latest('id')->first()->alt);
    }

    public function test_window_is_closed_to_people_without_a_role(): void
    {
        $guest = User::create(['name' => 'Tamu', 'username' => 'tamu', 'email' => 'tamu@example.com', 'password' => 'Secret!2026', 'role' => 'pengunjung']);
        $this->actingAs($guest);

        Livewire::test(MediaBrowser::class)->call('open', 'image')->assertForbidden();
    }

    public function test_post_image_comes_from_the_library_and_counts_as_used(): void
    {
        $this->actingAs($this->author());
        $media = $this->media();

        Livewire::test(CreatePost::class)
            ->fillForm(['title' => 'Bergambar', 'slug' => 'bergambar'])
            ->set('data.featured_image', $media->id)
            ->call('create')->assertHasNoFormErrors();

        $post = Post::where('slug', 'bergambar')->firstOrFail();
        $this->assertSame('assets/images/pilihan.png', $post->featured_image);
        $this->assertSame($media->url(), $post->imageUrl());
        $this->assertSame(['Berita › Bergambar'], $media->usedIn());

        // Whoever asks, a used file stays.
        $this->assertFalse($media->delete());
        $this->assertModelExists($media);
        $post->delete();
        $this->assertTrue($media->delete());
    }

    public function test_post_image_stored_before_the_library_is_kept_and_can_be_registered(): void
    {
        $this->actingAs($this->editor());
        $post = Post::query()->whereNotNull('featured_image')->firstOrFail();
        $path = $post->featured_image;

        Livewire::test(EditPost::class, ['record' => $post->id])
            ->assertSeeHtml('alt="Pratinjau '.basename($path).'"')
            ->fillForm(['title' => 'Judul baru'])->call('save')->assertHasNoFormErrors();
        $this->assertSame($path, $post->fresh()->featured_image);

        // A path typed in by hand is not accepted.
        Livewire::test(EditPost::class, ['record' => $post->id])
            ->set('data.featured_image', '../../.env')->call('save')->assertHasFormErrors(['featured_image']);

        $files = Post::query()->whereNotNull('featured_image')->distinct()->count('featured_image');
        $before = Media::count();
        $this->artisan('cms:register-media')->assertSuccessful();
        $this->artisan('cms:register-media')->assertSuccessful();
        $this->assertSame($before + $files, Media::count());
        $this->assertContains('Berita › Judul baru', Media::where('path', $path)->firstOrFail()->usedIn());
        $this->assertSame($path, $post->fresh()->featured_image);
    }
}
