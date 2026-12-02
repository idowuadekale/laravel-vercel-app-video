@extends('layouts.site')
@section('title', 'Chapter Executives | LASU C&S Chapter')
@section('description', 'Meet the executives of the LASU Cherubim & Seraphim campus fellowship at Ojo (main campus), Ikeja and Epe.')
@section('solid-header', '1')

@section('content')
    @php
        $campuses = config('fellowship.campuses');
        $year = ($AdmYear?->year1 && $AdmYear?->year2) ? $AdmYear->year1.' – '.$AdmYear->year2 : null;
        $groups = collect($campuses)->map(fn ($label, $key) => [
            'label' => $label,
            'execs' => $executives->where('campus', $key)->values(),
            'secs' => $secretaries->where('campus', $key)->values(),
        ]);
        $start = $groups->search(fn ($g) => $g['execs']->isNotEmpty() || $g['secs']->isNotEmpty()) ?: array_key_first($campuses);
    @endphp
    @include('includes.site.page-header', ['title' => 'Chapter executives', 'eyebrow' => $year ? 'Administration '.$year : 'Leadership', 'lead' => 'The faces of the fellowship. Ojo is our main campus, and we honour the executives who serve with us at Ikeja and Epe.'])

    <section class="py-16 lg:py-20" x-data="{ campus: @js($start), q: '', match(t) { const q = this.q.trim().toLowerCase(); return q.length < 3 || t.includes(q) } }">
        <div class="container-x">
            <div class="flex flex-col items-center gap-6">
                <nav class="flex flex-wrap justify-center gap-2" aria-label="Campus">
                    @foreach ($groups as $key => $g)
                        <button type="button" @click="campus = @js($key)" :aria-pressed="campus === @js($key)"
                            :class="campus === @js($key) ? 'bg-brand-900 text-white' : 'border border-brand-900/15 bg-white hover:bg-brand-50'"
                            class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition">
                            {{ $g['label'] }} <span class="rounded-full bg-gold-300/60 px-2 py-0.5 text-[11px] text-brand-950">{{ $g['execs']->count() + $g['secs']->count() }}</span>
                        </button>
                    @endforeach
                </nav>
                <div class="w-full max-w-md">
                    <label for="exec-search" class="sr-only">Search by name or position (3 letters or more)</label>
                    <input id="exec-search" type="search" x-model="q" placeholder="Search a name or position" title="Type at least 3 letters"
                        class="w-full rounded-full border border-brand-900/15 bg-white px-6 py-3.5 text-base placeholder:text-brand-950/40 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                </div>
            </div>

            @foreach ($groups as $key => $g)
                <div x-show="campus === @js($key)" @if ($key !== $start) x-cloak @endif>
                    <h2 class="mt-14 flex items-center gap-4 font-display text-2xl font-semibold sm:text-3xl">{{ $key === array_key_first($campuses) ? 'Executives' : 'Executives, '.$g['label'] }}<span class="h-px flex-1 bg-brand-900/10"></span></h2>
                    @if ($g['execs']->isEmpty())
                        <p class="mt-6 rounded-3xl bg-white p-8 text-center text-brand-950/60 ring-1 ring-brand-900/5">No executives have been added for this campus yet.</p>
                    @else
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($g['execs'] as $person)
                                @include('executives.card', ['person' => $person])
                            @endforeach
                        </div>
                    @endif

                    @if ($g['secs']->isNotEmpty())
                        <h2 class="mt-16 flex items-center gap-4 font-display text-2xl font-semibold sm:text-3xl">Secretaries &amp; assistants<span class="h-px flex-1 bg-brand-900/10"></span></h2>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($g['secs'] as $person)
                                @include('executives.card', ['person' => $person])
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endsection
