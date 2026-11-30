@props([
    'name',
    'label',
    'accept',
    'hint' => null,
    'required' => false,
])

@php
    $id = $attributes->get('id') ?? $name;
    $hasError = $errors->has($name);
@endphp

<div>
    <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-pine-900">
        {{ $label }}
    </label>

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="file"
        accept="{{ $accept }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except(['id'])->merge([
            'class' => 'block w-full cursor-pointer rounded-xl border bg-white text-sm text-pine-900 shadow-sm outline-none transition file:mr-4 file:cursor-pointer file:border-0 file:bg-pine-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-pine-800 hover:file:bg-pine-100 focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15 '.($hasError ? 'border-red-300' : 'border-pine-200'),
        ]) }}
    >

    @if ($hint)
        <p class="mt-2 text-xs leading-relaxed text-pine-900/50">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
