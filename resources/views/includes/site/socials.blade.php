{{-- $btn = classes for each round button --}}
@php
    $btn = $btn ?? 'grid h-10 w-10 place-items-center rounded-full border border-white/20 bg-white/10 text-white transition hover:bg-gold-400 hover:text-brand-950';
    $networks = [
        'facebook' => [$social?->facebook, 'Facebook'],
        'x' => [$social?->twitter, 'X (Twitter)'],
        'instagram' => [$social?->instagram, 'Instagram'],
        'linkedin' => [$social?->linkedin, 'LinkedIn'],
        'youtube' => [$social?->youtube, 'YouTube'],
        'tiktok' => [$social?->tiktok, 'TikTok'],
    ];
@endphp
@foreach ($networks as $icon => [$url, $label])
    @if ($url)
        <a href="{{ $url }}" target="_blank" rel="noopener" class="{{ $btn }}" aria-label="{{ $label }}" title="{{ $label }}">
            <x-icon :name="$icon" class="h-[18px] w-[18px]" />
        </a>
    @endif
@endforeach
