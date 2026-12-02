@extends('layouts.site')
@section('title', 'Unsubscribe | LASU C&S Chapter')
@section('solid-header', '1')
@section('head')<meta name="robots" content="noindex, nofollow">@endsection

@section('content')
    <section class="grid min-h-[75svh] place-items-center bg-brand-950 px-5 pb-20 pt-32 text-white">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 text-center text-brand-950 shadow-2xl sm:p-10">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-brand-50 text-brand-700"><x-icon name="mail" class="h-7 w-7" /></span>
            <h1 class="mt-5 font-display text-3xl font-semibold">Unsubscribe?</h1>
            <p class="mt-3 text-brand-950/65">Remove <strong>{{ $email }}</strong> from the {{ config('app.name') }} newsletter?</p>
            <form method="POST" action="{{ request()->fullUrl() }}" class="mt-7 grid gap-3">
                @csrf
                <button type="submit" class="btn btn-dark w-full">Yes, unsubscribe me</button>
                <a href="{{ route('welcome') }}" class="btn btn-outline w-full">No, keep me subscribed</a>
            </form>
        </div>
    </section>
@endsection
