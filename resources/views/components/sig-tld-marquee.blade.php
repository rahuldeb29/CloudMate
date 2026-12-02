{{--
| Domains: extension prices scrolling sideways (CSS animation, pauses on hover,
| stands still for people who turn motion off). Prices: config('cloudmate.domains'), ₹ a year incl. GST.
--}}
@php $domains = config('cloudmate.domains'); @endphp

<section class="cm-sig cm-sig-marquee" aria-labelledby="cm-tld-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-tld-title',
            'eyebrow' => 'Extensions',
            'title' => 'A name for every idea.',
            'text' => 'Yearly prices, including 18% GST. Search above to check if your name is free.',
        ])
    </div>

    <div class="cm-marquee" role="region" aria-label="Domain extension prices" tabindex="0">
        @foreach ([false, true] as $copy)
            <ul class="cm-marquee-track" @if ($copy) aria-hidden="true" @endif>
                @foreach ($domains as [$tld, $text, $price, $featured, $type])
                    <li @class(['cm-scene-card', 'cm-tld', 'is-featured' => $featured])>
                        @include('components.card-scene', ['scene' => 'domain'])
                        <strong>{{ $tld }}</strong>
                        <span>₹{{ number_format($price, 2) }}<small>/year</small></span>
                        <em>{{ $type }}</em>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</section>
