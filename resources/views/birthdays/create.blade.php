<x-app-layout>
    <x-slot name="header">Birthdays</x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add birthday">
            <form action="{{ route('birthdays.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="name" label="Full name" type="text" required maxlength="250" />
                <x-admin.input name="dob" label="Date of birth" type="date" required />
                <x-admin.input name="department" label="Department" type="text" required />
                <x-admin.input name="faculty" label="Faculty" type="text" required />
                <x-admin.input name="unit" label="Unit" type="text" required placeholder="e.g. Choir" />
                <x-admin.image name="image" label="Photo" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add birthday</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($birthdays->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Photo</th><th>Name</th><th>Birthday</th><th>Department</th><th>Faculty</th><th>Unit</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($birthdays as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->name }}</span></td><td>{{ \Carbon\Carbon::parse($r->dob)->format('d M Y') }}</td><td>{{ $r->department }}</td><td>{{ $r->faculty }}</td><td>{{ $r->unit }}</td><td><x-admin.actions :edit="route('birthdays.edit', $r)" :delete="route('birthdays.delete', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $birthdays->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
