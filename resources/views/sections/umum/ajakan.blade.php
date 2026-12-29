@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['biru', 'abu', 'putih']))
<section id="{{ $section->key }}" class="blk blk-ajakan blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-cta" data-reveal data-reveal-duration="1000">
        <div class="blk-cta-text">
            @if($s->text('judul') !== '')<h2 class="blk-title">{{ $s->text('judul') }}</h2>@endif
            @if($s->text('teks') !== '')<p class="blk-lead">{!! nl2br(e($s->text('teks'))) !!}</p>@endif
        </div>
        <p class="blk-actions">
            @if($s->text('tombol') !== '' && $s->href('tautan') !== '#')<a class="blk-btn" href="{{ $s->href('tautan') }}">{{ $s->text('tombol') }}</a>@endif
            @if($s->text('tombol2') !== '' && $s->href('tautan2') !== '#')<a class="blk-btn blk-btn-outline" href="{{ $s->href('tautan2') }}">{{ $s->text('tombol2') }}</a>@endif
        </p>
    </div>
</section>
