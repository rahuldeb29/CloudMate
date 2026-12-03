{{--
| Cloud Servers: pick the vCores, memory and storage you need; the smallest plan
| that has all three is shown with its price (theme.js, "plan builder").
| Plans: config('cloudmate.cloud_servers.plans').
--}}
@php
    $plans = collect(config('cloudmate.cloud_servers.plans'))->map(fn ($p) => [
        'name' => $p['name'],
        'cpu' => (int) $p['cpu'],
        'ram' => (int) $p['ram'],
        'disk' => (int) $p['storage'],
        'cpuText' => $p['cpu'],
        'ramText' => $p['ram'],
        'diskText' => $p['storage'],
        'price' => '₹' . number_format($p['price'], 2),
        'url' => rtrim(config('cloudmate.client_area_url'), '/') . '/cart.php?a=add&pid=' . $p['pid'],
    ])->values();
    $steps = fn ($key) => $plans->pluck($key)->unique()->sort()->values();
    $first = $plans->first();
@endphp

<section class="cm-sig cm-sig-soft" aria-labelledby="cm-builder-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-builder-title',
            'eyebrow' => 'Plan builder',
            'title' => 'Tell us what you need. We will pick the plan.',
            'text' => 'Move the sliders to the resources your project needs. You get the smallest server that fits, so you never pay for more than you use.',
        ])

        <div class="cm-builder cm-sig-card" data-builder='@json($plans)'>
            <div class="cm-builder-controls">
                @foreach ([['cpu', 'vCores', 'fa-solid fa-microchip', ''], ['ram', 'Memory', 'fa-solid fa-memory', ' GB'], ['disk', 'NVMe storage', 'fa-solid fa-hard-drive', ' GB']] as [$key, $label, $icon, $unit])
                    @php $values = $steps($key); @endphp
                    <div class="cm-builder-row">
                        <label for="cm-builder-{{ $key }}">
                            <span class="cm-builder-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            {{ $label }}
                            <output data-builder-out="{{ $key }}">{{ $values->first() }}{{ $unit }}</output>
                        </label>
                        <input type="range" id="cm-builder-{{ $key }}" min="0" max="{{ $values->count() - 1 }}" step="1" value="0"
                               data-builder-input="{{ $key }}" data-values='@json($values)' data-unit="{{ $unit }}">
                        <div class="cm-builder-ticks" aria-hidden="true">
                            @foreach ($values as $v)
                                <span>{{ $v }}{{ $unit }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="cm-builder-result" aria-live="polite">
                <small>Recommended plan</small>
                <strong class="cm-builder-name" data-builder-name>{{ $first['name'] }}</strong>
                <ul>
                    <li><i class="fa-solid fa-microchip" aria-hidden="true"></i><span data-builder-spec="cpuText">{{ $first['cpuText'] }}</span></li>
                    <li><i class="fa-solid fa-memory" aria-hidden="true"></i><span data-builder-spec="ramText">{{ $first['ramText'] }}</span></li>
                    <li><i class="fa-solid fa-hard-drive" aria-hidden="true"></i><span data-builder-spec="diskText">{{ $first['diskText'] }}</span></li>
                    <li><i class="fa-solid fa-network-wired" aria-hidden="true"></i><span>1 Gbps port</span></li>
                </ul>
                <p class="cm-builder-price"><strong data-builder-price>{{ $first['price'] }}</strong> /month <small>incl. 18% GST</small></p>
                <a href="{{ $first['url'] }}" class="cm-sig-btn" data-builder-link>Order <span data-builder-name>{{ $first['name'] }}</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
