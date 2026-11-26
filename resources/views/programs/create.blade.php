<x-app-layout>
    <x-slot name="header">Programs</x-slot>
    <x-slot name="actions"><a href="{{ route('programs.index') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add program" :meta="$programsAuth">
            <form action="{{ route('programs.addEntry') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="name" label="Program name" type="text" required maxlength="250" />
                <x-admin.select name="semester" label="Semester" :options="['1st Semester', '2nd Semester']" placeholder="Select semester" required />
                <x-admin.input name="date" label="Date" type="date" required />
                <x-admin.input name="time" label="Time" type="time" required />
                <x-admin.image name="image" label="Flyer / image" />
                <x-admin.input name="rsvp" label="RSVP link (Google Form etc.)" type="url" placeholder="https://forms.gle/..." />
                <x-admin.rich name="details" label="Details" required class="sm:col-span-2" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add program</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($programs->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Flyer</th><th>Program</th><th>When</th><th>Semester</th><th>RSVP</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($programs as $r)
                                <tr><td>@if ($r->image)<img src="{{ cloud_img($r->image, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><span class="font-semibold">{{ $r->name }}</span></td><td>{{ \Carbon\Carbon::parse($r->date)->format('d M Y') }}<span class="block text-xs text-brand-950/50">{{ \Carbon\Carbon::parse($r->time)->format('g:i A') }}</span></td><td><span class="badge bg-gold-300/40 text-gold-600">{{ $r->semester }}</span></td><td>@if ($r->rsvp)<a href="{{ $r->rsvp }}" target="_blank" rel="noopener" class="font-medium text-brand-700 hover:underline">Open</a>@else<span class="text-brand-950/30">&ndash;</span>@endif</td><td><x-admin.actions :edit="route('programs.edit', $r)" :delete="route('programs.destroy', $r)"><a href="{{ route('attendance.show', $r) }}" class="grid h-9 w-9 place-items-center rounded-full text-emerald-700 hover:bg-emerald-50" title="Attendance" aria-label="Attendance"><x-icon name="clipboard" class="h-4 w-4" /></a></x-admin.actions></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $programs->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
