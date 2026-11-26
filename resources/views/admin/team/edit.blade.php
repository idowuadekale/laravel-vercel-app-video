<x-app-layout>
    <x-slot name="header">Edit team member</x-slot>

    <x-admin.card title="Edit team member">
        <form action="{{ route('team.update', $team) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="name" label="Full name" type="text" :value="$team->name" required minlength="3" maxlength="100" />
                <x-admin.input name="position" label="Position" type="text" :value="$team->position" required maxlength="150" />
                <x-admin.input name="facebook" label="Facebook link" type="url" :value="$team->facebook" placeholder="https://facebook.com/..." />
                <x-admin.input name="instagram" label="Instagram link" type="url" :value="$team->instagram" placeholder="https://instagram.com/..." />
                <x-admin.image name="image" label="Photo" :current="$team->image" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('team.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
