{{-- The real page (saved content) in a frame, at desktop, tablet or phone width. --}}
<div x-data="{ width: '100%' }">
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem">
        @foreach (['100%' => 'Desktop', '768px' => 'Tablet', '390px' => 'HP'] as $width => $label)
            <x-filament::button size="sm" color="gray" x-on:click="width = '{{ $width }}'"
                x-bind:style="width === '{{ $width }}' ? 'box-shadow: 0 0 0 2px #1b75bc; background-color: #e8f1f9; color: #0f4c81' : ''" x-bind:aria-pressed="(width === '{{ $width }}').toString()">
                {{ $label }}
            </x-filament::button>
        @endforeach
        <x-filament::link :href="$url" target="_blank" style="margin-inline-start: auto">Buka di tab baru</x-filament::link>
    </div>
    <div style="display: flex; justify-content: center; background: #f3f4f6; border-radius: 0.5rem; padding: 0.5rem">
        <iframe src="{{ $url }}" title="Pratinjau halaman" loading="lazy"
            x-bind:style="'width:' + width + ';max-width:100%;height:70vh;border:0;background:#fff;border-radius:0.25rem'"></iframe>
    </div>
    <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #6b7280">Pratinjau menampilkan isi yang sudah disimpan, termasuk draf yang belum terbit.</p>
</div>
