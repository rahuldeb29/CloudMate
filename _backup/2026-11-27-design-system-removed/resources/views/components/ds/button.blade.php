{{--
| Design-system button. A link when href is set, otherwise a <button>.
| <x-ds.button href="/vps-hosting" icon="fa-solid fa-arrow-right">View plans</x-ds.button>
| variant: primary | outline | ghost | white      size: md | lg
| External links (http… on another site) open in a new tab.
--}}
@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'block' => false,
    'type' => 'button',
])

@php
    $classes = ['ds-btn', 'ds-btn--' . $variant, 'ds-btn--lg' => $size === 'lg', 'ds-btn--block' => $block];
    $external = $href && str_starts_with($href, 'http') && ! str_starts_with($href, url('/'));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }} @if ($external) target="_blank" rel="noopener" @endif>
        {{ $slot }}@if ($icon) <i class="{{ $icon }}" aria-hidden="true"></i>@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        {{ $slot }}@if ($icon) <i class="{{ $icon }}" aria-hidden="true"></i>@endif
    </button>
@endif
