{{--
| Design-system callout: a tinted strip with an icon, a short message and actions.
| <x-ds.callout icon="fa-solid fa-scale-balanced" title="Not sure which plan?" text="…">
|     <x-ds.button href="/compare-plans">Compare plans</x-ds.button>
| </x-ds.callout>
| Add an accent class (e.g. class="ds-accent-domains") to recolour it.
--}}
@props(['icon' => null, 'title', 'text' => null])

<div {{ $attributes->class(['ds-callout']) }}>
    @if ($icon)
        <span class="ds-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
    @endif
    <div>
        <h3 class="ds-callout__title">{{ $title }}</h3>
        @if ($text)
            <p class="ds-callout__text">{{ $text }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="ds-callout__actions">{{ $slot }}</div>
    @endif
</div>
