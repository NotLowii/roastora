@props(['type' => 'strength', 'label'])

@php
    $styles = [
        'strength' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'suggestion' => 'border-orange-200 bg-orange-50 text-orange-700',
        'warning' => 'border-rose-200 bg-rose-50 text-rose-700',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-md border px-2 py-1 text-xs font-semibold '.$styles[$type]]) }}>
    <span aria-hidden="true">{{ $type === 'strength' ? '✓' : ($type === 'warning' ? '!' : '↗') }}</span>
    {{ $label }}
</span>
