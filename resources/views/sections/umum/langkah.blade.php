@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
@php($style = \App\Support\GeneralBlocks::pick($s->text('gaya'), ['nomor', 'centang']))
<section id="{{ $section->key }}" class="blk blk-langkah blk-bg-{{ $bg }}">
    <div class="blk-sheet">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        <{{ $style === 'nomor' ? 'ol' : 'ul' }} class="blk-steps blk-steps-{{ $style }}">
            @foreach($s->items('langkah') as $step)
                @continue($step->text('judul') === '')
                <li class="blk-step" data-reveal data-reveal-duration="1000" data-reveal-delay="{{ $loop->index * 100 }}">
                    <span class="blk-step-mark" aria-hidden="true">{{ $style === 'nomor' ? $loop->iteration : '' }}</span>
                    <div class="blk-step-body">
                        <h3 class="blk-step-title">{{ $step->text('judul') }}</h3>
                        @if($step->text('teks') !== '')<p class="blk-step-text">{!! nl2br(e($step->text('teks'))) !!}</p>@endif
                    </div>
                </li>
            @endforeach
        </{{ $style === 'nomor' ? 'ol' : 'ul' }}>
    </div>
</section>
