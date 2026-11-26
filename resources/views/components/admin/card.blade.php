@props(['title' => null, 'subtitle' => null, 'meta' => null])
<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title)
        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-semibold">{{ $title }}</h2>
                @if ($subtitle)<p class="mt-1 text-sm text-brand-950/55">{{ $subtitle }}</p>@endif
            </div>
            @if ($meta)
                <p class="text-xs text-brand-950/50">Last updated by <span class="font-semibold text-brand-950/70">{{ $meta->user->name ?? 'Unknown' }}</span>, {{ $meta->updated_at->format('d M Y, h:i A') }}</p>
            @endif
        </div>
    @endif
    {{ $slot }}
</section>
