{{--
| Managed VPS: an example day, built only from what the managed plan includes
| (config('products.managed-vps.compare')). Times are illustrative.
--}}
@php
    $day = [
        ['00:00', 'fa-solid fa-bell', 'Monitoring, all day', 'Your server is checked every 5 minutes, day and night.', 'Monitoring'],
        ['03:12', 'fa-solid fa-user-shield', 'An alert, handled', 'A service stops responding. Our team finds the cause and brings it back.', 'Remediation'],
        ['09:30', 'fa-solid fa-headset', 'You ask, we do it', '"Please add a subdomain with SSL." Service requests are unlimited.', 'Service request'],
        ['14:00', 'fa-solid fa-box', 'Packages kept current', 'Software is installed and kept up to date for you.', 'Updates'],
        ['18:45', 'fa-solid fa-fire-flame-simple', 'Firewall rules', 'Rules are set up and adjusted to keep unwanted traffic out.', 'Security'],
        ['22:10', 'fa-solid fa-gauge-high', 'MySQL tuned', 'Your database is optimised for the way your site uses it.', 'Performance'],
    ];
@endphp

<section class="cm-sig" aria-labelledby="cm-day-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-day-title',
            'eyebrow' => 'A day on Managed VPS',
            'title' => 'What our team does, around the clock.',
            'text' => 'An example day. The times are only examples; every task is part of your managed plan.',
        ])

        <ol class="cm-day">
            @foreach ($day as [$time, $icon, $title, $text, $tag])
                <li class="cm-day-item cm-sig-card cm-scene-card">
                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $tag . ' ' . $title, 'pulse')])
                    <time>{{ $time }}</time>
                    <span class="cm-day-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                    <div>
                        <em>{{ $tag }}</em>
                        <strong>{{ $title }}</strong>
                        <p>{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
