<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin sign in | LASU C&S</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset_v('assets/css/site.css') }}">
</head>

<body class="bg-paper font-sans text-brand-950 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative isolate hidden overflow-hidden bg-brand-950 lg:block">
            <img src="{{ cld('hero/hero4', 1400) }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-60">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-950/90 via-brand-900/75 to-brand-800/60"></div>
            <div class="flex h-full flex-col justify-between p-12 text-white">
                <a href="{{ route('welcome') }}" class="inline-flex w-fit items-center gap-3 rounded-2xl bg-white p-1.5 shadow-lg" aria-label="Back to the website">
                    <img src="{{ cld('logo/lasu_cns_logo', 240) }}" alt="LASU C&S Chapter" class="h-12 w-auto" width="72" height="48">
                </a>
                <div>
                    <p class="font-display text-4xl font-semibold leading-tight">Serving the fellowship, one update at a time.</p>
                    <p class="mt-4 max-w-md text-white/70">Manage programs, announcements, newsletters and everything on the LASU C&S website from one place.</p>
                </div>
                <p class="text-sm italic text-white/55">&ldquo;Remember now your creator in the days of your youth.&rdquo; Ecclesiastes 12:1</p>
            </div>
        </aside>

        <main class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('welcome') }}" class="mb-8 inline-flex rounded-2xl bg-white p-1.5 shadow-md ring-1 ring-brand-900/5 lg:hidden" aria-label="Back to the website">
                    <img src="{{ cld('logo/lasu_cns_logo', 240) }}" alt="LASU C&S Chapter" class="h-11 w-auto" width="66" height="44">
                </a>
                {{ $slot }}
                <p class="mt-10 text-center text-sm"><a href="{{ route('welcome') }}" class="font-medium text-brand-700 hover:underline">&larr; Back to the website</a></p>
            </div>
        </main>
    </div>
</body>

</html>
