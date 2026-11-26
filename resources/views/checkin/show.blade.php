@extends('layouts.site')
@php
    $date = \Carbon\Carbon::parse($program->date);
    $time = \Carbon\Carbon::parse($program->time);
    $tz = 'Africa/Lagos';
    $levels = \App\Models\Attendance::LEVELS;
@endphp
@section('title', 'Check in: '.$program->name.' | LASU C&S Chapter')
@section('description', 'Check in and out of '.$program->name.'.')
@section('solid-header', '1')
@section('head')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    <section class="relative isolate min-h-[85svh] overflow-hidden bg-brand-950 px-5 pb-20 pt-32 text-white">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950"></div>
        <div class="absolute -right-24 -top-24 -z-10 h-96 w-96 rounded-full bg-gold-400/15 blur-3xl"></div>

        <div class="mx-auto max-w-md">
            <span class="eyebrow eyebrow-light">Program attendance</span>
            <h1 class="mt-4 text-3xl font-semibold leading-tight sm:text-4xl">{{ $program->name }}</h1>
            <p class="mt-2 text-white/70">{{ $date->format('l, j F Y') }} &middot; {{ $time->format('g:i A') }}</p>

            <div class="mt-8 rounded-3xl bg-white p-6 text-brand-950 shadow-2xl sm:p-8">
                @if ($mine)
                    <div class="text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-full {{ $mine->checked_out_at ? 'bg-brand-50 text-brand-700' : 'bg-emerald-50 text-emerald-600' }}"><x-icon name="check" class="h-7 w-7" /></span>
                        <h2 class="mt-4 font-display text-2xl font-semibold">{{ $mine->checked_out_at ? 'You are checked out' : 'You are checked in' }}</h2>
                        <p class="mt-1 font-semibold">{{ $mine->name }}</p>
                        <p class="mt-2 text-sm text-brand-950/60">
                            In at {{ $mine->checked_in_at->timezone($tz)->format('g:i A') }}@if ($mine->checked_out_at) &middot; out at {{ $mine->checked_out_at->timezone($tz)->format('g:i A') }}@endif
                        </p>
                    </div>
                    @unless ($mine->checked_out_at)
                        <form method="POST" action="{{ route('checkin.out', $program->checkin_token) }}" class="mt-6">
                            @csrf
                            <button type="submit" class="btn btn-dark w-full">Check out</button>
                            <p class="mt-3 text-center text-xs text-brand-950/50">Tap this when you are leaving.</p>
                        </form>
                    @else
                        <p class="mt-6 text-center text-sm text-brand-950/65">Thank you for coming. God bless you!</p>
                    @endunless
                @elseif ($program->checkin_open)
                    <h2 class="font-display text-2xl font-semibold">Check in</h2>
                    <p class="mt-1 text-sm text-brand-950/60">Enter your details to record your attendance.</p>
                    @include('checkin.form')
                @else
                    <div class="text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-brand-50 text-brand-700"><x-icon name="clock" class="h-7 w-7" /></span>
                        <h2 class="mt-4 font-display text-2xl font-semibold">Check-in is not open</h2>
                        <p class="mt-2 text-sm text-brand-950/65">It opens when the program starts. Please ask a leader if you are here and cannot check in.</p>
                    </div>
                @endif

                {{-- someone else / another phone --}}
                <details class="mt-6 border-t border-brand-900/10 pt-5 text-sm" @if ($errors->has('name') && ! $mine && ! $program->checkin_open) open @endif>
                    <summary class="cursor-pointer text-center font-semibold text-brand-700">@if ($mine) Check someone else in or out @else Already checked in? Check out here @endif</summary>
                    <form method="POST" action="{{ route('checkin.out', $program->checkin_token) }}" class="mt-4 space-y-3">
                        @csrf
                        <label for="out_name" class="field-label">Name you used to check in</label>
                        <input id="out_name" name="name" type="text" value="{{ old('name') }}" maxlength="120" required class="field-input">
                        @if ($errors->has('name') && old('name') !== null && ! $mine && ! $program->checkin_open)<p class="field-error">{{ $errors->first('name') }}</p>@endif
                        <button type="submit" class="btn btn-outline w-full">Check out</button>
                    </form>
                    @if ($mine && $program->checkin_open)
                        <div class="mt-6 border-t border-brand-900/10 pt-5">
                            <p class="font-semibold">Check someone else in</p>
                            @include('checkin.form')
                        </div>
                    @endif
                </details>
            </div>
        </div>
    </section>
@endsection
