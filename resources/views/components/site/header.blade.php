@props(['overlap' => false])
<header class="site-header" id="header" data-site-header @if($overlap) data-overlap @endif>
    <div class="site-header__inner">
        <a href="{{ url('/') }}" class="site-header__logo" aria-label="Beranda">
            <img src="{{ $site->logo() }}" alt="{{ $site->get('site_name') }}" width="200" height="121">
        </a>
        <x-nav.menu />
        <x-nav.toggle />
    </div>
</header>
<x-nav.drawer />
