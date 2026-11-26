@php $days = ['Every Sunday', 'Every Monday', 'Every Tuesday', 'Every Wednessday', 'Every Thursday', 'Every Friday', 'Every Saturday']; @endphp
<x-app-layout>
    <x-slot name="header">Weekly activities</x-slot>
    <x-slot name="actions"><a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add activity" :meta="$activitiesAuth">
            <form action="{{ route('activities.addEntry') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="title" label="Activity" type="text" required maxlength="250" />
                <x-admin.select name="day" label="Day" :options="$days" placeholder="Select a day" required />
                <x-admin.input name="time1" label="Starts" type="time" required />
                <x-admin.input name="time2" label="Ends" type="time" required />
                <x-admin.rich name="body" label="Description" required class="sm:col-span-2" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add activity</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($activities->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Day</th><th>Activity</th><th>Time</th><th>Description</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($activities as $r)
                                <tr><td><span class="badge bg-gold-300/40 text-gold-600">{{ $r->day }}</span></td><td><span class="font-semibold">{{ $r->title }}</span></td><td>{{ \Carbon\Carbon::parse($r->time1)->format('g:i A') }} &ndash; {{ \Carbon\Carbon::parse($r->time2)->format('g:i A') }}</td><td>{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode((string) $r->body)), 60) }}</td><td><x-admin.actions :edit="route('activities.edit', $r)" :delete="route('activities.destroy', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $activities->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
