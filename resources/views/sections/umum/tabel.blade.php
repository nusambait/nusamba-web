@php($bg = \App\Support\GeneralBlocks::pick($s->text('latar'), ['putih', 'abu', 'biru']))
<section id="{{ $section->key }}" class="blk blk-tabel blk-bg-{{ $bg }}">
    <div class="blk-sheet blk-narrow">
        @include('sections.umum._kepala', ['align' => 'tengah'])
        <div class="blk-table-wrap" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
            <table class="blk-table">
                <thead><tr><th scope="col">{{ $s->text('kolom1') }}</th><th scope="col">{{ $s->text('kolom2') }}</th></tr></thead>
                <tbody>
                    @foreach($s->items('baris') as $row)
                        <tr><td>{{ $row->text('keterangan') }}</td><td>{{ $row->text('nilai') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($s->text('catatan') !== '')<p class="blk-note">{!! nl2br(e($s->text('catatan'))) !!}</p>@endif
    </div>
</section>
