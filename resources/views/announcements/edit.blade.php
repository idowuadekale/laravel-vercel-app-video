@php $tags = ['General', 'Event', 'Reminder', 'Support', 'Update', 'Notice', 'Meeting', 'Appreciation']; @endphp
<x-app-layout>
    <x-slot name="header">Edit announcement</x-slot>

    <x-admin.card title="Edit announcement">
        <form action="{{ route('announcements.update', $announcement) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="title" label="Title" type="text" :value="$announcement->title" required maxlength="250" />
                <x-admin.select name="tag" label="Tag" :options="$tags" placeholder="Select a tag" :value="$announcement->tag" required />
                <x-admin.unsplash name="image_url" label="Cover image" :value="$announcement->image_url" class="sm:col-span-2" />
                <x-admin.rich name="body" label="Announcement" :value="$announcement->body" required class="sm:col-span-2" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('announcements.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
