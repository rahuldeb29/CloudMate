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

// [name, vCore, RAM, storage, uplink, traffic, price incl. 18% GST, store slug, who it suits]
$vpsIndia = array_map(
    fn (array $p): array => [
        'name' => $p[0],
        'icon' => 'fa-solid fa-server',
        'text' => $p[8],
        'price' => $p[6],
        'tag' => 'Self-managed',
        'features' => ["{$p[1]} vCore @ 3.0 GHz", "{$p[2]} DDR4 RAM", "{$p[3]} SSD storage", "{$p[4]} uplink", "{$p[5]} traffic a month", '1 IPv4 + free IPv6'],
        'url' => $store . 'd1-vpsbharat-datacenter/' . $p[7],
    ],
    [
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

return [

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
        'plans_eyebrow' => 'VPS India plans',
        'plans_heading' => 'Choose your VPS.',
        'plans_text' => 'Eight general purpose plans. Choose your operating system, IP addresses and billing period at checkout.',
        'plans' => $vpsIndia,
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
