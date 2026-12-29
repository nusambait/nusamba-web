<!DOCTYPE html>
<html style="font-size: 16px;" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#1b75bc">
    <meta property="og:site_name" content="{{ $site->get('site_name') }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if($ogImage ?? $site->logo())<meta property="og:image" content="{{ $ogImage ?? $site->logo() }}">@endif
    @isset($noindex)<meta name="robots" content="noindex,nofollow">@endisset
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&display=swap">
    @stack('head')
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/core.css') }}" media="screen">
    @if($nativeCssFile ?? null)<link rel="stylesheet" href="{{ asset('css/pages/'.$nativeCssFile) }}" media="screen">@endif
    @stack('block-styles')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}" media="screen">
    @vite('resources/js/app.js')
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BankOrCreditUnion', 'name' => $site->get('site_name'), 'url' => url('/'), 'logo' => $site->logo(), 'telephone' => $site->get('phone'), 'email' => $site->get('email'), 'address' => $site->get('address')], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
</head>
@php($bodyClass ??= 'cms-body cms-xl-mode')
<body class="{{ $bodyClass }}" @if(str_contains($bodyClass, 'cms-xl-mode')) data-sheet="xl" @endif>
    <x-site.header :overlap="str_contains($bodyClass, 'cms-overlap')" />
    @yield('content')
    @include('components.footer')
    @include('components.whatsapp')
</body>
</html>
