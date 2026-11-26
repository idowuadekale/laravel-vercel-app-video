<x-app-layout>
    <x-slot name="header">Edit album</x-slot>

    <x-admin.card title="Edit album">
        <form action="{{ route('galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="name" label="Name of program" type="text" :value="$gallery->name" required maxlength="150" />
                <x-admin.input name="date" label="Date" type="date" :value="\Carbon\Carbon::parse($gallery->date)->format('Y-m-d')" required />
                <x-admin.input name="live" label="Live session link" type="url" :value="$gallery->live" placeholder="https://youtube.com/..." />
                <x-admin.input name="link" label="Gallery link (Google Drive etc.)" type="url" :value="$gallery->link" required placeholder="https://drive.google.com/..." />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('galleries.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
