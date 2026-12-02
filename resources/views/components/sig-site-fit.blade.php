{{--
| Shared Hosting: how many websites do you have? The smallest plan that fits is shown
| (theme.js, "site fit"). Plans: config('cloudmate.plans.shared').
--}}
@php
    $plans = collect(config('cloudmate.plans.shared'))->map(fn ($p) => [
        'name' => $p['name'],
        'sites' => is_numeric($p['websites']) ? (int) $p['websites'] : 999,
        'sitesText' => is_numeric($p['websites']) ? $p['websites'] . ' websites' : $p['websites'] . ' websites',
        'storage' => $p['storage'],
        'mail' => $p['mailboxes'] . ' mailboxes',
        'price' => '₹' . number_format((float) ($p['monthly_price'] ?? $p['price']), 2),
        'text' => $p['description'] ?? '',
    ])->values();
    $max = $plans->where('sites', '<', 999)->max('sites') + 1; // the slider's last step means "more than that"
    $first = $plans->first();
@endphp

<section class="cm-sig cm-sig-tint" aria-labelledby="cm-fit-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-fit-title',
            'eyebrow' => 'Find your plan',
            'title' => 'How many websites will you run?',
            'text' => 'Slide to the number of sites you have now, or plan to have soon.',
        ])

        <div class="cm-fit cm-sig-card" data-fit='@json($plans)' data-fit-max="{{ $max }}">
            <div class="cm-fit-control">
                <label for="cm-fit-range">Websites: <output data-fit-out>1</output></label>
                <input type="range" id="cm-fit-range" min="1" max="{{ $max }}" value="1" data-fit-input>
                <div class="cm-fit-sites" aria-hidden="true" data-fit-sites>
                    @for ($i = 1; $i <= $max; $i++)
                        <span @class(['is-on' => $i === 1])><i class="fa-solid fa-globe"></i></span>
                    @endfor
                </div>
            </div>

            <div class="cm-fit-plans" aria-live="polite">
                @foreach ($plans as $i => $p)
                    <div @class(['cm-fit-plan', 'is-pick' => $i === 0]) data-fit-plan="{{ $i }}">
                        <strong>{{ $p['name'] }}</strong>
                        <span class="cm-fit-price">{{ $p['price'] }}<small>/month</small></span>
                        <ul>
                            <li>{{ $p['sitesText'] }}</li>
                            <li>{{ $p['storage'] }} storage</li>
                            <li>{{ $p['mail'] }}</li>
                        </ul>
                        <span class="cm-fit-badge"><i class="fa-solid fa-check" aria-hidden="true"></i> Best fit</span>
                    </div>
                @endforeach
            </div>
            <a href="#cmsh-plans" class="cm-sig-btn">See the full plan details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
