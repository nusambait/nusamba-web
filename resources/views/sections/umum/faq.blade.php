@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
<section id="{{ $section->key }}" class="blk blk-faq blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-narrow">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        <div class="blk-faq-list" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
            @foreach($s->items('tanya') as $row)
                @continue($row->text('pertanyaan') === '')
                <details class="blk-faq-item">
                    <summary class="blk-faq-q">{{ $row->text('pertanyaan') }}</summary>
                    <div class="blk-rich blk-faq-a">{!! \App\Filament\Concerns\SectionForm::cleanRich($row->text('jawaban')) !!}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
