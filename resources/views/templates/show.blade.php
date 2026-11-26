<x-app-layout>
    <x-slot name="header">Preview newsletter</x-slot>
    <x-slot name="actions">
        <a href="{{ route('templates.edit', $template) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="h-3.5 w-3.5" /> Edit</a>
    </x-slot>

    <article class="card mx-auto max-w-3xl !p-0 overflow-hidden">
        @if ($template->image_url)
            <img src="{{ cloud_img($template->image_url, 1200) }}" alt="" class="aspect-[16/8] w-full object-cover">
        @endif
        <div class="p-6 sm:p-10">
            <p class="text-xs text-brand-950/50">Created {{ $template->created_at->diffForHumans() }} &middot; updated {{ $template->updated_at->format('l, F jS Y') }}</p>
            <h2 class="mt-3 font-display text-3xl font-semibold leading-tight">{{ $template->subject }}</h2>
            <div class="rich mt-6 text-base text-brand-950/80">{!! $template->content !!}</div>
            @if ($template->image)
                <a href="{{ $template->image }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:underline"><x-icon name="image" class="h-4 w-4" /> View attached image</a>
            @endif
        </div>
    </article>

    <div class="mx-auto mt-6 flex max-w-3xl items-center justify-between gap-3">
        <a href="{{ route('templates.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back</a>
        <x-admin.send-newsletter :template="$template" :total="$subscriberCount" :delivered="$delivered[$template->id] ?? 0" kind="button" />
    </div>
</x-app-layout>
