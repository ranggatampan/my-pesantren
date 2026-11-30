@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => null,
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

    <div class="relative">
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->except(['id'])->merge([
                'class' => 'w-full appearance-none rounded-xl border bg-white px-4 py-3 pr-10 text-sm text-pine-950 shadow-sm outline-none transition focus:border-pine-500 focus:ring-4 focus:ring-pine-500/15 '.($hasError ? 'border-red-300' : 'border-pine-200'),
            ]) }}
        >
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif

            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected(old($name) === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>

        <span class="pointer-events-none absolute inset-y-0 right-3 grid place-items-center text-pine-700" aria-hidden="true">
            <x-icon name="chevron-down" class="h-4 w-4" />
        </span>
    </div>

    @error($name)
        <p id="{{ $id }}-error" class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
