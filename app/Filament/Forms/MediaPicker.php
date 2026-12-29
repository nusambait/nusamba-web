<?php

namespace App\Filament\Forms;

use App\Models\Media;
use Closure;
use Filament\Forms\Components\Field;

/**
 * Chooses a file from the media library (App\Livewire\MediaBrowser). Stores the media ID, or with
 * storePath() its path (Media::storagePath), for columns that hold a path.
 */
class MediaPicker extends Field
{
    protected string $view = 'filament.forms.media-picker';

    protected string $mediaType = 'image';

    protected ?string $fallbackAsset = null;

    protected bool $storesPath = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->live();

        $this->dehydrateStateUsing(function (mixed $state): int|string|null {
            if (! $this->storesPath) {
                return is_numeric($state) ? (int) $state : null;
            }

            // A path that was already stored stays; a new choice arrives as a media ID.
            return is_numeric($state) ? Media::query()->find($state)?->storagePath() : (filled($state) ? (string) $state : null);
        });

        $this->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
            if (blank($value) || ($this->storesPath && $value === $this->getRecord()?->getAttribute($this->getName()))) {
                return;
            }
            if (! is_numeric($value) || ! Media::query()->whereKey($value)->where('mime', 'like', $this->mediaType.'/%')->exists()) {
                $fail('File yang dipilih tidak ada lagi di Media. Pilih file lain.');
            }
        });
    }

    public function video(): static
    {
        $this->mediaType = 'video';

        return $this;
    }

    /** The image in public/assets that the page shows while this field is empty. */
    public function fallbackAsset(?string $path): static
    {
        $this->fallbackAsset = $path;

        return $this;
    }

    public function storePath(): static
    {
        $this->storesPath = true;

        return $this;
    }

    public function getMediaType(): string
    {
        return $this->mediaType;
    }

    /** What the field shows now. @return array{url: string, name: string, chosen: bool}|null */
    public function getPreview(): ?array
    {
        $state = $this->getState();

        if (is_numeric($state) && $media = Media::query()->find($state)) {
            return ['url' => $media->url(), 'name' => (string) $media->name, 'chosen' => true];
        }
        if ($this->storesPath && filled($state) && is_string($state)) {
            return ['url' => Media::urlForStoragePath($state), 'name' => basename($state), 'chosen' => true];
        }

        return $this->fallbackAsset
            ? ['url' => asset('assets/'.$this->fallbackAsset), 'name' => $this->mediaType === 'video' ? 'video bawaan' : 'gambar bawaan', 'chosen' => false]
            : null;
    }
}
