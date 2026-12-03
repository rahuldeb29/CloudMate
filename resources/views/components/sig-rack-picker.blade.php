{{--
| Colocation: choose how much space you need and see it light up in a 42U rack,
| with the matching plan from config('products.colocation.plans') (theme.js, "rack picker").
--}}
@php
    $plans = config('products.colocation.plans');
    $small = $plans[0];      // 1U to 5U
    $half = $plans[1] ?? null;
    $full = $plans[2] ?? null;
    $inr = fn ($n) => '₹' . number_format($n);
    $planData = fn ($p) => [
        'name' => $p['name'],
        'price' => $inr($p['price']),
        'period' => $p['period'] ?? '/month',
        'tag' => $p['tag'],
        'cta' => $p['cta'] ?? 'Order Online',
        'url' => $p['url'] ?? route('contact'),
    ];
    $options = [];
    foreach (range(1, 5) as $u) {
        $options[] = ['label' => $u . 'U', 'units' => $u] + $planData($small);
    }
    if ($half) {
        $options[] = ['label' => 'Half rack', 'units' => 21] + $planData($half);
    }
    if ($full) {
        $options[] = ['label' => 'Full rack', 'units' => 42] + $planData($full);
    }
    $start = $options[1];
@endphp

<section class="cm-sig cm-sig-soft" aria-labelledby="cm-rack-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-rack-title',
            'eyebrow' => 'Rack space',
            'title' => 'See exactly how much room you get.',
            'text' => 'Pick the space your hardware needs. The highlighted slots show it in a standard 42U rack.',
        ])

        <div class="cm-rack cm-sig-card" data-rack='@json($options)'>
            <div class="cm-rack-pick">
                <p class="cm-rack-label" id="cm-rack-choose">How much space?</p>
                <div class="cm-rack-options" role="radiogroup" aria-labelledby="cm-rack-choose">
                    @foreach ($options as $i => $o)
                        <button type="button" role="radio" aria-checked="{{ $o === $start ? 'true' : 'false' }}" data-rack-option="{{ $i }}">{{ $o['label'] }}</button>
                    @endforeach
                </div>

                <div class="cm-rack-result" aria-live="polite">
                    <small data-rack-tag>{{ $start['tag'] }}</small>
                    <strong><span data-rack-units>{{ $start['units'] }}U</span> of space</strong>
                    <p>
                        <span data-rack-plan>{{ $start['name'] }}</span> plan, from
                        <b data-rack-price>{{ $start['price'] }}</b><span data-rack-period>{{ $start['period'] }}</span>
                    </p>
                    <ul>
                        @foreach (array_slice($small['features'], 1, 3) as $feature)
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ $start['url'] }}" class="cm-sig-btn" data-rack-link><span data-rack-cta>{{ $start['cta'] }}</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="cm-rack-drawing" aria-hidden="true">
                <div class="cm-rack-top"><span></span><span></span></div>
                <ol class="cm-rack-units" style="--used: {{ $start['units'] }}">
                    @for ($u = 42; $u >= 1; $u--)
                        <li @class(['is-used' => $u <= $start['units']]) data-u="{{ $u }}"><span>{{ $u }}</span></li>
                    @endfor
                </ol>
            </div>
        </div>
    </div>
</section>
