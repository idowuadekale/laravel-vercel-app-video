<x-app-layout>
    <x-slot name="header">Past & present leaders</x-slot>
    <x-slot name="actions"><a href="{{ route('leaders.index') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add leader">
            <form action="{{ route('leaders.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="name" label="Full name" type="text" required minlength="3" maxlength="250" placeholder="Mr Adefuye Solomon" />
                <x-admin.input name="class" label="Class" type="text" required placeholder="Class of 2026" />
                <x-admin.input name="position" label="Position" type="text" required placeholder="First President" />
                <x-admin.image name="image" label="Photo" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add leader</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($leaders->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Photo</th><th>Name</th><th>Class</th><th>Position</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($leaders as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->name }}</span></td><td><span class="badge bg-gold-300/40 text-gold-600">{{ $r->class }}</span></td><td>{{ $r->position }}</td><td><x-admin.actions :edit="route('leaders.edit', $r)" :delete="route('leaders.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $leaders->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
