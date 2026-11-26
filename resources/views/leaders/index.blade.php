@extends('layouts.site')
@section('title', 'Past & Present Leaders | LASU C&S Chapter')
@section('description', 'Fellowship leaders, past and present, of the LASU Cherubim & Seraphim campus fellowship.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Fellowship leaders', 'eyebrow' => 'Past & present', 'lead' => 'Honouring the men and women who have led the fellowship over the years.'])

    <section class="py-20 lg:py-24" x-data="{ q: '', match(t) { return t.includes(this.q.trim().toLowerCase()) } }">
        <div class="container-x">
            @if ($leaders->isEmpty())
                <p class="rounded-3xl bg-white p-12 text-center text-brand-950/60 ring-1 ring-brand-900/5">No leaders have been added yet. Please check again later.</p>
            @else
                <div class="mx-auto max-w-md">
                    <label for="leader-search" class="sr-only">Search by name, class or position</label>
                    <input id="leader-search" type="search" x-model="q" placeholder="Search by name, class or position"
                        class="w-full rounded-full border border-brand-900/15 bg-white px-6 py-3.5 text-base placeholder:text-brand-950/40 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                </div>
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($leaders as $leader)
                        <article x-show="match(@js(strtolower($leader->name.' '.$leader->class.' '.$leader->position)))" class="group relative overflow-hidden rounded-3xl bg-brand-900">
                            @if ($leader->image)
                                <img src="{{ cloud_img($leader->image, 700) }}" alt="{{ $leader->name }}" loading="lazy" decoding="async" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-brand-700 to-brand-900 font-display text-7xl font-semibold text-white/30">{{ mb_substr($leader->name, 0, 1) }}</div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/20 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                <span class="rounded-full bg-gold-400 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-brand-950">{{ $leader->class }}</span>
                                <h3 class="mt-2 text-xl font-semibold leading-tight">{{ $leader->name }}</h3>
                                <p class="mt-1 text-sm text-white/75">{{ $leader->position }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                {{ $leaders->links('vendor.pagination.site') }}
            @endif
        </div>
    </section>
@endsection
