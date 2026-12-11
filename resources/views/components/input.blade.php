@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'value' => '', 'required' => false])

<div class="mb-6">
    <label for="{{ $name }}" class="block font-bold mb-2">{{ $label }}</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'input-retro']) }}
    >
    @error($name)
        <span class="text-red-600 text-sm font-bold mt-1 block">{{ $message }}</span>
    @enderror
</div>
