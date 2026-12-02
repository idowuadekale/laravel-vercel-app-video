@php
    $solidHeader = trim($__env->yieldContent('solid-header')) !== '';
    $pageTitle = trim($__env->yieldContent('title')) ?: 'LASU C&S Chapter';
    $pageDesc = trim($__env->yieldContent('description')) ?: 'Official campus fellowship of the Cherubim & Seraphim Church Unification at Lagos State University. Faith, unity and service.';
    $shareImage = trim($__env->yieldContent('og_image')) ?: og_img(cld('hero/top4', 1200));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LASU C&S Fellowship">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $pageTitle }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32.png">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="LASU C&S">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1a1c4f">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://res.cloudinary.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset_v('assets/css/site.css') }}">
    <script>document.documentElement.classList.add('js')</script>
    <script src="{{ asset_v('assets/js/common.js') }}" defer></script>
    <script src="{{ asset_v('assets/js/site.js') }}" defer></script>
    <script src="{{ asset_v('assets/js/alpine.min.js') }}" defer></script>

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Lagos State University Cherubim & Seraphim Church Unification Campus Fellowship',
        'url' => url('/'),
        'logo' => cld('logo/lasu_cns_logo', 512),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @yield('head')
</head>

<body class="min-h-screen" x-data="{ giveOpen: false }" @keydown.escape.window="giveOpen = false">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-gold-400 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-brand-950">Skip to content</a>

    @include('includes.site.header')

    <main id="main">
        @yield('content')
    </main>

    @include('includes.site.footer')
    @include('includes.site.give-modal')

    @if (session('success') || session('error') || $errors->any())
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 7000)" x-show="show" x-transition x-cloak
            role="status"
            class="fixed right-4 top-24 z-[55] flex max-w-sm items-start gap-3 rounded-2xl px-5 py-4 text-sm font-medium shadow-2xl {{ session('success') ? 'bg-emerald-600 text-white' : 'bg-cross-600 text-white' }}">
            <span class="flex-1">{{ session('success') ?: (session('error') ?: $errors->first()) }}</span>
            <button type="button" @click="show = false" aria-label="Dismiss" class="opacity-80 hover:opacity-100">
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>
    @endif

    {{-- back to top --}}
    <button type="button" x-data="{ show: false }" x-show="show" x-cloak x-transition.opacity @scroll.window.passive="show = window.scrollY > 700"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Back to top" title="Back to top"
        class="fixed bottom-5 right-5 z-40 grid h-12 w-12 place-items-center rounded-full bg-brand-900 text-white shadow-xl ring-1 ring-white/10 transition hover:-translate-y-0.5 hover:bg-brand-700">
        <x-icon name="chevron-down" class="h-5 w-5 rotate-180" />
    </button>

    @yield('script')
    @include('includes.pwa-register')
</body>

</html>
