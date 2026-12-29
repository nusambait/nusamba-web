@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
@php($youtube = \App\Support\GeneralBlocks::youtubeId($s->text('youtube')))
@php($file = $youtube ? null : $s->img('v1'))
<section id="{{ $section->key }}" class="blk blk-video blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-narrow">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        @if($youtube || $file)
            <div class="blk-video-frame" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
                @if($youtube)
                    <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtube }}" title="{{ $s->text('judul') ?: 'Video' }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                @else
                    <video src="{{ $file }}" controls preload="metadata"></video>
                @endif
            </div>
        @endif
    </div>
</section>
