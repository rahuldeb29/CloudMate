<?php

/*
| VPS India, Windows Hosting and Colocation pages (components/product-page.blade.php).
|
| Plans, limits and order links were checked against the CloudMate store (host.cloudmate.in)
| on 30 Nov 2026. Where www.cloudmate.in and the store differ, the store's figure is used,
| because that is what customers are billed for and receive.
|
| Each plan: name, icon, text, price (₹ a month), features, url (order link, or null for the
| contact page), tag, and optionally cta and period (default "/month").
*/

$store = 'https://host.cloudmate.in/index.php/store/';
$cart = 'https://host.cloudmate.in/cart.php?a=add&pid=';

// [name, vCore, RAM, storage, uplink, traffic, price incl. 18% GST, store slug, who it suits, in stock]
// The last value is optional: false shows the plan as "Out of stock" with no Order button.
$vpsIndia = array_map(
    fn (array $p): array => [
        'name' => $p[0],
        'icon' => 'fa-solid fa-server',
        'text' => $p[8],
        'price' => $p[6],
        'tag' => 'Self-managed',
        'features' => ["{$p[1]} vCore @ 3.0 GHz", "{$p[2]} DDR4 RAM", "{$p[3]} SSD storage", "{$p[4]} uplink", "{$p[5]} traffic a month", '1 IPv4 + free IPv6'],
        'url' => $store . 'd1-vpsbharat-datacenter/' . $p[7],
        'in_stock' => $p[9] ?? true,
    ],
    [
        // gpc.nano01: the store page says "Out of Stock" (checked 3 Dec 2026), so it is shown
        // without an Order button. When it can be ordered again, delete the final false.
        // (www.cloudmate.in links it to the store slug "gpcmicro".)
        ['gpc.nano01', 1, '1 GB', '10 GB', '100 Mbps', '100 GB', 424.80, 'gpcmicro', 'For learning, testing and tiny sites.', false],
        ['gpc.nano02', 1, '2 GB', '20 GB', '100 Mbps', '500 GB', 566.40, 'gpcnano02', 'For testing, small sites and tools.'],
        ['gpc.micro01', 2, '2 GB', '40 GB', '100 Mbps', '1 TB', 755.20, 'gpcmicro01', 'For a small website or app.'],
        ['gpc.micro02', 2, '4 GB', '40 GB', '250 Mbps', '2 TB', 1416, 'gpcmicro02', 'For growing websites and stores.'],
        ['gpc.small', 4, '8 GB', '80 GB', '250 Mbps', '5 TB', 2076.80, 'gpcsmall', 'For busy stores and databases.'],
        ['gpc.medium', 4, '16 GB', '160 GB', '500 Mbps', '10 TB', 3492.80, 'gpcmedium', 'For memory-hungry applications.'],
        ['gpc.large', 8, '16 GB', '160 GB', '500 Mbps', '10 TB', 4248, 'gpclarge', 'For CPU-heavy applications.'],
        ['gpc.xlarge01', 8, '32 GB', '320 GB', '500 Mbps', '30 TB', 8779.20, 'gpcxlarge01', 'For large databases and many sites.'],
        ['gpc.xlarge02', 16, '64 GB', '1 TB', '1 Gbps', '60 TB', 13216, 'gpcxlarge02', 'For the heaviest workloads.'],
    ]
);

// [name, who it suits, websites, storage, MS SQL, MySQL, database quota, mailboxes, price incl. 18% GST, pid]
$windows = array_map(
    fn (array $p): array => [
        'name' => $p[0],
        'icon' => 'fa-brands fa-windows',
        'text' => $p[1],
        'price' => $p[8],
        'tag' => 'Plesk control panel',
        'features' => [$p[2], "{$p[3]} HDD storage", "{$p[4]} MS SQL databases ({$p[6]} in total)", "{$p[5]} MySQL databases ({$p[6]} in total)", "{$p[7]} email accounts", 'Free SSL by Let\'s Encrypt'],
        'url' => $cart . $p[9],
    ],
    [
        ['WH-1', 'For one domain and its subdomains.', '1 domain + 2 subdomains', '5 GB', 2, 2, '2 GB', 10, 118, 315],
        ['WH-2', 'The same, with more space.', '1 domain + 2 subdomains', '20 GB', 2, 2, '5 GB', 10, 295, 316],
        ['WH-3', 'For several websites.', '3 domains + 6 subdomains', '20 GB', 5, 5, '5 GB', 20, 354, 317],
        ['WH-4', 'For the most websites and databases.', '5 domains + unlimited subdomains', '40 GB', 'Unlimited', 'Unlimited', '20 GB', 20, 472, 318],
    ]
);

