@php $tags = ['General', 'Event', 'Reminder', 'Support', 'Update', 'Notice', 'Meeting', 'Appreciation']; @endphp
<x-app-layout>
    <x-slot name="header">Announcements</x-slot>
    <x-slot name="actions"><a href="{{ route('announcements.index') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add announcement" :meta="$announcementsAuth">
            <form action="{{ route('announcements.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="title" label="Title" type="text" required maxlength="250" />
                <x-admin.select name="tag" label="Tag" :options="$tags" placeholder="Select a tag" required />
                <x-admin.unsplash name="image_url" label="Cover image" class="sm:col-span-2" />
                <x-admin.rich name="body" label="Announcement" required class="sm:col-span-2" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add announcement</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($announcements->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Image</th><th>Title</th><th>Tag</th><th>Summary</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($announcements as $r)
                                <tr><td>@if ($r->image_url)<img src="{{ cloud_img($r->image_url, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->title }}</span></td><td><span class="badge bg-gold-300/40 text-gold-600">{{ $r->tag }}</span></td><td>{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode((string) $r->body)), 70) }}</td><td><x-admin.actions :edit="route('announcements.edit', $r)" :delete="route('announcements.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $announcements->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
