<x-app-layout>
    <x-slot name="header">Edit account</x-slot>

    <x-admin.card :title="$account->name" :subtitle="($account->role === 'super' ? 'Super admin' : 'Admin').' account. Leave the password blank to keep it unchanged.'" class="mx-auto max-w-2xl">
        <form action="{{ route('developer.accounts.update', $account) }}" method="POST" autocomplete="off" class="grid gap-5">
            @csrf
            @method('PUT')
            <x-admin.input name="name" label="Full name" :value="$account->name" :required="true" maxlength="100" placeholder="Bro Adekale Idowu" />
            <x-admin.input name="email" label="Email" type="email" :value="$account->email" :required="true" placeholder="name@example.com" hint="Admins cannot change their own email. You do it here." />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="password" label="New password" type="password" minlength="8" autocomplete="new-password" placeholder="At least 8 characters" />
                <x-admin.input name="password_confirmation" label="Confirm new password" type="password" minlength="8" autocomplete="new-password" placeholder="Type it again" />
            </div>
            <div class="form-actions flex items-center justify-between gap-3">
                <a href="{{ route('developer.dashboard') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
