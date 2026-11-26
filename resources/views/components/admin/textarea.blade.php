@props(['name', 'label', 'value' => null, 'required' => false, 'hint' => null, 'rows' => 5])
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}
        @if ($required)<span class="text-cross-600">*</span>@else<span class="font-normal text-brand-950/40">(optional)</span>@endif
    </label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->except('class') }}
        class="field-input @error($name) !border-cross-500 @enderror">{{ old($name, $value) }}</textarea>
    @if ($hint)<p class="mt-1.5 text-xs text-brand-950/50">{{ $hint }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
