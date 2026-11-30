@props(['value' => 0])

<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>Rp {{ number_format((int) $value, 0, ',', '.') }}</span>
