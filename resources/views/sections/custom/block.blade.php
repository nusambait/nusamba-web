{{-- The frame keeps positioned elements inside the block, so they cannot cover the header.
     As the first section of a page it starts below the fixed header. --}}
@php($xb = app(\App\Support\CustomBlockRenderer::class)->render($section, $xbPreview ?? null))
@if($xb)
    @pushOnce('block-styles', 'xb-frame')<style>.xb-frame{display:block;position:relative;isolation:isolate;overflow:clip;contain:paint}body.cms-overlap>section.xb-frame:first-of-type{padding-top:var(--header-h)}</style>@endPushOnce
    @if($xb['css'] !== '')
        @pushOnce('block-styles', $xb['class'])<style>{!! $xb['css'] !!}</style>@endPushOnce
    @endif
    <section id="{{ $section->key }}" class="xb-frame">
        <div class="{{ $xb['class'] }}">{!! $xb['html'] !!}</div>
    </section>
@endif
