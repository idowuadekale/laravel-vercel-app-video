<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold">Confirm your password</h1>
    <p class="mt-2 text-brand-950/60">This is a secure area. Please confirm your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <x-primary-button class="w-full">Confirm</x-primary-button>
    </form>
</x-guest-layout>
