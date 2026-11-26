@props(['name', 'label', 'value' => null, 'required' => false])
@once
    @push('head')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.6/quill.snow.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.6/quill.min.js" defer></script>
    @endpush
@endonce
<div {{ $attributes->only('class') }} x-data="richEditor(@js((string) old($name, $value)), {{ $required ? 'true' : 'false' }})">
    <label class="field-label">{{ $label }}
        @if ($required)<span class="text-cross-600">*</span>@else<span class="font-normal text-brand-950/40">(optional)</span>@endif
    </label>
    <div x-ref="editor" class="min-h-[9rem]"></div>
    <input type="hidden" name="{{ $name }}" x-ref="input">
    <p x-show="error" x-cloak class="field-error">This field is required.</p>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
