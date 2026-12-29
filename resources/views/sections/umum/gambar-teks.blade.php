@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
@php($side = \App\Support\GeneralBlocks::pick($s->text('posisi'), ['kiri', 'kanan']))
@php($img = $s->img('i1'))
<section id="{{ $section->key }}" class="blk blk-gambar-teks blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-split blk-image-{{ $side }}{{ $img ? '' : ' blk-split-noimage' }}">
        @if($img)
            <div class="blk-split-media {{ $side === 'kiri' ? 'blk-from-left' : 'blk-from-right' }}" data-reveal data-reveal-duration="1000">
                <img class="blk-split-img" src="{{ $img }}" alt="{{ $s->alt('i1') }}" loading="lazy">
            </div>
        @endif
        <div class="blk-split-body {{ $side === 'kiri' ? 'blk-from-right' : 'blk-from-left' }}" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
            @if($s->text('judul') !== '')<h2 class="blk-title">{{ $s->text('judul') }}</h2>@endif
            @if($s->text('isi') !== '')<div class="blk-rich">{!! \App\Filament\Concerns\SectionForm::cleanRich($s->text('isi')) !!}</div>@endif
            @if($s->text('tombol') !== '' && $s->href('tautan') !== '#')
                <p class="blk-actions"><a class="blk-btn" href="{{ $s->href('tautan') }}">{{ $s->text('tombol') }}</a></p>
            @endif
        </div>
    </div>
</section>
