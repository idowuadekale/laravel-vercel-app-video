<x-app-layout>
    <x-slot name="header">Group images</x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add image" :meta="$groupAuth">
            <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.image name="image" label="Photo" :required="true" />
                <x-admin.input name="short_bio" label="Short caption" type="text" maxlength="150" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add image</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($groups->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Photo</th><th>Caption</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($groups as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td>{{ $r->short_bio }}</td><td><x-admin.actions :edit="route('images.edit', $r)" :delete="route('images.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $groups->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
