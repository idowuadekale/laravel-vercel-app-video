@php
    $tz = 'Africa/Lagos';
    $fmtMinutes = fn ($m) => $m === null ? '–' : ((intdiv($m, 60) ? intdiv($m, 60).'h ' : '').($m % 60).'m');
@endphp
@push('head')
    <script src="{{ asset_v('assets/js/qr.js') }}" defer></script>
    <style>
        @media print {
            body * { visibility: hidden !important; }
            #poster, #poster * { visibility: visible !important; }
            #poster { display: flex !important; position: fixed; inset: 0; background: #fff; }
        }
    </style>
@endpush
<x-app-layout>
    <x-slot name="header">{{ $program->name }}</x-slot>
    <x-slot name="actions"><a href="{{ route('attendance.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> All programs</a></x-slot>

    <div class="grid gap-8">
        {{-- link + QR --}}
        <div x-data="qrBox(@js($url), @js($program->slug))">
            <x-admin.card title="Check-in link" subtitle="Show this QR code at the venue. Attendees scan it, enter their name, and check out when they leave.">
                <div class="grid gap-8 md:grid-cols-[auto_1fr] md:items-center">
                    <div class="mx-auto w-56 overflow-hidden rounded-2xl bg-white p-2 shadow ring-1 ring-brand-900/10" x-html="svg"></div>
                    <div class="space-y-5">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="badge {{ $program->checkin_open ? 'bg-emerald-100 text-emerald-700' : 'bg-brand-50 text-brand-950/60' }}">Check-in is {{ $program->checkin_open ? 'OPEN' : 'closed' }}</span>
                            <form method="POST" action="{{ route('attendance.toggle', $program) }}">
                                @csrf
                                <button type="submit" class="btn {{ $program->checkin_open ? 'btn-outline' : 'btn-gold' }} btn-sm">{{ $program->checkin_open ? 'Close check-in' : 'Open check-in' }}</button>
                            </form>
                        </div>
                        <div>
                            <label class="field-label" for="checkin-url">Link</label>
                            <div class="flex gap-2">
                                <input id="checkin-url" type="text" readonly value="{{ $url }}" class="field-input" @focus="$el.select()">
                                <button type="button" class="btn btn-outline btn-sm shrink-0" @click="copy()"><span x-show="!copied">Copy</span><span x-show="copied" x-cloak>Copied</span></button>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button type="button" class="btn btn-dark btn-sm" @click="print()"><x-icon name="clipboard" class="h-3.5 w-3.5" /> Print poster</button>
                            <button type="button" class="btn btn-outline btn-sm" @click="download()"><x-icon name="download" class="h-3.5 w-3.5" /> Download QR (PNG)</button>
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><x-icon name="external" class="h-3.5 w-3.5" /> Open page</a>
                        </div>
                        <p class="text-xs text-brand-950/50">Tip: open check-in when the program starts and close it when late-comers should stop. Check-out always works until you use "Check everyone out".</p>
                    </div>
                </div>
            </x-admin.card>

            {{-- print-only poster --}}
            <div id="poster" class="hidden flex-col items-center justify-center p-10 text-center">
                <img src="{{ cld('logo/lasu_cns_logo', 400) }}" alt="" class="h-24 w-auto">
                <h2 class="mt-6 font-display text-5xl font-semibold text-brand-950">Check in</h2>
                <p class="mt-3 text-3xl font-semibold text-brand-900">{{ $program->name }}</p>
                <p class="mt-1 text-xl text-brand-950/70">{{ \Carbon\Carbon::parse($program->date)->format('l, j F Y') }}</p>
                <div class="mt-8 h-[28rem] w-[28rem]" x-html="big"></div>
                <p class="mt-6 text-2xl font-medium text-brand-950">Scan with your phone camera</p>
                <p class="mt-2 text-lg text-brand-950/70">Please check out when you leave.</p>
                <p class="mt-6 text-sm text-brand-950/50">{{ $url }}</p>
            </div>
        </div>

        {{-- stats --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([['Checked in', $total, 'users'], ['Still here', $present, 'check'], ['Checked out', $total - $present, 'logout'], ['Average stay', $fmtMinutes($average), 'clock']] as [$label, $value, $icon])
                <div class="card !p-5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon :name="$icon" class="h-5 w-5" /></span>
                    <p class="mt-3 font-display text-3xl font-semibold">{{ $value }}</p>
                    <p class="text-sm text-brand-950/60">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        {{-- attendees --}}
        <x-admin.card title="Attendees">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <form method="GET" action="{{ route('attendance.show', $program) }}" class="flex w-full max-w-sm gap-3">
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Search name or department" class="field-input">
                    <button type="submit" class="btn btn-dark btn-sm shrink-0">Search</button>
                    @if ($q !== '')<a href="{{ route('attendance.show', $program) }}" class="btn btn-outline btn-sm shrink-0">Clear</a>@endif
                </form>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('attendance.export', $program) }}" class="btn btn-outline btn-sm"><x-icon name="download" class="h-3.5 w-3.5" /> Export CSV</a>
                    @if ($present > 0)
                        <form method="POST" action="{{ route('attendance.checkoutAll', $program) }}">
                            @csrf
                            <button type="button" class="btn btn-dark btn-sm"
                                @click="$dispatch('confirm', { title: 'Check everyone out?', message: 'Marks the {{ $present }} people still here as checked out now. Do this when the program ends.', action: 'Check out all', form: $el.closest('form') })">Check everyone out ({{ $present }})</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($attendees->isEmpty())
                <x-admin.empty :text="$q !== '' ? 'Nobody matches that search.' : 'Nobody has checked in yet.'" />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Name</th><th>Department</th><th>Level</th><th>In</th><th>Out</th><th>Stay</th><th class="text-right">&nbsp;</th></tr></thead>
                        <tbody>
                            @foreach ($attendees as $a)
                                <tr>
                                    <td><span class="font-semibold">{{ $a->name }}</span></td>
                                    <td class="text-brand-950/70">{{ $a->department ?: '–' }}</td>
                                    <td>@if ($a->level)<span class="badge bg-brand-50 text-brand-700">{{ $a->level }}</span>@else<span class="text-brand-950/30">–</span>@endif</td>
                                    <td class="whitespace-nowrap text-brand-950/70">{{ $a->checked_in_at?->timezone($tz)->format('g:i A') }}</td>
                                    <td class="whitespace-nowrap">@if ($a->checked_out_at)<span class="text-brand-950/70">{{ $a->checked_out_at->timezone($tz)->format('g:i A') }}</span>@else<span class="badge bg-emerald-100 text-emerald-700">Still here</span>@endif</td>
                                    <td class="whitespace-nowrap text-brand-950/70">{{ $fmtMinutes($a->minutesPresent()) }}</td>
                                    <td>@if (auth()->user()->role === 'developer')<x-admin.actions :delete="route('attendance.destroy', $a)" :message="'Remove '.$a->name.' from this program\'s attendance?'" />@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $attendees->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>

        {{-- add by hand --}}
        <x-admin.card title="Add someone manually" subtitle="For people without a phone. They are marked as checked in now.">
            <form method="POST" action="{{ route('attendance.manual', $program) }}" class="grid gap-5 sm:grid-cols-3">
                @csrf
                <x-admin.input name="name" label="Full name" :required="true" minlength="3" maxlength="120" />
                <x-admin.input name="department" label="Department" maxlength="120" />
                <x-admin.select name="level" label="Level" :options="\App\Models\Attendance::LEVELS" placeholder="Select" />
                <div class="flex justify-end sm:col-span-3"><x-admin.submit>Add attendee</x-admin.submit></div>
            </form>
        </x-admin.card>
    </div>
</x-app-layout>
