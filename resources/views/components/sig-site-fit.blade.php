{{--
| Shared Hosting plan finder: websites, mailboxes and storage -> the smallest plan
| that covers all three, with its price and order link (theme.js, "PLAN FINDER").
| Plans: config('cloudmate.plans.shared'); order links: shared_hosting_checkout_urls.
| Filled in on the server, so it reads correctly (first plan) without JavaScript.
--}}
@php
    $unlimited = 999;
    $n = fn ($v) => is_numeric($v) ? (int) $v : $unlimited;
    $gb = fn ($v) => is_numeric((int) $v) && (int) $v > 0 ? (int) $v : $unlimited;
    $plans = collect(config('cloudmate.plans.shared'))->values()->map(fn ($p) => [
        'key' => $p['key'],
        'name' => $p['name'],
        'text' => $p['description'] ?? '',
        'sites' => $n($p['websites']),
        'mail' => $n($p['mailboxes']),
        'disk' => $gb($p['storage']),
        'sitesText' => $p['websites'] . ' websites',
        'mailText' => $p['mailboxes'] . ' mailboxes',
        'diskText' => $p['storage'] . ' SSD storage',
        'resources' => $p['resources'],
        'price' => '₹' . number_format((float) ($p['monthly_price'] ?? $p['price']), 2),
        'url' => $p['monthly_url'] ?? config('cloudmate.shared_hosting_checkout_urls.' . $p['key'], config('cloudmate.client_area_url')),
        'popular' => (bool) ($p['popular'] ?? false),
    ]);

    // Answer options come from the plans themselves: "Up to <plan value>", then "More than <largest>".
    $choices = function ($key, $unit, $first) use ($plans, $unlimited) {
        $values = $plans->pluck($key)->filter(fn ($v) => $v < $unlimited)->unique()->sort()->values();
        $out = [];
        foreach ($values as $i => $v) {
            $out[] = [$v, ($i === 0 ? $first : 'Up to ') . $v . $unit];
        }
        $out[] = [$unlimited, 'More than ' . $values->last() . $unit];
        return $out;
    };
    $mailChoices = $choices('mail', '', 'Up to ');
    $diskChoices = $choices('disk', ' GB', 'Up to ');
    $siteMax = $plans->pluck('sites')->filter(fn ($v) => $v < $unlimited)->max() + 1; // last step means "more than that"
    $ladder = $plans->map(fn ($p) => $p['sites'] >= $unlimited ? 'Unlimited' : 'Up to ' . $p['sites']);
    $first = $plans->first();
    $next = $plans->get(1);
@endphp

<section class="cm-sig cm-sig-soft" aria-labelledby="cm-fit-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-fit-title',
            'eyebrow' => 'Plan finder',
            'title' => 'Find your plan in three quick answers.',
            'text' => 'Tell us how many websites, mailboxes and how much space you need. We show the smallest plan that covers it all.',
        ])

        <div class="cm-pf cm-sig-card" data-pf='@json($plans)' data-pf-max="{{ $siteMax }}">

            {{-- QUESTIONS --}}
            <div class="cm-pf-questions">
                <div class="cm-pf-q">
                    <p class="cm-pf-label" id="cm-pf-sites-label"><span>1</span> How many websites?</p>
                    <div class="cm-pf-stepper" role="group" aria-labelledby="cm-pf-sites-label">
                        <button type="button" data-pf-step="-1" aria-label="One website fewer"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                        <span class="cm-pf-count"><output data-pf-sites aria-live="polite">1</output><small data-pf-unit>website</small></span>
                        <button type="button" data-pf-step="1" aria-label="One website more"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
                    </div>
                    <input type="range" min="1" max="{{ $siteMax }}" value="1" data-pf-range aria-labelledby="cm-pf-sites-label">
                    <ol class="cm-pf-ladder" aria-hidden="true" style="--rungs: {{ $plans->count() }}">
                        @foreach ($plans as $i => $p)
                            <li @class(['is-on' => $i === 0]) data-pf-rung="{{ $i }}"><b>{{ $p['name'] }}</b><small>{{ $ladder[$i] }}</small></li>
                        @endforeach
                    </ol>
                </div>

                <fieldset class="cm-pf-q">
                    <legend class="cm-pf-label"><span>2</span> How many email mailboxes?</legend>
                    <div class="cm-pf-chips">
                        @foreach ($mailChoices as [$value, $label])
                            <label><input type="radio" name="cm-pf-mail" value="{{ $value }}" @checked($loop->first)><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="cm-pf-q">
                    <legend class="cm-pf-label"><span>3</span> How much storage?</legend>
                    <div class="cm-pf-chips">
                        @foreach ($diskChoices as [$value, $label])
                            <label><input type="radio" name="cm-pf-disk" value="{{ $value }}" @checked($loop->first)><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            {{-- RESULT --}}
            <div class="cm-pf-result" aria-live="polite">
                <span class="cm-pf-badge">Recommended plan</span>
                <strong class="cm-pf-name" data-pf-name>{{ $first['name'] }}</strong>
                <p class="cm-pf-text" data-pf-text>{{ $first['text'] }}</p>
                <p class="cm-pf-price"><strong data-pf-price>{{ $first['price'] }}</strong><span>/month</span><small>incl. 18% GST</small></p>
                <ul class="cm-pf-list">
                    <li data-pf-need="sites"><i class="fa-solid fa-globe" aria-hidden="true"></i><span data-pf-field="sitesText">{{ $first['sitesText'] }}</span></li>
                    <li data-pf-need="mail"><i class="fa-solid fa-envelope" aria-hidden="true"></i><span data-pf-field="mailText">{{ $first['mailText'] }}</span></li>
                    <li data-pf-need="disk"><i class="fa-solid fa-hard-drive" aria-hidden="true"></i><span data-pf-field="diskText">{{ $first['diskText'] }}</span></li>
                    <li><i class="fa-solid fa-microchip" aria-hidden="true"></i><span data-pf-field="resources">{{ $first['resources'] }}</span></li>
                </ul>
                <div class="cm-pf-actions">
                    <a href="{{ $first['url'] }}" class="cm-sig-btn" data-pf-link>Order <span data-pf-name>{{ $first['name'] }}</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="#cmsh-plans" class="cm-pf-compare">Compare all plans</a>
                </div>
                <p class="cm-pf-next" data-pf-next @if (! $next) hidden @endif>
                    <i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i>
                    <span>Room to grow: <b data-pf-next-name>{{ $next['name'] ?? '' }}</b>, <span data-pf-next-detail>{{ $next ? $next['sitesText'] . ', ' . $next['price'] . '/month' : '' }}</span></span>
                </p>
            </div>
        </div>
    </div>
</section>
