@extends('layouts.site')
@section('title', 'Chapter Executives | LASU C&S Chapter')
@section('description', 'Meet the executives and secretaries leading the LASU Cherubim & Seraphim campus fellowship.')
@section('solid-header', '1')

@section('content')
    @php
        $year = ($AdmYear?->year1 && $AdmYear?->year2) ? $AdmYear->year1.' – '.$AdmYear->year2 : null;
        $groups = [
            ['Executives', $executives, 'No executives have been added yet.'],
            ['Chapter secretaries', $secretaries, 'No secretaries have been added yet.'],
        ];
    @endphp
    @include('includes.site.page-header', ['title' => 'Chapter executives', 'eyebrow' => $year ? 'Administration '.$year : 'Leadership', 'lead' => 'The team serving the fellowship this administration.'])

    <section class="py-20 lg:py-24" x-data="{ q: '', match(t) { return t.includes(this.q.trim().toLowerCase()) } }">
        <div class="container-x">
            <div class="relative mx-auto max-w-md">
                <label for="leader-search" class="sr-only">Search by name or position</label>
                <input id="leader-search" type="search" x-model="q" placeholder="Search by name or position"
                    class="w-full rounded-full border border-brand-900/15 bg-white px-6 py-3.5 text-base placeholder:text-brand-950/40 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
            </div>

            @foreach ($groups as [$heading, $people, $empty])
                <h2 class="mt-16 flex items-center gap-4 font-display text-2xl font-semibold sm:text-3xl">{{ $heading }}<span class="h-px flex-1 bg-brand-900/10"></span></h2>
                @if ($people->isEmpty())
                    <p class="mt-6 rounded-3xl bg-white p-8 text-center text-brand-950/60 ring-1 ring-brand-900/5">{{ $empty }}</p>
                @else
                    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($people as $person)
                            <article x-show="match(@js(strtolower($person->name.' '.$person->position)))" class="group relative overflow-hidden rounded-3xl bg-brand-900">
                                @if ($person->image)
                                    <img src="{{ cloud_img($person->image, 700) }}" alt="{{ $person->name }}" loading="lazy" decoding="async" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105">
                                @else
                                    <div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-brand-700 to-brand-900 font-display text-7xl font-semibold text-white/30">{{ mb_substr($person->name, 0, 1) }}</div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/20 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <h3 class="text-xl font-semibold leading-tight">{{ $person->name }}</h3>
                                    <p class="mt-1 text-sm capitalize text-white/75">{{ $person->position }}</p>
                                    @if ($person->instagram)
                                        <a href="{{ $person->instagram }}" target="_blank" rel="noopener" class="mt-3 inline-grid h-9 w-9 place-items-center rounded-full bg-white/15 backdrop-blur hover:bg-gold-400 hover:text-brand-950" aria-label="{{ $person->name }} on Instagram"><x-icon name="instagram" class="h-4 w-4" /></a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endsection
