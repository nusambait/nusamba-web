@php
    use App\Filament\Resources\PageResource;
    $first = $blocks[0]['key'] ?? null;
    $last = $blocks === [] ? null : $blocks[count($blocks) - 1]['key'];
@endphp
{{-- Visual page editor (EditPageContent). Browser part: nsbPageEditor in public/js/admin.js. --}}
<div class="nsb-editor" wire:ignore.self x-data="nsbPageEditor" x-bind:data-pane="pane"
    x-on:nsb-page-changed.window="refresh()" x-on:keydown.window="shortcut($event)">

    <header class="nsb-bar">
        <a class="nsb-icon-btn" href="{{ PageResource::getUrl('index') }}" x-on:click.prevent="leave($el.href)" aria-label="Kembali ke daftar halaman" title="Kembali ke daftar halaman">@svg('heroicon-o-arrow-left')</a>
        <div class="nsb-bar-title">
            <h1>{{ $page->title }}</h1>
            @if (! $page->is_active)<span class="nsb-state">Disembunyikan</span>@endif
            <span @class(['nsb-state', 'is-draft' => $hasDraft, 'is-live' => ! $hasDraft])>{{ $hasDraft ? 'Ada perubahan belum terbit' : 'Sama dengan situs' }}</span>
            <span class="nsb-saved" role="status">
                <span x-show="saving || dirty" x-cloak>Menyimpan…</span>
                <span x-show="! saving && ! dirty">{{ $invalid ? 'Belum tersimpan: periksa isian bertanda merah' : ($hasDraft ? 'Draf tersimpan' : '') }}</span>
            </span>
        </div>
        <div class="nsb-bar-tools">
            <button type="button" class="nsb-icon-btn" x-on:click="act('undo')" @disabled(! $steps['undo']) aria-label="Urungkan" title="Urungkan">@svg('heroicon-o-arrow-uturn-left')</button>
            <button type="button" class="nsb-icon-btn" x-on:click="act('redo')" @disabled(! $steps['redo']) aria-label="Ulangi" title="Ulangi">@svg('heroicon-o-arrow-uturn-right')</button>
            <div class="nsb-switch" role="group" aria-label="Ukuran layar">
                @foreach (['desktop' => ['Komputer', 'heroicon-o-computer-desktop'], 'tablet' => ['Tablet', 'heroicon-o-device-tablet'], 'phone' => ['Ponsel', 'heroicon-o-device-phone-mobile']] as $device => [$label, $icon])
                    <button type="button" x-on:click="device = '{{ $device }}'; pane = 'preview'" x-bind:aria-pressed="(device === '{{ $device }}').toString()" aria-label="{{ $label }}" title="{{ $label }}">@svg($icon)</button>
                @endforeach
            </div>
            <a class="nsb-btn" href="{{ PageResource::getUrl('edit', ['record' => $page]) }}" x-on:click.prevent="leave($el.href)">@svg('heroicon-o-cog-6-tooth') Pengaturan halaman</a>
            <button type="button" class="nsb-btn" x-on:click="openPreview()">@svg('heroicon-o-eye') Pratinjau</button>
            <button type="button" class="nsb-btn nsb-btn-primary" x-on:click="act('mountAction', 'publish')" @disabled(! $hasDraft) x-bind:disabled="! dirty && ! saving && @js(! $hasDraft)">Terbitkan</button>
        </div>
    </header>

    @if ($conflict)
        <div class="nsb-conflict" role="alert">
            <p>Halaman ini baru saja diubah di jendela lain atau oleh pengguna lain. Perubahan terakhir Anda belum tersimpan.</p>
            <button type="button" class="nsb-btn" x-on:click="discardInput(); $wire.reload()">Muat versi terbaru</button>
        </div>
    @endif

    <nav class="nsb-panes" aria-label="Bagian editor">
        @foreach (['list' => 'Susunan', 'preview' => 'Tampilan', 'form' => 'Isi'] as $pane => $label)
            <button type="button" x-on:click="pane = '{{ $pane }}'" x-bind:aria-pressed="(pane === '{{ $pane }}').toString()">{{ $label }}</button>
        @endforeach
    </nav>

    <div class="nsb-work">
        <section class="nsb-list" aria-label="Susunan halaman">
            <ol x-ref="list" x-sortable x-on:end.stop="act('sort', $event.target.sortable.toArray())">
                @foreach ($blocks as $block)
                    <li wire:key="block-{{ $block['key'] }}" x-sortable-item="{{ $block['key'] }}" data-key="{{ $block['key'] }}" @class(['nsb-row', 'is-current' => $block['key'] === $selected, 'is-off' => ! $block['visible']])>
                        <span class="nsb-grip" x-sortable-handle title="Tarik untuk memindahkan">@svg('heroicon-m-bars-2')</span>
                        <button type="button" class="nsb-row-main" x-on:click="pick(@js($block['key']))" @if ($block['key'] === $selected) aria-current="true" @endif>
                            <strong>{{ $block['name'] }}</strong>
                            @if ($block['summary'] !== '')<small>{{ $block['summary'] }}</small>@endif
                            @unless ($block['visible'])<em>Disembunyikan</em>@endunless
                        </button>
                    </li>
                @endforeach
            </ol>
            @if ($blocks === [])<p class="nsb-empty">Halaman ini masih kosong. Tambahkan blok pertama.</p>@endif
            <button type="button" class="nsb-btn nsb-add" x-on:click="openInserter()">@svg('heroicon-o-plus') Tambah blok</button>
        </section>

        <section class="nsb-stage" aria-label="Tampilan halaman" x-ref="stage" wire:ignore>
            {{-- Two frames: the next version loads behind the one on screen, so the page does not flash. --}}
            <iframe title="Tampilan halaman" x-on:load="loaded($el)" x-bind:style="frameStyle"></iframe>
            <iframe title="Tampilan halaman" x-on:load="loaded($el)" x-bind:style="frameStyle"></iframe>
        </section>

        <section class="nsb-form" aria-label="Isi">
            <div class="nsb-tabs" role="tablist" aria-label="Isi dan riwayat">
                <button type="button" role="tab" id="nsb-tab-block" aria-controls="nsb-panel-block" x-on:click="tab = 'block'" x-bind:aria-selected="(tab === 'block').toString()">Blok</button>
                <button type="button" role="tab" id="nsb-tab-history" aria-controls="nsb-panel-history" x-on:click="tab = 'history'" x-bind:aria-selected="(tab === 'history').toString()">Riwayat</button>
            </div>

            <div role="tabpanel" id="nsb-panel-block" aria-labelledby="nsb-tab-block" x-show="tab === 'block'">
                @if ($current)
                    <div class="nsb-block-head">
                        <h2>{{ $current['name'] }}</h2>
                        @unless ($current['visible'])<p class="nsb-hint">Blok ini disembunyikan, jadi tidak ada di tampilan halaman.</p>@endunless
                        <div class="nsb-block-tools">
                            <button type="button" class="nsb-icon-btn" x-on:click="act('move', @js($current['key']), -1)" @disabled($first === $current['key']) aria-label="Pindah ke atas" title="Pindah ke atas">@svg('heroicon-o-arrow-up')</button>
                            <button type="button" class="nsb-icon-btn" x-on:click="act('move', @js($current['key']), 1)" @disabled($last === $current['key']) aria-label="Pindah ke bawah" title="Pindah ke bawah">@svg('heroicon-o-arrow-down')</button>
                            <button type="button" class="nsb-icon-btn" x-on:click="act('toggleVisible', @js($current['key']))" aria-label="{{ $current['visible'] ? 'Sembunyikan blok' : 'Tampilkan blok' }}" title="{{ $current['visible'] ? 'Sembunyikan blok' : 'Tampilkan blok' }}">@svg($current['visible'] ? 'heroicon-o-eye' : 'heroicon-o-eye-slash')</button>
                            <button type="button" class="nsb-icon-btn" x-on:click="act('duplicate', @js($current['key']))" aria-label="Duplikat blok" title="Duplikat blok">@svg('heroicon-o-document-duplicate')</button>
                            <button type="button" class="nsb-icon-btn is-danger" x-on:click="act('remove', @js($current['key']))" aria-label="Hapus blok" title="Hapus blok">@svg('heroicon-o-trash')</button>
                        </div>
                    </div>
                    <div wire:key="form-{{ $selected }}-{{ $formVersion }}" x-on:input="touched()" x-on:change="touched()">
                        {{ $this->blockForm }}
                    </div>
                @else
                    <p class="nsb-empty">Belum ada blok. Klik "Tambah blok" di daftar susunan.</p>
                @endif
            </div>

            <div role="tabpanel" id="nsb-panel-history" aria-labelledby="nsb-tab-history" x-show="tab === 'history'" x-cloak>
                @if ($hasDraft)
                    <p class="nsb-hint">Ada perubahan yang belum dilihat pengunjung.</p>
                    <button type="button" class="nsb-btn nsb-wide" x-on:click="act('mountAction', 'discard')">Buang perubahan</button>
                @endif
                @if ($revisions->isEmpty())
                    <p class="nsb-empty">Belum ada versi. Setiap kali halaman diterbitkan, versinya tersimpan di sini (25 terakhir).</p>
                @else
                    <ul class="nsb-revisions">
                        @foreach ($revisions as $revision)
                            <li wire:key="revision-{{ $revision->id }}">
                                <div><strong>{{ $revision->created_at?->translatedFormat('d M Y, H:i') }}</strong><small>{{ implode(' · ', array_filter([$revision->label, $revision->creator?->name])) }}</small></div>
                                <button type="button" class="nsb-btn" x-on:click="act('mountAction', 'restore', { revision: {{ $revision->id }} })" aria-label="Pulihkan versi {{ $revision->created_at?->translatedFormat('d M Y, H:i') }}">Pulihkan</button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>

    <dialog class="nsb-dialog nsb-inserter" x-ref="inserter" wire:ignore aria-labelledby="nsb-inserter-title">
        <div class="nsb-dialog-head">
            <h2 id="nsb-inserter-title">Tambah blok</h2>
            <button type="button" class="nsb-btn nsb-btn-plain" x-on:click="$refs.inserter.close()">Tutup</button>
        </div>
        <label class="nsb-inserter-search"><span class="nsb-sr">Cari blok</span><input type="search" class="nsb-input" x-model="query" x-ref="query" placeholder="Cari blok, misalnya gambar atau pertanyaan"></label>
        <div class="nsb-inserter-body">
            @foreach ($choices as $group => $definitions)
                <section x-show="matches(@js(mb_strtolower(collect($definitions)->map(fn ($d) => implode(' ', $d))->implode(' | '))))">
                    <h3>{{ $group }}</h3>
                    <ul>
                        @foreach ($definitions as $id => $definition)
                            <li x-show="matches(@js(mb_strtolower(implode(' ', $definition))))">
                                <button type="button" x-on:click="insert({{ $id }})"><strong>{{ $definition['name'] }}</strong><small>{{ $definition['description'] }}</small></button>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    </dialog>

    <x-filament-actions::modals />
</div>
