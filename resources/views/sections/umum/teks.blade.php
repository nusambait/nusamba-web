@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
@php($align = \App\Support\GeneralBlocks::pick($s->text('rata'), ['kiri', 'tengah']))
<section id="{{ $section->key }}" class="blk blk-teks blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-narrow blk-align-{{ $align }}">
        @if($s->text('judul') !== '')<h2 class="blk-title" data-reveal data-reveal-duration="1000">{{ $s->text('judul') }}</h2>@endif
        @if($s->text('isi') !== '')<div class="blk-rich" data-reveal data-reveal-duration="1000" data-reveal-delay="100">{!! \App\Filament\Concerns\SectionForm::cleanRich($s->text('isi')) !!}</div>@endif
    </div>
</section>
