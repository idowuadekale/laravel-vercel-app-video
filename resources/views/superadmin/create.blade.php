<x-app-layout>
    <x-slot name="header">New admin</x-slot>

    <x-admin.card title="Create an admin" subtitle="They will be able to manage all website content." class="mx-auto max-w-2xl">
        <form action="{{ route('superadmin.store') }}" method="POST" autocomplete="off" class="grid gap-5">
            @csrf
            <x-admin.input name="name" label="Full name" :required="true" maxlength="100" />
            <x-admin.input name="email" label="Email" type="email" :required="true" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="password" label="Password" type="password" :required="true" minlength="6" autocomplete="new-password" />
                <x-admin.input name="password_confirmation" label="Confirm password" type="password" :required="true" minlength="6" autocomplete="new-password" />
            </div>
            <div class="form-actions flex items-center justify-between gap-3">
                <a href="{{ route('superadmin.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Create account</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
