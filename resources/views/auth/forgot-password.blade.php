<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold">Forgot your password?</h1>
    <p class="mt-2 text-brand-950/60">Enter your email address and we will send you a link to choose a new one.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <x-primary-button class="w-full">Email me a reset link</x-primary-button>
        <p class="text-center text-sm"><a href="{{ route('login') }}" class="font-medium text-brand-700 hover:underline">Back to sign in</a></p>
    </form>
</x-guest-layout>
