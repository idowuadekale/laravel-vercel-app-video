<x-app-layout>
    <x-slot name="header">Newsletter</x-slot>
    <x-slot name="actions"><a href="{{ route('templates.create') }}" class="btn btn-dark btn-sm"><x-icon name="plus" class="h-3.5 w-3.5" /> New newsletter</a></x-slot>

    <x-admin.card title="Newsletters" subtitle="Write a newsletter, preview it, then send it to every subscriber.">
        @if ($templates->isEmpty())
            <x-admin.empty text="No newsletters yet. Create your first one." />
        @else
            <div class="-mx-3 overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Cover</th><th>Subject</th><th>Created</th><th class="text-right">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($templates as $template)
                            <tr>
                                <td>
                                    @php $cover = $template->image_url ?: $template->image; @endphp
                                    @if ($cover)<img src="{{ cloud_img($cover, 120) }}" alt="" loading="lazy" class="h-10 w-10 rounded-lg object-cover">@else<span class="text-brand-950/30">&ndash;</span>@endif
                                </td>
                                <td><span class="font-semibold">{{ \Illuminate\Support\Str::limit($template->subject, 70) }}</span></td>
                                <td class="whitespace-nowrap text-brand-950/60">{{ $template->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="flex items-center justify-end gap-1.5">
                                        <x-admin.send-newsletter :template="$template" :total="$subscriberCount" :delivered="$delivered[$template->id] ?? 0" />
                                        <x-admin.actions :show="route('templates.show', $template)" :edit="route('templates.edit', $template)" :delete="route('templates.destroy', $template)" message="This newsletter will be permanently removed." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $templates->links('vendor.pagination.site') }}
        @endif
    </x-admin.card>
</x-app-layout>
