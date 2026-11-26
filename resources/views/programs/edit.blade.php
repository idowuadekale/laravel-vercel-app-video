<x-app-layout>
    <x-slot name="header">Edit program</x-slot>

    <x-admin.card title="Edit program">
        <form action="{{ route('programs.saveEntry', $program) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="name" label="Program name" type="text" :value="$program->name" required maxlength="250" />
                <x-admin.select name="semester" label="Semester" :options="['1st Semester', '2nd Semester']" placeholder="Select semester" :value="$program->semester" required />
                <x-admin.input name="date" label="Date" type="date" :value="\Carbon\Carbon::parse($program->date)->format('Y-m-d')" required />
                <x-admin.input name="time" label="Time" type="time" :value="\Carbon\Carbon::parse($program->time)->format('H:i')" required />
                <x-admin.image name="image" label="Flyer / image" :current="$program->image" />
                <x-admin.input name="rsvp" label="RSVP link (Google Form etc.)" type="url" :value="$program->rsvp" placeholder="https://forms.gle/..." />
                <x-admin.rich name="details" label="Details" :value="$program->details" required class="sm:col-span-2" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('programs.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
