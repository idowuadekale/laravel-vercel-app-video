@php $days = ['Every Sunday', 'Every Monday', 'Every Tuesday', 'Every Wednessday', 'Every Thursday', 'Every Friday', 'Every Saturday']; @endphp
<x-app-layout>
    <x-slot name="header">Edit activity</x-slot>

    <x-admin.card title="Edit activity">
        <form action="{{ route('activities.saveEntry', $activity) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="title" label="Activity" type="text" :value="$activity->title" required maxlength="250" />
                <x-admin.select name="day" label="Day" :options="$days" placeholder="Select a day" :value="$activity->day" required />
                <x-admin.input name="time1" label="Starts" type="time" :value="\Carbon\Carbon::parse($activity->time1)->format('H:i')" required />
                <x-admin.input name="time2" label="Ends" type="time" :value="\Carbon\Carbon::parse($activity->time2)->format('H:i')" required />
                <x-admin.rich name="body" label="Description" :value="$activity->body" required class="sm:col-span-2" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('activities.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
