<x-app-layout>
    <x-slot name="header">Edit birthday</x-slot>

    <x-admin.card title="Edit birthday">
        <form action="{{ route('birthdays.update', $birthday) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="name" label="Full name" type="text" :value="$birthday->name" required maxlength="250" />
                <x-admin.input name="dob" label="Date of birth" type="date" :value="\Carbon\Carbon::parse($birthday->dob)->format('Y-m-d')" required />
                <x-admin.input name="department" label="Department" type="text" :value="$birthday->department" required />
                <x-admin.input name="faculty" label="Faculty" type="text" :value="$birthday->faculty" required />
                <x-admin.input name="unit" label="Unit" type="text" :value="$birthday->unit" required placeholder="e.g. Choir" />
                <x-admin.image name="image" label="Photo" :current="$birthday->image" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('birthdays.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
