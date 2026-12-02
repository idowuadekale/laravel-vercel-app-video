@php
    $role = auth()->user()->role;
    $content = in_array($role, ['developer', 'admin'], true);
    $audit = in_array($role, ['developer', 'super'], true);
    $accounts = in_array($role, ['developer', 'super'], true);

    // [label, route, icon, active patterns]
    $groups = [['Overview', [['Dashboard', 'dashboard', 'home', ['dashboard']]]]];

    if ($content) {
        $groups[] = ['Website', [
            ['Home page', 'landing.edit', 'layers', ['landing.*']],
            ['Home images', 'hero.create', 'image', ['hero.*']],
            ['Activities', 'activities.create', 'clipboard', ['activities.*']],
            ['FAQs', 'faqs.create', 'book', ['faqs.*']],
            ['Social links', 'social.edit', 'globe', ['social.*']],
            ['Group images', 'images.create', 'image', ['images.*']],
        ]];
        $groups[] = ['People', [
            ['Team', 'team.create', 'users', ['team.*']],
            ['Executives', 'executives.create', 'user', ['executives.create', 'executives.edit', 'executives.update', 'executives.addEntry']],
            ['Secretaries & assistants', 'secretaries.create', 'user', ['secretaries.*']],
            ['Administration year', 'admin-year.index', 'calendar', ['admin-year.*']],
            ['Birthdays', 'birthdays.create', 'gift', ['birthdays.*']],
        ]];
        $groups[] = ['Programs & news', [
            ['Programs', 'programs.create', 'calendar', ['programs.create', 'programs.edit', 'programs.addEntry', 'programs.saveEntry']],
            ['Attendance', 'attendance.index', 'clipboard', ['attendance.*']],
            ['Announcements', 'announcements.create', 'bell', ['announcements.create', 'announcements.edit']],
            ['Gallery albums', 'galleries.create', 'image', ['galleries.create', 'galleries.edit']],
            ['Newsletter', 'templates.index', 'mail', ['templates.*']],
            ['Subscribers', 'subscribers.index', 'users', ['subscribers.*']],
        ]];
        $groups[] = ['Inbox', [
            ['Messages', 'messages.index', 'mail', ['messages.*']],
            ['Gift notices', 'gifts.index', 'gift', ['gifts.*']],
        ]];
    }

    $system = [];
    if ($audit) { $system[] = ['Audit trail', 'audit.index', 'shield', ['audit.*']]; }
    if ($accounts) { $system[] = ['Admin accounts', 'superadmin.index', 'users', ['superadmin.*']]; }
    $badges = [];
    if ($content) {
        try {
            $badges['messages.index'] = \App\Models\ContactMessage::whereNull('read_at')->count();
            $badges['gifts.index'] = \App\Models\GiftNotice::whereNull('confirmed_at')->count();
        } catch (\Throwable $e) {
            // tables not created yet
        }
    }
    $errorBadge = 0;
    if ($role === 'developer') {
        $system[] = ['Health', 'developer.health', 'shield', ['developer.health*']];
        $system[] = ['Developer', 'developer.dashboard', 'layers', ['developer.dashboard', 'developer.accounts.*', 'developer.createSuper', 'superadmin.create']];
        try {
            $errorBadge = \App\Models\ErrorLog::whereNull('resolved_at')->where('last_seen_at', '>', now()->subDay())->count();
        } catch (\Throwable $e) {
            $errorBadge = 0; // table not created yet
        }
        $badges['developer.health'] = $errorBadge;
    }
    if ($system) { $groups[] = ['System', $system]; }
@endphp

<div class="flex min-h-full flex-col">
    <div class="flex items-center justify-between px-5 py-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="Dashboard">
            <span class="rounded-xl bg-white p-1"><img src="{{ cld('logo/lasu_cns_logo', 200) }}" alt="" class="h-9 w-auto" width="54" height="36"></span>
            <span class="font-display text-lg font-semibold leading-tight text-white">LASU C&amp;S<span class="block font-sans text-[11px] font-medium uppercase tracking-[0.18em] text-gold-300">Admin</span></span>
        </a>
        <button type="button" class="grid h-9 w-9 place-items-center rounded-full hover:bg-white/10 lg:hidden" @click="nav = false" aria-label="Close menu"><x-icon name="close" class="h-5 w-5" /></button>
    </div>

    <nav class="flex-1 space-y-6 px-3 pb-6" aria-label="Admin">
        @foreach ($groups as [$label, $items])
            <div>
                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-white/35">{{ $label }}</p>
                <ul class="mt-2 space-y-0.5">
                    @foreach ($items as [$text, $routeName, $icon, $patterns])
                        @php $active = request()->routeIs(...$patterns); @endphp
                        <li>
                            <a href="{{ route($routeName) }}" @click="nav = false"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                                <x-icon :name="$icon" class="h-[18px] w-[18px] {{ $active ? 'text-gold-300' : 'text-white/45' }}" />
                                {{ $text }}
                                @if (! empty($badges[$routeName]))
                                    <span class="ml-auto grid h-5 min-w-[1.25rem] place-items-center rounded-full bg-cross-500 px-1.5 text-[11px] font-bold text-white">{{ $badges[$routeName] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-4">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 hover:bg-white/5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gold-400 font-display text-lg font-semibold text-brand-950">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</span>
                <span class="block text-xs capitalize text-white/50">{{ $role === 'super' ? 'Super admin' : $role }}</span>
            </span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium hover:bg-white/5 hover:text-white">
                <x-icon name="logout" class="h-[18px] w-[18px] text-white/45" /> Log out
            </button>
        </form>
    </div>
</div>
