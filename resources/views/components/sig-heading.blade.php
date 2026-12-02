{{-- Heading for the redesign's signature sections (theme.css, "SIGNATURE SECTIONS"). --}}
<header class="cm-sig-head">
    <span class="cm-sig-eyebrow">{{ $eyebrow }}</span>
    <h2 id="{{ $id }}">{{ $title }}</h2>
    @isset($text)
        <p>{{ $text }}</p>
    @endisset
</header>
