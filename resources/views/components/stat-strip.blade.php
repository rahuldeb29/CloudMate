{{--
| Big-number strip under the hero (redesign; styles in theme.css, "STAT STRIP").
| Every number is worked out from the same config the page's plans come from,
| so the strip stays correct when prices or plans change.
| Shows nothing on pages without an entry below, or when the page has no theme.
|
| @include('components.stat-strip')
--}}
@php
    $route = request()->route()?->getName();
    $inr = fn ($n, $decimals = 0) => '₹' . number_format((float) $n, $decimals);
    $num = fn ($value) => (int) preg_replace('/\D.*$/', '', ltrim((string) $value));
    $maxOf = fn (array $rows, callable $pick) => max(array_map($pick, $rows));
    $minOf = fn (array $rows, callable $pick) => min(array_map($pick, $rows));
    $decimals = fn ($n) => fmod((float) $n, 1.0) ? 2 : 0;
    $stats = [];

    switch ($route) {
        case 'shared-hosting':
            $p = config('cloudmate.plans.shared');
            // The hero already shows the starting price on this page.
            $last = end($p);
            $stats = [
                [$p[0]['websites'], 'Websites', 'on ' . $p[0]['name'] . ', the smallest plan'],
                [$last['websites'], 'Websites', 'on ' . $last['name'] . ', the largest plan'],
                [count($p), 'Plans', 'from one site to many'],
                ['24/7', 'Expert support', 'whenever you need it'],
            ];
            break;

        case 'wordpress-hosting':
            $p = config('cloudmate.plans.wordpress');
            $stats = [
                [$inr($minOf($p, fn ($x) => (float) str_replace(',', '', $x['price']))), 'Starting price', 'a month'],
                [count($p), 'Plans', 'to choose from'],
                ['Free', 'SSL and backups', 'on every plan'],
                [preg_match('/\d+/', end($p)['features'][0], $m) ? $m[0] : count($p), 'WordPress sites', 'on ' . end($p)['name'] . ', the largest plan'],
            ];
            break;

        case 'cloud-hosting':
            $p = config('cloudmate.plans.cloud');
            $stats = [
                [$inr($minOf($p, fn ($x) => (float) $x['monthly'])), 'Starting price', 'a month'],
                [$maxOf($p, fn ($x) => (int) $x['ram']) . ' GB', 'RAM', 'on the largest plan'],
                [$maxOf($p, fn ($x) => (int) $x['storage']) . ' GB', 'Storage', 'on the largest plan'],
                [$maxOf($p, fn ($x) => (int) $x['bandwidth']) . ' TB', 'Monthly traffic', 'on the largest plan'],
            ];
            break;

        case 'cloud-servers':
            $c = config('cloudmate.cloud_servers');
            $stats = [
                [$inr($minOf($c['plans'], fn ($x) => (float) $x['price'])), 'Starting price', 'a month, incl. GST'],
                [$maxOf($c['plans'], fn ($x) => $num($x['ram'])) . ' GB', 'DDR4 memory', 'on the largest plan'],
                ['1 Gbps', 'Network port', 'on every server'],
                [$c['uptime'], 'Uptime', 'guaranteed'],
            ];
            break;

        case 'vps-hosting':
            $p = config('cloudmate.plans.vps');
            $stats = [
                [$inr($minOf($p, fn ($x) => (float) $x['price'])), 'Starting price', 'a month'],
                // RAM is "512 MB" on the smallest plan, so count MB as a fraction of a GB
                [$maxOf($p, fn ($x) => str_contains($x['ram'], 'MB') ? $num($x['ram']) / 1024 : $num($x['ram'])) . ' GB', 'RAM', 'on the largest plan'],
                [$maxOf($p, fn ($x) => $num($x['storage'])) . ' GB', 'SSD storage', 'on the largest plan'],
                ['Root', 'Full access', 'on every VPS'],
            ];
            break;

        case 'dedicated-server':
            // [id, cpu, cores, ram GB, storage, type, brand, monthly price]
            $s = config('cloudmate.plans.dedicated');
            $stats = [
                [count($s), 'Servers', 'ready to order'],
                [$inr($minOf($s, fn ($x) => (float) $x[7])), 'Starting price', 'a month'],
                [$maxOf($s, fn ($x) => $num($x[2])), 'CPU cores', 'on the largest server'],
                [$maxOf($s, fn ($x) => (int) $x[3]) . ' GB', 'RAM', 'on the largest server'],
            ];
            break;

        case 'reseller-hosting':
            $p = config('cloudmate.plans.reseller');
            $stats = [
                [$inr($minOf($p, fn ($x) => (float) $x['monthly'])), 'Starting price', 'a month'],
                [end($p)['accounts'], 'cPanel accounts', 'on ' . end($p)['name']],
                [count($p), 'Plans', 'to grow into'],
                ['WHM', 'and cPanel', 'for you and your clients'],
            ];
            break;

        case 'domains':
            $d = config('cloudmate.domains');
            $stats = [
                [count($d), 'Extensions', 'to choose from'],
                [$inr($minOf($d, fn ($x) => (float) $x[2])), 'Lowest price', 'a year'],
                [$inr(collect($d)->firstWhere(0, '.in')[2] ?? 0), '.in domain', 'a year'],
                ['Free', 'DNS management', 'with every domain'],
            ];
            break;

        case 'ssl-certificates':
            $all = collect(config('cloudmate.ssl_catalogue'))->flatMap(fn ($g) => $g['certificates']);
            $stats = [
                [$all->count(), 'Certificates', 'from trusted brands'],
                [$all->pluck(4)->unique()->count(), 'Brands', 'Sectigo, DigiCert, GeoTrust…'],
                [$inr($all->min(1)), 'Starting price', 'a year'],
                [count(config('cloudmate.ssl_catalogue')), 'Types', 'DV, OV, EV and more'],
            ];
            break;

        case 'vps-india':
        case 'managed-vps':
        case 'windows-hosting':
        case 'colocation':
            $page = config('products.' . $route);
            // "Starting price" counts only plans that can be ordered now
            $from = $minOf(array_filter($page['plans'], fn ($x) => $x['in_stock'] ?? true), fn ($x) => (float) $x['price']);
            $stats = [
                [$inr($from, $decimals($from)), 'Starting price', 'a ' . ltrim($page['plans'][0]['period'] ?? '/month', '/')],
                [count($page['plans']), 'Plans', 'to choose from'],
            ];
            // Two figures from the page's spec tiles that the hero and trust row don't already show,
            // numbers first (3.0 GHz, 1U to 5U, Unlimited...)
            $shown = collect($page['highlights'])->pluck(1)->merge(collect(config('page_design.' . $route . '.trust', []))->pluck(1))
                ->map(fn ($t) => mb_strtolower($t));
            $fresh = collect($page['specs'] ?? [])->reject(fn ($spec) => $shown->contains(fn ($t) => str_contains($t, mb_strtolower($spec[1]))));
            $picked = $fresh->filter(fn ($spec) => preg_match('/^(\d|Unlimited)/', $spec[1]))->merge($fresh)->unique(1)->take(2);
            foreach ($picked as [$icon, $title, $text]) {
                $stats[] = [$title, $text, null, $icon];
            }
            break;
    }

    $stats = config('theme.pages.' . $route) ? $stats : [];

    // Icon for each stat, by its label (a stat can also bring its own as a 4th value)
    $icons = [
        'Starting price' => 'fa-solid fa-tag', 'Lowest price' => 'fa-solid fa-tag', 'Websites' => 'fa-solid fa-globe',
        'Plans' => 'fa-solid fa-layer-group', 'Expert support' => 'fa-solid fa-headset', 'SSL and backups' => 'fa-solid fa-shield-halved',
        'WordPress sites' => 'fa-brands fa-wordpress', 'RAM' => 'fa-solid fa-memory', 'DDR4 memory' => 'fa-solid fa-memory',
        'Storage' => 'fa-solid fa-hard-drive', 'Monthly traffic' => 'fa-solid fa-right-left', 'Network port' => 'fa-solid fa-network-wired',
        'Uptime' => 'fa-solid fa-signal', 'Full access' => 'fa-solid fa-terminal', 'Servers' => 'fa-solid fa-server',
        'CPU cores' => 'fa-solid fa-microchip', 'cPanel accounts' => 'fa-solid fa-users', 'and cPanel' => 'fa-solid fa-sliders',
        'Extensions' => 'fa-solid fa-earth-asia', '.in domain' => 'fa-solid fa-flag', 'DNS management' => 'fa-solid fa-sitemap',
        'Certificates' => 'fa-solid fa-certificate', 'Brands' => 'fa-solid fa-award', 'Types' => 'fa-solid fa-list-check',
    ];
@endphp

@if ($stats)
    <section class="cm-stats" aria-label="At a glance">
        <div class="cm-stats-inner" style="--count: {{ count($stats) }}">
            @foreach ($stats as $stat)
                @php [$big, $label, $note] = $stat; @endphp
                <div class="cm-stat">
                    <div class="cm-stat-head">
                        <span class="cm-stat-icon">@include('components.line-icon', ['name' => $stat[3] ?? ($icons[$label] ?? 'check')])</span>
                        <span class="cm-stat-label">{{ $label }}</span>
                    </div>
                    <strong @class(['cm-stat-value', 'is-long' => mb_strlen((string) $big) > 7]) data-count="{{ $big }}">{{ $big }}</strong>
                    @if ($note)
                        <small class="cm-stat-note">{{ $note }}</small>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif
