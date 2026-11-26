<x-app-layout>
    <x-slot name="header">FAQs</x-slot>
    <x-slot name="actions"><a href="{{ route('welcome') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm sm:hidden"><x-icon name="external" class="h-3.5 w-3.5" /> View</a></x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add FAQ" :meta="$faqsAuth">
            <form action="{{ route('faqs.addEntry') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-admin.input name="title" label="Question" type="text" required maxlength="250" class="sm:col-span-2" />
                <x-admin.rich name="body" label="Answer" required class="sm:col-span-2" />
                <div class="form-actions flex justify-end sm:col-span-2">
                    <x-admin.submit>Add FAQ</x-admin.submit>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Existing records">
            @if ($faqs->isEmpty())
                <x-admin.empty text="Nothing here yet. Add the first one above." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Question</th><th>Answer</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($faqs as $r)
                                <tr><td><span class="font-semibold">{{ $r->title }}</span></td><td>{{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode((string) $r->body)), 90) }}</td><td><x-admin.actions :edit="route('faqs.edit', $r)" :delete="route('faqs.destroy', $r)" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $faqs->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
