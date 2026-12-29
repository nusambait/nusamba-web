{{-- Shared heading of the general blocks: title and optional intro. Expects $s and $align. --}}
@if($s->text('judul') !== '' || $s->text('pengantar') !== '')
    <div class="blk-head blk-align-{{ $align ?? 'tengah' }}" data-reveal data-reveal-duration="1000">
        @if($s->text('judul') !== '')<h2 class="blk-title">{{ $s->text('judul') }}</h2>@endif
        @if($s->text('pengantar') !== '')<p class="blk-lead">{!! nl2br(e($s->text('pengantar'))) !!}</p>@endif
    </div>
@endif
