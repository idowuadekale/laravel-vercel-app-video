@extends('layouts.site')
@php $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $announcement->body)))); @endphp
@section('title', $announcement->title.' | LASU C&S Chapter')
@section('description', \Illuminate\Support\Str::limit($plain, 155))
@section('solid-header', '1')
@if ($announcement->image_url)
    @section('og_image', og_img($announcement->image_url))
@endif

@section('content')
    @include('includes.site.page-header', ['title' => $announcement->title, 'eyebrow' => $announcement->tag ?: 'General'])

    <section class="py-16 lg:py-20">
        <div class="container-x max-w-4xl">
            <img src="{{ $announcement->image_url ? cloud_img($announcement->image_url, 1400) : cld('blog/announcement', 1400) }}" alt="" decoding="async" class="w-full rounded-3xl object-cover shadow-xl shadow-brand-900/10">

            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-brand-950/55">
                <span class="inline-flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4" /> {{ $announcement->created_at->format('l, F jS Y') }}</span>
                <span>{{ $announcement->created_at->diffForHumans() }}</span>
            </div>

            <div class="rich mt-6 text-base text-brand-950/80 sm:text-lg">{!! $announcement->body !!}</div>

            <div class="mt-12 flex flex-wrap gap-3 border-t border-brand-900/10 pt-8">
                <a href="{{ route('announcements.index') }}" class="btn btn-outline"><x-icon name="arrow-left" class="h-4 w-4" /> All announcements</a>
                <x-share kind="button" :title="$announcement->title" :text="\Illuminate\Support\Str::limit($plain, 150)" :url="route('announcements.show', $announcement)" />
            </div>
        </div>
    </section>
@endsection
