@extends('layouts.site')
@section('title', 'Unsubscribed | LASU C&S Chapter')
@section('solid-header', '1')
@section('head')<meta name="robots" content="noindex, nofollow">@endsection

@section('content')
    <section class="grid min-h-[75svh] place-items-center bg-brand-950 px-5 pb-20 pt-32 text-white">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 text-center text-brand-950 shadow-2xl sm:p-10">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-emerald-600"><x-icon name="check" class="h-7 w-7" /></span>
            <h1 class="mt-5 font-display text-3xl font-semibold">You are unsubscribed</h1>
            <p class="mt-3 text-brand-950/65"><strong>{{ $email }}</strong> has been removed from our mailing list. We are sorry to see you go, and you are always welcome back.</p>
            <a href="{{ route('welcome') }}" class="btn btn-dark mt-7 w-full">Back to the website</a>
            <p class="mt-4 text-sm text-brand-950/55">Changed your mind? You can subscribe again at the bottom of our home page.</p>
        </div>
    </section>
@endsection
