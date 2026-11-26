@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}
        @if ($required)<span class="text-cross-600">*</span>@else<span class="font-normal text-brand-950/40">(optional)</span>@endif
    </label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required)
        {{ $attributes->except('class') }} class="field-input @error($name) !border-cross-500 @enderror">
    @if ($hint)<p class="mt-1.5 text-xs text-brand-950/50">{{ $hint }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
