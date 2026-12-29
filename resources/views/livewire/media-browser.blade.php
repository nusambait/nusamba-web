<div x-data="nsbMediaBrowser" x-on:nsb-media-open.window="open($event.detail)" x-on:nsb-media-result.window="chosen($event.detail.id)">
    <dialog class="nsb-dialog" x-ref="dialog" wire:ignore.self aria-labelledby="nsb-media-title" x-on:cancel="$wire.close()">
        @if ($opened)
            <header class="nsb-dialog-head">
                <h2 id="nsb-media-title">{{ $type === 'video' ? 'Pilih video' : 'Pilih gambar' }}</h2>
                <button type="button" class="nsb-btn nsb-btn-plain" x-on:click="close()" aria-label="Tutup">@svg('heroicon-o-x-mark')</button>
            </header>
            <div class="nsb-media-tools">
                <label class="nsb-media-search"><span class="nsb-sr">Cari file</span>
                    <input type="search" class="nsb-input" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau teks alternatif"></label>
                @can('create', App\Models\Media::class)
                    <label class="nsb-btn nsb-btn-primary">@svg('heroicon-o-arrow-up-tray') Unggah {{ $type === 'video' ? 'video' : 'gambar' }}
                        <input type="file" class="nsb-sr" multiple wire:model="uploads" accept="{{ $type === 'video' ? 'video/mp4' : 'image/jpeg,image/png,image/webp' }}"></label>
                    <p class="nsb-hint">{{ $type === 'video' ? 'MP4' : 'JPG, PNG, atau WebP' }}, paling besar {{ (int) (config('cms.upload.'.$type.'_max_kb') / 1024) }} MB.</p>
                @endcan
            </div>
            <p class="nsb-media-status" wire:loading wire:target="uploads" role="status">Mengunggah…</p>
            @if ($errors->has('uploads') || $errors->has('uploads.*'))
                <ul class="nsb-errors" role="alert">
                    @foreach ([...$errors->get('uploads'), ...Illuminate\Support\Arr::flatten($errors->get('uploads.*'))] as $message)<li>{{ $message }}</li>@endforeach
                </ul>
            @endif
            <div class="nsb-media-body">
                <div class="nsb-media-list">
                    <ul class="nsb-media-grid">
                        @forelse ($files as $file)
                            <li wire:key="media-{{ $file->id }}">
                                <button type="button" wire:click="choose({{ $file->id }})" aria-pressed="{{ $file->id === $chosen ? 'true' : 'false' }}" title="{{ $file->name }}">
                                    @if ($file->isImage())<img src="{{ $file->url() }}" alt="{{ $file->alt }}" loading="lazy" decoding="async">
                                    @else<span class="nsb-media-video">@svg('heroicon-o-film')</span>@endif
                                    <span class="nsb-media-name">{{ $file->name }}</span>
                                </button>
                            </li>
                        @empty
                            <li class="nsb-hint">{{ trim($search) === '' ? 'Belum ada file. Unggah file pertama Anda.' : 'Tidak ada file yang cocok.' }}</li>
                        @endforelse
                    </ul>
                    @if ($files->hasPages())
                        <nav class="nsb-media-pages" aria-label="Halaman media">
                            <button type="button" class="nsb-btn" wire:click="previousPage" @disabled($files->onFirstPage())>Sebelumnya</button>
                            <span>Halaman {{ $files->currentPage() }}</span>
                            <button type="button" class="nsb-btn" wire:click="nextPage" @disabled(! $files->hasMorePages())>Berikutnya</button>
                        </nav>
                    @endif
                </div>
                <aside class="nsb-media-info" aria-label="Rincian file">
                    @if ($current)
                        @if ($current->isImage())<img src="{{ $current->url() }}" alt="">@endif
                        <p><strong>{{ $current->name }}</strong><br>{{ Illuminate\Support\Number::fileSize((int) $current->size) }}</p>
                        @if ($current->isImage())
                            @if ($canEditAlt)
                                <label>Teks alternatif <input type="text" class="nsb-input" wire:model="alt" maxlength="190" aria-describedby="nsb-alt-hint"></label>
                                @error('alt')<p class="nsb-errors" role="alert">{{ $message }}</p>@enderror
                                <p class="nsb-hint" id="nsb-alt-hint">Jelaskan isi gambar dalam satu kalimat pendek, untuk pembaca layar dan SEO.</p>
                            @else
                                <p>Teks alternatif: {{ $current->alt ?: 'belum diisi' }}</p>
                            @endif
                        @endif
                        <p class="nsb-hint">{{ ($places = $current->usedIn()) ? 'Dipakai di: '.implode('; ', array_slice($places, 0, 5)).(count($places) > 5 ? '; …' : '') : 'Belum dipakai.' }}</p>
                    @else
                        <p class="nsb-hint">Klik satu file untuk melihat rinciannya.</p>
                    @endif
                </aside>
            </div>
            <footer class="nsb-dialog-foot">
                <button type="button" class="nsb-btn" x-on:click="close()">Batal</button>
                <button type="button" class="nsb-btn nsb-btn-primary" wire:click="use" @disabled(! $current)>Pakai</button>
            </footer>
        @endif
    </dialog>
</div>
