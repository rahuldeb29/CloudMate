{{--
| Animated background for a card (styles: public/assets/css/card-scenes.css).
| Plays while the card is hovered or focused; on touch screens it plays once the card
| scrolls into view (assets/js/card-scenes.js). The card's text never moves.
| Before it first shows, card-scenes.js fits the picture into the card's free space (right edge,
| clear of the text, icons and buttons); a card with no room for it shows only the tint.
| Give the card the class "cm-scene-card".
|
| Tall cards (icon on top): commerce | saas | business | agency, drawn in a 360×250 box with the
| main picture in the top-right, beside the card's icon.
| Every other scene is a compact one for cards with the icon beside the text
| (components/card-scene-mini.blade.php). \App\Support\CardScene::pick() chooses one from a card's title and icon.
|
| @include('components.card-scene', ['scene' => 'commerce'])
| @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title)])   (null: no scene)
| Add 'place' => 'top' to put a compact scene in the top-right corner instead (tall cards with a list or button at the bottom).
--}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/card-scenes.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ \App\Support\Asset::url('assets/js/card-scenes.js') }}" defer></script>
    @endpush
@endonce

@php $wide = in_array($scene, ['commerce', 'saas', 'business', 'agency'], true); @endphp
@if ($scene)
    {{-- Tint over the card's background while the scene plays --}}
    <span class="cm-scene-tint cm-scene-tint--{{ $wide ? 'wide' : ($place ?? 'corner') }}" aria-hidden="true"></span>
@endif
@if (! $scene)
@elseif (! $wide)
    @include('components.card-scene-mini')
@else
<svg class="cm-scene cm-scene-{{ $scene }}" viewBox="0 0 360 250" preserveAspectRatio="xMaxYMin meet" aria-hidden="true" focusable="false">
    @switch($scene)
        @case('commerce')
            {{-- Products ride a belt into a cart; the cart count goes up; an order note drops in --}}
            <line class="sc-belt" x1="112" y1="89" x2="290" y2="89"/>
            @foreach ([0, 1, 2] as $i)
                <g class="sc-item" style="--i: {{ $i }}">
                    <rect x="-11" y="-10" width="22" height="20" rx="4"/>
                    <path d="M-11 -3h22M-3 -10v7"/>
                </g>
            @endforeach
            <g class="sc-cart">
                <path d="M282 40h9l7 32h36l6-22h-46"/>
                <circle cx="304" cy="82" r="4"/>
                <circle cx="328" cy="82" r="4"/>
            </g>
            <g class="sc-badge">
                <circle cx="342" cy="38" r="10"/>
                @foreach ([1, 2, 3] as $n)
                    <text x="342" y="42.5" style="--i: {{ $n - 1 }}">{{ $n }}</text>
                @endforeach
            </g>
            <g class="sc-toast">
                <rect x="132" y="12" width="128" height="26" rx="13"/>
                <circle cx="147" cy="25" r="7"/>
                <path d="m143.8 25.2 2.2 2.2 4-4.4"/>
                <text x="160" y="29">New order · ₹2,499</text>
            </g>
            <g class="sc-amb">
                @foreach ([[262, 222], [292, 210], [322, 226]] as [$x, $y])
                    <path d="M{{ $x }} {{ $y }}h12l4 4-8 8-8-8z" style="--i: {{ $loop->index }}"/>
                @endforeach
            </g>
            @break

        @case('saas')
            {{-- Code types itself into an editor, then a "Deployed" pill pops up; usage bars rise --}}
            <g class="sc-window">
                <rect x="116" y="10" width="230" height="84" rx="9"/>
                <path d="M116 26h230"/>
                <circle cx="128" cy="18" r="2.5"/><circle cx="137" cy="18" r="2.5"/><circle cx="146" cy="18" r="2.5"/>
            </g>
            @foreach ([[36, 96, 'a'], [48, 140, 'b'], [60, 74, 'a'], [72, 118, 'c']] as [$y, $w, $tone])
                <rect class="sc-code sc-code-{{ $tone }}" x="130" y="{{ $y }}" width="{{ $w }}" height="5" rx="2.5" style="--i: {{ $loop->index }}"/>
            @endforeach
            <g class="sc-pill">
                <rect x="266" y="62" width="70" height="22" rx="11"/>
                <path d="m275 73 2.4 2.4 4.4-4.8"/>
                <text x="287" y="77">Deployed</text>
            </g>
            <g class="sc-amb">
                @foreach ([16, 24, 20, 30, 26, 36] as $h)
                    <rect class="sc-bar" x="{{ 262 + $loop->index * 14 }}" y="{{ 240 - $h }}" width="9" height="{{ $h }}" rx="2" style="--i: {{ $loop->index }}"/>
                @endforeach
            </g>
            @break

        @case('business')
            {{-- A website loads in a browser, a visitor clicks the button, the site is online --}}
            <g class="sc-window">
                <rect x="116" y="10" width="230" height="84" rx="9"/>
                <path d="M116 26h230"/>
                <circle cx="128" cy="18" r="2.5"/><circle cx="137" cy="18" r="2.5"/><circle cx="146" cy="18" r="2.5"/>
                <rect class="sc-url" x="160" y="14" width="120" height="8" rx="4"/>
            </g>
            <circle class="sc-online" cx="334" cy="18" r="3.5"/>
            <rect class="sc-part sc-nav" x="128" y="32" width="206" height="6" rx="3" style="--i: 0"/>
            <rect class="sc-part sc-hero" x="128" y="44" width="96" height="40" rx="5" style="--i: 1"/>
            <rect class="sc-part sc-line" x="234" y="46" width="88" height="5" rx="2.5" style="--i: 2"/>
            <rect class="sc-part sc-line" x="234" y="56" width="66" height="5" rx="2.5" style="--i: 3"/>
            <rect class="sc-part sc-btn" x="234" y="70" width="46" height="12" rx="6" style="--i: 4"/>
            <path class="sc-cursor" d="M0 0v13l3.6-3.4 2.6 6 2.4-1-2.6-5.8H11z"/>
            <g class="sc-amb">
                @foreach ([[256, 26], [272, 40], [290, 30], [306, 46], [324, 34]] as [$x, $h])
                    <rect class="sc-tower" x="{{ $x }}" y="{{ 240 - $h }}" width="14" height="{{ $h }}" rx="1.5"/>
                    <rect class="sc-win" x="{{ $x + 4 }}" y="{{ 246 - $h }}" width="6" height="4" rx="1" style="--i: {{ $loop->index }}"/>
                @endforeach
            </g>
            @break

        @case('agency')
            {{-- Client sites launch one after another, each gets a tick; a network links them --}}
            @foreach ([[124, 12, 'client-one.in'], [172, 40, 'studio-two.com'], [220, 68, 'shop-three.in']] as [$x, $y, $site])
                <g class="sc-tile" style="--i: {{ $loop->index }}">
                    <rect x="{{ $x }}" y="{{ $y }}" width="118" height="24" rx="7"/>
                    <circle class="sc-fav" cx="{{ $x + 13 }}" cy="{{ $y + 12 }}" r="5"/>
                    <text x="{{ $x + 23 }}" y="{{ $y + 15.5 }}">{{ $site }}</text>
                    <g class="sc-tick">
                        <circle cx="{{ $x + 106 }}" cy="{{ $y + 12 }}" r="6"/>
                        <path d="m{{ $x + 103 }} {{ $y + 12.2 }} 2 2 3.6-4"/>
                    </g>
                </g>
            @endforeach
            <g class="sc-amb">
                <path class="sc-link" d="M262 226 284 206 308 222 330 202M284 206 300 236 308 222"/>
                @foreach ([[262, 226], [284, 206], [308, 222], [330, 202], [300, 236]] as [$x, $y])
                    <circle class="sc-node" cx="{{ $x }}" cy="{{ $y }}" r="3.5" style="--i: {{ $loop->index }}"/>
                @endforeach
            </g>
            @break
    @endswitch
</svg>
@endif
