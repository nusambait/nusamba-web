@if($paginator->hasPages())
<nav aria-label="Halaman berita">
    @if($paginator->onFirstPage())<span class="cms-page is-disabled">&lsaquo;</span>@else<a class="cms-page" rel="prev" href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya">&lsaquo;</a>@endif
    @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $n => $url)
        <a class="cms-page {{ $n === $paginator->currentPage() ? 'is-current' : '' }}" href="{{ $url }}" @if($n === $paginator->currentPage()) aria-current="page" @endif>{{ $n }}</a>
    @endforeach
    @if($paginator->hasMorePages())<a class="cms-page" rel="next" href="{{ $paginator->nextPageUrl() }}" aria-label="Berikutnya">&rsaquo;</a>@else<span class="cms-page is-disabled">&rsaquo;</span>@endif
</nav>
@endif
