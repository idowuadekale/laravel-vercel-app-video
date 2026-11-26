<x-app-layout>
    <x-slot name="header">Edit leader</x-slot>

    <x-admin.card title="Edit leader">
        <form action="{{ route('leaders.update', $leader) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="name" label="Full name" type="text" :value="$leader->name" required minlength="3" maxlength="250" placeholder="Mr Adefuye Solomon" />
                <x-admin.input name="class" label="Class" type="text" :value="$leader->class" required placeholder="Class of 2026" />
                <x-admin.input name="position" label="Position" type="text" :value="$leader->position" required placeholder="First President" />
                <x-admin.image name="image" label="Photo" :current="$leader->image" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('leaders.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
