<?php

namespace App\Livewire;

use App\Models\Media;
use App\Support\MediaStorer;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * The media library in a window. One instance is on every admin page; image fields open it with the browser
 * event "nsb-media-open" and get the chosen file back with "nsb-media-chosen" (public/js/admin.js).
 */
class MediaBrowser extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public bool $opened = false;

    #[Locked]
    public string $type = 'image';

    #[Locked]
    public ?int $chosen = null;

    /** @var list<int> uploaded in this window: their alt text is still required, and whoever uploaded them may write it */
    #[Locked]
    public array $added = [];

    public string $search = '';

    /** @var list<mixed> */
    public array $uploads = [];

    public ?string $alt = null;

    public function open(string $type): void
    {
        Gate::authorize('viewAny', Media::class);

        $this->type = $type === 'video' ? 'video' : 'image';
        $this->opened = true;
        $this->reset('search', 'uploads', 'chosen', 'alt');
        $this->resetPage();
        $this->resetErrorBag();
    }

    public function choose(int $id): void
    {
        $this->saveAlt();
        $this->select(Media::query()->find($id));
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedUploads(MediaStorer $store): void
    {
        Gate::authorize('create', Media::class);
        $this->saveAlt();
        $this->resetErrorBag();

        foreach ($this->uploads as $file) {
            try {
                $media = Media::query()->create($store->upload($file, $this->type));
                $this->added[] = $media->id;
                $this->select($media);
            } catch (ValidationException $e) {
                $this->addError('uploads', $file->getClientOriginalName().': '.$e->getMessage());
            }
        }

        $this->uploads = [];
        $this->search = '';
        $this->resetPage();
    }

    public function use(): void
    {
        $media = $this->current();

        if ($media === null) {
            return;
        }

        $this->saveAlt();

        if ($this->needsAlt($media) && blank($this->alt)) {
            $this->addError('alt', 'Isi teks alternatif dulu, satu kalimat pendek tentang isi gambarnya.');

            return;
        }

        $this->dispatch('nsb-media-result', id: $media->id);
        $this->opened = false;
    }

    public function close(): void
    {
        $this->saveAlt();
        $this->opened = false;
    }

    public function render(): View
    {
        $term = '%'.addcslashes(trim($this->search), '%_\\').'%';

        return view('livewire.media-browser', [
            'files' => $this->opened
                ? Media::query()
                    ->where('mime', 'like', $this->type.'/%')
                    ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($q) => $q
                        ->whereLike('name', $term)->orWhereLike('title', $term)->orWhereLike('alt', $term)))
                    ->latest('id')
                    ->simplePaginate(24)
                : null,
            'current' => $current = $this->opened ? $this->current() : null,
            'canEditAlt' => $current !== null && $this->canEditAlt($current),
        ]);
    }

    private function current(): ?Media
    {
        return $this->chosen ? Media::query()->where('mime', 'like', $this->type.'/%')->find($this->chosen) : null;
    }

    private function select(?Media $media): void
    {
        $this->chosen = $media?->id;
        $this->alt = $media?->alt;
        $this->resetErrorBag('alt');
    }

    private function needsAlt(Media $media): bool
    {
        return $media->isImage() && in_array($media->id, $this->added, true);
    }

    private function canEditAlt(Media $media): bool
    {
        return in_array($media->id, $this->added, true) || Gate::allows('update', $media);
    }

    private function saveAlt(): void
    {
        $media = $this->current();

        if ($media === null || ! $this->canEditAlt($media)) {
            return;
        }

        $this->validate(['alt' => ['nullable', 'string', 'max:190']], attributes: ['alt' => 'teks alternatif']);
        $media->fill(['alt' => trim((string) $this->alt) ?: null]);

        if ($media->isDirty()) {
            $media->save();
        }
    }
}
