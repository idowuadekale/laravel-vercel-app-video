<article x-show="match(@js(strtolower($person->name.' '.$person->position)))" class="group relative overflow-hidden rounded-3xl bg-brand-900">
    @if ($person->image)
        <img src="{{ cloud_img($person->image, 700) }}" alt="{{ $person->name }}" loading="lazy" decoding="async" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105">
    @else
        <div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-brand-700 to-brand-900 font-display text-7xl font-semibold text-white/30">{{ mb_substr($person->name, 0, 1) }}</div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/20 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 p-5 text-white">
        <h3 class="text-xl font-semibold leading-tight">{{ $person->name }}</h3>
        <p class="mt-1 text-sm capitalize text-white/75">{{ $person->position }}</p>
        @if ($person->instagram)
            <a href="{{ $person->instagram }}" target="_blank" rel="noopener" class="mt-3 inline-grid h-9 w-9 place-items-center rounded-full bg-white/15 backdrop-blur hover:bg-gold-400 hover:text-brand-950" aria-label="{{ $person->name }} on Instagram"><x-icon name="instagram" class="h-4 w-4" /></a>
        @endif
    </div>
</article>
