@extends($layout)

@section('content')
@php($pageSource = \App\Support\BlockStyle::pageSource($page))
@foreach($page->sections as $section)
    @php($s = $section->slots())
    @php($bg = $s->bgCss($section->schema['fields'] ?? []))
    @if($bg)<style>{!! $bg !!}</style>@endif
    {{-- Same as @include, plus a data-style attribute on the section's root (App\Support\BlockStyle). --}}
    @php([$sectionHtml, $styleKey] = \App\Support\BlockStyle::mark(
        $__env->make($sectionViews[$section->id], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1, 'sectionHtml' => 1, 'styleKey' => 1]))->render(),
        \App\Support\BlockStyle::sourceFor($section, $page),
    ))
    {{-- A page without a stylesheet of its own (created in the admin) loads every section's file. --}}
    @if($styleKey && (! $pageSource || ! str_starts_with($styleKey, $pageSource.'-s')) && ($sheet = \App\Support\BlockStyle::sectionStylesheet($styleKey)))
        @pushOnce('block-styles', $sheet)<link rel="stylesheet" href="{{ asset($sheet) }}" media="screen">@endPushOnce
    @endif
    {{-- General blocks share one stylesheet; pages without them load nothing extra. --}}
    @if(\App\Support\GeneralBlocks::isGeneral($section->view))
        @pushOnce('block-styles', 'css/blocks.css')<link rel="stylesheet" href="{{ asset('css/blocks.css') }}" media="screen">@endPushOnce
    @endif
    {!! $sectionHtml !!}
@endforeach
@endsection
