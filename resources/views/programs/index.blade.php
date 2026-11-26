@extends('layouts.site')
@section('title', 'Programs | LASU C&S Chapter')
@section('description', 'Upcoming and past programs of the LASU Cherubim & Seraphim campus fellowship: dates, times, RSVP and calendar links.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Programs', 'eyebrow' => 'What\'s happening', 'lead' => 'Services, retreats and gatherings of the fellowship. Find a date, RSVP and add it to your calendar.'])

    <section class="py-20 lg:py-24">
        <div class="container-x">
            @if ($programs->isEmpty())
                <div class="rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-brand-900/5">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gold-300/40 text-gold-600"><x-icon name="calendar" class="h-7 w-7" /></span>
                    <h2 class="mt-5 text-2xl font-semibold">No programs yet</h2>
                    <p class="mx-auto mt-2 max-w-md text-brand-950/60">Please check again later. New programs are being planned.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        @php
                            $date = \Carbon\Carbon::parse($program->date);
                            $time = \Carbon\Carbon::parse($program->time);
                            $start = \Carbon\Carbon::parse($date->format('Y-m-d').' '.$time->format('H:i:s'));
                            $isPast = $start->isPast();
                            $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $program->details))));
                            $calendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                                .'&text='.rawurlencode($program->name)
                                .'&dates='.$start->format('Ymd\THis').'/'.$start->copy()->addHours(2)->format('Ymd\THis')
                                .'&details='.rawurlencode(\Illuminate\Support\Str::limit($plain, 500))
                                .'&location='.rawurlencode('Church Auditorium')
                                .'&ctz=Africa/Lagos';
                        @endphp
                        <article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10">
                            <a href="{{ route('programs.show', $program) }}" class="relative block overflow-hidden bg-brand-900" aria-label="{{ $program->name }}">
                                @if ($program->image)
                                    <img src="{{ cloud_img($program->image, 800) }}" alt="{{ $program->name }} flyer" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105">
                                @else
                                    <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-brand-700 to-brand-900 text-white/25"><x-icon name="cross" class="h-16 w-16" /></div>
                                @endif
                                <span class="absolute left-4 top-4 rounded-2xl bg-white px-3.5 py-2 text-center shadow-lg">
                                    <span class="block font-display text-xl font-semibold leading-none text-brand-950">{{ $date->format('d') }}</span>
                                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-wider text-cross-600">{{ $date->format('M') }}</span>
                                </span>
                                @if ($isPast)
                                    <span class="absolute right-4 top-4 rounded-full bg-brand-950/70 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white backdrop-blur">Past</span>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="font-display text-xl font-semibold leading-snug"><a href="{{ route('programs.show', $program) }}" class="hover:text-brand-600">{{ $program->name }}</a></h2>
                                <p class="mt-2 text-sm text-brand-950/60">{{ $date->format('l, F jS Y') }} &middot; {{ $time->format('g:i A') }}@if ($program->semester) &middot; {{ $program->semester }}@endif</p>
                                <p class="mt-4 text-sm leading-relaxed text-brand-950/70">{{ \Illuminate\Support\Str::words($plain, 30) }}</p>

                                <div class="mt-auto flex flex-wrap items-center gap-2 pt-6">
                                    @if ($program->checkin_open)
                                        <a href="{{ route('checkin.show', $program->checkin_token) }}" class="btn btn-gold !px-5 !py-2.5"><x-icon name="check" class="h-4 w-4" /> Check in</a>
                                    @endif
                                    <a href="{{ route('programs.show', $program) }}" class="btn btn-dark !px-5 !py-2.5">Details</a>
                                    @if ($program->rsvp && ! $isPast)
                                        <a href="{{ $program->rsvp }}" target="_blank" rel="noopener" class="btn btn-outline !px-5 !py-2.5">RSVP</a>
                                    @endif
                                    @unless ($isPast)
                                        <a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-full border border-brand-900/15 text-brand-900 transition hover:bg-brand-900 hover:text-white" aria-label="Add {{ $program->name }} to calendar" title="Add to calendar"><x-icon name="calendar" class="h-4 w-4" /></a>
                                    @endunless
                                    <div class="ml-auto"><x-share :title="$program->name" :text="\Illuminate\Support\Str::limit($plain, 150)" :url="route('programs.show', $program)" /></div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                {{ $programs->links('vendor.pagination.site') }}
            @endif
        </div>
    </section>
@endsection
