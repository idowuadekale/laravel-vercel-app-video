<x-app-layout>
    <x-slot name="header">Messages</x-slot>

    <div x-data="liveList()" @click="link($event)">
        <x-admin.card :title="'Inbox ('.$counts['all'].')'" :subtitle="$counts['new'].' new. Messages sent from the Contact page are saved here, so none can get lost.'">
            <form x-ref="form" method="GET" action="{{ route('messages.index') }}" @input.debounce.400ms="onInput($event)" @change="onChange($event)" @submit.prevent="run()" class="mb-6 grid gap-3 sm:grid-cols-[1fr_14rem]">
                <div>
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Search name, email, subject or number" title="Type at least 3 letters. The list updates by itself." class="field-input" autocomplete="off">
                </div>
                <div>
                    <label for="status" class="sr-only">Show</label>
                    <select id="status" name="status" class="field-input">
                        <option value="">All messages</option>
                        <option value="new" @selected($status === 'new')>New (unread)</option>
                        <option value="open" @selected($status === 'open')>Not replied yet</option>
                        <option value="replied" @selected($status === 'replied')>Replied</option>
                    </select>
                </div>
            </form>

            <div id="live-results" :class="loading && 'opacity-60'" class="transition">
                @if ($messages->isEmpty())
                    <x-admin.empty :text="($q !== '' || $status) ? 'No message matches this filter.' : 'No messages yet.'" />
                @else
                    <p class="mb-3 text-xs text-brand-950/50">Showing {{ $messages->firstItem() }}&ndash;{{ $messages->lastItem() }} of {{ $messages->total() }}</p>
                    <div class="-mx-3 overflow-x-auto">
                        <table class="tbl tbl-stack">
                            <thead><tr><th>#</th><th>From</th><th>Subject</th><th>WhatsApp</th><th>Received</th><th>Status</th><th class="text-right">&nbsp;</th></tr></thead>
                            <tbody>
                                @foreach ($messages as $m)
                                    @php $st = $m->status(); @endphp
                                    <tr class="{{ $st === 'new' ? 'bg-gold-300/10' : '' }}">
                                        <td class="text-brand-950/40" data-label="#">{{ $messages->firstItem() + $loop->index }}</td>
                                        <td data-label="From"><a href="{{ route('messages.show', $m) }}" class="block font-semibold hover:text-brand-600">{{ $m->name }}</a><span class="text-xs text-brand-950/55">{{ $m->email }}</span></td>
                                        <td data-label="Subject" class="{{ $st === 'new' ? 'font-semibold' : '' }}">{{ \Illuminate\Support\Str::limit($m->subject, 50) }}</td>
                                        <td data-label="WhatsApp">
                                            @if ($m->whatsappDigits())
                                                <a href="https://wa.me/{{ $m->whatsappDigits() }}" target="_blank" rel="noopener" data-nolive title="Chat with {{ $m->name }} on WhatsApp" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"><x-icon name="chat" class="h-3.5 w-3.5" /> {{ $m->phone }}</a>
                                            @else<span class="text-brand-950/30">&ndash;</span>@endif
                                        </td>
                                        <td data-label="Received" class="whitespace-nowrap text-brand-950/60">{{ $m->created_at->timezone('Africa/Lagos')->format('d M Y, g:i A') }}</td>
                                        <td data-label="Status"><span class="badge {{ ['new' => 'bg-gold-300/50 text-gold-600', 'read' => 'bg-brand-50 text-brand-700', 'replied' => 'bg-emerald-100 text-emerald-700'][$st] }}">{{ ucfirst($st) }}</span></td>
                                        <td><div class="text-right"><a href="{{ route('messages.show', $m) }}" class="btn btn-outline btn-sm">Open</a></div></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $messages->links('vendor.pagination.site') }}
                @endif
            </div>
        </x-admin.card>
    </div>
</x-app-layout>
