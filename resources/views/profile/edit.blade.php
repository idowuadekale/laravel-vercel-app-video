<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    <div class="mx-auto grid max-w-3xl gap-8">
        <x-admin.card title="Profile information" subtitle="Your name and the email you sign in with.">
            <form method="POST" action="{{ route('profile.update') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf
                @method('PATCH')
                <x-admin.input name="name" label="Name" :value="$user->name" :required="true" maxlength="255" autocomplete="name" />
                <x-admin.input name="email" label="Email" type="email" :value="$user->email" :required="true" autocomplete="username" :readonly="$user->role === 'admin'" :hint="$user->role === 'admin' ? 'Only the developer can change your email address.' : null" />
                <div class="form-actions flex justify-end sm:col-span-2"><x-admin.submit>Save</x-admin.submit></div>
            </form>
        </x-admin.card>

        <x-admin.card title="Change password" subtitle="Use a long, unique password.">
            <form method="POST" action="{{ route('password.update') }}" class="grid gap-5">
                @csrf
                @method('PUT')
                @foreach ([['current_password', 'Current password', 'current-password'], ['password', 'New password', 'new-password'], ['password_confirmation', 'Confirm new password', 'new-password']] as [$field, $label, $auto])
                    <div>
                        <label for="update_{{ $field }}" class="field-label">{{ $label }}</label>
                        <input id="update_{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $auto }}" class="field-input" required>
                        @if ($errors->updatePassword->has($field))<p class="field-error">{{ $errors->updatePassword->first($field) }}</p>@endif
                    </div>
                @endforeach
                <div class="form-actions flex justify-end"><x-admin.submit>Update password</x-admin.submit></div>
            </form>
        </x-admin.card>

    </div>
</x-app-layout>
