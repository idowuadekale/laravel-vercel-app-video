<x-app-layout>
    <x-slot name="header">Gallery albums</x-slot>
    <x-slot name="actions"><a href="{{ route('galleries.index') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add album" :meta="$galleriesAuth">
            <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="name" label="Name of program" type="text" required maxlength="150" />
                <x-admin.input name="date" label="Date" type="date" required />
                <x-admin.input name="live" label="Live session link" type="url" placeholder="https://youtube.com/..." />
                <x-admin.input name="link" label="Gallery link (Google Drive etc.)" type="url" required placeholder="https://drive.google.com/..." />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add album</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($galleries->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Date</th><th>Program</th><th>Live</th><th>Photos</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($galleries as $r)
                                <tr><td>{{ \Carbon\Carbon::parse($r->date)->format('d M Y') }}</td><td><span class="font-semibold">{{ $r->name }}</span></td><td>@if ($r->live)<a href="{{ $r->live }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td>@if ($r->link)<a href="{{ $r->link }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><x-admin.actions :edit="route('galleries.edit', $r)" :delete="route('galleries.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $galleries->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
