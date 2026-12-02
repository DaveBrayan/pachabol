@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'center',
    'theme' => 'light',
])

<div {{ $attributes->class([
    'section-heading',
    'section-heading--center' => $align === 'center',
    'section-heading--left' => $align === 'left',
    'section-heading--dark' => $theme === 'dark',
]) }}>
    @if($eyebrow)
        <span class="eyebrow">
            <i data-lucide="sparkles" aria-hidden="true"></i>
            {{ $eyebrow }}
        </span>
    @endif

    <h2 class="section-title">{{ $title }}</h2>

    @if($subtitle)
        <p class="section-subtitle">{{ $subtitle }}</p>
    @endif
</div>
