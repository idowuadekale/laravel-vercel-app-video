<x-app-layout>
    <x-slot name="header">Gift notices</x-slot>

    <div x-data="liveList()" @click="link($event)" class="grid gap-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([['All notices', $counts['all']], ['Waiting to confirm', $counts['new']], ['Confirmed', $counts['confirmed']], ['Confirmed total', '₦'.number_format($confirmedTotal)]] as [$label, $value])
                <div class="card !p-5"><p class="font-display text-3xl font-semibold">{{ $value }}</p><p class="mt-1 text-sm text-brand-950/60">{{ $label }}</p></div>
            @endforeach
        </div>

        <x-admin.card title="Gifts people say they sent" subtitle="Check each receipt against your bank alert, then press Confirm. Amounts are what the giver typed.">
            <form x-ref="form" method="GET" action="{{ route('gifts.index') }}" @input.debounce.400ms="onInput($event)" @change="onChange($event)" @submit.prevent="run()" class="mb-6 grid gap-3 sm:grid-cols-[1fr_14rem]">
                <div><label for="q" class="sr-only">Search</label><input id="q" type="search" name="q" value="{{ $q }}" placeholder="Search a name or number" title="Type at least 3 letters. The list updates by itself." class="field-input" autocomplete="off"></div>
                <div><label for="status" class="sr-only">Show</label>
                    <select id="status" name="status" class="field-input">
                        <option value="">All</option>
                        <option value="new" @selected($status === 'new')>Waiting to confirm</option>
                        <option value="confirmed" @selected($status === 'confirmed')>Confirmed</option>
                    </select>
                </div>
            </form>

            <div id="live-results" :class="loading && 'opacity-60'" class="transition">
                @if ($gifts->isEmpty())
                    <x-admin.empty :text="($q !== '' || $status) ? 'Nothing matches this filter.' : 'No gift notices yet.'" />
                @else
                    <p class="mb-3 text-xs text-brand-950/50">Showing {{ $gifts->firstItem() }}&ndash;{{ $gifts->lastItem() }} of {{ $gifts->total() }}</p>
                    <div class="-mx-3 overflow-x-auto">
                        <table class="tbl tbl-stack">
                            <thead><tr><th>#</th><th>Name</th><th>Amount</th><th>Receipt</th><th>WhatsApp</th><th>Date</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                            <tbody>
                                @foreach ($gifts as $g)
                                    @php $wa = \App\Models\ContactMessage::digits($g->phone); @endphp
                                    <tr>
                                        <td class="text-brand-950/40" data-label="#">{{ $gifts->firstItem() + $loop->index }}</td>
                                        <td data-label="Name" class="font-semibold">{{ $g->displayName() }}</td>
                                        <td data-label="Amount" class="whitespace-nowrap">{{ $g->amount ? '₦'.number_format($g->amount) : '–' }}</td>
                                        <td data-label="Receipt">@if ($g->receipt)<img src="{{ cloud_img($g->receipt, 120) }}" alt="Receipt from {{ $g->displayName() }}" loading="lazy" title="Click to enlarge" class="h-12 w-12 rounded-lg object-cover ring-1 ring-brand-900/10">@else<span class="text-brand-950/30">–</span>@endif</td>
                                        <td data-label="WhatsApp">@if ($wa)<a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello '.$g->displayName().', thank you for your gift to LASU C&S Chapter. God bless you!') }}" target="_blank" rel="noopener" data-nolive class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"><x-icon name="chat" class="h-3.5 w-3.5" /> Say thanks</a>@else<span class="text-brand-950/30">–</span>@endif</td>
                                        <td data-label="Date" class="whitespace-nowrap text-brand-950/60">{{ $g->created_at->timezone('Africa/Lagos')->format('d M Y, g:i A') }}</td>
                                        <td data-label="Status"><span class="badge {{ $g->confirmed_at ? 'bg-emerald-100 text-emerald-700' : 'bg-gold-300/50 text-gold-600' }}">{{ $g->confirmed_at ? 'Confirmed' : 'Waiting' }}</span></td>
                                        <td>
                                            <div class="flex items-center justify-end gap-1.5">
                                                <form method="POST" action="{{ route('gifts.confirm', $g) }}">@csrf<button type="submit" class="btn btn-outline btn-sm" title="{{ $g->confirmed_at ? 'Remove confirmation' : 'Confirm that the money arrived' }}">{{ $g->confirmed_at ? 'Undo' : 'Confirm' }}</button></form>
                                                <x-admin.actions :delete="route('gifts.destroy', $g)" message="This gift notice and its receipt picture will be permanently removed." />
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $gifts->links('vendor.pagination.site') }}
                @endif
            </div>
        </x-admin.card>
    </div>
</x-app-layout>
