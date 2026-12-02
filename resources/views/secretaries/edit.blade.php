<x-app-layout>
    <x-slot name="header">Edit secretary or assistant</x-slot>

    <x-admin.card title="Edit secretary or assistant">
        <form action="{{ route('secretaries.update', $secretary) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.select name="campus" label="Campus" :options="array_keys(config('fellowship.campuses'))" :value="$secretary->campus" placeholder="Select a campus" :required="true" />
            <x-admin.input name="name" label="Full name" type="text" :value="$secretary->name" required minlength="5" maxlength="150" placeholder="Bro Adekale Idowu Solomon" />
                <x-admin.input name="position" label="Position" type="text" :value="$secretary->position" required minlength="3" maxlength="150" placeholder="Vice President" />
                <x-admin.image name="image" label="Photo" :current="$secretary->image" />
                <x-admin.input name="instagram" label="Instagram link" type="url" :value="$secretary->instagram" placeholder="https://instagram.com/..." />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('secretaries.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
