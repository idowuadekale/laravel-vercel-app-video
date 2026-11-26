@php
    $user = auth()->user();
    $roleLabel = ['developer' => 'Developer', 'super' => 'Super admin', 'admin' => 'Admin'][$user->role] ?? ucfirst($user->role);
    $shortcuts = [];
    if ($canEdit) {
        $shortcuts = [
            ['New program', route('programs.create'), 'calendar'],
            ['New announcement', route('announcements.create'), 'bell'],
            ['New newsletter', route('templates.create'), 'mail'],
            ['Home page content', route('landing.edit'), 'layers'],
            ['Gallery albums', route('galleries.create'), 'image'],
            ['Executives', route('executives.create'), 'users'],
        ];
    }
    if ($canAudit) { $shortcuts[] = ['Audit trail', route('audit.index'), 'shield']; }
    if (in_array($user->role, ['developer', 'super'], true)) { $shortcuts[] = ['Admin accounts', route('superadmin.index'), 'user']; }
@endphp
<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid gap-8">
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950 p-8 text-white shadow-lg sm:p-10">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-gold-400/20 blur-3xl"></div>
            <span class="badge bg-white/10 text-gold-300 ring-1 ring-white/15">{{ $roleLabel }}</span>
            <h2 class="mt-4 font-display text-3xl font-semibold sm:text-4xl">Welcome back, {{ $user->name }}</h2>
            <p class="mt-2 max-w-xl text-white/70">Manage the fellowship website from here. Changes appear on the public site straight away.</p>
            <a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="btn btn-gold btn-sm mt-6">Open the website <x-icon name="external" class="h-3.5 w-3.5" /></a>
        </section>

        @if ($stats)
            <section class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                @foreach ($stats as [$label, $count, $icon, $url])
                    <a href="{{ $url }}" class="card group !p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-900/5">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-900 group-hover:text-white"><x-icon :name="$icon" class="h-5 w-5" /></span>
                        <p class="mt-4 font-display text-3xl font-semibold">{{ number_format($count) }}</p>
                        <p class="text-sm text-brand-950/60">{{ $label }}</p>
                    </a>
                @endforeach
            </section>
        @endif

        <div class="grid gap-8 lg:grid-cols-5">
            <x-admin.card title="Quick actions" class="lg:col-span-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($shortcuts as [$label, $url, $icon])
                        <a href="{{ $url }}" class="flex items-center gap-3 rounded-xl border border-brand-900/10 px-4 py-3 text-sm font-medium transition hover:border-brand-700 hover:bg-brand-50">
                            <x-icon :name="$icon" class="h-[18px] w-[18px] text-brand-700" /> {{ $label }}
                        </a>
                    @endforeach
                </div>
            </x-admin.card>

            <div class="grid gap-8 lg:col-span-2">
                @if ($canEdit)
                    <x-admin.card title="Next program">
                        @if ($nextProgram)
                            <p class="font-display text-xl font-semibold">{{ $nextProgram->name }}</p>
                            <p class="mt-1 text-sm text-brand-950/60">{{ \Carbon\Carbon::parse($nextProgram->date)->format('l, j F Y') }} &middot; {{ \Carbon\Carbon::parse($nextProgram->time)->format('g:i A') }}</p>
                            <a href="{{ route('programs.edit', $nextProgram) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:underline">Edit program <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        @else
                            <p class="text-sm text-brand-950/60">Nothing scheduled.</p>
                            <a href="{{ route('programs.create') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:underline">Add a program <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        @endif
                    </x-admin.card>
                @endif

                @if ($canAudit)
                    <x-admin.card title="Recent activity">
                        @if ($recent->isEmpty())
                            <p class="text-sm text-brand-950/60">No activity yet.</p>
                        @else
                            <ul class="space-y-3 text-sm">
                                @foreach ($recent as $log)
                                    <li class="flex gap-3">
                                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $log->action === 'deleted' ? 'bg-cross-500' : ($log->action === 'created' ? 'bg-emerald-500' : 'bg-brand-500') }}"></span>
                                        <span><span class="font-semibold">{{ $log->user_name }}</span> {{ $log->action }} {{ $log->model }}<span class="block text-xs text-brand-950/45">{{ $log->created_at->diffForHumans() }}</span></span>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('audit.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:underline">Full audit trail <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        @endif
                    </x-admin.card>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