// Regular VPS (store group regular-vps): [name, vCore, RAM, storage, uplink, traffic, price incl. 18% GST, who it suits]
$regular = [
    ['RG-VPS1', 1, '512 MB', '10 GB', '50 Mbps', '1 TB traffic', 472, 'For testing and learning.'],
    ['RG-VPS2', 1, '1 GB', '20 GB', '100 Mbps', '2 TB traffic', 566.40, 'For a small site or tool.'],
    ['RG-VPS3', 1, '2 GB', '10 GB', '100 Mbps', '2 TB traffic', 566.40, 'More memory, less disk.'],
    ['RG-VPS4', 2, '4 GB', '40 GB', '250 Mbps', '5 TB traffic', 944, 'For growing websites and stores.'],
    ['RG-VPS5', 4, '8 GB', '80 GB', '500 Mbps', 'Unmetered traffic', 1510.40, 'For busy stores and databases.'],
    ['RG-VPS6', 4, '16 GB', '160 GB', '1 Gbps', 'Unmetered traffic', 2265.60, 'For memory-hungry applications.'],
    ['RG-VPS7', 8, '16 GB', '320 GB', '1 Gbps', 'Unmetered traffic', 3020.80, 'For CPU-heavy applications.'],
    ['RG-VPS8', 8, '32 GB', '640 GB', '2 Gbps', 'Unmetered traffic', 6041.60, 'For the heaviest workloads.'],
];
$regularPlans = fn (string $tag, bool $managed): array => array_map(
    fn (array $p): array => [
        'name' => $p[0], 'icon' => 'fa-solid fa-server', 'text' => $p[7], 'price' => $p[6], 'tag' => $tag,
        'features' => ["{$p[1]} vCore @ 3.0 GHz", "{$p[2]} DDR4 RAM", "{$p[3]} SSD storage", "{$p[4]} uplink", $p[5], $managed ? 'Setup, updates and monitoring' : '1 IPv4 + free IPv6'],
        'url' => $managed ? null : $store . 'regular-vps/' . strtolower($p[0]),
    ] + ($managed ? ['cta' => 'Get a Quote'] : []),
    $managed ? array_slice($regular, 3, 4) : $regular
);

$vpsArt = [
    'icon' => 'fa-solid fa-server', 'name' => 'RG-VPS4', 'text' => 'Regular instance',
    'specs' => [['fa-solid fa-microchip', '2 vCore @ 3.0 GHz'], ['fa-solid fa-memory', '4 GB DDR4'], ['fa-solid fa-hard-drive', '40 GB SSD'], ['fa-solid fa-network-wired', '250 Mbps uplink'], ['fa-solid fa-right-left', '5 TB traffic'], ['fa-solid fa-globe', 'Free IPv6']],
    'foot' => [['fa-solid fa-circle', 'Running'], ['fa-solid fa-shield-halved', 'Online']],
];

