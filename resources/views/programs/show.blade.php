@extends('layouts.site')
@php
    $date = \Carbon\Carbon::parse($program->date);
    $time = \Carbon\Carbon::parse($program->time);
    $start = \Carbon\Carbon::parse($date->format('Y-m-d').' '.$time->format('H:i:s'));
    $isPast = $start->isPast();
    $iso = $date->format('Y-m-d').'T'.$time->format('H:i:s').'+01:00';
    $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $program->details))));
    $calendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        .'&text='.rawurlencode($program->name)
        .'&dates='.$start->format('Ymd\THis').'/'.$start->copy()->addHours(2)->format('Ymd\THis')
        .'&details='.rawurlencode(\Illuminate\Support\Str::limit($plain, 500))
        .'&location='.rawurlencode('Church Auditorium')
        .'&ctz=Africa/Lagos';
@endphp
@section('title', $program->name.' | LASU C&S Chapter')
@section('description', \Illuminate\Support\Str::limit($plain, 155))
@section('solid-header', '1')
@if ($program->image)
    @section('og_image', og_img($program->image))
@endif

@section('content')
    @include('includes.site.page-header', ['title' => $program->name, 'eyebrow' => 'Program'])

    <section class="py-16 lg:py-20">
        <div class="container-x grid gap-10 lg:grid-cols-12">
            <article class="lg:col-span-8">
                @if ($program->image)
                    <img src="{{ cloud_img($program->image, 1400) }}" alt="{{ $program->name }}" decoding="async" class="w-full rounded-3xl object-cover shadow-xl shadow-brand-900/10">
                @endif
                <p class="mt-8 text-sm text-brand-950/50">Posted {{ $program->created_at->diffForHumans() }}</p>
                <div class="rich mt-4 text-base text-brand-950/80 sm:text-lg">{!! $program->details !!}</div>
            </article>

            <aside class="lg:col-span-4">
                <div class="space-y-5 rounded-3xl bg-white p-7 shadow-sm ring-1 ring-brand-900/5 lg:sticky lg:top-28">
                    <dl class="space-y-4 text-sm">
                        <div class="flex gap-3"><x-icon name="calendar" class="mt-0.5 h-5 w-5 shrink-0 text-cross-600" /><div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">Date</dt><dd class="font-semibold">{{ $date->format('l, F jS Y') }}</dd></div></div>
                        <div class="flex gap-3"><x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-cross-600" /><div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">Time</dt><dd class="font-semibold">{{ $time->format('g:i A') }}</dd></div></div>
                        @if ($program->semester)
                            <div class="flex gap-3"><x-icon name="book" class="mt-0.5 h-5 w-5 shrink-0 text-cross-600" /><div><dt class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">Period</dt><dd class="font-semibold">{{ $program->semester }}</dd></div></div>
                        @endif
                    </dl>

                    @unless ($isPast)
                        <div x-data="countdown('{{ $iso }}')">
                            <div class="grid grid-cols-4 gap-2 text-center" x-show="!live">
                                @foreach (['d' => 'Days', 'h' => 'Hrs', 'm' => 'Min', 's' => 'Sec'] as $unit => $label)
                                    <div class="rounded-2xl bg-brand-50 px-1 py-3">
                                        <div class="font-display text-2xl font-semibold tabular-nums text-brand-900" x-text="{{ $unit }}">00</div>
                                        <div class="text-[10px] font-medium uppercase tracking-wider text-brand-950/50">{{ $label }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <p x-show="live" x-cloak class="rounded-2xl bg-emerald-50 px-4 py-3 text-center text-sm font-semibold text-emerald-700">Happening now</p>
                        </div>
                    @else
                        <p class="rounded-2xl bg-brand-50 px-4 py-3 text-center text-sm font-medium text-brand-950/60">This program has ended.</p>
                    @endunless

                    <div class="flex flex-col gap-2.5">
                        @if ($program->checkin_open)
                            <a href="{{ route('checkin.show', $program->checkin_token) }}" class="btn btn-gold"><x-icon name="check" class="h-4 w-4" /> Check in</a>
                        @endif
                        @if ($program->rsvp && ! $isPast)
                            <a href="{{ $program->rsvp }}" target="_blank" rel="noopener" class="btn btn-dark">RSVP now</a>
                        @endif
                        @unless ($isPast)
                            <a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="btn btn-outline"><x-icon name="calendar" class="h-4 w-4" /> Add to calendar</a>
                        @endunless
                        <x-share kind="button" :title="$program->name" :text="\Illuminate\Support\Str::limit($plain, 150)" :url="route('programs.show', $program)" />
                        <a href="{{ route('programs.index') }}" class="btn text-brand-950/70 hover:text-brand-900"><x-icon name="arrow-left" class="h-4 w-4" /> All programs</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
