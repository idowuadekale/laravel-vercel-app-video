@extends('layouts.site')

@section('title', 'LASU C&S Chapter | Cherubim & Seraphim Church Unification Campus Fellowship, Lagos State University')
@section('description', 'Lagos State University Cherubim & Seraphim Church Unification Campus Fellowship (LASU C&S): a Christ-centered student community committed to worship, growth and fellowship.')

@section('content')
    @php
        // 1 fixed banner image (always first) + up to 4 uploaded from the admin
        $slides = collect([cld('hero/hero4')])
            ->merge(collect($images)->take(4)->map(fn ($src) => cloud_img($src, 1920)))
            ->values();

        $nextIso = $nextProgram
            ? \Carbon\Carbon::parse($nextProgram->date)->format('Y-m-d').'T'.\Carbon\Carbon::parse($nextProgram->time)->format('H:i:s').'+01:00'
            : null;

        $leaders = collect();
        if ($president) {
            $leaders->push(['person' => $president, 'role' => 'Chapter '.$president->position, 'featured' => true]);
        }
        foreach ($teams as $member) {
            $leaders->push(['person' => $member, 'role' => $member->position, 'featured' => false]);
        }

        $leaders = $leaders->take(8); // the full list lives on the Executives page

        $activitiesByDay = $activities->groupBy('day');

        $beliefs = [
            ['triangle', 'The Trinity', 'God the Father, Son and Holy Spirit.'],
            ['cross', 'Salvation by grace', 'Through faith in Jesus Christ.'],
            ['globe', 'The Great Commission', 'Making disciples of all nations.'],
            ['book', 'Biblical integrity', 'Scripture as our ultimate guide.'],
        ];
    @endphp

    {{-- ===================== HERO ===================== --}}
    <section class="relative isolate flex min-h-[100svh] items-center overflow-hidden bg-brand-950 text-white"
        x-data="{ i: 0, n: {{ $slides->count() }}, init() { if (this.n > 1) setInterval(() => { this.i = (this.i + 1) % this.n }, 7000) } }">
        <div class="absolute inset-0 -z-20">
            @foreach ($slides as $k => $src)
                <img src="{{ $src }}" alt="" decoding="async" @if ($k === 0) fetchpriority="high" @else loading="lazy" @endif
                    class="absolute inset-0 h-full w-full animate-kenburns object-cover transition-opacity duration-[1600ms] ease-in-out motion-reduce:animate-none"
                    style="opacity: {{ $k === 0 ? 1 : 0 }}" :style="{ opacity: i === {{ $k }} ? 1 : 0 }">
            @endforeach
        </div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-950/95 via-brand-900/80 to-brand-900/35"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-brand-950/70 to-transparent"></div>
        <div class="absolute -left-32 top-1/3 -z-10 h-96 w-96 rounded-full bg-gold-400/10 blur-3xl"></div>

        <div class="container-x relative grid gap-12 pb-24 pt-36 lg:grid-cols-12 lg:items-end lg:pb-28">
            <div class="lg:col-span-8">
                <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-medium tracking-wide text-white/90">
                    <x-icon name="cross" class="h-3.5 w-3.5 text-gold-300" />
                    Cherubim &amp; Seraphim Church Unification &middot; LASU Chapter
                </span>

                <h1 class="mt-7 text-4xl font-semibold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
                    {{ $landing?->welcome_heading ?: 'Your Journey with God Starts Here – Join Us!' }}
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/80 sm:text-xl">
                    {{ $landing?->welcome_bio ?: 'More Than a Church. A Family. A Calling.' }}
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="#programs" class="btn btn-gold">Upcoming programs <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="#about" class="btn btn-ghost">Who we are</a>
                    @if ($social?->video_link)
                        @if (youtube_embed($social->video_link))
                            <button type="button" class="btn btn-ghost" @click="$dispatch('open-video')"><x-icon name="play" class="h-4 w-4" /> Watch</button>
                        @else
                            <a href="{{ $social->video_link }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-icon name="play" class="h-4 w-4" /> Watch</a>
                        @endif
                    @endif
                </div>

                <div class="mt-10 flex flex-wrap gap-2.5">
                    @include('includes.site.socials')
                </div>
            </div>

            {{-- next gathering --}}
            <div class="lg:col-span-4">
                <div class="glass rounded-3xl p-6 shadow-2xl sm:p-7" @if ($nextIso) x-data="countdown('{{ $nextIso }}')" @endif>
                    <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">
                        <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-gold-300 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-gold-300"></span></span>
                        Next gathering
                    </p>
                    @if ($nextProgram)
                        <h2 class="mt-3 text-2xl font-semibold leading-snug">{{ $nextProgram->name }}</h2>
                        <p class="mt-1 text-sm text-white/70">
                            {{ \Carbon\Carbon::parse($nextProgram->date)->format('l, j F Y') }} &middot; {{ \Carbon\Carbon::parse($nextProgram->time)->format('g:i A') }}
                        </p>
                        <div class="mt-6 grid grid-cols-4 gap-2 text-center" x-show="!live">
                            @foreach (['d' => 'Days', 'h' => 'Hrs', 'm' => 'Min', 's' => 'Sec'] as $unit => $label)
                                <div class="rounded-2xl bg-brand-950/40 px-1 py-3">
                                    <div class="font-display text-3xl font-semibold tabular-nums" x-text="{{ $unit }}">00</div>
                                    <div class="mt-0.5 text-[10px] font-medium uppercase tracking-wider text-white/60">{{ $label }}</div>
                                </div>
                            @endforeach
                        </div>
                        <p x-show="live" x-cloak class="mt-6 rounded-2xl bg-gold-400 px-4 py-3 text-center text-sm font-semibold text-brand-950">It&rsquo;s happening now. Join us!</p>
                    @else
                        <h2 class="mt-3 text-2xl font-semibold leading-snug">Stay tuned</h2>
                        <p class="mt-2 text-sm leading-relaxed text-white/70">Our next program will be announced soon. Subscribe below so you never miss it.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== VIDEO MODAL (plays on this page) ===================== --}}
    @if ($social?->video_link && youtube_embed($social->video_link))
        <div x-data="{ video: false }" @open-video.window="video = true" @keydown.escape.window="video = false" x-show="video" x-cloak class="fixed inset-0 z-[70] grid place-items-center p-4" role="dialog" aria-modal="true" aria-label="Video">
            <div class="absolute inset-0 bg-brand-950/85 backdrop-blur-sm" @click="video = false"></div>
            <div class="relative w-full max-w-4xl">
                <button type="button" @click="video = false" class="absolute -top-12 right-0 grid h-10 w-10 place-items-center rounded-full bg-white/15 text-white hover:bg-white/25" aria-label="Close video"><x-icon name="close" class="h-5 w-5" /></button>
                <div class="aspect-video overflow-hidden rounded-2xl bg-black shadow-2xl">
                    <template x-if="video"><iframe src="{{ youtube_embed($social->video_link) }}" title="Welcome video" class="h-full w-full" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></template>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== MOTTO ===================== --}}
    <section class="bg-gold-400 text-brand-950">
        <div class="container-x py-5 text-center">
            <p class="font-display text-lg italic sm:text-xl">&ldquo;Remember now your creator in the days of your youth.&rdquo; <span class="not-italic font-sans text-sm font-semibold uppercase tracking-widest opacity-70">&mdash; Ecclesiastes 12:1</span></p>
        </div>
    </section>

    {{-- ===================== ABOUT ===================== --}}
    <section id="about" class="relative py-24 lg:py-32">
        <div class="container-x grid items-center gap-16 lg:grid-cols-2">
            <div class="reveal relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-4 -z-10 rounded-[2.25rem] bg-gradient-to-br from-gold-300/60 via-brand-100 to-brand-200/60"></div>
                <img src="{{ $landing?->about_img ? cloud_img($landing->about_img, 1000) : cld('hero/top4') }}" alt="Members of the LASU C&S fellowship" loading="lazy" decoding="async"
                    class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-2xl shadow-brand-900/20">
                <div class="absolute -bottom-6 -right-2 flex items-center gap-3 rounded-2xl bg-white px-5 py-4 shadow-xl ring-1 ring-brand-900/5 sm:-right-6">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-cross-600 text-white"><x-icon name="cross" class="h-5 w-5" /></span>
                    <div>
                        <p class="font-display text-lg font-semibold leading-none">Citizen of heaven</p>
                        <p class="mt-1 text-xs text-brand-950/60">LASU main campus</p>
                    </div>
                </div>
            </div>

            <div class="reveal" data-delay="1">
                <span class="eyebrow">{{ $landing?->about_heading ?: 'About us' }}</span>
                <h2 class="section-title mt-4">Cherubim &amp; Seraphim Church Unification Campus Fellowship, <span class="text-brand-600">LASU Chapter</span></h2>
                <p class="mt-6 text-lg leading-relaxed text-brand-950/75">
                    {{ $landing?->about_info ?: 'Rooted in love, truth, and purpose, we are a Christ-centered community on LASU main campus committed to worship, growth, and fellowship.' }}
                </p>

                <p class="mt-8 text-xs font-semibold uppercase tracking-[0.2em] text-brand-950/50">We believe in</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($beliefs as [$icon, $title, $text])
                        <div class="flex gap-3.5 rounded-2xl border border-brand-900/10 bg-white p-4 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-900/5">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon :name="$icon" class="h-5 w-5" /></span>
                            <div>
                                <p class="font-semibold leading-tight">{{ $title }}</p>
                                <p class="mt-1 text-sm leading-snug text-brand-950/60">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('aboutus') }}" class="btn btn-dark mt-9">Learn more about us <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
        </div>
    </section>

    {{-- ===================== LEADERS ===================== --}}
    <section class="bg-white py-24 lg:py-28">
        <div class="container-x">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="reveal">
                    <span class="eyebrow">Leadership</span>
                    <h2 class="section-title mt-4">Meet our leaders</h2>
                </div>
                <a href="{{ route('executives.index') }}" class="btn btn-outline reveal self-start sm:self-auto">
                    Chapter executives
                    @if ($AdmYear?->year1 && $AdmYear?->year2)
                        <span class="rounded-full bg-gold-300/50 px-2.5 py-0.5 text-xs">{{ $AdmYear->year1 }}&ndash;{{ $AdmYear->year2 }}</span>
                    @endif
                </a>
            </div>

            @if ($leaders->isEmpty())
                <p class="mt-12 rounded-3xl bg-brand-50 p-10 text-center text-brand-950/60">Our leaders will be listed here soon.</p>
            @else
                <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($leaders as $row)
                        @php $p = $row['person']; @endphp
                        <article class="reveal group relative overflow-hidden rounded-3xl bg-brand-900 {{ $row['featured'] ? 'ring-4 ring-gold-400/70' : '' }}" data-delay="{{ ($loop->index % 4) }}">
                            @if ($p->image)
                                <img src="{{ cloud_img($p->image, 700) }}" alt="{{ $p->name }}" loading="lazy" decoding="async"
                                    class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-brand-700 to-brand-900 font-display text-7xl font-semibold text-white/30">{{ mb_substr($p->name, 0, 1) }}</div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/20 to-transparent"></div>
                            @if ($row['featured'])
                                <span class="absolute left-4 top-4 rounded-full bg-gold-400 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-brand-950">President</span>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                <h3 class="text-xl font-semibold leading-tight">{{ $p->name }}</h3>
                                <p class="mt-1 text-sm text-white/75">{{ $row['role'] }}</p>
                                @if (! empty($p->facebook) || ! empty($p->instagram))
                                    <div class="mt-3 flex gap-2 transition duration-300 lg:translate-y-2 lg:opacity-0 lg:group-hover:translate-y-0 lg:group-hover:opacity-100">
                                        @if (! empty($p->facebook))
                                            <a href="{{ $p->facebook }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-white/15 backdrop-blur hover:bg-gold-400 hover:text-brand-950" aria-label="{{ $p->name }} on Facebook"><x-icon name="facebook" class="h-4 w-4" /></a>
                                        @endif
                                        @if (! empty($p->instagram))
                                            <a href="{{ $p->instagram }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-full bg-white/15 backdrop-blur hover:bg-gold-400 hover:text-brand-950" aria-label="{{ $p->name }} on Instagram"><x-icon name="instagram" class="h-4 w-4" /></a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===================== ACTIVITIES ===================== --}}
    <section id="activities" class="relative overflow-hidden bg-brand-950 py-24 text-white lg:py-32">
        <div class="absolute -right-24 top-10 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
        <div class="container-x relative grid gap-14 lg:grid-cols-12">
            <div class="reveal lg:sticky lg:top-28 lg:col-span-4 lg:self-start">
                <span class="eyebrow eyebrow-light">Weekly rhythm</span>
                <h2 class="section-title mt-4">Our activities</h2>
                <p class="mt-5 text-lg leading-relaxed text-white/70">Where we gather every week to pray, study the Word and grow together. Tap any activity for details.</p>
            </div>

            <div class="space-y-10 lg:col-span-8">
                @forelse ($activitiesByDay as $day => $items)
                    <div class="reveal">
                        <h3 class="flex items-center gap-3 font-sans text-sm font-semibold uppercase tracking-[0.2em] text-gold-300">
                            <x-icon name="calendar" class="h-4 w-4" /> {{ $day }}
                        </h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($items as $activity)
                                <div x-data="{ open: false }" class="overflow-hidden rounded-2xl border border-white/10 bg-white/5 transition hover:bg-white/10">
                                    <button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                                        <span class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-6">
                                            <span class="flex shrink-0 items-center gap-2 text-sm font-medium text-gold-300 sm:w-44">
                                                <x-icon name="clock" class="h-4 w-4" />
                                                {{ \Carbon\Carbon::parse($activity->time1)->format('g:i A') }} &ndash; {{ \Carbon\Carbon::parse($activity->time2)->format('g:i A') }}
                                            </span>
                                            <span class="text-lg font-semibold leading-snug">{{ $activity->title }}</span>
                                        </span>
                                        <x-icon name="chevron-down" class="h-5 w-5 shrink-0 text-white/60 transition-transform duration-300" ::class="open ? 'rotate-180' : ''" />
                                    </button>
                                    <div x-show="open" x-cloak x-transition.opacity.duration.200ms>
                                        <div class="rich border-t border-white/10 px-5 pb-5 pt-4 text-white/75 sm:px-6">{!! $activity->body !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="rounded-3xl border border-white/10 bg-white/5 p-10 text-center text-white/60">The weekly schedule will be published soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== PROGRAMS ===================== --}}
    <section id="programs" class="py-24 lg:py-32">
        <div class="container-x" x-data="carousel(5500)" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="reveal">
                    <span class="eyebrow">Mark your calendar</span>
                    <h2 class="section-title mt-4">Upcoming programs</h2>
                </div>
                <div class="flex items-center gap-3 self-start sm:self-auto">
                    @if ($programs->count() > 1)
                        <button type="button" @click="prev()" class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/15 bg-white transition hover:bg-brand-900 hover:text-white" aria-label="Previous programs"><x-icon name="arrow-left" class="h-4 w-4" /></button>
                        <button type="button" @click="next()" class="grid h-11 w-11 place-items-center rounded-full border border-brand-900/15 bg-white transition hover:bg-brand-900 hover:text-white" aria-label="Next programs"><x-icon name="arrow-right" class="h-4 w-4" /></button>
                    @endif
                    <a href="{{ route('programs.index') }}" class="btn btn-outline">All programs <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
            </div>

            @if ($programs->isEmpty())
                <div class="mt-12 rounded-3xl bg-white p-12 text-center shadow-sm ring-1 ring-brand-900/5">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gold-300/40 text-gold-600"><x-icon name="calendar" class="h-7 w-7" /></span>
                    <h3 class="mt-5 text-2xl font-semibold">Stay tuned!</h3>
                    <p class="mx-auto mt-2 max-w-md text-brand-950/60">New programs are being planned. Subscribe to our newsletter to hear about them first.</p>
                </div>
            @else
                <div x-ref="track" class="no-scrollbar mt-12 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-6" tabindex="0" aria-label="Upcoming programs"
                    @touchstart.passive="paused = true" @touchend.passive="setTimeout(() => paused = false, 8000)">
                    @foreach ($programs as $program)
                        @php
                            $date = \Carbon\Carbon::parse($program->date);
                            $time = \Carbon\Carbon::parse($program->time);
                            $start = \Carbon\Carbon::parse($date->format('Y-m-d').' '.$time->format('H:i:s'));
                            $iso = $date->format('Y-m-d').'T'.$time->format('H:i:s').'+01:00';
                            $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $program->details))));
                            $calendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                                .'&text='.rawurlencode($program->name)
                                .'&dates='.$start->format('Ymd\THis').'/'.$start->copy()->addHours(2)->format('Ymd\THis')
                                .'&details='.rawurlencode(\Illuminate\Support\Str::limit($plain, 500))
                                .'&location='.rawurlencode('Church Main Hall')
                                .'&ctz=Africa/Lagos';
                        @endphp
                        <article x-data="countdown('{{ $iso }}')" class="snap-card snap-start group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand-900/5 transition duration-300 hover:shadow-xl hover:shadow-brand-900/10">
                            @if ($program->image)
                                <img src="{{ cloud_img($program->image, 800) }}" alt="{{ $program->name }}" loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover">
                            @endif
                            <div class="flex flex-1 flex-col p-6 sm:p-7">
                                <div class="flex items-start gap-4">
                                    <div class="shrink-0 rounded-2xl bg-brand-900 px-4 py-2.5 text-center text-white">
                                        <div class="font-display text-2xl font-semibold leading-none">{{ $date->format('d') }}</div>
                                        <div class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-gold-300">{{ $date->format('M') }}</div>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-xl font-semibold leading-snug"><a href="{{ route('programs.show', $program) }}" class="hover:text-brand-600">{{ $program->name }}</a></h3>
                                        <p class="mt-1 text-sm text-brand-950/60">{{ $date->format('l') }} &middot; {{ $time->format('g:i A') }}</p>
                                    </div>
                                </div>

                                @if ($program->semester)
                                    <span class="mt-4 self-start rounded-full bg-gold-300/40 px-3 py-1 text-xs font-semibold text-gold-600">{{ $program->semester }}</span>
                                @endif

                                <div class="mt-5 rounded-2xl bg-paper px-4 py-3 text-center text-sm font-medium text-brand-900" x-show="!live">
                                    Starts in
                                    <span class="font-display text-base font-semibold tabular-nums"><span x-text="d">00</span>d <span x-text="h">00</span>h <span x-text="m">00</span>m <span x-text="s">00</span>s</span>
                                </div>
                                <div class="mt-5 rounded-2xl bg-emerald-50 px-4 py-3 text-center text-sm font-semibold text-emerald-700" x-show="live" x-cloak>Happening now</div>

                                <div class="mt-auto space-y-2.5 pt-6">
                                    @if ($program->checkin_open)
                                        <a href="{{ route('checkin.show', $program->checkin_token) }}" class="btn btn-gold w-full !py-2.5"><x-icon name="check" class="h-4 w-4" /> Check in</a>
                                    @endif
                                    <div class="flex items-center gap-2.5">
                                        @if ($program->rsvp)
                                            <a href="{{ $program->rsvp }}" target="_blank" rel="noopener" class="btn btn-dark flex-1 !px-5 !py-2.5">RSVP</a>
                                        @else
                                            <a href="{{ route('programs.show', $program) }}" class="btn btn-dark flex-1 !px-5 !py-2.5">Details</a>
                                        @endif
                                        <a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-full border border-brand-900/15 text-brand-900 transition hover:bg-brand-900 hover:text-white" aria-label="Add {{ $program->name }} to calendar" title="Add to calendar"><x-icon name="calendar" class="h-4 w-4" /></a>
                                        <x-share :title="$program->name" :text="\Illuminate\Support\Str::limit($plain, 150)" :url="route('programs.show', $program)" />
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===================== GALLERY ===================== --}}
    <section class="bg-white py-24 lg:py-28" x-data="{ lb: null }" @keydown.escape.window="lb = null">
        <div class="container-x">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="reveal">
                    <span class="eyebrow">Moments</span>
                    <h2 class="section-title mt-4">Life in the fellowship</h2>
                </div>
                <a href="{{ route('galleries.index') }}" class="btn btn-outline reveal self-start sm:self-auto">Full gallery <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>

            @if ($galleryImages->isEmpty())
                <p class="mt-12 rounded-3xl bg-brand-50 p-10 text-center text-brand-950/60">No photos in the gallery yet.</p>
            @else
                <div class="mt-12 columns-2 gap-3 sm:columns-3 sm:gap-4 lg:columns-4">
                    @foreach ($galleryImages as $img)
                        <button type="button" class="reveal group relative mb-3 block w-full break-inside-avoid overflow-hidden rounded-2xl bg-brand-100 sm:mb-4"
                            @click="lb = { src: @js(cloud_img($img->image, 1600)), alt: @js($img->short_bio ?: 'Fellowship photo') }"
                            aria-label="Open photo{{ $img->short_bio ? ': '.$img->short_bio : '' }}">
                            <img src="{{ cloud_img($img->image, 640) }}" alt="{{ $img->short_bio ?: 'Fellowship photo' }}" loading="lazy" decoding="async" class="w-full transition duration-700 group-hover:scale-105">
                            @if ($img->short_bio)
                                <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-950/85 to-transparent p-4 pt-10 text-left text-sm font-medium text-white opacity-0 transition group-hover:opacity-100">{{ $img->short_bio }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div x-show="lb" x-cloak x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-brand-950/90 p-4 backdrop-blur-sm" @click="lb = null" role="dialog" aria-modal="true">
            <button type="button" class="absolute right-5 top-5 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" @click="lb = null" aria-label="Close"><x-icon name="close" /></button>
            <template x-if="lb">
                <figure class="max-h-full max-w-5xl" @click.stop>
                    <img :src="lb.src" :alt="lb.alt" class="max-h-[85vh] rounded-2xl object-contain shadow-2xl">
                    <figcaption class="mt-3 text-center text-sm text-white/80" x-text="lb.alt"></figcaption>
                </figure>
            </template>
        </div>
    </section>

    {{-- ===================== BIRTHDAYS ===================== --}}
    @if ($birthdays->isNotEmpty())
        <section class="bg-gold-300/20 py-20 lg:py-24">
            <div class="container-x">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                    <div class="reveal">
                        <span class="eyebrow">Celebrating you</span>
                        <h2 class="section-title mt-4">Birthdays in {{ now('Africa/Lagos')->format('F') }}</h2>
                    </div>
                    <a href="{{ route('birthdays.index') }}" class="btn btn-outline reveal self-start sm:self-auto">See all birthdays <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($birthdays as $b)
                        @php $d = \Carbon\Carbon::parse($b->dob); $isToday = $d->month === now('Africa/Lagos')->month && $d->day === now('Africa/Lagos')->day; @endphp
                        <div class="reveal flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-brand-900/5 {{ $isToday ? 'ring-2 !ring-gold-400' : '' }}">
                            @if ($b->image)
                                <img src="{{ cloud_img($b->image, 160) }}" alt="" loading="lazy" class="h-12 w-12 shrink-0 rounded-full object-cover">
                            @else
                                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-brand-900 font-display text-lg font-semibold text-white">{{ mb_substr($b->name, 0, 1) }}</span>
                            @endif
                            <div class="min-w-0">
                                <p class="truncate font-semibold leading-tight">{{ $b->name }}</p>
                                <p class="mt-0.5 text-sm {{ $isToday ? 'font-semibold text-gold-600' : 'text-brand-950/55' }}">{{ $isToday ? 'Today!' : $d->format('j F') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== FAQ ===================== --}}
    <section id="faq" class="py-24 lg:py-32">
        <div class="container-x grid gap-14 lg:grid-cols-12">
            <div class="reveal lg:col-span-5">
                <span class="eyebrow">FAQ</span>
                <h2 class="section-title mt-4">Have a question?</h2>
                <p class="section-lead">Got questions? We&rsquo;ve got answers. Here&rsquo;s everything about our fellowship: what we do, how to join and what to expect.</p>
                <a href="{{ route('contact') }}" class="btn btn-dark mt-8">Ask us directly <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>

            <div class="lg:col-span-7" x-data="{ open: 0 }">
                @forelse ($faqs as $faq)
                    <div class="reveal border-b border-brand-900/10 first:border-t">
                        <button type="button" class="flex w-full items-center justify-between gap-6 py-6 text-left"
                            @click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}" :aria-expanded="open === {{ $loop->index }}">
                            <span class="font-display text-xl font-semibold leading-snug sm:text-2xl">{{ $faq->title }}</span>
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-brand-900/15 transition duration-300" :class="open === {{ $loop->index }} ? 'rotate-45 bg-brand-900 text-white' : ''">
                                <x-icon name="plus" class="h-4 w-4" />
                            </span>
                        </button>
                        <div x-show="open === {{ $loop->index }}" x-cloak x-transition.opacity.duration.200ms>
                            <p class="whitespace-pre-line pb-6 pr-12 leading-relaxed text-brand-950/70">{{ strip_tags(html_entity_decode($faq->body)) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="rounded-3xl bg-white p-10 text-center text-brand-950/60 ring-1 ring-brand-900/5">Frequently asked questions will be added soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== GIVING ===================== --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950 py-24 text-white lg:py-28">
        <div class="absolute -left-20 top-0 h-80 w-80 rounded-full bg-gold-400/15 blur-3xl"></div>
        <div class="container-x relative grid items-center gap-14 lg:grid-cols-2">
            <div class="reveal">
                <span class="eyebrow eyebrow-light">Giving</span>
                <h2 class="section-title mt-4">Be a Kingdom Builder.</h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/75">
                    Your giving makes a difference. Every seed you sow helps us reach more students, grow spiritually, and carry out impactful events on campus and beyond. Join us in building a generation that shines for Christ. No gift is too small, only a willing heart.
                </p>
                <button type="button" @click="giveOpen = true" class="btn btn-gold mt-9"><x-icon name="gift" class="h-4 w-4" /> Sow a seed</button>
            </div>
            <div class="reveal relative mx-auto grid max-w-md grid-cols-2 gap-4" data-delay="1">
                <img src="{{ cld('gallery/support-1', 600) }}" alt="" loading="lazy" decoding="async" class="aspect-square w-full -rotate-3 rounded-3xl object-cover shadow-2xl ring-4 ring-white/10">
                <img src="{{ cld('gallery/support-2', 600) }}" alt="" loading="lazy" decoding="async" class="mt-10 aspect-square w-full rotate-3 rounded-3xl object-cover shadow-2xl ring-4 ring-white/10">
            </div>
        </div>
    </section>

    {{-- ===================== NEWSLETTER ===================== --}}
    <section id="newsletter" class="py-24 lg:py-28">
        <div class="container-x">
            <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-white p-8 shadow-xl shadow-brand-900/5 ring-1 ring-brand-900/5 sm:p-12 lg:p-16">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-gold-300/30 blur-3xl"></div>
                <div class="relative grid items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <span class="eyebrow">Newsletter</span>
                        <h2 class="section-title mt-4">Stay in the loop</h2>
                        <p class="section-lead">Subscribe to receive updates and news about upcoming fellowship activities. We&rsquo;d love to grow in faith and community with you.</p>
                        <form action="{{ route('subscribe') }}" method="post" class="mt-8 flex max-w-lg flex-col gap-3 sm:flex-row">
                            @csrf
                            <label for="subscribe-email" class="sr-only">Email address</label>
                            <input type="email" name="email" id="subscribe-email" required minlength="3" maxlength="300" placeholder="Enter your email address"
                                class="w-full flex-1 rounded-full border border-brand-900/15 bg-paper px-6 py-3.5 text-base placeholder:text-brand-950/40 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                            <button type="submit" class="btn btn-dark !px-8 !py-3.5">Subscribe</button>
                        </form>
                        @error('email')
                            <p class="mt-3 text-sm font-medium text-cross-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="hidden lg:col-span-5 lg:block">
                        <img src="{{ cld('gallery/callout', 700) }}" alt="" loading="lazy" decoding="async" class="mx-auto max-h-80 w-auto">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== JOURNAL ===================== --}}
    <section class="pb-24 lg:pb-32">
        <div class="container-x">
            <div class="reveal text-center">
                <span class="eyebrow">Fellowship journal</span>
                <h2 class="section-title mt-4">Keep up with us</h2>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ([
                    ['blog/blog-2', 'In case you missed it', 'Church announcement page for every administration', route('announcements.index'), 'bell', 'Stay updated'],
                    ['hero/past_cns', 'Our executives', 'Meet the executives of every campus', route('executives.index'), 'users', 'Ojo, Ikeja and Epe'],
                ] as [$img, $kicker, $title, $url, $icon, $badge])
                    <a href="{{ $url }}" class="reveal group relative block overflow-hidden rounded-3xl bg-brand-900 text-white" data-delay="{{ $loop->index }}">
                        <img src="{{ cld($img, 900) }}" alt="" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover opacity-80 transition duration-700 group-hover:scale-105 group-hover:opacity-60">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/30 to-transparent"></div>
                        <span class="glass absolute left-5 top-5 inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-medium"><x-icon :name="$icon" class="h-3.5 w-3.5" /> {{ $badge }}</span>
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">{{ $kicker }}</p>
                            <h3 class="mt-2 text-2xl font-semibold leading-snug sm:text-3xl">{{ $title }}</h3>
                            <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold">Read more <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== LATEST ANNOUNCEMENTS POPUP (once a day) ===================== --}}
    @if ($announcements->count())
        <div x-data="announcementPopup({{ $announcements->count() }})" x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true" aria-labelledby="ann-title" @keydown.escape.window="open = false">
            <div class="absolute inset-0 bg-brand-950/70 backdrop-blur-sm" @click="open = false" x-show="open" x-transition.opacity></div>
            <div x-show="open" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-6 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
                class="relative w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="bg-gradient-to-br from-brand-900 to-brand-700 px-7 pb-6 pt-7 text-white">
                    <div class="flex items-center justify-between">
                        <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-gold-300"><x-icon name="bell" class="h-4 w-4" /> Quick announcements</p>
                        <button type="button" @click="open = false" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 hover:bg-white/20" aria-label="Close"><x-icon name="close" class="h-4 w-4" /></button>
                    </div>
                </div>
                <div class="px-7 py-6">
                    @foreach ($announcements as $a)
                        <div x-show="i === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif>
                            @if ($a->tag)
                                <span class="rounded-full bg-gold-300/40 px-3 py-1 text-xs font-semibold text-gold-600">{{ $a->tag }}</span>
                            @endif
                            <h3 @if ($loop->first) id="ann-title" @endif class="mt-3 text-2xl font-semibold leading-snug">{{ $a->title }}</h3>
                            <p class="mt-3 leading-relaxed text-brand-950/70">{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($a->body)), 240) }}</p>
                            <a href="{{ route('announcements.show', $a) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-900">Read more <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        </div>
                    @endforeach
                </div>
                @if ($announcements->count() > 1)
                    <div class="flex items-center justify-between border-t border-brand-900/10 px-7 py-4">
                        <button type="button" @click="prev()" class="grid h-10 w-10 place-items-center rounded-full border border-brand-900/15 hover:bg-brand-50" aria-label="Previous"><x-icon name="arrow-left" class="h-4 w-4" /></button>
                        <div class="flex gap-1.5">
                            @foreach ($announcements as $a)
                                <span class="h-1.5 rounded-full transition-all" :class="i === {{ $loop->index }} ? 'w-6 bg-brand-700' : 'w-1.5 bg-brand-900/20'"></span>
                            @endforeach
                        </div>
                        <button type="button" @click="next()" class="grid h-10 w-10 place-items-center rounded-full border border-brand-900/15 hover:bg-brand-50" aria-label="Next"><x-icon name="arrow-right" class="h-4 w-4" /></button>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
