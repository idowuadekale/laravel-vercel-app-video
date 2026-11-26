<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold">Welcome back</h1>
    <p class="mt-2 text-brand-950/60">Sign in to manage the LASU C&S website.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-brand-950/70">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-brand-900/30 text-brand-700 focus:ring-brand-600">
                Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-brand-700 hover:underline">Forgot password?</a>
            @endif
        </div>
        <x-primary-button class="w-full">Sign in</x-primary-button>
    </form>
</x-guest-layout>
