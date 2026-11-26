@php $full = $heros->count() >= $maxHero; @endphp
<x-app-layout>
    <x-slot name="header">Home banner images</x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Add a banner image" :subtitle="'The home banner shows '.($maxHero + 1).' images in total: 1 fixed image plus up to '.$maxHero.' that you add.'" :meta="$heroAuth ?? null">
            @if ($full)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gold-300/25 p-5">
                    <p class="text-sm font-medium text-brand-950/80">Maximum reached ({{ $maxHero + 1 }} of {{ $maxHero + 1 }} images). Delete one below to add a new one.</p>
                    <button type="button" disabled class="btn bg-brand-900/10 text-brand-950/40 cursor-not-allowed">Maximum reached</button>
                </div>
            @else
                <form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-5">
                    @csrf
                    <x-admin.image name="image" label="Banner photo" :required="true" hint="Wide, bright photos look best. {{ $maxHero - $heros->count() }} more can be added." />
                    <div class="form-actions flex justify-end"><x-admin.submit>Add image</x-admin.submit></div>
                </form>
            @endif
        </x-admin.card>

        <x-admin.card :title="'Banner images ('.($heros->count() + 1).' of '.($maxHero + 1).')'">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <figure class="overflow-hidden rounded-2xl ring-2 ring-gold-400">
                    <img src="{{ cld('hero/hero4', 600) }}" alt="Fixed banner image" loading="lazy" class="aspect-[16/10] w-full object-cover">
                    <figcaption class="flex items-center justify-between bg-white px-4 py-3">
                        <span class="text-xs font-semibold text-brand-950/70">Fixed image, always shown first</span>
                        <span class="badge bg-gold-300/50 text-gold-600">Locked</span>
                    </figcaption>
                </figure>
                @foreach ($heros as $hero)
                    <figure class="overflow-hidden rounded-2xl ring-1 ring-brand-900/10">
                        <img src="{{ cloud_img($hero->image, 600) }}" alt="Banner image {{ $loop->iteration + 1 }}" loading="lazy" class="aspect-[16/10] w-full object-cover">
                        <figcaption class="flex items-center justify-between bg-white px-4 py-3">
                            <span class="text-xs text-brand-950/50">#{{ $loop->iteration + 1 }} &middot; added {{ $hero->created_at->format('d M Y') }}</span>
                            <x-admin.actions :delete="route('hero.delete', $hero)" message="This picture will be removed from the home banner." />
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </x-admin.card>
    </div>
</x-app-layout>
