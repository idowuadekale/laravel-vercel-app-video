@extends('layouts.site')
@section('title', 'Announcements | LASU C&S Chapter')
@section('description', 'The latest announcements and news from the LASU Cherubim & Seraphim campus fellowship.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Announcements', 'eyebrow' => 'Stay informed', 'lead' => 'News, notices and updates from the fellowship, newest first.'])

    <section class="py-20 lg:py-24">
        <div class="container-x">
            @if ($announcements->isEmpty())
                <div class="rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-brand-900/5">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gold-300/40 text-gold-600"><x-icon name="bell" class="h-7 w-7" /></span>
                    <h2 class="mt-5 text-2xl font-semibold">No announcements yet</h2>
                    <p class="mx-auto mt-2 max-w-md text-brand-950/60">Please check again later.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10">
                            <a href="{{ route('announcements.show', $announcement) }}" class="relative block overflow-hidden bg-brand-900" aria-label="{{ $announcement->title }}">
                                <img src="{{ $announcement->image_url ? cloud_img($announcement->image_url, 800) : cld('blog/announcement', 800) }}" alt="" loading="lazy" decoding="async"
                                    class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105">
                                <span class="absolute left-4 top-4 rounded-full bg-gold-400 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-brand-950">{{ $announcement->tag ?: 'General' }}</span>
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <p class="text-xs font-medium text-brand-950/50">{{ $announcement->created_at->format('M j, Y') }} &middot; {{ $announcement->created_at->diffForHumans() }}</p>
                                <h2 class="mt-2 font-display text-xl font-semibold leading-snug"><a href="{{ route('announcements.show', $announcement) }}" class="hover:text-brand-600">{{ \Illuminate\Support\Str::limit($announcement->title, 70) }}</a></h2>
                                <p class="mt-3 text-sm leading-relaxed text-brand-950/70">{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($announcement->body)), 180) }}</p>
                                <a href="{{ route('announcements.show', $announcement) }}" class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-brand-700 hover:text-brand-900">Read more <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></a>
                            </div>
                        </article>
                    @endforeach
                </div>
                {{ $announcements->links('vendor.pagination.site') }}
            @endif
        </div>
    </section>
@endsection
