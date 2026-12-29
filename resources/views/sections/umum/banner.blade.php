@php($img = $s->img('i1'))
<section id="{{ $section->key }}" class="blk blk-banner">
    <div class="blk-banner-image{{ $img ? '' : ' blk-banner-plain' }}" @if($img) style="--blk-banner: url('{{ $img }}')" role="img" aria-label="{{ $s->alt('i1', $s->text('judul')) }}" @endif>
        @if($s->text('judul') !== '' || $s->text('subjudul') !== '')
            <div class="blk-sheet blk-banner-text" data-reveal data-reveal-duration="1000">
                @if($s->text('judul') !== '')<h1 class="blk-banner-title">{{ $s->text('judul') }}</h1>@endif
                @if($s->text('subjudul') !== '')<p class="blk-banner-sub">{!! nl2br(e($s->text('subjudul'))) !!}</p>@endif
            </div>
        @endif
    </div>
</section>
