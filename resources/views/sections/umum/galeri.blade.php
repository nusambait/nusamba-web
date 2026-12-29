@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
<section id="{{ $section->key }}" class="blk blk-galeri blk-bg-{{ $bg }}">
    <div class="blk-sheet">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        <div class="blk-gallery">
            @foreach($s->items('foto') as $photo)
                @continue(! $photo->img('i1'))
                <figure class="blk-gallery-item" data-reveal data-reveal-duration="1000" data-reveal-delay="{{ ($loop->index % 4) * 100 }}">
                    <img class="blk-gallery-img" src="{{ $photo->img('i1') }}" alt="{{ $photo->alt('i1', $photo->text('keterangan')) }}" loading="lazy">
                    @if($photo->text('keterangan') !== '')<figcaption class="blk-gallery-caption">{{ $photo->text('keterangan') }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    </div>
</section>
