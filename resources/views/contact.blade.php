@extends('layouts.site')
@section('title', 'Contact Us | LASU C&S Chapter')
@section('description', 'Get in touch with the LASU Cherubim & Seraphim campus fellowship: send a message, find our address and contact details.')
@section('solid-header', '1')

@section('content')
    @include('includes.site.page-header', ['title' => 'Get in touch', 'eyebrow' => 'Contact', 'lead' => 'Questions, prayer requests or ideas? Send us a message and we will respond.'])

    <section class="py-20 lg:py-24">
        <div class="container-x grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <form action="{{ route('contact.send') }}" method="POST" class="rounded-3xl bg-white p-7 shadow-sm ring-1 ring-brand-900/5 sm:p-10">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="text-sm font-semibold">Your name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="150" placeholder="Your full name" title="Example: Adebayo Johnson" class="mt-2 w-full rounded-2xl border border-brand-900/15 bg-paper px-5 py-3.5 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                            @error('name') <p class="mt-1.5 text-sm text-cross-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="text-sm font-semibold">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" placeholder="you@example.com" title="Example: you@example.com" class="mt-2 w-full rounded-2xl border border-brand-900/15 bg-paper px-5 py-3.5 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                            @error('email') <p class="mt-1.5 text-sm text-cross-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="mt-5">
                        <label for="phone" class="text-sm font-semibold">WhatsApp number <span class="font-normal text-brand-950/40">(optional)</span></label>
                        <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" maxlength="30" placeholder="0803 123 4567" title="Example: 0803 123 4567. We only use it to reply to you." class="mt-2 w-full rounded-2xl border border-brand-900/15 bg-paper px-5 py-3.5 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                        <p class="mt-1.5 text-xs text-brand-950/50">So we can answer you on WhatsApp if that is easier for you.</p>
                        @error('phone') <p class="mt-1.5 text-sm text-cross-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                    <div class="mt-5">
                        <label for="subject" class="text-sm font-semibold">Subject</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="200" placeholder="How can we help you?" title="Example: Question about the Friday service" class="mt-2 w-full rounded-2xl border border-brand-900/15 bg-paper px-5 py-3.5 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
                        @error('subject') <p class="mt-1.5 text-sm text-cross-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="mt-5">
                        <label for="message" class="text-sm font-semibold">Message</label>
                        <textarea id="message" name="message" rows="7" required maxlength="5000" placeholder="Write your message here..." title="Tell us what you would like us to know" class="mt-2 w-full rounded-2xl border border-brand-900/15 bg-paper px-5 py-3.5 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1.5 text-sm text-cross-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn btn-dark mt-7 w-full sm:w-auto">Send message <x-icon name="arrow-right" class="h-4 w-4" /></button>
                </form>
            </div>

            <div class="space-y-5 lg:col-span-5">
                @foreach ([
                    ['map-pin', 'Address', $landing?->address, null],
                    ['phone', 'Phone', $landing?->phone, $landing?->phone ? 'tel:'.preg_replace('/\s+/', '', $landing->phone) : null],
                    ['mail', 'Email', $landing?->email, $landing?->email ? 'mailto:'.$landing->email : null],
                ] as [$icon, $label, $value, $href])
                    <div class="flex gap-4 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-brand-900/5">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-700"><x-icon :name="$icon" class="h-5 w-5" /></span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-950/50">{{ $label }}</p>
                            @if ($value && $href)
                                <a href="{{ $href }}" class="mt-1 block break-words font-semibold hover:text-brand-600">{{ $value }}</a>
                            @else
                                <p class="mt-1 font-semibold">{{ $value ?: 'Not available' }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if (! empty($landing?->map))
                    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand-900/5">
                        <iframe src="{{ $landing->map }}" title="Our location" class="h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
