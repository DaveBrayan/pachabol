@props([
    'variant' => 'primary',
    'href' => null,
    'size' => 'md',
    'external' => false,
    'type' => 'button',
])

@php
    $classes = collect([
        'btn',
        'btn-' . $variant,
        'btn-' . $size,
    ])->implode(' ');
@endphp

@if($href)
    <a
        href="{{ $href }}"
        @if($external) target="_blank" rel="noopener noreferrer" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif
