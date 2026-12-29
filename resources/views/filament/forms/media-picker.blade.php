@php
    $preview = $getPreview();
    $video = $getMediaType() === 'video';
    $chosen = $preview['chosen'] ?? false;
@endphp
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div class="nsb-picker" x-data="nsbMediaPicker(@js($getStatePath()), @js($getMediaType()))" x-on:nsb-media-chosen.window="chosen($event.detail)">
        @if ($preview && ! $video)
            <img src="{{ $preview['url'] }}" alt="Pratinjau {{ $preview['name'] }}" loading="lazy" decoding="async">
        @endif
        @if ($preview)
            <p class="nsb-picker-name">{{ $preview['name'] }}</p>
        @endif
        @unless ($isDisabled())
            <div class="nsb-picker-tools">
                <button type="button" id="{{ $getId() }}" class="nsb-btn" x-on:click="browse()" aria-label="Pilih dari pustaka: {{ strip_tags((string) $getLabel()) }}">
                    @svg($video ? 'heroicon-o-film' : 'heroicon-o-photo') Pilih dari pustaka
                </button>
                @if ($chosen)
                    <button type="button" class="nsb-btn nsb-btn-plain" x-on:click="save(null)" aria-label="Kosongkan {{ strip_tags((string) $getLabel()) }}">Kosongkan</button>
                @endif
            </div>
        @endunless
    </div>
</x-dynamic-component>
