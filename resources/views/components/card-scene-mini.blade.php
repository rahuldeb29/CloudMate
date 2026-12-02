{{--
| Compact card scenes, for cards with the icon beside the text (included by components/card-scene.blade.php).
| Drawn in a 200×120 box pinned to the card's bottom-right, in pale colours so the text stays readable.
| Motion comes from the shared a-* classes in card-scenes.css ("MINI SCENES"); --i staggers an element,
| --d is the length of one loop. Without motion each scene shows as its finished picture.
| $place: 'corner' (default, bottom-right) or 'top' (top-right, for tall cards with a button or list at the bottom).
| Cards with a strong colour behind white text get a white version automatically (card-scenes.css, "ON COLOUR").
--}}
@php
    // Small reusable pieces
    $window = fn ($x, $y, $w, $h) => '<g class="sc-window"><rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" rx="7"/><path d="M' . $x . ' ' . ($y + 12) . 'h' . $w . '"/><circle cx="' . ($x + 8) . '" cy="' . ($y + 6) . '" r="2"/><circle cx="' . ($x + 15) . '" cy="' . ($y + 6) . '" r="2"/><circle cx="' . ($x + 22) . '" cy="' . ($y + 6) . '" r="2"/></g>';
    $tick = fn ($cx, $cy, $r = 6) => '<circle class="k-ok" cx="' . $cx . '" cy="' . $cy . '" r="' . $r . '"/><path class="k-mark" d="m' . ($cx - $r * 0.5) . ' ' . $cy . ' ' . ($r * 0.34) . ' ' . ($r * 0.34) . ' ' . ($r * 0.6) . ' -' . ($r * 0.66) . '"/>';
@endphp