// UK VPS pages. Both towns are served from the same location: Derby.
$ukVps = fn (string $city, array $extra): array => $extra + [
    'title' => "VPS Hosting in {$city}, UK | SSD Virtual Servers | CloudMate",
    'description' => "SSD VPS servers for {$city}, hosted in Derby, UK: 1 to 8 vCores, up to 32 GB RAM, root access and free IPv6, from ₹472/month including GST.",
    'name' => "VPS in {$city}",
    'heading' => ['VPS servers', "for {$city}, UK."],
    'highlights' => [
        ['fa-solid fa-location-dot', 'Derby, UK', 'Choose it at checkout'],
        ['fa-solid fa-hard-drive', 'SSD storage', '10 GB to 640 GB'],
        ['fa-solid fa-terminal', 'Root access', 'Your server, your rules'],
        ['fa-solid fa-globe', 'Free IPv6', 'Address and subnet'],
    ],
    'art' => $vpsArt,
    'plans_eyebrow' => 'UK VPS plans',
    'plans_heading' => 'Choose your VPS.',
    'plans_text' => 'Eight self-managed plans. Pick Derby, UK as the location at checkout.',
    'plans' => $regularPlans('Self-managed', false),
    'rows' => [['fa-solid fa-microchip', 'CPU', 0, '/ @ 3.0 GHz/'], ['fa-solid fa-memory', 'Memory', 1, '/ DDR4 RAM/'], ['fa-solid fa-hard-drive', 'SSD', 2, '/ SSD storage/'], ['fa-solid fa-network-wired', 'Uplink', 3, '/ uplink/'], ['fa-solid fa-right-left', 'Traffic', 4, '/ traffic( a month)?/']],
    'note' => 'Prices are per month and include 18% GST for Indian customers. Customers outside India are not charged GST.',
    'specs_heading' => 'On every plan.',
    'specs' => [
        ['fa-solid fa-microchip', '3.0 GHz', 'vCore clock speed'],
        ['fa-solid fa-hard-drive', '560 MB/s', 'SSD disk benchmark'],
        ['fa-solid fa-clock', '99.95%', 'Uptime guarantee'],
        ['fa-solid fa-network-wired', '1 IPv4', 'Add more at checkout'],
    ],
    'callout' => ['Are your visitors in India?', 'A server closer to your visitors responds faster. Our India plans are hosted at Bharat Datacenter.', [['VPS India', 'vps-india'], ['Managed VPS', 'managed-vps'], ['Compare Plans', 'compare-plans']]],
    'final' => ['fa-solid fa-server', "Start your VPS for {$city}.", 'Root access and SSD storage, from ₹472/month.'],
];

// Shared hosting for a city: the Shared Hosting plans. Search engines are pointed to /shared-hosting
// ('canonical'), because these pages sell the same plans and would otherwise count as duplicates.
$cloudmate = require __DIR__ . '/cloudmate.php';
$cityHosting = fn (string $city, string $intro): array => [
    'canonical' => '/shared-hosting',
    'title' => "Web Hosting in {$city} | Shared Hosting | CloudMate",
    'description' => "Shared web hosting for businesses in {$city} from ₹70.80/month including GST: SSD storage, LiteSpeed, cPanel, mailboxes and free SSL.",
    'name' => "Web Hosting in {$city}",
    'heading' => ['Web hosting', "for {$city}."],
    'intro' => $intro,
    'highlights' => [
        ['fa-solid fa-bolt', 'LiteSpeed', 'With LSCache for WordPress'],
        ['fa-solid fa-table-columns', 'cPanel', 'Manage it in your browser'],
        ['fa-solid fa-lock', 'Free SSL', 'By Let\'s Encrypt'],
        ['fa-solid fa-truck-fast', 'Free migration', 'From your current host'],
    ],
    'art' => [
        'icon' => 'fa-solid fa-globe', 'name' => 'yourbusiness.in', 'text' => 'Shared hosting',
        'specs' => [['fa-solid fa-hard-drive', 'SSD storage'], ['fa-solid fa-table-columns', 'cPanel'], ['fa-solid fa-envelope', 'Mailboxes'], ['fa-solid fa-database', 'MySQL'], ['fa-solid fa-lock', 'Free SSL'], ['fa-brands fa-wordpress', 'WordPress']],
        'foot' => [['fa-solid fa-circle', 'Online'], ['fa-solid fa-lock', 'SSL active']],
    ],
    'plans_eyebrow' => 'Shared hosting plans',
    'plans_heading' => 'Choose your plan.',
    'plans_text' => 'Every plan includes cPanel, free SSL, SSH access and 1-click installs.',
    'plans' => array_map(fn (array $plan): array => [
        'name' => $plan['name'], 'icon' => 'fa-solid fa-server', 'text' => $plan['description'], 'price' => (float) $plan['price'], 'tag' => 'cPanel included',
        'features' => ["{$plan['websites']} websites", "{$plan['storage']} SSD storage", $plan['resources'], "{$plan['mailboxes']} mailboxes", 'Free SSL by Let\'s Encrypt', 'Softaculous 1-click setup'],
        'url' => $cloudmate['shared_hosting_checkout_urls'][$plan['key']],
    ], $cloudmate['plans']['shared']),
    'rows' => [['fa-solid fa-globe', 'Websites', 0, '/ websites/'], ['fa-solid fa-hard-drive', 'SSD', 1, '/ SSD storage/'], ['fa-solid fa-microchip', 'Resources', 2], ['fa-solid fa-envelope', 'Mailboxes', 3, '/ mailboxes/']],
    'note' => 'Prices are per month and include 18% GST for Indian customers.',
    'specs_heading' => 'On every plan.',
    'specs' => [
        ['fa-solid fa-fire-flame-simple', 'Firewall', 'Web application firewall'],
        ['fa-solid fa-wand-magic-sparkles', 'SitePad', 'Drag-and-drop website builder'],
        ['fa-solid fa-calendar-check', 'Weekly', 'Backups'],
        ['fa-solid fa-globe', 'Free IPv6', 'Dedicated address'],
    ],
    'callout' => ['Need more than shared hosting?', 'Compare every type of hosting, or ask us which one fits your website.', [['Compare Plans', 'compare-plans'], ['Shared Hosting', 'shared-hosting'], ['Contact Us', 'contact']]],
    'final' => ['fa-solid fa-globe', "Put your {$city} business online.", 'Shared hosting with cPanel and free SSL, from ₹70.80/month.'],
];

