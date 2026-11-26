@extends('layouts.site')
@section('title', 'Gallery | LASU C&S Chapter')
@section('description', 'Photo albums and live-session replays from LASU Cherubim & Seraphim campus fellowship events.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Pictorial excerpt', 'eyebrow' => 'Gallery', 'lead' => 'Relive our programs. Open an album to see the photos, or watch a replay.'])

    <section class="py-20 lg:py-24">
        <div class="container-x">
            @if ($galleries->isEmpty())
                <div class="rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-brand-900/5">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gold-300/40 text-gold-600"><x-icon name="calendar" class="h-7 w-7" /></span>
                    <h2 class="mt-5 text-2xl font-semibold">No albums yet</h2>
                    <p class="mx-auto mt-2 max-w-md text-brand-950/60">Please check again later.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleries as $gallery)
                        @php $date = \Carbon\Carbon::parse($gallery->date); @endphp
                        <article class="flex flex-col rounded-3xl bg-white p-7 shadow-sm ring-1 ring-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10">
                            <div class="flex items-center gap-4">
                                <div class="shrink-0 rounded-2xl bg-brand-900 px-4 py-2.5 text-center text-white">
                                    <div class="font-display text-2xl font-semibold leading-none">{{ $date->format('d') }}</div>
                                    <div class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-gold-300">{{ $date->format('M Y') }}</div>
                                </div>
                                <p class="text-sm text-brand-950/55">{{ $date->format('l, F jS Y') }}</p>
                            </div>
                            <h2 class="mt-5 font-display text-xl font-semibold leading-snug">{{ $gallery->name }}</h2>
                            <div class="mt-auto flex flex-wrap gap-2.5 pt-7">
                                <a href="{{ $gallery->link }}" target="_blank" rel="noopener" class="btn btn-dark flex-1 !px-5 !py-2.5">View photos <x-icon name="external" class="h-4 w-4" /></a>
                                @if (! empty($gallery->live))
                                    <a href="{{ $gallery->live }}" target="_blank" rel="noopener" class="btn btn-outline flex-1 !px-5 !py-2.5"><x-icon name="play" class="h-3.5 w-3.5" /> Watch live</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                {{ $galleries->links('vendor.pagination.site') }}
            @endif
        </div>
    </section>
@endsection
