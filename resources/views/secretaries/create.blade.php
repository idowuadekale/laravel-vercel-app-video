<x-app-layout>
    <x-slot name="header">Secretaries &amp; assistants</x-slot>
    <x-slot name="actions"><a href="{{ route('executives.index') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add secretary or assistant" :meta="$secretariesAuth">
            <form action="{{ route('secretaries.addEntry') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.select name="campus" label="Campus" :options="array_keys(config('fellowship.campuses'))" placeholder="Select a campus" :required="true" />
                <x-admin.input name="name" label="Full name" type="text" required minlength="5" maxlength="150" placeholder="Bro Adekale Idowu Solomon" />
                <x-admin.input name="position" label="Position" type="text" required minlength="3" maxlength="150" placeholder="Vice President" />
                <x-admin.image name="image" label="Photo" />
                <x-admin.input name="instagram" label="Instagram link" type="url" placeholder="https://instagram.com/..." />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add executive</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($secretaries->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Photo</th><th>Name</th><th>Position</th><th>Campus</th><th>Instagram</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($secretaries as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->name }}</span></td><td>{{ $r->position }}</td><td><span class="badge bg-brand-50 text-brand-700">{{ $r->campus }}</span></td><td>@if ($r->instagram)<a href="{{ $r->instagram }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><x-admin.actions :edit="route('secretaries.edit', $r)" :delete="route('secretaries.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $secretaries->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