return [

    'managed-vps' => [
        'title' => 'Managed VPS Hosting | We Run the Server for You | CloudMate',
        'description' => 'Managed VPS hosting from CloudMate: we set up, secure, update, monitor and back up your virtual server. Choose a server size and get a quote for management.',
        'name' => 'Managed VPS',
        'heading' => ['Your own VPS,', 'run by our team.'],
        'intro' => 'The power of a virtual server without the server admin work. We set it up, keep it updated, monitor it and help when something breaks.',
        'lottie' => ['assets/lottie/managed-vps.json', 'Animated illustration of servers and cloud hosting'],
        'highlights' => [
            ['fa-solid fa-user-gear', 'Managed for you', 'Setup to daily care'],
            ['fa-solid fa-shield-halved', 'Security updates', 'Patched and hardened'],
            ['fa-solid fa-heart-pulse', 'Monitored', 'Checked every 5 minutes'],
            ['fa-solid fa-headset', '24x7 support', 'By ticket, every day'],
        ],
        'art' => $vpsArt,
        'plans_eyebrow' => 'Managed VPS servers',
        'plans_heading' => 'Choose a server size. We manage it.',
        'plans_text' => 'The price shown is for the server. Management is quoted for what you run on it.',
        'plans' => $regularPlans('Server price', true),
        'note' => 'Server prices are per month and include 18% GST for Indian customers. Your quote covers the server and its management together.',
        'specs_heading' => 'What our team takes care of.',
        'specs' => [
            ['fa-solid fa-compact-disc', 'Server setup', 'OS, control panel and MySQL'],
            ['fa-solid fa-truck-fast', 'Migration', '1 site moved free, 40% off the rest'],
            ['fa-solid fa-globe', 'DNS and SSL', 'Set up and installed'],
            ['fa-solid fa-fire-flame-simple', 'Firewall', 'Rules configured for you'],
            ['fa-solid fa-gauge-high', 'MySQL tuning', 'Optimised for your site'],
            ['fa-solid fa-hard-drive', 'Disk audits', 'Space checked and cleaned up'],
            ['fa-solid fa-box', 'Packages', 'Installed and kept current'],
            ['fa-solid fa-infinity', 'Unlimited', 'Service requests'],
        ],
        // Self-managed vs managed table (pages/product.blade.php). Rows are
        // [icon (kept for reference, not shown), label, self-managed, managed].
        // Cells: true = included, false = not included, 'Paid option' = paid add-on,
        // 'Optional' or any other text is shown as written. The last plan is "Recommended".
        'compare' => [
            'title' => 'Self-managed or managed?',
            'text' => 'Same server and the same hardware. The difference is who looks after it.',
            // [name, icon, who it suits, what you pay, [button label, route or #anchor]]
            'plans' => [
                ['Self-managed', 'fa-solid fa-terminal', 'You run the server yourself', 'Server price only', ['View VPS India', 'vps-india']],
                ['Managed', 'fa-solid fa-user-gear', 'Our team runs it for you', 'Server + management, by quote', ['Get a Quote', 'contact']],
            ],
            'groups' => [
                ['Access and control', [
                    ['fa-solid fa-terminal', 'Root access', true, true],
                    ['fa-solid fa-table-columns', 'cPanel / WHM', 'Optional', 'Optional'],
                ]],
                ['Setup and security', [
                    ['fa-solid fa-compact-disc', 'Server setup', 'Paid option', true],
                    ['fa-solid fa-globe', 'DNS setup', 'Paid option', true],
                    ['fa-solid fa-lock', 'SSL installation', 'Paid option', true],
                    ['fa-solid fa-fire-flame-simple', 'Firewall rules', 'Paid option', true],
                    ['fa-solid fa-truck-fast', 'Content migration', 'Paid option', '1 site free'],
                ]],
                ['Ongoing care', [
                    ['fa-solid fa-bell', 'Monitoring and alerts', false, 'Every 5 minutes'],
                    ['fa-solid fa-user-shield', 'Monitoring and remediation', false, true],
                    ['fa-solid fa-gauge-high', 'MySQL optimization', 'Paid option', true],
                    ['fa-solid fa-headset', 'Service requests', 'Paid option', 'Unlimited'],
                ]],
            ],
        ],
        'steps' => ['From first message to fully managed.', [
            ['fa-solid fa-comments', 'Tell us what you run', 'Your websites, apps and traffic.'],
            ['fa-solid fa-file-invoice', 'Get your quote', 'One price for the server and its management.'],
            ['fa-solid fa-server', 'We build and move', 'Your server is set up and your sites moved in.'],
            ['fa-solid fa-heart-pulse', 'We keep it running', 'Updates, monitoring and help, every day.'],
        ]],
        'callout' => ['Prefer to run it yourself?', 'Self-managed plans give you root access at the server price, with no management fee.', [['VPS India', 'vps-india'], ['VPS Hosting', 'vps-hosting'], ['Managed Hosting', 'managed-hosting']]],
        'final' => ['fa-solid fa-user-gear', 'Let us run your server.', 'Tell us what you host and we will send a quote.'],
    ],

    'vps-derby' => $ukVps('Derby', ['intro' => 'Self-managed virtual servers located in Derby, with SSD storage, DDR4 memory and root access, from ₹472/month.']),

    // Same servers as Derby, so search engines are pointed there.
    'vps-manchester' => $ukVps('Manchester', ['canonical' => '/vps-derby', 'intro' => 'Self-managed virtual servers for Manchester, hosted at our UK location in Derby. SSD storage and root access, from ₹472/month.']),

    'shared-hosting-in-jaipur' => $cityHosting('Jaipur', 'Our office is in Jaipur. Host your website with a team from your own city, with SSD storage, cPanel and free SSL from ₹70.80/month.'),
    'shared-hosting-in-udaipur' => $cityHosting('Udaipur', 'Hosting for businesses in Udaipur, from a Rajasthan company. SSD storage, cPanel and free SSL from ₹70.80/month.'),
    'shared-hosting-in-chandigarh' => $cityHosting('Chandigarh', 'Hosting for businesses in Chandigarh, billed in rupees with GST. SSD storage, cPanel and free SSL from ₹70.80/month.'),

    'vps-india' => [
        'title' => 'VPS India | SSD VPS Servers Hosted in India | CloudMate',
        'description' => 'Self-managed SSD VPS servers in India from ₹566.40/month including GST: 3.0 GHz vCores, DDR4 RAM, up to 1 Gbps uplink, root access, free IPv6 and BGP.',
        'name' => 'VPS India',
        'heading' => ['VPS servers', 'hosted in India.'],
        'intro' => 'Self-managed virtual servers at Bharat Datacenter, close to your customers in India. SSD storage, DDR4 memory and root access, from ₹566.40/month.',
        'highlights' => [
            ['fa-solid fa-location-dot', 'Hosted in India', 'Bharat Datacenter'],
            ['fa-solid fa-hard-drive', 'SSD storage', '20 GB to 1 TB'],
            ['fa-solid fa-terminal', 'Root access', 'Your server, your rules'],
            ['fa-solid fa-globe', 'Free IPv6', 'Address and subnet'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-server', 'name' => 'gpc.small', 'text' => 'General purpose instance',
            'specs' => [['fa-solid fa-microchip', '4 vCore @ 3.0 GHz'], ['fa-solid fa-memory', '8 GB DDR4'], ['fa-solid fa-hard-drive', '80 GB SSD'], ['fa-solid fa-network-wired', '250 Mbps uplink'], ['fa-solid fa-right-left', '5 TB traffic'], ['fa-solid fa-globe', 'Free IPv6']],
            'foot' => [['fa-solid fa-circle', 'Running'], ['fa-solid fa-location-dot', 'India']],
        ],
        // Server location, shown as a flag on each plan (public/assets/images/flags/india.svg)
        'locations' => [['india', 'India']],
        'plans_eyebrow' => 'VPS India plans',
        'plans_heading' => 'Choose your VPS.',
        'plans_text' => 'General purpose plans from 1 to 16 vCores. Choose your operating system, IP addresses and billing period at checkout.',
        'plans' => $vpsIndia,
        'rows' => [['fa-solid fa-microchip', 'CPU', 0, '/ @ 3.0 GHz/'], ['fa-solid fa-memory', 'Memory', 1, '/ DDR4 RAM/'], ['fa-solid fa-hard-drive', 'SSD', 2, '/ SSD storage/'], ['fa-solid fa-network-wired', 'Uplink', 3, '/ uplink/'], ['fa-solid fa-right-left', 'Traffic', 4, '/ traffic( a month)?/']],
        'note' => 'Prices are per month, billed monthly, and include 18% GST for Indian customers.',
        'specs_heading' => 'On every VPS India plan.',
        'specs' => [
            ['fa-solid fa-microchip', '3.0 GHz', 'vCore clock speed'],
            ['fa-solid fa-hard-drive', '500 MB/s', 'SSD disk benchmark'],
            ['fa-solid fa-clock', '99.95%', 'Uptime guarantee'],
            ['fa-solid fa-network-wired', '1 IPv4', 'Add more, up to 32 extra'],
            ['fa-solid fa-globe', 'Free IPv6', 'Address and subnet'],
            ['fa-brands fa-linux', 'Linux', 'AlmaLinux, Debian, CentOS and more'],
            ['fa-solid fa-tower-broadcast', 'BGP access', 'Optional add-on, one-time fee'],
            ['fa-solid fa-headset', '24x7', 'Ticket support'],
        ],
        'callout' => ['Need cloud or dedicated instead?', 'Cloud servers add NVMe storage and a guaranteed 1 Gbps port. Dedicated servers give you a whole machine.', [['Compare Plans', 'compare-plans'], ['Cloud Servers', 'cloud-servers'], ['Dedicated Servers', 'dedicated-server']]],
        'final' => ['fa-solid fa-server', 'Start your VPS in India.', 'Root access and SSD storage, from ₹566.40/month.'],
    ],

    'windows-hosting' => [
        'title' => 'Windows Hosting India | ASP.NET, MS SQL & Plesk | CloudMate',
        'description' => 'Windows shared hosting from ₹118/month including GST: ASP.NET, MS SQL and MySQL databases, Plesk control panel, email accounts and free SSL.',
        'name' => 'Windows Hosting',
        'heading' => ['Windows hosting', 'with Plesk and MS SQL.'],
        'intro' => 'Shared hosting for ASP.NET websites, with MS SQL and MySQL databases, email and the Plesk control panel. From ₹118/month.',
        'highlights' => [
            ['fa-solid fa-code', 'ASP.NET', 'And PHP 7.0 to 8.1'],
            ['fa-solid fa-database', 'MS SQL and MySQL', 'On every plan'],
            ['fa-solid fa-table-columns', 'Plesk', 'Manage it in your browser'],
            ['fa-solid fa-lock', 'Free SSL', 'By Let\'s Encrypt'],
        ],
        'art' => [
            'icon' => 'fa-brands fa-windows', 'name' => 'WH-3', 'text' => 'Windows shared hosting',
            'specs' => [['fa-solid fa-globe', '3 domains'], ['fa-solid fa-hard-drive', '20 GB HDD'], ['fa-solid fa-database', '5 MS SQL'], ['fa-solid fa-database', '5 MySQL'], ['fa-solid fa-envelope', '20 mailboxes'], ['fa-solid fa-table-columns', 'Plesk']],
            'foot' => [['fa-solid fa-circle', 'Online'], ['fa-solid fa-lock', 'SSL active']],
        ],
        'plans_eyebrow' => 'Windows hosting plans',
        'plans_heading' => 'Choose your Windows plan.',
        'plans_text' => 'Every plan runs ASP.NET and includes unlimited traffic, Plesk and free SSL.',
        'plans' => $windows,
        'rows' => [['fa-solid fa-globe', 'Websites', 0], ['fa-solid fa-hard-drive', 'Storage', 1, '/ storage/'], ['fa-brands fa-microsoft', 'MS SQL', 2, '/ MS SQL databases.*/'], ['fa-solid fa-database', 'MySQL', 3, '/ MySQL databases.*/'], ['fa-solid fa-envelope', 'Email', 4, '/ email accounts/']],
        'note' => 'Prices are per month and include 18% GST for Indian customers.',
        'specs_heading' => 'On every Windows plan.',
        'specs' => [
            ['fa-solid fa-microchip', '1 GB + 1 core', 'RAM and CPU'],
            ['fa-solid fa-right-left', 'Unlimited', 'Traffic'],
            ['fa-solid fa-fire-flame-simple', 'Firewall', 'Web application firewall'],
            ['fa-brands fa-wordpress', 'WordPress', 'WordPress Toolkit in Plesk'],
            ['fa-solid fa-wand-magic-sparkles', 'Softaculous', '1-click app installs'],
            ['fa-solid fa-shield-halved', 'DDoS', 'Protection included'],
            ['fa-solid fa-calendar-check', 'Weekly', 'Backups'],
            ['fa-solid fa-truck-fast', 'Free', 'Website migration'],
        ],
        'callout' => ['Not using ASP.NET or MS SQL?', 'Linux shared hosting with cPanel and LiteSpeed is usually the better fit for WordPress and PHP websites.', [['Shared Hosting', 'shared-hosting'], ['WordPress Hosting', 'wordpress-hosting'], ['Compare Plans', 'compare-plans']]],
        'final' => ['fa-brands fa-windows', 'Host your ASP.NET website.', 'MS SQL, Plesk and free SSL, from ₹118/month.'],
    ],

    'colocation' => [
        'title' => 'Server Colocation in Noida & Mumbai, India | CloudMate',
        'description' => 'Colocate your own server in Noida or Mumbai from ₹4,000/month plus GST: 1U to 5U space or racks, 1 Gbps port, 30 TB traffic, IPv4 and IPv6, pay-as-you-use power.',
        'name' => 'Colocation',
        'heading' => ['Server colocation', 'in Noida and Mumbai.'],
        'intro' => 'Your own hardware in our data center space, with a 1 Gbps port, 30 TB of traffic and power you pay for as you use it. From ₹4,000/month plus GST.',
        'highlights' => [
            ['fa-solid fa-location-dot', 'Noida and Mumbai', 'Two Indian locations'],
            ['fa-solid fa-network-wired', '1 Gbps port', 'Copper or fiber'],
            ['fa-solid fa-right-left', '30 TB traffic', 'Every month'],
            ['fa-solid fa-plug', 'Power on use', 'Postpaid by default'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-hard-drive', 'name' => '1U Colocation', 'text' => 'Noida or Mumbai, India',
            'specs' => [['fa-solid fa-layer-group', '1U space'], ['fa-solid fa-network-wired', '1 Gbps port'], ['fa-solid fa-right-left', '30 TB traffic'], ['fa-solid fa-plug', 'C13 @ 220V'], ['fa-solid fa-location-crosshairs', 'IPv4 /30'], ['fa-solid fa-globe', 'IPv6 /64']],
            'foot' => [['fa-solid fa-circle', 'Online'], ['fa-solid fa-location-dot', 'India']],
        ],
        'plans_eyebrow' => 'Colocation plans',
        'plans_heading' => 'Choose your space.',
        'plans_text' => 'Order 1U to 5U online. For a half or full rack, tell us what you are moving in and we will send a quote.',
        'plans' => [
            [
                'name' => '1U to 5U', 'icon' => 'fa-solid fa-server', 'text' => 'For one server or a few.',
                'price' => 4000, 'period' => '/month + GST', 'tag' => 'Order online',
                'features' => ['1U space, up to 5U', '1 Gbps port, 30 TB traffic', '1 usable IPv4 (/30)', 'IPv6 /64 subnet', 'One C13 port @ 220V', 'Power billed on use'],
                'url' => $store . 'server-colocation/1-5u-server-colocation',
            ],
            [
                'name' => 'Half rack', 'icon' => 'fa-solid fa-layer-group', 'text' => 'For a growing set of servers.',
                'price' => 40000, 'tag' => 'By quote', 'cta' => 'Get a Quote',
                'features' => ['Half rack space', '1 Gbps port, 30 TB traffic', '1 usable IPv4 (/30)', 'IPv6 /64 subnet', 'Power to match your hardware'],
                'url' => null,
            ],
            [
                'name' => 'Full rack', 'icon' => 'fa-solid fa-warehouse', 'text' => 'For your whole infrastructure.',
                'price' => 80000, 'tag' => 'By quote', 'cta' => 'Get a Quote',
                'features' => ['Full rack space', '1 Gbps port, 30 TB traffic', '1 usable IPv4 (/30)', 'IPv6 /64 subnet', 'Power to match your hardware'],
                'url' => null,
            ],
        ],
        'note' => 'The 1U price is billed monthly and excludes 18% GST; longer billing periods cost less. Rack prices, tax and power are confirmed in your quote.',
        'specs_heading' => 'Options for 1U to 5U.',
        'specs' => [
            ['fa-solid fa-layer-group', '1U to 5U', 'Up to 4 servers in one space'],
            ['fa-solid fa-network-wired', '1 or 2 Gbps', 'Copper or fiber'],
            ['fa-solid fa-right-left', '30 TB+', '50 TB, 70 TB or unmetered'],
            ['fa-solid fa-plug', 'C13 @ 220V', 'Single or double feed'],
            ['fa-solid fa-bolt', 'Power', 'Postpaid, or 120 W to 960 W included'],
            ['fa-solid fa-location-crosshairs', 'IPv4', 'From /30 up to /26'],
            ['fa-solid fa-tower-broadcast', 'Bring your IPs', 'BGP announcement'],
            ['fa-solid fa-link', 'Cross-connect', 'Copper or fiber'],
        ],
        'callout' => ['Don\'t have your own server?', 'Rent one of ours instead: a dedicated server, or a VPS if you need less.', [['Dedicated Servers', 'dedicated-server'], ['VPS India', 'vps-india'], ['Contact Us', 'contact']]],
        'final' => ['fa-solid fa-warehouse', 'Move your server in.', 'Noida or Mumbai, from ₹4,000/month plus GST.'],
    ],

];