<svg class="cm-scene cm-scene--mini cm-scene--{{ $place ?? 'corner' }} cm-scene-{{ $scene }}" viewBox="0 0 200 120" preserveAspectRatio="xMaxYMax meet" aria-hidden="true" focusable="false">
    @switch($scene)
        @case('speed')
            {{-- A speed gauge: the dial fills, the needle swings to fast, the load time shows --}}
            @foreach ([60, 74, 88] as $y)
                <path class="k-stroke a-move" d="M86 {{ $y }}h18" style="--i: {{ $loop->index }}; --dx: -18px; --dy: 0px"/>
            @endforeach
            <path class="k-track" d="M114 92a38 38 0 0 1 76 0"/>
            <path class="k-arc a-draw" pathLength="1" d="M114 92a38 38 0 0 1 76 0"/>
            <g transform="translate(152 92)"><path class="k-needle a-sweep" d="M0 0V-28"/></g>
            <circle class="k-ink" cx="152" cy="92" r="4"/>
            <text class="k-t k-t-acc a-pop" x="152" y="112" text-anchor="middle">0.3s load</text>
            @break

        @case('shield')
            {{-- Threats fly at a shield and fade out; the shield pulses and shows a tick --}}
            @foreach ([[48, 0], [68, 1], [88, 2]] as [$y, $i])
                <circle class="k-threat a-move" cx="84" cy="{{ $y }}" r="3" style="--i: {{ $i }}; --dx: 30px; --dy: {{ (66 - $y) * 0.3 }}px"/>
            @endforeach
            @foreach ([0, 1] as $i)
                <path class="k-ring a-ring" d="M152 26l30 11v22c0 21-13 34-30 41-17-7-30-20-30-41V37z" style="--i: {{ $i }}"/>
            @endforeach
            <path class="k-soft" d="M152 26l30 11v22c0 21-13 34-30 41-17-7-30-20-30-41V37z"/>
            <path class="k-check a-pop" d="m141 62 8 8 15-16"/>
            @break

        @case('lock')
            {{-- A padlock clicks shut and the address bar turns https --}}
            <rect class="k-soft" x="136" y="34" width="32" height="26" rx="5"/>
            <path class="k-stroke k-thick a-latch" d="M142 34v-7a10 10 0 0 1 20 0v7"/>
            <circle class="k-acc" cx="152" cy="45" r="3"/>
            <path class="k-acc" d="M150.5 46h3l1 7h-5z"/>
            <rect class="k-card" x="82" y="72" width="112" height="24" rx="12"/>
            <rect class="k-ok" x="92" y="81" width="9" height="8" rx="2"/>
            <path class="k-ok-line a-latch" d="M94 81v-2.5a2.5 2.5 0 0 1 5 0V81"/>
            <text class="k-t k-t-ok a-in" x="107" y="88" style="--i: 2">https://</text>
            <rect class="k-pale a-grow-x" x="144" y="81" width="40" height="6" rx="3" style="--i: 3"/>
            @break

        @case('backup')
            {{-- Files travel into storage, a progress bar fills, the restore arrow turns --}}
            @foreach ([0, 1, 2] as $i)
                <g class="a-move" style="--i: {{ $i }}; --dx: 46px; --dy: 6px">
                    <path class="k-card" d="M86 44h12l5 5v17H86z"/>
                    <path class="k-pale-line" d="M90 54h9M90 59h7"/>
                </g>
            @endforeach
            <path class="k-soft" d="M140 40v44a24 7 0 0 0 48 0V40"/>
            <ellipse class="k-soft" cx="164" cy="40" rx="24" ry="7"/>
            <path class="k-line" d="M140 55a24 7 0 0 0 48 0M140 70a24 7 0 0 0 48 0"/>
            <g transform="translate(184 22)"><g class="a-spin">
                <path class="k-stroke k-thick" d="M-7 0a7 7 0 1 0 2-5"/>
                <path class="k-acc" d="M-9.5-8.5 -4-6.5-7.5-2z"/>
            </g></g>
            <rect class="k-pale" x="124" y="104" width="68" height="5" rx="2.5"/>
            <rect class="k-acc a-grow-x" x="124" y="104" width="68" height="5" rx="2.5"/>
            @break

        @case('support')
            {{-- A question comes in, the team types, a reply goes back --}}
            <g class="a-in">
                <rect class="k-card" x="84" y="22" width="80" height="22" rx="11"/>
                <rect class="k-pale" x="94" y="30" width="58" height="6" rx="3"/>
            </g>
            <g class="a-in" style="--i: 2">
                <rect class="k-soft" x="122" y="52" width="42" height="18" rx="9"/>
                @foreach ([134, 143, 152] as $x)
                    <circle class="k-acc a-blink" cx="{{ $x }}" cy="61" r="2.2" style="--i: {{ $loop->index }}"/>
                @endforeach
            </g>
            <circle class="k-soft" cx="182" cy="61" r="9"/>
            <path class="k-stroke" d="M176 62v-2a6 6 0 0 1 12 0v2"/>
            <g class="a-pop">
                <rect class="k-acc" x="104" y="80" width="90" height="24" rx="12"/>
                <rect class="k-white" x="116" y="89" width="48" height="6" rx="3"/>
                <path class="k-mark" d="m172 92 3 3 6-6"/>
            </g>
            @break

        @case('resources')
            {{-- CPU, RAM and storage sliders turn up; "Upgraded" pops up --}}
            @foreach (['CPU', 'RAM', 'SSD'] as $label)
                <text class="k-t" x="88" y="{{ 32 + $loop->index * 20 }}">{{ $label }}</text>
                <rect class="k-pale" x="114" y="{{ 26 + $loop->index * 20 }}" width="78" height="6" rx="3"/>
                <rect class="k-acc a-grow-x" x="114" y="{{ 26 + $loop->index * 20 }}" width="{{ [62, 50, 70][$loop->index] }}" height="6" rx="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            <g class="a-pop">
                <rect class="k-acc" x="124" y="90" width="68" height="20" rx="10"/>
                <text class="k-t k-t-white" x="158" y="103.5" text-anchor="middle">Upgraded</text>
            </g>
            @break

        @case('scale')
            {{-- Bars grow one after another and a trend line climbs over them --}}
            <path class="k-line" d="M92 108h100"/>
            @foreach ([18, 28, 40, 54, 70] as $h)
                <rect class="k-soft a-grow-y" x="{{ 98 + $loop->index * 19 }}" y="{{ 108 - $h }}" width="12" height="{{ $h }}" rx="2" style="--i: {{ $loop->index }}"/>
            @endforeach
            <path class="k-stroke k-thick a-draw" pathLength="1" d="M104 84 123 74 142 62 161 48 180 30"/>
            <path class="k-acc a-pop" d="m183 24 2 10-9-3z"/>
            @break

        @case('layers')
            {{-- Layers drop into a stack, one environment on top of another --}}
            @foreach ([88, 70, 52] as $y)
                <path class="{{ $loop->last ? 'k-acc-soft' : 'k-soft' }} a-drop" d="M152 {{ $y - 13 }}l38 13-38 13-38-13z" style="--i: {{ $loop->index }}"/>
            @endforeach
            <text class="k-t a-pop" x="96" y="112">3 environments</text>
            @break

        @case('network')
            {{-- Data packets travel between linked nodes --}}
            <path class="k-line" d="M96 60 134 34M96 60l38 32M134 34l38 26M134 92l38-32M172 60l18 36M172 60l18-36"/>
            @foreach ([[96, 60, 38, -26], [96, 60, 38, 32], [134, 34, 38, 26], [134, 92, 38, -32]] as [$x, $y, $dx, $dy])
                <circle class="k-acc a-move" cx="{{ $x }}" cy="{{ $y }}" r="3" style="--i: {{ $loop->index }}; --dx: {{ $dx }}px; --dy: {{ $dy }}px"/>
            @endforeach
            @foreach ([[96, 60], [134, 34], [134, 92], [172, 60], [190, 96], [190, 24]] as [$x, $y])
                <circle class="k-node a-pulse" cx="{{ $x }}" cy="{{ $y }}" r="5" style="--i: {{ $loop->index }}"/>
            @endforeach
            @break

        @case('globe')
            {{-- A globe with a ring of addresses orbiting it --}}
            <circle class="k-soft" cx="150" cy="62" r="34"/>
            <path class="k-line-acc" d="M116 62h68M121 45h58M121 79h58"/>
            <ellipse class="k-line-acc" cx="150" cy="62" rx="14" ry="34"/>
            <g transform="translate(150 62)"><g class="a-spin">
                <ellipse class="k-orbit" rx="48" ry="16" transform="rotate(-18)"/>
                <circle class="k-acc" cx="45" cy="-15" r="3.5"/>
                <circle class="k-acc2" cx="-45" cy="15" r="2.5"/>
            </g></g>
            <g class="a-pop">
                <rect class="k-acc" x="160" y="96" width="34" height="18" rx="9"/>
                <text class="k-t k-t-white" x="177" y="108.5" text-anchor="middle">IPv6</text>
            </g>
            @break

        @case('email')
            {{-- Letters fly into the inbox and the unread count pops --}}
            @foreach ([0, 1] as $i)
                <g class="a-move" style="--i: {{ $i * 2 }}; --dx: 50px; --dy: 34px">
                    <rect class="k-card" x="84" y="34" width="32" height="22" rx="3"/>
                    <path class="k-stroke" d="m85 36 15 11 15-11"/>
                </g>
            @endforeach
            <path class="k-card" d="M128 80h64v28h-64z"/>
            <path class="k-line" d="M128 80l8 12h48l8-12"/>
            <g class="a-pop">
                <circle class="k-acc" cx="190" cy="78" r="8"/>
                <text class="k-t k-t-white" x="190" y="81.5" text-anchor="middle">2</text>
            </g>
            @break

        @case('panel')
            {{-- A control panel: switches flip on and the settings gear turns --}}
            {!! $window(84, 18, 110, 88) !!}
            @foreach ([42, 62, 82] as $y)
                <rect class="k-pale" x="94" y="{{ $y - 3 }}" width="{{ [44, 34, 40][$loop->index] }}" height="6" rx="3"/>
                <rect class="k-toggle a-toggle" x="158" y="{{ $y - 6 }}" width="24" height="12" rx="6" style="--i: {{ $loop->index }}"/>
                <circle class="k-knob a-knob" cx="176" cy="{{ $y }}" r="4" style="--i: {{ $loop->index }}"/>
            @endforeach
            <g transform="translate(186 108)"><g class="a-spin">
                <circle class="k-gear" r="7"/>
                <circle class="k-card" r="3.5"/>
            </g></g>
            @break

        @case('install')
            {{-- One click: an app installs, the bar fills, "Installed" --}}
            {!! $window(84, 18, 110, 76) !!}
            <rect class="k-acc-soft" x="96" y="40" width="26" height="26" rx="7"/>
            <circle class="k-stroke k-thick" cx="109" cy="53" r="7"/>
            <rect class="k-pale a-grow-x" x="132" y="44" width="48" height="6" rx="3"/>
            <rect class="k-pale a-grow-x" x="132" y="56" width="34" height="6" rx="3" style="--i: 1"/>
            <rect class="k-pale" x="96" y="76" width="86" height="6" rx="3"/>
            <rect class="k-acc a-grow-x" x="96" y="76" width="86" height="6" rx="3" style="--i: 2"/>
            <g class="a-pop">
                <rect class="k-ok" x="134" y="96" width="60" height="20" rx="10"/>
                <text class="k-t k-t-white" x="164" y="109.5" text-anchor="middle">Installed</text>
            </g>
            @break

        @case('terminal')
            {{-- Commands type out in a terminal, the cursor blinks --}}
            {!! $window(82, 18, 112, 92) !!}
            <text class="k-t k-t-acc" x="92" y="44">root@vps:~#</text>
            @foreach ([[56, 74], [70, 58], [84, 82]] as [$y, $w])
                <text class="k-t k-t-acc" x="92" y="{{ $y + 5 }}">$</text>
                <rect class="k-pale-dark a-grow-x" x="102" y="{{ $y }}" width="{{ $w }}" height="6" rx="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            <rect class="k-acc a-blink" x="102" y="94" width="7" height="9" rx="1"/>
            @break

        @case('chip')
            {{-- A processor: signals race along its traces and the core lights up --}}
            <path class="k-line" d="M84 46h24l6 8h18M84 78h24l6-8h18M152 22v18M168 22v18M152 84v20M168 84v20"/>
            <path class="k-flow" d="M84 46h24l6 8h18M84 78h24l6-8h18"/>
            <path class="k-flow" d="M152 22v18M168 22v18M152 84v20M168 84v20" style="--i: 1"/>
            <rect class="k-soft" x="132" y="40" width="44" height="44" rx="6"/>
            <path class="k-line-acc" d="M176 52h12M176 62h12M176 72h12"/>
            <rect class="k-acc a-pulse" x="143" y="51" width="22" height="22" rx="3"/>
            @break

        @case('database')
            {{-- A database answers a query: rows light up, results come back --}}
            @foreach ([30, 52, 74] as $y)
                <path class="k-soft" d="M130 {{ $y }}v18a26 8 0 0 0 52 0V{{ $y }}"/>
                <ellipse class="k-soft a-row" cx="156" cy="{{ $y }}" rx="26" ry="8" style="--i: {{ $loop->index }}"/>
            @endforeach
            @foreach ([40, 52] as $w)
                <rect class="k-pale a-grow-x" x="86" y="{{ 40 + $loop->index * 12 }}" width="{{ $w }}" height="6" rx="3" style="--i: {{ $loop->index + 2 }}"/>
            @endforeach
            <g class="a-pop">
                <rect class="k-acc" x="86" y="96" width="42" height="18" rx="9"/>
                <text class="k-t k-t-white" x="107" y="108.5" text-anchor="middle">12 ms</text>
            </g>
            @break

        @case('gaming')
            {{-- A controller with buttons lighting up and a low ping --}}
            <path class="k-soft" d="M126 40h52a15 15 0 0 1 14 19l-6 17a9 9 0 0 1-16 3l-6-7h-30l-6 7a9 9 0 0 1-16-3l-6-17a15 15 0 0 1 14-19z"/>
            <path class="k-stroke k-thick" d="M132 58h12M138 52v12"/>
            @foreach ([[168, 52], [176, 59], [168, 66], [160, 59]] as [$x, $y])
                <circle class="k-acc a-blink" cx="{{ $x }}" cy="{{ $y }}" r="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            @foreach ([6, 10, 14] as $h)
                <rect class="k-ok a-grow-y" x="{{ 120 + $loop->index * 6 }}" y="{{ 110 - $h }}" width="4" height="{{ $h }}" rx="1" style="--i: {{ $loop->index }}"/>
            @endforeach
            <text class="k-t k-t-ok a-pop" x="142" y="110">12 ms ping</text>
            @break

        @case('brand')
            {{-- A plain site gets your logo and colours, a brand tag swings --}}
            {!! $window(84, 18, 110, 84) !!}
            <rect class="k-pale" x="94" y="38" width="38" height="10" rx="3"/>
            <g class="a-pop">
                <rect class="k-acc" x="94" y="38" width="38" height="10" rx="3"/>
                <circle class="k-white" cx="100" cy="43" r="2.5"/>
            </g>
            <rect class="k-pale" x="94" y="56" width="88" height="22" rx="4"/>
            <rect class="k-acc-soft a-pop" x="94" y="56" width="88" height="22" rx="4" style="--i: 1"/>
            <rect class="k-pale" x="94" y="86" width="50" height="6" rx="3"/>
            <g transform="translate(176 92)"><g class="a-swing">
                <path class="k-acc" d="M-8 0h16l6 8-6 8h-16z" transform="rotate(90)"/>
                <circle class="k-white" cx="0" cy="13" r="2"/>
            </g></g>
            @break

        @case('billing')
            {{-- An invoice fills in and gets stamped PAID --}}
            <rect class="k-card" x="116" y="14" width="66" height="94" rx="5"/>
            <rect class="k-acc-soft" x="116" y="14" width="66" height="16" rx="5"/>
            @foreach ([[40, 44], [50, 36], [60, 48], [70, 30]] as [$y, $w])
                <rect class="k-pale a-grow-x" x="126" y="{{ $y }}" width="{{ $w }}" height="5" rx="2.5" style="--i: {{ $loop->index }}"/>
            @endforeach
            <rect class="k-acc a-grow-x" x="126" y="88" width="46" height="7" rx="3.5" style="--i: 4"/>
            <g transform="translate(110 84) rotate(-14)"><g class="a-stamp">
                <rect class="k-stamp" x="-22" y="-10" width="44" height="20" rx="4"/>
                <text class="k-t k-t-ok" x="0" y="3.5" text-anchor="middle">PAID</text>
            </g></g>
            @break

        @case('migrate')
            {{-- Data blocks move from the old server to the new one, then a tick --}}
            <path class="k-flow" d="M118 72h34"/>
            @foreach ([84, 156] as $x)
                <rect class="{{ $loop->first ? 'k-card' : 'k-soft' }}" x="{{ $x }}" y="46" width="34" height="52" rx="5"/>
                @foreach ([56, 68, 80] as $y)
                    <path class="{{ $loop->parent->first ? 'k-line' : 'k-line-acc' }}" d="M{{ $x + 7 }} {{ $y }}h20"/>
                @endforeach
            @endforeach
            @foreach ([0, 1, 2] as $i)
                <rect class="k-acc a-move" x="114" y="68" width="8" height="8" rx="2" style="--i: {{ $i }}; --dx: 38px; --dy: 0px"/>
            @endforeach
            <g class="a-pop">{!! $tick(173, 34, 8) !!}</g>
            @break

        @case('publish')
            {{-- An article writes itself and the views count climbs --}}
            <rect class="k-card" x="108" y="14" width="76" height="96" rx="5"/>
            <rect class="k-soft a-in" x="116" y="22" width="60" height="28" rx="3"/>
            @foreach ([[58, 56], [68, 60], [78, 44], [88, 52]] as [$y, $w])
                <rect class="k-pale a-grow-x" x="116" y="{{ $y }}" width="{{ $w }}" height="5" rx="2.5" style="--i: {{ $loop->index + 1 }}"/>
            @endforeach
            <g class="a-pop">
                <rect class="k-acc" x="80" y="94" width="58" height="20" rx="10"/>
                <text class="k-t k-t-white" x="109" y="107.5" text-anchor="middle">+1.2k views</text>
            </g>
            @break

        @case('team')
            {{-- People join one by one and link up --}}
            <path class="k-stroke a-draw" pathLength="1" d="M106 52q18-18 36 0t36 0"/>
            @foreach ([[112, 'k-soft'], [148, 'k-acc-soft'], [184, 'k-soft']] as [$x, $tone])
                <g class="a-pop" style="--i: {{ $loop->index }}">
                    <circle class="{{ $tone }}" cx="{{ $x - 6 }}" cy="70" r="9"/>
                    <path class="{{ $tone }}" d="M{{ $x - 22 }} 100a16 16 0 0 1 32 0z"/>
                </g>
            @endforeach
            @break

        @case('design')
            {{-- A page is laid out: blocks are dragged into place --}}
            {!! $window(84, 18, 110, 92) !!}
            <rect class="k-pale" x="94" y="38" width="90" height="8" rx="3"/>
            <g class="a-land" style="--fx: -26px; --fy: 20px">
                <rect class="k-acc-soft" x="94" y="54" width="48" height="34" rx="4"/>
                <path class="k-cursor" d="M136 80v12l3.4-3.2 2.4 5.6 2.2-1-2.4-5.4H146z"/>
            </g>
            <rect class="k-pale a-grow-x" x="150" y="56" width="34" height="6" rx="3" style="--i: 2"/>
            <rect class="k-pale a-grow-x" x="150" y="68" width="26" height="6" rx="3" style="--i: 3"/>
            <rect class="k-acc a-pop" x="150" y="80" width="26" height="9" rx="4.5"/>
            @break

        @case('rocket')
            {{-- A rocket lifts off past the stars --}}
            @foreach ([[96, 30], [120, 18], [184, 42], [104, 70], [188, 92]] as [$x, $y])
                <circle class="k-acc2 a-blink" cx="{{ $x }}" cy="{{ $y }}" r="1.8" style="--i: {{ $loop->index }}"/>
            @endforeach
            <path class="k-flow" d="M118 108 136 84M128 112l18-24"/>
            <g transform="translate(152 58) rotate(35)"><g class="a-float">
                <path class="k-soft" d="M0-30c11 9 15 25 11 42H-11c-4-17 0-33 11-42z"/>
                <path class="k-acc" d="M-11 4-19 16v6l9-6zM11 4l8 12v6l-9-6z"/>
                <circle class="k-card" cx="0" cy="-8" r="5"/>
                <path class="k-flame a-blink" d="M-6 13h12l-6 14z"/>
            </g></g>
            @break

        @case('domain')
            {{-- A name is typed into domain search and comes back available --}}
            <rect class="k-card" x="82" y="34" width="112" height="28" rx="14"/>
            <text class="k-t k-t-big a-type" x="96" y="52">mysite</text>
            <g class="a-pop">
                <rect class="k-acc" x="152" y="40" width="34" height="16" rx="8"/>
                <text class="k-t k-t-white" x="169" y="51.5" text-anchor="middle">.in</text>
            </g>
            <g class="a-pop" style="--i: 1">
                <rect class="k-ok-soft" x="114" y="74" width="80" height="22" rx="11"/>
                {!! $tick(127, 85, 6) !!}
                <text class="k-t k-t-ok" x="138" y="88.5">Available</text>
            </g>
            @break

        @case('pin')
            {{-- A pin drops onto a local map --}}
            <rect class="k-pale-map" x="88" y="26" width="106" height="84" rx="8"/>
            <path class="k-road" d="M88 70q30-6 52 4t54-4M126 26q4 40 22 84"/>
            <ellipse class="k-ring a-ring" cx="150" cy="86" rx="14" ry="5"/>
            <g class="a-drop">
                <path class="k-acc" d="M150 86c-10-12-15-20-15-28a15 15 0 0 1 30 0c0 8-5 16-15 28z"/>
                <circle class="k-white" cx="150" cy="58" r="5"/>
            </g>
            @break

        @case('pulse')
            {{-- A steady heartbeat line: always up --}}
            <path class="k-line" d="M84 66h110"/>
            <path class="k-stroke k-thick a-draw" pathLength="1" d="M84 66h30l6-14 9 30 9-40 7 24h49"/>
            <circle class="k-ok a-blink" cx="190" cy="66" r="4"/>
            <g class="a-pop">
                <rect class="k-ok-soft" x="122" y="92" width="72" height="20" rx="10"/>
                <text class="k-t k-t-ok" x="158" y="105.5" text-anchor="middle">99.9% uptime</text>
            </g>
            @break

        @case('savings')
            {{-- Coins stack up into savings --}}
            @foreach ([[116, 2], [144, 3], [172, 5]] as [$x, $n])
                @for ($c = 0; $c < $n; $c++)
                    <ellipse class="k-coin a-drop" cx="{{ $x }}" cy="{{ 104 - $c * 8 }}" rx="12" ry="4.5" style="--i: {{ $loop->parent->index + $c * 0.5 }}"/>
                @endfor
            @endforeach
            <g class="a-float">
                <circle class="k-acc" cx="144" cy="40" r="12"/>
                <text class="k-t k-t-white k-t-big" x="144" y="45.5" text-anchor="middle" style="font-size: 14px">₹</text>
            </g>
            @break

        @case('store')
            {{-- Products drop into a cart and the order count pops --}}
            @foreach ([0, 1, 2] as $i)
                <g class="a-move" style="--i: {{ $i }}; --dx: 54px; --dy: 10px">
                    <rect class="k-acc-soft" x="88" y="46" width="18" height="16" rx="3"/>
                    <path class="k-stroke" d="M88 52h18M95 46v6"/>
                </g>
            @endforeach
            <path class="k-cart" d="M134 44h9l7 32h34l6-22h-44"/>
            <circle class="k-card k-cart-wheel" cx="156" cy="86" r="4"/>
            <circle class="k-card k-cart-wheel" cx="178" cy="86" r="4"/>
            <g class="a-pop">
                <circle class="k-acc" cx="188" cy="44" r="8"/>
                <text class="k-t k-t-white" x="188" y="47.5" text-anchor="middle">3</text>
            </g>
            <text class="k-t k-t-acc a-pop" x="134" y="110" style="--i: 1">New order</text>
            @break

        @case('code')
            {{-- Code types itself, then it is deployed --}}
            {!! $window(82, 16, 112, 74) !!}
            @foreach ([[38, 52, 'k-acc'], [50, 76, 'k-pale-dark'], [62, 40, 'k-acc2'], [74, 64, 'k-pale-dark']] as [$y, $w, $tone])
                <rect class="{{ $tone }} a-grow-x" x="{{ 92 + ($loop->index % 2) * 8 }}" y="{{ $y }}" width="{{ $w }}" height="5" rx="2.5" style="--i: {{ $loop->index }}"/>
            @endforeach
            <g class="a-pop">
                <rect class="k-acc" x="126" y="96" width="68" height="20" rx="10"/>
                <path class="k-mark" d="m135 106 2.4 2.4 4.4-4.8"/>
                <text class="k-t k-t-white" x="147" y="109.5">Deployed</text>
            </g>
            @break

        @case('website')
            {{-- A business site loads piece by piece and is online --}}
            {!! $window(82, 16, 112, 92) !!}
            <circle class="k-ok a-blink" cx="186" cy="22" r="3"/>
            <rect class="k-pale a-in" x="92" y="36" width="92" height="6" rx="3"/>
            <rect class="k-acc-soft a-in" x="92" y="50" width="44" height="32" rx="4" style="--i: 1"/>
            <rect class="k-pale a-in" x="144" y="52" width="40" height="5" rx="2.5" style="--i: 2"/>
            <rect class="k-pale a-in" x="144" y="62" width="30" height="5" rx="2.5" style="--i: 3"/>
            <rect class="k-acc a-in" x="144" y="72" width="26" height="9" rx="4.5" style="--i: 4"/>
            @foreach ([0, 1, 2] as $i)
                <rect class="k-pale a-in" x="{{ 92 + $i * 32 }}" y="90" width="26" height="10" rx="3" style="--i: {{ 5 + $i }}"/>
            @endforeach
            @break

        @case('server')
            {{-- A server rack at work: lights blink, load bars move, data goes out --}}
            @foreach ([24, 52, 80] as $y)
                <rect class="k-card" x="112" y="{{ $y }}" width="76" height="22" rx="5"/>
                <circle class="k-ok a-blink" cx="122" cy="{{ $y + 11 }}" r="3" style="--i: {{ $loop->index * 2 }}"/>
                <circle class="k-acc2 a-blink" cx="131" cy="{{ $y + 11 }}" r="3" style="--i: {{ $loop->index * 2 + 1 }}"/>
                <rect class="k-pale" x="142" y="{{ $y + 8 }}" width="38" height="6" rx="3"/>
                <rect class="k-acc a-grow-x" x="142" y="{{ $y + 8 }}" width="{{ [30, 22, 34][$loop->index] }}" height="6" rx="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            @foreach ([0, 1, 2] as $i)
                <circle class="k-acc a-move" cx="100" cy="{{ 35 + $i * 28 }}" r="2.5" style="--i: {{ $i }}; --dx: -16px; --dy: 0px"/>
            @endforeach
            @break

        @case('review')
            {{-- Stars light up one by one under a happy quote --}}
            <rect class="k-card" x="96" y="20" width="98" height="40" rx="10"/>
            <path class="k-card" d="M112 59l-4 10 12-10z"/>
            <rect class="k-pale a-grow-x" x="108" y="31" width="72" height="6" rx="3"/>
            <rect class="k-pale a-grow-x" x="108" y="43" width="50" height="6" rx="3" style="--i: 1"/>
            @foreach ([0, 1, 2, 3, 4] as $i)
                <g transform="translate({{ 112 + $i * 18 }} 90)">
                    <path class="k-star-empty" d="M0-7l2.1 4.3 4.6.7-3.4 3.3.8 4.6L0 3.7l-4.1 2.2.8-4.6-3.4-3.3 4.6-.7z"/>
                    <path class="k-star a-pop" d="M0-7l2.1 4.3 4.6.7-3.4 3.3.8 4.6L0 3.7l-4.1 2.2.8-4.6-3.4-3.3 4.6-.7z" style="--i: {{ $i - 3 }}"/>
                </g>
            @endforeach
            @break

        @case('cloud')
            {{-- Devices sync with the cloud: data rises up and comes back down --}}
            <path class="k-soft" d="M124 62a14 14 0 0 1 3-27 21 21 0 0 1 40-6 16 16 0 0 1 13 33z"/>
            <path class="k-line" d="M128 70v18M152 70v18M176 70v18"/>
            @foreach ([[128, -1], [152, 1], [176, -1]] as [$x, $dir])
                <circle class="{{ $dir < 0 ? 'k-acc' : 'k-acc2' }} a-move" cx="{{ $x }}" cy="{{ $dir < 0 ? 88 : 70 }}" r="2.6" style="--i: {{ $loop->index }}; --dx: 0px; --dy: {{ $dir * 18 }}px"/>
            @endforeach
            @foreach ([118, 142, 166] as $x)
                <rect class="k-card" x="{{ $x }}" y="92" width="20" height="14" rx="3"/>
                <rect class="k-pale" x="{{ $x + 4 }}" y="97" width="12" height="4" rx="2"/>
            @endforeach
            @break

        @case('checklist')
            {{-- A checklist gets ticked off item by item --}}
            <rect class="k-card" x="116" y="16" width="70" height="94" rx="6"/>
            <rect class="k-acc-soft" x="138" y="11" width="26" height="10" rx="4"/>
            @foreach ([34, 54, 74, 94] as $y)
                <rect class="k-pale" x="126" y="{{ $y - 5 }}" width="10" height="10" rx="2.5"/>
                <g class="a-pop" style="--i: {{ $loop->index * 2 - 4 }}">{!! $tick(131, $y, 5.5) !!}</g>
                <rect class="k-pale a-grow-x" x="142" y="{{ $y - 3 }}" width="{{ [34, 26, 32, 22][$loop->index] }}" height="6" rx="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            @break

        @case('search')
            {{-- A magnifier sweeps over results and finds the match --}}
            @foreach ([28, 50, 72, 94] as $y)
                <rect class="{{ $loop->index === 2 ? 'k-acc-soft' : 'k-card' }}" x="110" y="{{ $y }}" width="84" height="16" rx="5"/>
                <rect class="{{ $loop->index === 2 ? 'k-acc' : 'k-pale' }} a-grow-x" x="118" y="{{ $y + 5 }}" width="{{ [50, 40, 58, 34][$loop->index] }}" height="6" rx="3" style="--i: {{ $loop->index }}"/>
            @endforeach
            <g class="a-seek">
                <circle class="k-glass" cx="104" cy="66" r="11"/>
                <path class="k-stroke k-thick" d="m112 74 9 9"/>
            </g>
            @break

        @case('clock')
            {{-- A clock runs round the day: help at any hour --}}
            <circle class="k-soft" cx="152" cy="60" r="34"/>
            @foreach (range(0, 11) as $h)
                <path class="k-line-acc" d="M152 30v4" transform="rotate({{ $h * 30 }} 152 60)"/>
            @endforeach
            <g transform="translate(152 60)"><g class="a-spin a-spin-slow"><path class="k-needle" d="M0 0V-17"/></g></g>
            <g transform="translate(152 60)"><g class="a-spin"><path class="k-hand" d="M0 0V-26"/></g></g>
            <circle class="k-acc" cx="152" cy="60" r="3.5"/>
            <g class="a-pop">
                <rect class="k-acc" x="160" y="94" width="34" height="18" rx="9"/>
                <text class="k-t k-t-white" x="177" y="106.5" text-anchor="middle">24/7</text>
            </g>
            @break

        @case('clients')
            {{-- Client sites go live one after another, each with a tick --}}
            @foreach ([[88, 24], [104, 52], [120, 80]] as [$x, $y])
                <g class="a-in" style="--i: {{ $loop->index * 2 }}">
                    <rect class="k-card" x="{{ $x }}" y="{{ $y }}" width="74" height="22" rx="7"/>
                    <circle class="k-acc-soft" cx="{{ $x + 11 }}" cy="{{ $y + 11 }}" r="4.5"/>
                    <rect class="k-pale" x="{{ $x + 20 }}" y="{{ $y + 8 }}" width="34" height="6" rx="3"/>
                </g>
                <g class="a-pop" style="--i: {{ $loop->index * 2 }}">{!! $tick($x + 64, $y + 11, 5.5) !!}</g>
            @endforeach
            @break
    @endswitch
</svg>
