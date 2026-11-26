@php
    $dot = ['ok' => 'bg-emerald-500', 'warn' => 'bg-gold-500', 'fail' => 'bg-cross-500'];
    $tone = $summary['fail'] ? 'from-cross-600 to-cross-700' : ($summary['warn'] ? 'from-gold-500 to-gold-600' : 'from-emerald-500 to-emerald-600');
    $headline = $summary['fail'] ? $summary['fail'].' '.\Illuminate\Support\Str::plural('problem', $summary['fail']).' need attention' : ($summary['warn'] ? 'Working, with '.$summary['warn'].' '.\Illuminate\Support\Str::plural('warning', $summary['warn']) : 'Everything is working');
    $pct = $usage ? min(100, $usage['percent']) : 0;
@endphp
<x-app-layout>
    <x-slot name="header">Health</x-slot>
    <x-slot name="actions">
        <form method="POST" action="{{ route('developer.health.mail') }}">@csrf<button type="submit" class="btn btn-outline btn-sm"><x-icon name="mail" class="h-3.5 w-3.5" /> Send test email</button></form>
    </x-slot>

    <div class="grid gap-8">
        <section class="rounded-3xl bg-gradient-to-br {{ $tone }} p-7 text-white shadow-lg sm:p-9">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">System status</p>
            <h2 class="mt-2 font-display text-3xl font-semibold">{{ $headline }}</h2>
            <p class="mt-2 text-white/80">{{ $summary['ok'] }} OK &middot; {{ $summary['warn'] }} warning{{ $summary['warn'] === 1 ? '' : 's' }} &middot; {{ $summary['fail'] }} problem{{ $summary['fail'] === 1 ? '' : 's' }}. Checked just now.</p>
        </section>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($checks as $check)
                <div class="card !p-5">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2.5 w-2.5 rounded-full {{ $dot[$check['status']] }}"></span>
                        <h3 class="font-sans text-sm font-semibold">{{ $check['name'] }}</h3>
                        <span class="ml-auto text-[11px] font-semibold uppercase tracking-wider {{ $check['status'] === 'ok' ? 'text-emerald-600' : ($check['status'] === 'warn' ? 'text-gold-600' : 'text-cross-600') }}">{{ $check['status'] }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-brand-950/70">{{ $check['detail'] }}</p>
                    @if (! empty($check['hint']))<p class="mt-2 text-xs font-medium text-brand-700">{{ $check['hint'] }}</p>@endif
                </div>
            @endforeach
        </div>

        {{-- database --}}
        <x-admin.card title="Database space" :subtitle="$usage ? $health->mb($usage['used']).' of '.$health->mb($usage['limit']).' used' : 'Size not available on this host'">
            @if ($usage)
                <div class="h-3 overflow-hidden rounded-full bg-brand-50"><div class="h-full rounded-full {{ $usage['percent'] >= 85 ? 'bg-cross-500' : ($usage['percent'] >= 70 ? 'bg-gold-500' : 'bg-emerald-500') }}" style="width: {{ max(1, $pct) }}%"></div></div>
                <p class="mt-2 text-sm text-brand-950/60">{{ $usage['percent'] }}% used. You are warned by email at 85%.</p>
                <div class="-mx-3 mt-6 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>#</th><th>Table</th><th>Rows (approx.)</th><th>Size</th></tr></thead>
                        <tbody>
                            @foreach (array_slice($usage['tables'], 0, 10) as $t)
                                <tr><td class="text-brand-950/40">{{ $loop->iteration }}</td><td class="font-medium">{{ $t->name }}</td><td>{{ number_format((int) $t->row_count) }}</td><td>{{ $health->mb((int) $t->bytes) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-admin.card>

        {{-- errors --}}
        <x-admin.card :title="'Errors ('.$errorLogs->count().' open)'" subtitle="Real problems visitors or admins ran into. Visitors only ever see a friendly page.">
            @if ($errorLogs->isEmpty())
                <x-admin.empty text="No open errors. 🎉" />
            @else
                <div class="space-y-3">
                    @foreach ($errorLogs as $e)
                        <div class="rounded-2xl border border-brand-900/10 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="break-words font-semibold text-cross-700">{{ \Illuminate\Support\Str::afterLast($e->class, '\\') }}</p>
                                    <p class="mt-1 break-words text-sm text-brand-950/80">{{ $e->message }}</p>
                                    <p class="mt-2 text-xs text-brand-950/50">{{ $e->file }}:{{ $e->line }} &middot; {{ $e->method }} {{ \Illuminate\Support\Str::limit($e->url, 70) }}</p>
                                    <p class="mt-1 text-xs text-brand-950/50">Seen {{ $e->occurrences }} time{{ $e->occurrences === 1 ? '' : 's' }}, last {{ $e->last_seen_at?->diffForHumans() }}</p>
                                </div>
                                <form method="POST" action="{{ route('developer.health.resolve', $e) }}">@csrf<button type="submit" class="btn btn-outline btn-sm">Mark resolved</button></form>
                            </div>
                            @if ($e->trace)<details class="mt-3"><summary class="cursor-pointer text-xs font-semibold text-brand-700">Technical details</summary><pre class="mt-2 max-h-60 overflow-auto whitespace-pre-wrap rounded-xl bg-brand-50 p-3 text-[11px] leading-relaxed text-brand-950/70">{{ $e->trace }}</pre></details>@endif
                        </div>
                    @endforeach
                </div>
            @endif
            @if ($resolvedCount > 0)
                <form method="POST" action="{{ route('developer.health.clear') }}" class="mt-5">@csrf @method('DELETE')<button type="submit" class="text-xs font-semibold text-brand-700 hover:underline">Clear {{ $resolvedCount }} resolved {{ \Illuminate\Support\Str::plural('entry', $resolvedCount) }}</button></form>
            @endif
        </x-admin.card>

        {{-- backups --}}
        <x-admin.card title="Backups and archive" :subtitle="'Destination: '.($destination === 'drive' ? 'Google Drive' : ($destination === 'cloudinary' ? 'Cloudinary (temporary, connect Google Drive)' : 'not configured'))">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <p class="text-sm leading-relaxed text-brand-950/70">Every month, old rows are saved to the destination and only then removed from the database. A full copy of your important tables (no passwords) is saved too.</p>
                    <ul class="mt-4 space-y-1.5 text-sm">
                        @foreach ($retention as $table => $cfg)
                            <li class="flex justify-between gap-4"><span>{{ $cfg['label'] }}</span><span class="text-brand-950/50">older than {{ $cfg['months'] }} months</span></li>
                        @endforeach
                    </ul>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('developer.health.archive') }}">@csrf<button type="submit" class="btn btn-dark btn-sm">Run archive now</button></form>
                        <form method="POST" action="{{ route('developer.health.snapshot') }}">@csrf<button type="submit" class="btn btn-outline btn-sm">Take full snapshot now</button></form>
                    </div>
                </div>
                <div>
                    <h3 class="font-sans text-sm font-semibold">Recent backup files</h3>
                    @if ($runs->isEmpty())
                        <p class="mt-3 text-sm text-brand-950/50">Nothing yet. The first run happens on the 1st of the month, or press the button.</p>
                    @else
                        <ul class="mt-3 divide-y divide-brand-900/5 text-sm">
                            @foreach ($runs as $run)
                                <li class="flex items-start justify-between gap-3 py-2.5">
                                    <span class="min-w-0"><span class="block truncate font-medium">{{ $run->remote_name ?: ($run->table_name ?: $run->kind) }}</span><span class="text-xs text-brand-950/50">{{ $run->created_at->diffForHumans() }} &middot; {{ number_format($run->rows) }} rows &middot; {{ round($run->bytes / 1024) }} KB</span>@if ($run->error)<span class="block text-xs text-cross-600">{{ $run->error }}</span>@endif</span>
                                    <span class="badge {{ $run->status === 'ok' ? 'bg-emerald-100 text-emerald-700' : 'bg-cross-500/10 text-cross-700' }}">{{ $run->status }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </x-admin.card>
    </div>
</x-app-layout>
