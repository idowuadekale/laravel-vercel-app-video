@php $isDev = auth()->user()->role === 'developer'; @endphp
<x-app-layout>
    <x-slot name="header">Subscribers</x-slot>
    <x-slot name="actions">
        <a href="{{ route('subscribers.export') }}" class="btn btn-outline btn-sm"><x-icon name="download" class="h-3.5 w-3.5" /> Export CSV</a>
    </x-slot>

    <x-admin.card :title="number_format($total).' '.\Illuminate\Support\Str::plural('subscriber', $total)" subtitle="People who signed up for the newsletter on the website.">
        <form method="GET" action="{{ route('subscribers.index') }}" class="mb-6 flex max-w-md gap-3">
            <label for="q" class="sr-only">Search email</label>
            <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Search by email" class="field-input">
            <button type="submit" class="btn btn-dark btn-sm shrink-0">Search</button>
            @if ($q !== '')<a href="{{ route('subscribers.index') }}" class="btn btn-outline btn-sm shrink-0">Clear</a>@endif
        </form>

        @if ($subscribers->isEmpty())
            <x-admin.empty :text="$q !== '' ? 'No subscriber matches that search.' : 'No subscribers yet.'" />
        @else
            <div class="-mx-3 overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Email</th><th>Subscribed</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($subscribers as $subscriber)
                            <tr>
                                <td class="font-medium">{{ $subscriber->email }}</td>
                                <td class="whitespace-nowrap text-brand-950/60">{{ ($subscriber->subscribed_at ?? $subscriber->created_at)?->format('d M Y') }}</td>
                                <td>@if ($isDev)<x-admin.actions :delete="route('subscribers.destroy', $subscriber)" :message="'Remove '.$subscriber->email.' from the newsletter list?'" />@else<span class="block text-right text-xs text-brand-950/35">View only</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $subscribers->links('vendor.pagination.site') }}
        @endif
    </x-admin.card>
</x-app-layout>
