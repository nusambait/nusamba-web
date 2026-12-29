@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
@php($style = \App\Support\GeneralBlocks::pick($s->text('gaya'), ['ikon', 'foto']))
@php($cards = $s->items('kartu'))
<section id="{{ $section->key }}" class="blk blk-kartu blk-bg-{{ $bg }}">
    <div class="blk-sheet">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        <div class="blk-cards blk-cards-{{ min(max($cards->count(), 1), 4) }} blk-cards-{{ $style }}">
            @foreach($cards as $card)
                <article class="blk-card" data-reveal data-reveal-duration="1000" data-reveal-delay="{{ $loop->index * 100 }}">
                    @if($card->img('i1'))<img class="blk-card-img" src="{{ $card->img('i1') }}" alt="{{ $card->alt('i1') }}" loading="lazy">@endif
                    <div class="blk-card-body">
                        @if($card->text('judul') !== '')<h3 class="blk-card-title">{{ $card->text('judul') }}</h3>@endif
                        @if($card->text('teks') !== '')<p class="blk-card-text">{!! nl2br(e($card->text('teks'))) !!}</p>@endif
                        @if($card->text('tautan_teks') !== '' && $card->href('tautan') !== '#')
                            <a class="blk-link" href="{{ $card->href('tautan') }}">{{ $card->text('tautan_teks') }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
