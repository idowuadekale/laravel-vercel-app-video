@extends('layouts.site')
@php
    $monthName = \Carbon\Carbon::create(null, $month, 1)->format('F');
    $celebratingToday = $month === $today->month
        ? $birthdays->filter(fn ($b) => \Carbon\Carbon::parse($b->dob)->day === $today->day)
        : collect();
@endphp
@section('title', 'Birthdays in '.$monthName.' | LASU C&S Chapter')
@section('description', 'Members of the LASU Cherubim & Seraphim campus fellowship celebrating their birthdays in '.$monthName.'.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Birthdays', 'eyebrow' => 'Celebrating you', 'lead' => 'Members of the fellowship with a birthday in '.$monthName.'. Happy birthday in advance!'])

    <section class="py-16 lg:py-20">
        <div class="container-x">
            <nav aria-label="Month" class="-mx-5 flex gap-2 overflow-x-auto px-5 pb-2 sm:mx-0 sm:flex-wrap sm:justify-center sm:overflow-visible sm:px-0">
                @foreach (range(1, 12) as $m)
                    <a href="{{ route('birthdays.index', ['month' => $m]) }}"
                        class="shrink-0 rounded-full px-5 py-2.5 text-sm font-semibold transition {{ $m === $month ? 'bg-brand-900 text-white' : 'border border-brand-900/15 bg-white hover:bg-brand-900 hover:text-white' }}"
                        @if ($m === $month) aria-current="page" @endif>{{ \Carbon\Carbon::create(null, $m, 1)->format('M') }}</a>
                @endforeach
            </nav>

            @if ($celebratingToday->isNotEmpty())
                <div class="mt-12 rounded-3xl bg-gradient-to-br from-gold-300/50 to-gold-200/30 p-6 sm:p-8">
                    <h2 class="font-display text-2xl font-semibold">Celebrating today</h2>
                    <p class="mt-1 text-brand-950/65">{{ $celebratingToday->pluck('name')->join(', ', ' and ') }}. Happy birthday!</p>
                </div>
            @endif

            @if ($birthdays->isEmpty())
                <p class="mt-12 rounded-3xl bg-white p-12 text-center text-brand-950/60 ring-1 ring-brand-900/5">No birthdays listed for {{ $monthName }}.</p>
            @else
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($birthdays as $b)
                        @php $d = \Carbon\Carbon::parse($b->dob); $isToday = $month === $today->month && $d->day === $today->day; @endphp
                        <article class="flex items-center gap-4 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-brand-900/5 {{ $isToday ? 'ring-2 !ring-gold-400' : '' }}">
                            @if ($b->image)
                                <img src="{{ cloud_img($b->image, 200) }}" alt="{{ $b->name }}" loading="lazy" decoding="async" class="h-16 w-16 shrink-0 rounded-2xl object-cover">
                            @else
                                <span class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-brand-900 font-display text-2xl font-semibold text-white">{{ mb_substr($b->name, 0, 1) }}</span>
                            @endif
                            <div class="min-w-0">
                                <h3 class="truncate text-lg font-semibold leading-tight">{{ $b->name }}</h3>
                                <p class="mt-1 text-sm font-semibold {{ $isToday ? 'text-gold-600' : 'text-cross-600' }}">{{ $isToday ? 'Today!' : $d->format('l, j F') }}</p>
                                <p class="mt-1 truncate text-xs text-brand-950/55">{{ collect([$b->unit, $b->department])->filter()->join(' · ') }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
