@php
    $links = [
        ['Home', route('welcome'), request()->routeIs('welcome')],
        ['About', route('aboutus'), request()->routeIs('aboutus')],
        ['Programs', route('programs.index'), request()->routeIs('programs.*')],
        ['Announcements', route('announcements.index'), request()->routeIs('announcements.*')],
        ['Leaders', route('executives.index'), request()->routeIs('executives.index', 'leaders.index')],
        ['Gallery', route('galleries.index'), request()->routeIs('galleries.index')],
        ['Contact', route('contact'), request()->routeIs('contact')],
    ];
@endphp
<header x-data="{ scrolled: false, open: false }" x-init="scrolled = window.scrollY > 24"
    @scroll.window.passive="scrolled = window.scrollY > 24"
    :class="scrolled || open || {{ $solidHeader ? 'true' : 'false' }} ? 'bg-white/90 text-brand-900 shadow-sm backdrop-blur-xl' : 'bg-transparent text-white'"
    class="fixed inset-x-0 top-0 z-40 transition-colors duration-300">
    <div class="container-x flex h-20 items-center justify-between gap-6">
        <a href="{{ route('welcome') }}" class="flex shrink-0 items-center gap-3" aria-label="LASU C&S Chapter home">
            <span class="rounded-2xl bg-white p-1 shadow-md ring-1 ring-brand-900/5">
                <img src="{{ cld('logo/lasu_cns_logo', 240) }}" alt="Cherubim & Seraphim Campus Fellowship, LASU Chapter" class="h-11 w-auto" width="66" height="44">
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($links as [$label, $url, $active])
                <a href="{{ $url }}"
                    class="relative rounded-full px-3.5 py-2 text-sm font-medium transition {{ $active ? 'font-semibold' : 'opacity-80 hover:opacity-100' }}">
                    {{ $label }}
                    @if ($active)
                        <span class="absolute inset-x-3.5 -bottom-0.5 h-0.5 rounded-full bg-gold-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="hidden text-sm font-medium opacity-80 hover:opacity-100 xl:inline">Dashboard</a>
            @endauth
            <button type="button" @click="giveOpen = true" class="btn btn-gold hidden sm:inline-flex">
                <x-icon name="gift" class="h-4 w-4" /> Support the fellowship
            </button>
            <button type="button" @click="open = !open" class="grid h-11 w-11 place-items-center rounded-full lg:hidden"
                :aria-expanded="open" aria-label="Toggle menu">
                <x-icon name="menu" x-show="!open" />
                <x-icon name="close" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="border-t border-brand-900/10 bg-white text-brand-900 lg:hidden">
        <nav class="container-x grid gap-1 py-4" aria-label="Mobile">
            @foreach ($links as [$label, $url, $active])
                <a href="{{ $url }}" @click="open = false"
                    class="rounded-xl px-4 py-3 text-base font-medium {{ $active ? 'bg-brand-50 font-semibold' : 'hover:bg-brand-50' }}">{{ $label }}</a>
            @endforeach
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-xl px-4 py-3 text-base font-medium hover:bg-brand-50">Dashboard</a>
            @endauth
            <button type="button" @click="open = false; giveOpen = true" class="btn btn-gold mt-2">
                <x-icon name="gift" class="h-4 w-4" /> Support the fellowship
            </button>
        </nav>
    </div>
</header>
