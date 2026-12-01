{{--
| Design-system section heading.
| <x-ds.section-heading eyebrow="Pricing" title="Choose your plan." text="Optional lead text." />
| align: center | left      size: sm | md | lg (lg = page-level heading)
| level: the heading tag (h1, h2, h3). id: optional, for aria-labelledby on the section.
--}}
@props([
    'eyebrow' => null,
    'title',
    'text' => null,
    'align' => 'center',
    'size' => 'md',
    'level' => 'h2',
    'id' => null,
])

<header {{ $attributes->class(['ds-heading', 'ds-heading--center' => $align === 'center', 'ds-heading--' . $size => $size !== 'md']) }}>
    @if ($eyebrow)
        <span class="ds-eyebrow">{{ $eyebrow }}</span>
    @endif

    <{{ $level }} class="ds-heading__title" @if ($id) id="{{ $id }}" @endif>{{ $title }}</{{ $level }}>

    @if ($text)
        <p class="ds-heading__text">{{ $text }}</p>
    @endif

    {{ $slot }}
</header>
