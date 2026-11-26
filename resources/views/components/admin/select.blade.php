@props(['name', 'label', 'options', 'value' => null, 'required' => false, 'placeholder' => 'Select an option'])
@php $selected = old($name, $value); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}
        @if ($required)<span class="text-cross-600">*</span>@else<span class="font-normal text-brand-950/40">(optional)</span>@endif
    </label>
    <select id="{{ $name }}" name="{{ $name }}" @required($required) class="field-input @error($name) !border-cross-500 @enderror">
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected($selected === $option)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
