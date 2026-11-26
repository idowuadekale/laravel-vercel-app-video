<x-app-layout>
    <x-slot name="header">Team (home page leaders)</x-slot>
    <x-slot name="actions"><a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add team member" :meta="$teamAuth">
            <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="name" label="Full name" type="text" required minlength="3" maxlength="100" />
                <x-admin.input name="position" label="Position" type="text" required maxlength="150" />
                <x-admin.input name="facebook" label="Facebook link" type="url" placeholder="https://facebook.com/..." />
                <x-admin.input name="instagram" label="Instagram link" type="url" placeholder="https://instagram.com/..." />
                <x-admin.image name="image" label="Photo" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add team member</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($teams->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Photo</th><th>Name</th><th>Position</th><th>Facebook</th><th>Instagram</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($teams as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->name }}</span></td><td>{{ $r->position }}</td><td>@if ($r->facebook)<a href="{{ $r->facebook }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td>@if ($r->instagram)<a href="{{ $r->instagram }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><x-admin.actions :edit="route('team.edit', $r)" :delete="route('team.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $teams->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
