@props(['name' => 'image_url', 'label' => 'Cover image', 'value' => null])
@php $val = old($name, $value); $thumb = $val ? cloud_img($val, 300) : ''; @endphp
<div {{ $attributes->only('class') }} x-data="unsplashPicker({ endpoint: @js(route('admin.unsplash')), value: @js($val), preview: @js($thumb) })">
    <label for="{{ $name }}" class="field-label">{{ $label }} <span class="font-normal text-brand-950/40">(optional)</span></label>
    <div class="flex items-center gap-4 rounded-xl border border-dashed border-brand-900/20 bg-white p-4">
        <div class="grid h-20 w-28 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-50 text-brand-700/40">
            <img x-show="preview" x-cloak :src="preview" alt="" class="h-full w-full object-cover">
            <x-icon name="image" class="h-8 w-8" x-show="!preview" />
        </div>
        <div class="min-w-0 flex-1">
            <input id="{{ $name }}" type="url" name="{{ $name }}" x-model="url" placeholder="Paste an image link, or search Unsplash" class="field-input">
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <button type="button" @click="open = true" class="btn btn-dark btn-sm"><x-icon name="search" class="h-3.5 w-3.5" /> Search Unsplash</button>
                <button type="button" x-show="url" x-cloak @click="clear()" class="text-xs font-semibold text-cross-600 hover:underline">Remove image</button>
            </div>
        </div>
    </div>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror

    <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true" @keydown.escape.window="open = false">
        <div class="absolute inset-0 bg-brand-950/60 backdrop-blur-sm" @click="open = false"></div>
        <div class="relative flex max-h-[85vh] w-full max-w-4xl flex-col rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-xl font-semibold">Search images</h3>
                <button type="button" @click="open = false" class="grid h-9 w-9 place-items-center rounded-full hover:bg-brand-50" aria-label="Close"><x-icon name="close" class="h-5 w-5" /></button>
            </div>
            <div class="mt-4 flex gap-3">
                <input type="search" x-model="q" @keydown.enter.prevent="search()" placeholder="e.g. worship, students, prayer" class="field-input">
                <button type="button" @click="search()" class="btn btn-dark btn-sm shrink-0">Search</button>
            </div>
            <p x-show="loading" x-cloak class="mt-6 text-sm text-brand-950/60">Searching...</p>
            <p x-show="error" x-cloak x-text="error" class="mt-6 text-sm text-cross-600"></p>
            <div class="mt-5 grid flex-1 grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-3 md:grid-cols-4">
                <template x-for="img in results" :key="img.url">
                    <button type="button" @click="pick(img)" class="group relative overflow-hidden rounded-xl bg-brand-50">
                        <img :src="img.thumb" :alt="'Photo by ' + img.by" loading="lazy" class="aspect-[4/3] w-full object-cover transition group-hover:scale-105">
                        <span class="absolute inset-x-0 bottom-0 truncate bg-gradient-to-t from-brand-950/80 to-transparent px-2 pb-1.5 pt-6 text-left text-[11px] text-white" x-text="img.by"></span>
                    </button>
                </template>
            </div>
            <p class="mt-4 text-xs text-brand-950/45">Photos from Unsplash.</p>
        </div>
    </div>
</div>
