@php $css = function_exists('asset_v') ? asset_v('assets/css/site.css') : '/assets/css/site.css'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | LASU C&amp;S Chapter</title>
    <link rel="icon" type="image/png" href="/assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ $css }}">
</head>
<body class="bg-brand-950 font-sans text-white antialiased">
    <main class="relative isolate grid min-h-screen place-items-center overflow-hidden px-6 py-16 text-center">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950"></div>
        <div class="absolute -left-24 top-10 -z-10 h-96 w-96 rounded-full bg-gold-400/15 blur-3xl"></div>
        <div class="absolute -bottom-32 right-0 -z-10 h-96 w-96 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="w-full max-w-lg">
            <a href="/" class="mx-auto inline-flex rounded-2xl bg-white p-1.5 shadow-lg" aria-label="Home">
                <img src="/assets/img/favicon.png" alt="" class="h-12 w-12 rounded-xl object-contain">
            </a>
            <p class="mt-8 font-display text-8xl font-semibold text-gold-400 sm:text-9xl">@yield('code')</p>
            <h1 class="mt-3 text-3xl font-semibold sm:text-4xl">@yield('headline')</h1>
            <p class="mx-auto mt-4 max-w-md text-lg leading-relaxed text-white/70">@yield('message')</p>
            <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                @yield('actions')
                <a href="/" class="btn btn-gold">Go to the home page</a>
            </div>
            <p class="mt-12 text-sm italic text-white/45">&ldquo;Remember now your creator in the days of your youth.&rdquo; Ecclesiastes 12:1</p>
        </div>
    </main>
</body>
</html>
