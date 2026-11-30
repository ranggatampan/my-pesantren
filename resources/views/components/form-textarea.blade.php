@props([
    'name',
    'label',
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'rows' => 3,
])

@php
    $id = $attributes->get('id') ?? $name;
    $hasError = $errors->has($name);
@endphp

<div>
    <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-pine-900">
        {{ $label }}
    </label>

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except(['id'])->merge([
            'class' => 'w-full resize-y rounded-xl border bg-white px-4 py-3 text-sm text-pine-950 shadow-sm outline-none transition placeholder:text-pine-900/35 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15 '.($hasError ? 'border-red-300' : 'border-pine-200'),
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p id="{{ $id }}-error" class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
