{{--
| Thin line icons (24×24, 1.6 stroke, currentColor), drawn inline so they stay crisp
| and match each other. Used by the stat strip.
|
| @include('components.line-icon', ['name' => 'server'])
| 'name' may also be a Font Awesome class ("fa-solid fa-server"); it is mapped below.
--}}
@php
    $fa = [
        'fa-tag' => 'tag', 'fa-globe' => 'globe', 'fa-earth-asia' => 'globe', 'fa-location-dot' => 'pin',
        'fa-layer-group' => 'layers', 'fa-headset' => 'headset', 'fa-shield-halved' => 'shield', 'fa-wordpress' => 'layout',
        'fa-memory' => 'memory', 'fa-hard-drive' => 'drive', 'fa-right-left' => 'arrows', 'fa-network-wired' => 'network',
        'fa-sitemap' => 'network', 'fa-signal' => 'activity', 'fa-clock' => 'activity', 'fa-terminal' => 'terminal',
        'fa-server' => 'server', 'fa-microchip' => 'cpu', 'fa-users' => 'users', 'fa-sliders' => 'sliders', 'fa-flag' => 'flag',
        'fa-certificate' => 'file-check', 'fa-award' => 'award', 'fa-list-check' => 'list', 'fa-infinity' => 'infinity',
        'fa-compact-disc' => 'wrench', 'fa-gauge-high' => 'gauge', 'fa-plug' => 'plug', 'fa-bolt' => 'plug',
        'fa-calendar-check' => 'calendar', 'fa-truck-fast' => 'arrows', 'fa-fire-flame-simple' => 'shield',
        'fa-tower-broadcast' => 'activity', 'fa-box' => 'box', 'fa-linux' => 'terminal', 'fa-windows' => 'layout',
        'fa-wand-magic-sparkles' => 'box', 'fa-location-crosshairs' => 'pin', 'fa-link' => 'network',
    ];
    $key = $name;
    if (str_contains($name, 'fa-')) {
        $key = 'check';
        foreach (explode(' ', $name) as $class) {
            if (isset($fa[$class])) {
                $key = $fa[$class];
            }
        }
    }
    $paths = [
        'tag' => '<path d="M12.6 2.6H4.5a1.9 1.9 0 0 0-1.9 1.9v8.1l8.8 8.8a1.9 1.9 0 0 0 2.7 0l6.8-6.8a1.9 1.9 0 0 0 0-2.7z"/><circle cx="8" cy="8" r="1.4"/>',
        'globe' => '<circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5c2.6 2.6 3.9 5.8 3.9 9.5s-1.3 6.9-3.9 9.5c-2.6-2.6-3.9-5.8-3.9-9.5S9.4 5.1 12 2.5z"/>',
        'pin' => '<path d="M20 10c0 5-8 12-8 12s-8-7-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="2.8"/>',
        'layers' => '<path d="M12 2.8 2.5 7.6 12 12.4l9.5-4.8z"/><path d="m2.5 12 9.5 4.8 9.5-4.8M2.5 16.4l9.5 4.8 9.5-4.8"/>',
        'headset' => '<path d="M3.5 14v-2a8.5 8.5 0 0 1 17 0v2"/><rect x="3" y="13.5" width="4" height="6.5" rx="1.6"/><rect x="17" y="13.5" width="4" height="6.5" rx="1.6"/><path d="M19 20a3 3 0 0 1-3 2h-2.5"/>',
        'shield' => '<path d="M12 21.5s7.5-3.6 7.5-9.6V5.4L12 2.5 4.5 5.4v6.5c0 6 7.5 9.6 7.5 9.6z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
        'layout' => '<rect x="3" y="3.5" width="18" height="17" rx="2"/><path d="M3 9h18M9 20.5V9"/>',
        'memory' => '<rect x="2.5" y="6.5" width="19" height="10" rx="1.6"/><path d="M6.5 10v3M10.5 10v3M14.5 10v3M18 10v3M5.5 16.5v2.5M18.5 16.5v2.5"/>',
        'drive' => '<path d="M21.5 13H2.5"/><path d="M5.6 5.2 2.5 13v5a2 2 0 0 0 2 2h15a2 2 0 0 0 2-2v-5l-3.1-7.8A2 2 0 0 0 16.5 4h-9a2 2 0 0 0-1.9 1.2z"/><path d="M6.5 16.5h.01M10 16.5h.01"/>',
        'arrows' => '<path d="m7.5 3.5-4 4 4 4M3.5 7.5h17M16.5 12.5l4 4-4 4M20.5 16.5h-17"/>',
        'network' => '<rect x="9" y="2.5" width="6" height="6" rx="1.2"/><rect x="2.5" y="15.5" width="6" height="6" rx="1.2"/><rect x="15.5" y="15.5" width="6" height="6" rx="1.2"/><path d="M12 8.5V12M5.5 15.5V13a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v2.5"/>',
        'activity' => '<path d="M21.5 12h-4l-3 8.5-5-17-3 8.5h-4"/>',
        'terminal' => '<rect x="2.5" y="3.5" width="19" height="17" rx="2"/><path d="m7 9.5 3 2.5-3 2.5M12.5 15h4.5"/>',
        'server' => '<rect x="2.5" y="3" width="19" height="7.5" rx="1.8"/><rect x="2.5" y="13.5" width="19" height="7.5" rx="1.8"/><path d="M6.5 6.8h.01M6.5 17.3h.01M10 6.8h3M10 17.3h3"/>',
        'cpu' => '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx=".8"/><path d="M9.5 2v3M14.5 2v3M9.5 19v3M14.5 19v3M2 9.5h3M2 14.5h3M19 9.5h3M19 14.5h3"/>',
        'users' => '<circle cx="9" cy="8" r="3.8"/><path d="M2.5 20.5v-1.2a4.8 4.8 0 0 1 4.8-4.8h3.4a4.8 4.8 0 0 1 4.8 4.8v1.2M16 4.4a3.8 3.8 0 0 1 0 7.2M21.5 20.5v-1.2a4.8 4.8 0 0 0-3.2-4.5"/>',
        'sliders' => '<path d="M4.5 21v-7M4.5 10V3M12 21v-9M12 8V3M19.5 21v-5M19.5 12V3M2 14h5M9.5 8h5M17 16h5"/>',
        'flag' => '<path d="M4.5 21.5v-18M4.5 4c4-2.5 7 2.5 11 0s4.5-.4 4.5-.4v10s-.5-1.6-4.5.4-7-2.5-11 0"/>',
        'file-check' => '<path d="M14 2.5H6.5a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V8z"/><path d="M14 2.5V8h5.5M9 14.5l2 2 4-4"/>',
        'award' => '<circle cx="12" cy="9" r="6"/><path d="m8.5 13.8-1.5 7.7 5-3 5 3-1.5-7.7"/>',
        'list' => '<path d="M11 6h10M11 12h10M11 18h10M3.5 6l1.2 1.2L7 5M3.5 12l1.2 1.2L7 11M3.5 18l1.2 1.2L7 17"/>',
        'infinity' => '<path d="M12 12c-2-2.6-3.9-4-6-4a4 4 0 0 0 0 8c2.1 0 4-1.4 6-4zm0 0c2 2.6 3.9 4 6 4a4 4 0 0 0 0-8c-2.1 0-4 1.4-6 4z"/>',
        'wrench' => '<path d="M14.6 6.4a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.6-3.6A6 6 0 0 1 13.3 13.7l-6.6 6.6a2.1 2.1 0 0 1-3-3l6.6-6.6a6 6 0 0 1 7.9-7.9z"/>',
        'gauge' => '<path d="M3.5 18.5a9.5 9.5 0 1 1 17 0"/><path d="m12 14 4-4.5"/><circle cx="12" cy="14.5" r="1.2"/>',
        'plug' => '<path d="M9 2.5v5M15 2.5v5M6 7.5h12v3.5a6 6 0 0 1-12 0zM12 17v4.5"/>',
        'calendar' => '<rect x="3" y="4.5" width="18" height="16.5" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4M9 15l2 2 4-4"/>',
        'box' => '<path d="M21 7.5 12 3 3 7.5v9L12 21l9-4.5z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/>',
        'check' => '<circle cx="12" cy="12" r="9.5"/><path d="m8 12.2 2.8 2.8L16 9.6"/>',
    ];
@endphp
<svg class="cm-line-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $paths[$key] ?? $paths['check'] !!}</svg>
