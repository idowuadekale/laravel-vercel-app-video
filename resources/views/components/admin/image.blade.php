@props(['name' => 'image', 'label' => 'Photo', 'current' => null, 'required' => false, 'hint' => 'Just pick a photo. It is resized automatically.'])
@php $currentUrl = $current ? cloud_img($current, 240) : ''; @endphp
<div {{ $attributes->only('class') }} x-data="imageInput(@js($currentUrl))">
    <label for="{{ $name }}" class="field-label">{{ $label }}
        @if ($required && ! $current)<span class="text-cross-600">*</span>@else<span class="font-normal text-brand-950/40">(optional)</span>@endif
    </label>
    <div class="flex items-center gap-4 rounded-xl border border-dashed border-brand-900/20 bg-white p-4">
        <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-50 text-brand-700/40">
            <img x-show="preview" x-cloak :src="preview" alt="Preview" class="h-full w-full object-cover">
            <x-icon name="image" class="h-8 w-8" x-show="!preview" />
        </div>
        <div class="min-w-0 flex-1">
            <input x-ref="file" id="{{ $name }}" type="file" name="{{ $name }}" accept=".jpg,.jpeg,.png,.webp" title="Choose a photo from your phone or computer" @required($required && ! $current) @change="pick($event)"
                class="block w-full text-sm text-brand-950/70 file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-900 file:px-5 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-800">
            <p class="mt-2 text-xs text-brand-950/50"><span x-show="!info">{{ $hint }}</span><span x-show="info" x-cloak x-text="info" :class="busy ? 'text-brand-700' : 'text-emerald-700 font-medium'"></span></p>
            <button type="button" x-show="$refs.file.value" x-cloak @click="reset($refs.file)" class="mt-1 text-xs font-semibold text-cross-600 hover:underline">Remove selection</button>
        </div>
    </div>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
