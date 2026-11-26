@php
    $pageTitle = trim(strip_tags((string) ($header ?? 'Admin')));
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $pageTitle }} | Admin &middot; LASU C&amp;S</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset_v('assets/css/site.css') }}">
    <style>
        .ql-toolbar.ql-snow { border-radius: .75rem .75rem 0 0; border-color: rgb(26 28 79 / .15); background: #fff; }
        .ql-container.ql-snow { border-radius: 0 0 .75rem .75rem; border-color: rgb(26 28 79 / .15); background: #fff; font-family: Inter, system-ui, sans-serif; font-size: .9rem; height: 14rem; }
        .ql-editor { height: 100%; overflow-y: auto; }
    </style>
    @stack('head')
    <script src="{{ asset_v('assets/js/common.js') }}" defer></script>
    <script src="{{ asset_v('assets/js/admin.js') }}" defer></script>
    <script src="{{ asset_v('assets/js/alpine.min.js') }}" defer></script>
</head>

<body class="bg-paper font-sans text-brand-950" x-data="{ nav: false, confirm: null }" @confirm.window="confirm = $event.detail"
    @keydown.escape.window="nav = false; confirm = null">
    <div class="min-h-screen lg:grid lg:grid-cols-[17rem_1fr]">

        {{-- backdrop (mobile) --}}
        <div x-show="nav" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-brand-950/60 lg:hidden" @click="nav = false"></div>

        {{-- sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 w-72 overflow-y-auto bg-brand-950 text-white/75 transition-transform duration-300 max-lg:-translate-x-full lg:sticky lg:top-0 lg:h-screen lg:w-auto"
            :class="nav && 'max-lg:!translate-x-0'">
            @include('includes.admin.nav')
        </aside>

        <div class="min-w-0">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-brand-900/10 bg-paper/85 px-4 backdrop-blur-xl sm:px-8">
                <button type="button" class="grid h-10 w-10 place-items-center rounded-full hover:bg-brand-900/5 lg:hidden" @click="nav = true" aria-label="Open menu">
                    <x-icon name="menu" />
                </button>
                <h1 class="min-w-0 flex-1 truncate font-display text-xl font-semibold sm:text-2xl">{{ $header ?? 'Admin' }}</h1>
                <div class="flex items-center gap-2">
                    {{ $actions ?? '' }}
                    <a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm hidden sm:inline-flex"><x-icon name="external" class="h-3.5 w-3.5" /> View site</a>
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8">
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-cross-500/30 bg-cross-500/5 p-5 text-sm text-cross-700" role="alert">
                        <p class="font-semibold">Please fix the following:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- flash message --}}
    @if (session('success') || session('error') || session('status'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-transition x-cloak role="status"
            class="fixed right-4 top-20 z-50 flex max-w-sm items-start gap-3 rounded-2xl px-5 py-4 text-sm font-medium text-white shadow-2xl {{ session('error') ? 'bg-cross-600' : 'bg-emerald-600' }}">
            <span class="flex-1">{{ session('success') ?: (session('error') ?: (session('status') === 'profile-updated' ? 'Profile saved.' : (session('status') === 'password-updated' ? 'Password updated.' : session('status')))) }}</span>
            <button type="button" @click="show = false" aria-label="Dismiss" class="opacity-80 hover:opacity-100"><x-icon name="close" class="h-4 w-4" /></button>
        </div>
    @endif

    {{-- delete confirmation --}}
    <div x-show="confirm" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-brand-950/60 backdrop-blur-sm" @click="confirm = null" x-transition.opacity></div>
        <div x-show="confirm" x-transition class="relative w-full max-w-sm rounded-3xl bg-white p-7 shadow-2xl">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-cross-500/10 text-cross-600"><x-icon name="trash" class="h-6 w-6" /></span>
            <h3 class="mt-5 font-display text-xl font-semibold" x-text="confirm ? confirm.title : ''"></h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-950/65" x-text="confirm ? confirm.message : ''"></p>
            <div class="mt-7 flex justify-end gap-3">
                <button type="button" class="btn btn-outline btn-sm" @click="confirm = null">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm" @click="confirm.form.submit(); confirm = null" x-text="confirm ? confirm.action : 'Confirm'">Confirm</button>
            </div>
        </div>
    </div>

    <button type="button" x-data="{ show: false }" x-show="show" x-cloak x-transition.opacity @scroll.window.passive="show = window.scrollY > 700"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Back to top" title="Back to top"
        class="fixed bottom-5 right-5 z-30 grid h-12 w-12 place-items-center rounded-full bg-brand-900 text-white shadow-xl transition hover:bg-brand-700">
        <x-icon name="chevron-down" class="h-5 w-5 rotate-180" />
    </button>

    {{ $scripts ?? '' }}
</body>

</html>
