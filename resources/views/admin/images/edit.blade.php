<x-app-layout>
    <x-slot name="header">Edit image</x-slot>

    <x-admin.card title="Edit image">
        <form action="{{ route('images.update', $group) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.image name="image" label="Photo" :current="$group->image" :required="true" />
                <x-admin.input name="short_bio" label="Short caption" type="text" :value="$group->short_bio" maxlength="150" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('images.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
