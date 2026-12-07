<?php

/*
| Page copy: the text, icons and images each page loops over.
| Plans, prices and links stay in config/cloudmate.php.
| Icons are Font Awesome classes, except on the VPS and WordPress
| pages, which use the SVG icon names defined in their Blade files.
|
| After changing this file on a server that caches config, run:
|     php artisan config:clear
*/

// Shared values from config/cloudmate.php, defined there once.
$cloudmate = require __DIR__ . '/cloudmate.php';
$supportEmail = $cloudmate['support_email'];
$company = $cloudmate['company'];
$client = rtrim($cloudmate['client_area_url'], '/') . '/'; // CloudMate client area (billing system)

return [

    // Shared hosting page
    'shared' => [
        'hero_highlights' => [
            ['fa-solid fa-bolt', 'LiteSpeed', 'Web server'],
            ['fa-solid fa-sliders', 'cPanel', 'Control panel'],
            ['fa-solid fa-shield-halved', 'Free SSL', 'Included'],
            ['fa-solid fa-headset', '24/7', 'Expert support'],
        ],
        'value_strip' => [
            ['fa-solid fa-gauge-high', 'Fast & reliable'],
            ['fa-solid fa-shield-halved', 'Secure & protected'],
            ['fa-solid fa-arrows-up-down', 'Scalable resources'],
            ['fa-solid fa-headset', 'India-based support'],
        ],
        'benefits' => [
            ['fa-solid fa-gauge-high', 'LiteSpeed + LSCache', 'Fast page delivery with built-in caching.'],
            ['fa-solid fa-shield-halved', 'Free SSL', 'Protect connections with an SSL certificate.'],
            ['fa-solid fa-sliders', 'cPanel', 'Manage your files, domains and email easily.'],
            ['fa-brands fa-wordpress', 'WordPress 1-click setup', 'Install WordPress and start building.'],
            ['fa-solid fa-lock', 'DDoS protection', 'An additional layer of network protection.'],
            ['fa-solid fa-layer-group', 'Web application firewall', 'Help protect your site from common threats.'],
        ],
        'included_features' => [
            ['label' => 'LiteSpeed Web Server', 'info' => 'High-performance web server technology.'],
            ['label' => 'cPanel Control Panel', 'info' => 'Manage website files, domains, databases and email.'],
            ['label' => 'WordPress 1-Click Setup', 'info' => 'Install WordPress quickly through your hosting control panel.'],
        ],
        'security_features' => [
            ['label' => 'Free SSL Certificate', 'info' => 'Protect connections between your website and visitors.'],
            ['label' => 'DDoS Protection', 'info' => 'An additional layer of network protection.'],
            ['label' => 'Web Application Firewall', 'info' => 'Helps protect websites from common web threats.'],
            ['label' => 'Expert Support', 'info' => 'Get assistance from the CloudMate support team.'],
        ],
        'ribbons' => ['bronze' => '', 'ecommerce' => 'MOST POPULAR', 'elite' => 'BUILT FOR GROWTH', 'alpha' => 'MAXIMUM FLEXIBILITY'],
        'compare_rows' => [
            ['label' => 'Websites', 'field' => 'websites', 'suffix' => ''],
            ['label' => 'SSD Storage', 'field' => 'storage', 'suffix' => ''],
            ['label' => 'RAM & CPU Resources', 'field' => 'resources', 'suffix' => ''],
            ['label' => 'Email Mailboxes', 'field' => 'mailboxes', 'suffix' => ''],
        ],
        'common_features' => [
            ['Web Server Technology', 'LiteSpeed'],
            ['Control Panel', 'cPanel'],
            ['SSL Certificate', 'Free SSL'],
            ['WordPress Installation', '1-Click Setup'],
            ['DDoS Protection', 'Included'],
            ['Web Application Firewall', 'Included'],
            ['Customer Support', '24/7 Expert Support'],
        ],
        'plan_descriptions' => ['bronze' => 'Getting started', 'ecommerce' => 'Growing businesses', 'elite' => 'Multiple websites', 'alpha' => 'Maximum flexibility'],
    ],

    // WordPress hosting page
    'wordpress' => [
        // Images live in public/assets/images/. A missing file renders a labelled placeholder.
        'images' => [
            'hero' => ['file' => 'wordpress-hero.webp', 'alt' => 'CloudMate managed WordPress hosting dashboard', 'w' => 720, 'h' => 500],
            'business' => ['file' => 'business-website-wordpress-hosting.webp', 'alt' => 'Business website built on WordPress', 'w' => 520, 'h' => 410],
            'store' => ['file' => 'woocommerce-wp.webp', 'alt' => 'Online store built on WooCommerce', 'w' => 520, 'h' => 410],
            'analytics' => ['file' => 'wp-store-analytics.jpg', 'alt' => 'WooCommerce store analytics dashboard', 'w' => 900, 'h' => 560],
            'performance' => ['file' => 'wp-performance.webp', 'alt' => 'WordPress performance score', 'w' => 320, 'h' => 340],
            'security' => ['file' => 'wp-security.webp', 'alt' => 'Website security and backups', 'w' => 320, 'h' => 340],
            'commerce_bento' => ['file' => 'wp-woocommerce-store.webp', 'alt' => 'WooCommerce online store illustration', 'w' => 550, 'h' => 500],
            'support_bento' => ['file' => 'wp-expert-support.webp', 'alt' => 'CloudMate WordPress expert support', 'w' => 400, 'h' => 400],
        ],
        // Per-plan presentation: card colour class, ribbon text and comparison-table tagline.
        'plan_style' => [
            'Starter' => ['type' => 'starter', 'ribbon' => '', 'tagline' => 'Personal websites'],
            'Business' => ['type' => 'business', 'ribbon' => 'MOST POPULAR', 'tagline' => 'Growing businesses'],
            'WooCommerce' => ['type' => 'woocommerce', 'ribbon' => 'BEST FOR ONLINE STORES', 'tagline' => 'Online stores'],
            'Scale' => ['type' => 'scale', 'ribbon' => 'BUILT FOR SCALE', 'tagline' => 'High-traffic websites'],
        ],
        'use_cases' => [
            [
                'slug' => 'business',
                'icon' => 'briefcase',
                'image' => 'business',
                'label' => '01 / BUSINESS HOSTING',
                'title' => 'Build your business online.',
                'text' => 'Create a fast, secure and professional WordPress website that helps turn visitors into customers.',
                'cta' => 'Explore Business Hosting',
            ],
            [
                'slug' => 'commerce',
                'icon' => 'cart',
                'image' => 'store',
                'label' => '02 / WOOCOMMERCE HOSTING',
                'title' => 'Turn visitors into customers.',
                'text' => 'Launch, manage and scale your online store with powerful WooCommerce-ready hosting.',
                'cta' => 'Explore WooCommerce Hosting',
            ],
        ],
        'bento_cards' => [
            [
                'slug' => 'performance',
                'image' => 'performance',
                'label' => '01 / WORDPRESS PERFORMANCE',
                'title' => 'Performance You<br>Can Trust',
                'text' => 'Powered by NVMe SSD, optimized servers and advanced caching, your WordPress site loads faster and stays responsive.',
                'points' => ['NVMe SSD storage', 'Built-in caching (LiteSpeed)', 'Global CDN compatibility'],
                'cta' => 'See Performance Features',
                'href' => '#cmwp-plans',
            ],
            [
                'slug' => 'security',
                'image' => 'security',
                'label' => '02 / SECURITY & RELIABILITY',
                'title' => 'Secure. Stable. Always Online.',
                'text' => 'Keep your website and customer data safe with enterprise-grade security and automatic backups.',
                'points' => ['Free SSL certificate (HTTPS)', 'Real-time malware scanning', 'Automatic daily backups', '99.95% uptime SLA'],
                'cta' => 'Explore Security',
                'href' => '#cmwp-plans',
            ],
            [
                'slug' => 'commerce',
                'image' => 'commerce_bento',
                'label' => '03 / WOOCOMMERCE HOSTING',
                'title' => 'WooCommerce Ready',
                'text' => 'A high-performance, secure and optimized hosting platform for your online store.',
                'points' => ['Optimized for WooCommerce', 'Handle traffic & sales spikes', 'Fast, secure checkout'],
                'cta' => 'Power Your Store',
                'href' => '#cmwp-plans',
            ],
            [
                'slug' => 'support',
                'image' => 'support_bento',
                'label' => '04 / MIGRATION & SUPPORT',
                'title' => 'Expert Migration & Support',
                'text' => 'Move your WordPress or WooCommerce site hassle-free and get help from our experts whenever you need it.',
                'points' => ['Free website migration', 'WordPress & WooCommerce experts', 'Fast, friendly support'],
                'cta' => 'Get Expert Help',
                'href' => '/contact',
            ],
        ],
        // Comparison rows: [label, icon, values]. true = included, false = not included, string = shown as text.
        'comparison' => [
            ['WordPress websites', 'wordpress', ['1', 'Up to 5', 'Up to 10', 'Up to 25']],
            ['NVMe SSD storage', 'server', ['10 GB', '50 GB', '100 GB', '250 GB']],
            ['Unmetered bandwidth', 'infinity', [true, true, true, true]],
            ['WooCommerce optimized', 'cart', [false, false, true, true]],
            ['Staging environment', 'layers', [false, true, true, true]],
            ['Free website migration', 'migration', [true, true, true, true]],
            ['Daily backups', 'calendar', [true, true, true, true]],
            ['Priority / VIP support', 'headset', [false, true, true, true]],
        ],
    ],

    // Cloud hosting page
    'cloud' => [
        'hero_highlights' => [
            ['icon' => 'fa-solid fa-bolt', 'title' => 'NVMe Performance', 'text' => 'High-speed storage'],
            ['icon' => 'fa-solid fa-layer-group', 'title' => 'Scalable Resources', 'text' => 'Grow without limits'],
            ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Secure Infrastructure', 'text' => 'Built for reliability'],
            ['icon' => 'fa-solid fa-headset', 'title' => '24/7 Support', 'text' => 'Real human assistance'],
        ],
        'trust_points' => [
            ['icon' => 'fa-solid fa-cloud', 'text' => 'Flexible Infrastructure'],
            ['icon' => 'fa-solid fa-bolt', 'text' => 'High Performance'],
            ['icon' => 'fa-solid fa-shield-halved', 'text' => 'Secure & Reliable'],
            ['icon' => 'fa-solid fa-headset', 'text' => 'India-based Support'],
        ],
        'features' => [
            ['icon' => 'fa-solid fa-layer-group', 'title' => 'Flexible Resources', 'text' => 'Choose computing resources based on your workload.'],
            ['icon' => 'fa-solid fa-bolt', 'title' => 'NVMe SSD Storage', 'text' => 'Fast storage for responsive websites and applications.'],
            ['icon' => 'fa-solid fa-network-wired', 'title' => 'Cloud Networking', 'text' => 'Connectivity designed for growing applications.'],
            [
                'icon' => 'fa-solid fa-shield-halved',
                'title' => 'Infrastructure Security',
                'text' => 'Security controls to help protect your workloads.',
            ],
        ],
        'use_cases' => [
            // 'scene': animated card background (components/card-scene.blade.php)
            [
                'icon' => 'fa-solid fa-cart-shopping',
                'title' => 'E-commerce Stores',
                'text' => 'Keep your online store responsive as customer demand grows.',
                'scene' => 'commerce',
            ],
            ['icon' => 'fa-solid fa-code', 'title' => 'SaaS Applications', 'text' => 'Deploy and scale modern software applications.', 'scene' => 'saas'],
            ['icon' => 'fa-solid fa-building', 'title' => 'Business Websites', 'text' => 'Host business-critical websites and digital services.', 'scene' => 'business'],
            ['icon' => 'fa-solid fa-users', 'title' => 'Developers & Agencies', 'text' => 'Build, test and manage multiple client projects.', 'scene' => 'agency'],
        ],
        'bento_cards' => [
            [
                'key' => 'performance',
                'number' => '01',
                'category' => 'CLOUD PERFORMANCE',
                'title' => 'Performance that keeps up with your business.',
                'description' => 'Give your applications the computing power they need with fast storage and flexible resources.',
                'features' => ['NVMe SSD storage', 'Flexible CPU and RAM', 'High-speed connectivity'],
                'image' => 'assets/images/cloud-performance.webp',
                'button' => 'Explore Cloud Plans',
                'url' => '#cloud-plans',
            ],
            [
                'key' => 'security',
                'number' => '02',
                'category' => 'SECURITY & RELIABILITY',
                'title' => 'Secure infrastructure. Greater confidence.',
                'description' => 'Protect your business applications with infrastructure-level security and recovery options.',
                'features' => ['Network security', 'Firewall controls', 'Backup and recovery options'],
                'image' => 'assets/images/cloud-security.webp',
                'button' => 'Explore Features',
                'url' => '#cloud-infrastructure',
            ],
            [
                'key' => 'scalability',
                'number' => '03',
                'category' => 'BUILT TO SCALE',
                'title' => 'Grow on your terms.',
                'description' => 'Choose more resources as your website, application or business grows.',
                'features' => ['Flexible resource allocation', 'Custom configurations', 'Room for growing workloads'],
                'image' => 'assets/images/cloud-scalability.webp',
                'button' => 'Choose a Cloud Plan',
                'url' => '#cloud-plans',
            ],
            [
                'key' => 'support',
                'number' => '04',
                'category' => 'EXPERT SUPPORT',
                'title' => 'Real people. Real solutions.',
                'description' => 'Get assistance from our technical team when you need help with your cloud hosting.',
                'features' => ['Technical assistance', 'Migration guidance', 'India-based support'],
                'image' => 'assets/images/cloud-support.webp',
                'button' => 'Talk to an Expert',
                'url' => '/contact',
            ],
        ],
        'comparison_rows' => [
            ['icon' => 'fa-solid fa-microchip', 'label' => 'vCPU', 'key' => 'cpu', 'unit' => ' vCPU'],
            ['icon' => 'fa-solid fa-memory', 'label' => 'RAM', 'key' => 'ram', 'unit' => ' GB'],
            ['icon' => 'fa-solid fa-database', 'label' => 'SSD Storage', 'key' => 'storage', 'unit' => ' GB'],
            ['icon' => 'fa-solid fa-network-wired', 'label' => 'Bandwidth', 'key' => 'bandwidth', 'unit' => ' TB'],
        ],
    ],

    // VPS hosting page
    'vps' => [
        'hero_highlights' => [
            ['cpu', 'SSD Storage', '560 MB/s disk speed'],
            ['sliders', 'Full Root Access', 'Complete control'],
            ['layers', 'Scalable Resources', 'Upgrade as you grow'],
            ['headset', '24/7 Support', 'Expert assistance'],
        ],
        'trust_points' => [['bolt', 'High Performance'], ['shield', 'Secure & Reliable'], ['scale', 'Flexible & Scalable'], ['headset', 'India-based Support']],
        'features' => [
            ['bolt', 'SSD Storage', 'Fast SSD storage (560 MB/s) and DDR4 memory on every plan, for responsive sites and apps.'],
            ['terminal', 'Full Root Access', 'Complete control to install, configure and run your own applications.'],
            ['shield', 'Built-in Security', 'Help protect your infrastructure with network-level security and firewall controls.'],
            ['layers', 'Scalable Resources', 'Upgrade CPU, RAM and storage as your business and workloads grow.'],
            ['network', 'IPv4 and Free IPv6', 'One IPv4 address, upgradable up to 32, plus a free IPv6 subnet on every VPS.'],
            ['headset', 'Expert Support', 'Get assistance from our technical support team whenever you need it.'],
        ],
        'use_cases' => [
            ['laptop', 'Business Applications', 'Host internal tools, CRM platforms, databases and custom business applications.'],
            ['cart', 'E-commerce Websites', 'Give your online store the performance and control it needs to grow.'],
            ['code', 'Developers & Agencies', 'A flexible environment for development, staging and application deployment.'],
            ['users', 'Hosting Agencies', 'Run and manage multiple client projects on isolated virtual servers.'],
        ],
        // Comparison rows: [icon, label, value]. Value: a plan field (cpu, ram, storage, uplink,
        // traffic), 'locations' for the flags, true for "included", or text shown on every plan.
        // Only list what every RG-VPS plan really includes (www.cloudmate.in/vps).
        'comparison' => [
            ['cpu', 'vCPU @ 3.0 GHz', 'cpu'],
            ['memory', 'DDR4 RAM', 'ram'],
            ['server', 'SSD storage', 'storage'],
            ['network', 'Uplink', 'uplink'],
            ['scale', 'Traffic a month', 'traffic'],
            ['layers', 'Locations', 'locations'],
            ['network', 'IP addresses', '1 IPv4 + IPv6'],
            ['terminal', 'Full root access', true],
            ['shield', 'DDoS protection', true],
            ['headset', '24/7 ticket support', true],
        ],
        // Custom VPS configurator
        'configurator_resources' => [
            ['key' => 'cpu', 'label' => 'Processor', 'icon' => 'cpu', 'min' => 1, 'max' => 8, 'step' => 1, 'default' => 2, 'unit' => 'vCPU'],
            ['key' => 'ram', 'label' => 'Memory', 'icon' => 'memory', 'min' => 1, 'max' => 32, 'step' => 1, 'default' => 4, 'unit' => 'GB'],
            [
                'key' => 'storage',
                'label' => 'SSD Storage',
                'icon' => 'database',
                'min' => 10,
                'max' => 640,
                'step' => 10,
                'default' => 40,
                'unit' => 'GB',
            ],
            ['key' => 'bandwidth', 'label' => 'Monthly Traffic', 'icon' => 'scale', 'min' => 1, 'max' => 20, 'step' => 1, 'default' => 5, 'unit' => 'TB'],
        ],
        'configurator_systems' => [
            ['Ubuntu', 'fa-brands fa-ubuntu', '#e95420'],
            ['Debian', 'fa-brands fa-linux', '#d70a53'],
            ['AlmaLinux', 'fa-brands fa-linux', '#1688d4'],
            ['Windows', 'fa-brands fa-windows', '#0878d4'],
        ],
    ],

    // Dedicated server page
    'dedicated' => [
        // [icon, title, text]
        'trust_items' => [
            ['fa-microchip', 'Dedicated Resources', '100% exclusive hardware'],
            ['fa-bolt', 'High-Speed Network', 'Up to 1 Gbps connectivity'],
            ['fa-shield-halved', 'Secure Infrastructure', 'DDoS protection & isolation'],
            ['fa-headset', '24/7 Expert Support', 'Always here to help'],
        ],
        // [icon, title, text, colour theme]
        'features' => [
            ['fa-microchip', 'Bare Metal Performance', 'Run demanding applications on exclusive hardware resources.', 'blue'],
            ['fa-shield-halved', 'Security & Reliability', 'Full root access, DDoS protection and isolated infrastructure.', 'green'],
            ['fa-network-wired', 'High-Speed Connectivity', 'Enterprise-grade networking with flexible traffic options.', 'purple'],
            ['fa-headset', 'Expert Support', 'Get help from our technical team whenever you need it.', 'sky'],
        ],
        // [icon, title]
        'use_cases' => [
            ['fa-building', 'Enterprise Applications'],
            ['fa-window-maximize', 'High-Traffic Websites'],
            ['fa-database', 'Databases & Analytics'],
            ['fa-gamepad', 'Gaming Servers'],
            ['fa-code', 'Software & SaaS'],
            ['fa-layer-group', 'Virtualization & Lab Environments'],
        ],
        // [icon, feature, VPS, cloud, dedicated]
        'comparison' => [
            ['fa-microchip', 'Hardware', 'Virtual machine', 'Cloud instance', 'Physical server'],
            ['fa-layer-group', 'Resource allocation', 'Allocated virtual resources', 'Flexible virtual resources', 'Exclusive hardware'],
            ['fa-shield-halved', 'Hardware isolation', 'Virtual isolation', 'Virtual isolation', 'Physical isolation'],
            ['fa-terminal', 'Administrative access', 'Root access', 'Depends on service', 'Full root access'],
            ['fa-sliders', 'Scaling', 'Plan upgrades', 'Flexible cloud scaling', 'Hardware upgrades'],
            ['fa-briefcase', 'Best suited for', 'Growing websites', 'Variable workloads', 'Demanding workloads'],
        ],
        'infrastructure_checks' => ['Enterprise-grade hardware', 'High-speed networking', 'Redundant power & cooling', 'India-based infrastructure'],
        'hero_checks' => ['Exclusive Resources', 'Full Root Access', 'Enterprise Hardware'],    ],

    // Reseller hosting page
    'reseller' => [
        // FEATURES INCLUDED IN ALL EXAMPLE PLANS
        'included_features' => [
            ['icon' => 'fa-solid fa-sliders', 'label' => 'WHM Access'],
            ['icon' => 'fa-solid fa-tag', 'label' => 'White-Label Branding'],
            ['icon' => 'fa-solid fa-shield-halved', 'label' => 'Free SSL (for all accounts)'],
            ['icon' => 'fa-solid fa-right-left', 'label' => 'Free Migration'],
        ],
        // TRUST STRIP
        'trust_items' => [
            ['icon' => 'fa-solid fa-tag', 'title' => 'White-Label Platform', 'text' => 'Sell hosting under your own brand.'],
            ['icon' => 'fa-solid fa-window-maximize', 'title' => 'WHM/cPanel Included', 'text' => 'Industry-leading control panels.'],
            ['icon' => 'fa-solid fa-database', 'title' => 'Scalable Resources', 'text' => 'Grow your hosting business.'],
            ['icon' => 'fa-solid fa-headset', 'title' => '24/7 Expert Support', 'text' => 'Always there when you need us.'],
        ],
        // PLATFORM FEATURES
        'platform_features' => [
            ['icon' => 'fa-solid fa-tag', 'title' => 'White-Label Branding', 'text' => 'Sell hosting with your own name, logo and brand.'],
            ['icon' => 'fa-solid fa-gear', 'title' => 'WHM Control Panel', 'text' => 'Manage clients, packages and server resources easily.'],
            [
                'icon' => 'fa-solid fa-window-maximize',
                'title' => 'cPanel Accounts',
                'text' => 'Create and manage individual hosting accounts for your clients.',
            ],
            [
                'icon' => 'fa-solid fa-shield-halved',
                'title' => 'Free SSL & Backups',
                'text' => 'Help keep your clients’ websites secure and protected.',
            ],
            [
                'icon' => 'fa-solid fa-file-invoice-dollar',
                'title' => 'Billing Ready',
                'text' => 'Integrate with popular billing platforms such as WHMCS.',
            ],
            ['icon' => 'fa-solid fa-headset', 'title' => 'Priority Support', 'text' => 'Get expert help from our reseller support team.'],
        ],
        // RESELLER HOSTING USE CASES
        'use_cases' => [
            ['icon' => 'fa-solid fa-desktop', 'title' => 'Web Designers', 'text' => 'Host and manage client websites under your brand.'],
            ['icon' => 'fa-solid fa-users', 'title' => 'Agencies', 'text' => 'Offer hosting as a value-added service to your clients.'],
            ['icon' => 'fa-regular fa-user', 'title' => 'Freelancers', 'text' => 'Manage multiple client projects in one place.'],
            ['icon' => 'fa-solid fa-rocket', 'title' => 'Hosting Startups', 'text' => 'Kickstart your own hosting brand with lower investment.'],
            [
                'icon' => 'fa-solid fa-layer-group',
                'title' => 'Managed Service Providers',
                'text' => 'Provide scalable hosting services to your customers.',
            ],
            ['icon' => 'fa-solid fa-code', 'title' => 'Developers', 'text' => 'Host, test and deploy multiple client projects.'],
        ],
        // COMPARISON TABLE
        'comparison_rows' => [
            ['icon' => 'fa-solid fa-users', 'label' => 'cPanel Accounts', 'field' => 'accounts'],
            ['icon' => 'fa-solid fa-database', 'label' => 'Storage', 'field' => 'storage'],
            ['icon' => 'fa-solid fa-microchip', 'label' => 'RAM and CPU', 'field' => 'resources'],
        ],
        'ribbons' => ['starter' => '', 'growth' => 'BEST FOR GROWING BUSINESSES', 'business' => 'MOST POPULAR', 'enterprise' => 'BUILT FOR SCALE'],
    ],


    // SSL certificates page (prices and certificate details are in config/cloudmate.php 'ssl')
    'ssl' => [
        // [icon, title, text]
        'hero_highlights' => [
            ['fa-solid fa-lock', '256-bit encryption', 'Industry-standard protection'],
            ['fa-solid fa-globe', 'Trusted by browsers', 'Padlock in Chrome, Safari & Edge'],
            ['fa-solid fa-chart-line', 'Better for SEO', 'HTTPS is a Google ranking signal'],
            ['fa-solid fa-bolt', 'Fast issuance', 'DV certificates in minutes'],
        ],
        // [icon, text]
        'trust_points' => [
            ['fa-solid fa-lock', 'HTTPS padlock'],
            ['fa-solid fa-award', 'Comodo, Sectigo, DigiCert & more'],
            ['fa-solid fa-screwdriver-wrench', 'Installation help'],
            ['fa-solid fa-headset', 'India-based support'],
        ],
        // Shown on every certificate card under its own details.
        'common_features' => ['256-bit encryption', 'HTTPS padlock in all browsers', 'Expert installation support'],
        // "Which type of SSL do you need?" bento grid (same layout as the WordPress page).
        // 'type' is the certificate tab the button opens in the "All certificates" table.
        'validation_bento' => [
            [
                'slug' => 'dv',
                'label' => '01 / DOMAIN VALIDATION (DV)',
                'title' => 'Secure your site in minutes',
                'text' => 'Confirms you control the domain. Issued automatically, with no paperwork, so your site shows the padlock almost instantly.',
                'points' => ['Issued in minutes', 'Checks domain ownership only', 'Best for blogs, portfolios and personal sites'],
                'cta' => 'Compare DV certificates',
                'type' => 'dv'
            ],
            [
                'slug' => 'ov',
                'label' => '02 / ORGANISATION VALIDATION (OV)',
                'title' => 'Show customers who you are.',
                'text' => 'The certificate authority also verifies your registered business, and your company name appears in the certificate details.',
                'points' => ['Issued in 1–3 business days', 'Checks domain + business registration', 'Best for business sites and customer logins'],
                'cta' => 'Compare OV certificates',
                'type' => 'ov'
            ],
            [
                'slug' => 'ev',
                'label' => '03 / EXTENDED VALIDATION (EV)',
                'title' => 'The highest level of trust',
                'text' => 'The most thorough checks of your organisation, for sites that take payments.',
                'points' => ['Issued in 3–7 business days', 'Best for stores, payments and finance'],
                'cta' => 'Compare EV certificates',
                'type' => 'ev'
            ],
            [
                'slug' => 'help',
                'label' => '04 / NOT SURE?',
                'title' => 'Let our experts choose',
                'text' => 'Tell us about your website and we will recommend the right certificate and help you install it.',
                'points' => ['Free advice from our team', 'Help with installation'],
                'cta' => 'Talk to an Expert',
                'type' => null
            ],
        ],
        // [title, text]
        // [icon, title, text]
        'steps' => [
            ['fa-solid fa-cart-shopping', 'Choose your certificate', 'Pick DV, OV or EV based on how much verification your visitors need.'],
            ['fa-solid fa-envelope-circle-check', 'Verify your domain', 'Confirm ownership by email or a DNS record. OV and EV also verify your business.'],
            ['fa-solid fa-server', 'Install on your server', 'Our team helps you install it on CloudMate hosting or any other server.'],
            ['fa-solid fa-lock', 'Your site shows HTTPS', 'Visitors see the padlock and every connection to your site is encrypted.'],
        ],
        // [icon, title, text]
        'benefits' => [
            ['fa-solid fa-user-shield', 'Protect customer data', 'Logins, forms and payment details are encrypted between the browser and your server.'],
            ['fa-solid fa-circle-check', 'Build instant trust', 'The padlock and HTTPS show visitors your site is genuine and safe to use.'],
            ['fa-solid fa-chart-line', 'Rank better on Google', 'Google uses HTTPS as a ranking signal and marks non-HTTPS pages as "Not secure".'],
            ['fa-solid fa-credit-card', 'Accept payments', 'SSL is required for PCI DSS compliance when you take card payments online.'],
        ],
        // [icon, label, certificate field | true for "included"]
        'comparison_rows' => [
            ['fa-solid fa-tag', 'Certificate', 'name'],
            ['fa-solid fa-certificate', 'Validation level', 'validation'],
            ['fa-solid fa-sitemap', 'Secures', 'covers'],
            ['fa-solid fa-clock', 'Issued in', 'issued'],
            ['fa-solid fa-building', 'Company name in certificate', 'company'],
            ['fa-solid fa-lock', '256-bit encryption & padlock', true],
            ['fa-solid fa-screwdriver-wrench', 'Expert installation support', true],
            ['fa-solid fa-briefcase', 'Best for', 'best_for'],
        ],
    ],

    // Domains page (extensions and prices are in config/cloudmate.php 'domains')
    'domains' => [
        // [icon, text]
        'trust_points' => [
            ['fa-solid fa-sliders', 'Free DNS management'],
            ['fa-solid fa-lock', 'Free domain lock'],
            ['fa-solid fa-rotate', 'Auto-renewal'],
            ['fa-solid fa-envelope', 'Email forwarding'],
        ],
        // "Why CloudMate" bento grid (same layout as the WordPress page). slug sets the colour and artwork.
        'bento' => [
            [
                'slug' => 'dns',
                'label' => '01 / DNS MANAGEMENT',
                'title' => 'Full control of your DNS',
                'text' => 'Point your domain to CloudMate, another host or dedicated IPs, and manage every record from one simple dashboard.',
                'points' => ['A, CNAME, MX and TXT records', 'Connect any website or email', 'Changes in a few clicks'],
                'cta' => 'Search Your Domain',
                'href' => '#cmds-domain-search'
            ],
            [
                'slug' => 'lock',
                'label' => '02 / DOMAIN LOCK',
                'title' => 'Your name stays yours.',
                'text' => 'Domain lock prevents unauthorised transfers, and you can unlock your domain yourself whenever you need to.',
                'points' => ['Free registrar lock', 'Privacy protection available', 'Status alerts on important changes'],
                'cta' => 'Transfer to CloudMate',
                'href' => '#cmds-domain-transfer'
            ],
            [
                'slug' => 'renew',
                'label' => '03 / AUTO-RENEWAL',
                'title' => 'Never lose your domain',
                'text' => 'Turn on auto-renewal and your domain renews before it expires.',
                'points' => ['Automatic renewals', 'Renewal reminders'],
                'cta' => 'See Domain Prices',
                'href' => '#cmds-domain-pricing'
            ],
            [
                'slug' => 'email',
                'label' => '04 / EMAIL FORWARDING',
                'title' => 'Professional email, instantly',
                'text' => 'Forward hello@yourbusiness.in to the inbox you already use.',
                'points' => ['Free email forwarding', 'Use any existing inbox'],
                'cta' => 'Talk to Our Team',
                'href' => '/contact'
            ],
        ],
        // [title, text]
        'transfer_steps' => [
            ['Unlock your domain', 'Turn off the registrar lock at your current provider.'],
            ['Get the authorisation code', 'Ask your current registrar for the EPP / auth code.'],
            ['Start the transfer', 'Enter your domain below and follow the steps to complete it.'],
        ],
        // [icon, title, text]
        'tips' => [
            ['fa-solid fa-tag', 'Use your brand name', 'Match your business name so customers can find and remember you.'],
            ['fa-solid fa-scissors', 'Keep it short', 'Short names are easier to type, say aloud and fit on business cards.'],
            ['fa-solid fa-spell-check', 'Easy to spell', 'Avoid hyphens, numbers and unusual spellings that people get wrong.'],
            ['fa-solid fa-location-dot', 'Think local', 'A .in domain shows customers you serve India.'],
            ['fa-solid fa-copy', 'Protect your name', 'Register common extensions and misspellings to stop copycats.'],
            ['fa-solid fa-bolt', 'Act quickly', 'Good names go fast. Register yours as soon as you find it.'],
        ],
    ],

    /*
    | Company pages: About Us, Help Center, Knowledge Base and Contact.
    | Facts come from www.cloudmate.in/about, /contact and the client-area knowledge base.
    |
    | Bento cards (resources/views/components/bento-grid.blade.php), positions 1-4:
    |   label, title, text, points, cta, and either 'route' (a page on this site) or 'href'.
    |   'art' draws the card illustration:
    |     ['panel', head icon, head text, [bar icon, bar text], [lines], status line]
    |     ['details', head icon, head text, [[label, value], ...], chip icon, chip text]
    |     ['meter', head text, icon, text]
    |     ['chat', icon, message, reply icon, reply]
    */

    'about' => [
        'stats' => [
            [(string) $company['since'], 'Serving customers since'],
            ['24/7', 'Ticket support, 365 days a year'],
            ['5', 'Core cloud and hosting services'],
            ['Jaipur', 'Headquartered in India'],
        ],
        'bento' => [
            [
                'label' => '01 / WEB HOSTING',
                'title' => 'Websites that stay online',
                'text' => 'Shared, WordPress, business and reseller hosting with cPanel, so individuals and businesses can launch and grow without managing servers.',
                'points' => ['Shared and WordPress hosting', 'Free SSL on hosting plans', 'Reseller hosting for agencies'],
                'cta' => 'Explore Web Hosting',
                'route' => 'shared-hosting',
                'image' => 'assets/images/about-bento-hosting.webp',
                'art' => ['panel', 'fa-solid fa-server', 'yourbusiness.in', ['fa-solid fa-lock', 'yourbusiness.in'], ['Website is live', 'Free SSL active', 'cPanel ready'], 'Hosted on CloudMate'],
            ],
            [
                'label' => '02 / SERVERS',
                'title' => 'Dedicated servers and KVM VPS',
                'text' => 'Full control for demanding workloads: dedicated servers and KVM-based virtual machines with root access.',
                'points' => ['KVM-based virtual machines', 'Dedicated bare-metal servers', 'Full root access'],
                'cta' => 'View Servers',
                'route' => 'dedicated-server',
                'image' => 'assets/images/about-bento-servers.webp',
                'art' => ['details', 'fa-solid fa-microchip', 'Server overview', [['Type', 'KVM VPS'], ['Access', 'Full root'], ['Status', 'Running']], 'fa-solid fa-circle-check', 'Online'],
            ],
            [
                'label' => '03 / CLOUD & CDN',
                'title' => 'Public cloud built on OpenStack',
                'text' => 'Scalable cloud infrastructure and a content delivery network for fast, reliable applications.',
                'points' => ['OpenStack-based public cloud', 'Content delivery network'],
                'cta' => 'Explore Cloud',
                'route' => 'cloud-hosting',
                'image' => 'assets/images/about-bento-cloud.webp',
                'art' => ['meter', 'Scalable cloud', 'fa-solid fa-cloud', 'OpenStack powered'],
            ],
            [
                'label' => '04 / DOMAINS & SSL',
                'title' => 'Your name, secured',
                'text' => 'Register your domain and protect every visit with a trusted SSL certificate.',
                'points' => ['.com, .in and more', 'DV, OV and EV certificates'],
                'cta' => 'Find a Domain',
                'route' => 'domains',
                'image' => 'assets/images/about-bento-domains.webp',
                'art' => ['chat', 'fa-solid fa-globe', 'yourbusiness.in', 'fa-solid fa-lock', 'Secured with SSL'],
            ],
        ],
        // [icon, title, text]
        'values' => [
            ['fa-solid fa-gauge-high', 'Performance and reliability', 'Fast, stable infrastructure your website and applications can depend on every day.'],
            ['fa-solid fa-shield-halved', 'Application security', 'Next-generation security that protects your sites, data and customers.'],
            ['fa-solid fa-headset', 'Responsive support', 'A real team that answers tickets 24x7, 365 days a year.'],
            ['fa-solid fa-arrows-up-to-line', 'Built to scale', 'Solutions for individuals and businesses of every size, from a first website to dedicated servers and cloud.'],
        ],
    ],

    'help' => [
        'bento' => [
            [
                'label' => '01 / KNOWLEDGE BASE',
                'title' => 'Find the answer yourself',
                'text' => 'Step-by-step guides for cPanel, DNS, email, domains, security and your CloudMate account.',
                'points' => ['cPanel and WHM guides', 'DNS and email setup', 'Security and blacklist help'],
                'cta' => 'Browse Guides',
                'route' => 'knowledge-base',
                'art' => ['panel', 'fa-solid fa-book', 'Popular guides', ['fa-solid fa-magnifying-glass', 'Search guides…'], ['How to Add DMARC Record in cPanel?', 'Custom PHP Limits using .user.ini', 'How to fix CPU Overload Issues?'], 'Guides for every service'],
            ],
            [
                'label' => '02 / SUPPORT TICKET',
                'title' => 'Open a support ticket',
                'text' => 'Our team answers tickets around the clock. Track every reply from your client area.',
                'points' => ['Available 24x7, 365 days', 'Track replies in your client area'],
                'cta' => 'Open a Ticket',
                'href' => $client . 'submitticket.php',
                'art' => ['details', 'fa-solid fa-ticket', 'Support ticket', [['Department', 'Technical'], ['Priority', 'High'], ['Status', 'Answered']], 'fa-solid fa-reply', 'Reply received'],
            ],
            [
                'label' => '03 / CALL US',
                'title' => 'Talk to our team',
                'text' => 'Call during office hours for sales and account questions.',
                'points' => ['Monday to Friday', '10:00 AM to 5:00 PM IST'],
                'cta' => 'Call Now',
                'href' => 'tel:+919461043473',
                'art' => ['meter', 'Phone support', 'fa-solid fa-phone', '+91 94610 43473'],
            ],
            [
                'label' => '04 / SYSTEM STATUS',
                'title' => 'Check service status',
                'text' => 'See live status for CloudMate services before you raise a ticket.',
                'points' => ['Live service status', 'Planned maintenance notices'],
                'cta' => 'View Status',
                'href' => $company['status_url'],
                'art' => ['chat', 'fa-solid fa-circle-question', 'Is my server up?', 'fa-solid fa-signal', 'Check status.cloudmate.in'],
            ],
        ],
        // [icon, title, text, url]
        'account' => [
            ['fa-solid fa-right-to-bracket', 'Sign in', 'Open your CloudMate client area.', $client . 'clientarea.php'],
            ['fa-solid fa-layer-group', 'My services', 'Manage hosting, servers and domains.', $client . 'clientarea.php?action=services'],
            ['fa-solid fa-file-invoice', 'Invoices and renewals', 'Pay invoices and renew services.', $client . 'clientarea.php?action=invoices'],
            ['fa-solid fa-user-plus', 'Create an account', 'Register to order and manage services.', $client . 'register.php'],
            ['fa-solid fa-magnifying-glass', 'WHOIS lookup', 'Check who owns a domain name.', $client . 'index.php?m=whois'],
            ['fa-solid fa-users', 'Community', 'Ask questions and read news.', $company['community_url']],
        ],
        // [icon, title, text]
        'steps' => [
            ['fa-solid fa-magnifying-glass', 'Search the guides', 'Most questions are answered in our knowledge base in a few minutes.'],
            ['fa-solid fa-ticket', 'Open a ticket', 'Choose a department and describe the issue. Add screenshots if you can.'],
            ['fa-solid fa-comments', 'Track the reply', 'Replies arrive by email and in your client area, 24x7.'],
            ['fa-solid fa-arrow-up-right-dots', 'Escalate if needed', 'Not resolved? Ask for your ticket to move to the next support level.'],
        ],
    ],

    'kb' => [
        'url' => $client . 'index.php/knowledgebase',
        'topics' => ['cPanel', 'Email', 'PHP', 'Security', 'Support'],
        'bento' => [
            [
                'label' => '01 / CPANEL & WHM · 34 GUIDES',
                'title' => 'cPanel and WHM',
                'text' => 'Common troubleshooting for your hosting control panel: files, DNS, email, FTP, PHP and security.',
                'points' => ['cPanel, WHM and FTP', 'DNS and email records', 'PHP settings and limits'],
                'cta' => 'Browse cPanel Guides',
                'href' => $client . 'index.php/knowledgebase/5/cPanelorWHM',
                'art' => ['panel', 'fa-solid fa-table-columns', 'cPanel / WHM', ['fa-solid fa-magnifying-glass', 'Search cPanel guides…'], ['cPanel · 20 guides', 'WHM · 4 guides', 'DNS · 3 guides'], 'Plus Email, FTP, PHP and Security'],
            ],
            [
                'label' => '02 / DOMAINS · 6 GUIDES',
                'title' => 'Domains',
                'text' => 'Help with registering, managing and pointing your domain names.',
                'points' => ['Managing your domains', 'Answers from our support team'],
                'cta' => 'Domain Guides',
                'href' => $client . 'index.php/knowledgebase/6/Domains',
                'art' => ['details', 'fa-solid fa-globe', 'yourbusiness.in', [['Status', 'Active'], ['Lock', 'On'], ['Renewal', 'Auto']], 'fa-solid fa-circle-check', 'Domain healthy'],
            ],
            [
                'label' => '03 / SECURITY · 2 GUIDES',
                'title' => 'Security',
                'text' => 'Blacklists, current threats and malware, and how to stay off spam lists.',
                'points' => ['Blacklist removal', 'Malware and threats'],
                'cta' => 'Security Guides',
                'href' => $client . 'index.php/knowledgebase/11/Security',
                'art' => ['meter', 'Protection', 'fa-solid fa-shield-halved', 'Threat guides'],
            ],
            [
                'label' => '04 / CLOUDMATE · 4 GUIDES',
                'title' => 'Account and support',
                'text' => 'Delivery times, support levels and how to reach our team.',
                'points' => ['Methods of support', 'Complaint escalation'],
                'cta' => 'Read Guides',
                'href' => $client . 'index.php/knowledgebase/18/CloudMate-Softwares',
                'art' => ['chat', 'fa-solid fa-comment', 'How do I contact support?', 'fa-solid fa-headset', 'Ticket, email or phone.'],
            ],
        ],
        // [icon, name, guides, description, url]
        'more_topics' => [
            ['fa-solid fa-store', 'Resellers', 2, 'Domain reseller and product reseller services.', $client . 'index.php/knowledgebase/16/Resellers'],
            ['fa-solid fa-window-maximize', 'Website', 1, 'Front-end settings and website errors.', $client . 'index.php/knowledgebase/15/Website'],
            ['fa-solid fa-envelope', 'Email', 2, 'Email accounts and delivery in cPanel.', $client . 'index.php/knowledgebase/10/Email'],
            ['fa-solid fa-code', 'PHP', 1, 'PHP versions, settings and limits.', $client . 'index.php/knowledgebase/14/PHP'],
        ],
        // [topic, title, url]
        'articles' => [
            ['cPanel', 'What can MultiPHP INI Editor Do?', $client . 'index.php/knowledgebase/33/What-can-MultiPHP-INI-Editor-Do.html'],
            ['Email', 'How to Add DMARC Record in cPanel?', $client . 'index.php/knowledgebase/6/How-to-Add-DMARC-Record-in-cPanel.html'],
            ['Security', 'Remove Your IP from the Hotmail/Outlook Blacklist', $client . 'index.php/knowledgebase/20/Remove-Your-IP-from-the-HotmailorOutlook-Blacklist.html'],
            ['cPanel', 'How to fix CPU Overload/Abuse Issues?', $client . 'index.php/knowledgebase/8/How-to-fix-CPU-OverloadorAbuse-Issues.html'],
            ['PHP', 'Custom PHP Limits using .user.ini', $client . 'index.php/knowledgebase/4/Custom-PHP-Limits-using-.user.ini.html'],
            ['Support', 'What are the Methods of Support for CloudMate Hosting?', $client . 'index.php/knowledgebase/38/What-are-the-Methods-of-Support-for-CloudMate-Hosting.html'],
            ['Support', 'Levels of Support and Complaint Escalation', $client . 'index.php/knowledgebase/42/Levels-of-Support-and-Complaint-Escalation.html'],
            ['Orders', 'How much is the average Delivery time for Ordered Services?', $client . 'index.php/knowledgebase/37/How-much-is-the-average-Delivery-time-for-Ordered-Services.html'],
            ['Account', 'Client-Based Groups and privileges', $client . 'index.php/knowledgebase/44/Client-Based-Groups-and-privileges.html'],
        ],
    ],

    'contact' => [
        'bento' => [
            [
                'label' => '01 / SUPPORT TICKET',
                'title' => 'Open a support ticket',
                'text' => 'The fastest way to get technical help. Our team answers tickets 24x7, every day of the year.',
                'points' => ['Available 24x7, 365 days', 'Replies by email and in your client area', 'Escalation when you need it'],
                'cta' => 'Open a Ticket',
                'href' => $client . 'submitticket.php',
                'art' => ['panel', 'fa-solid fa-ticket', 'New support ticket', ['fa-solid fa-lock', 'host.cloudmate.in'], ['Choose a department', 'Describe the issue', 'Get a reply from our team'], 'Open 24x7, 365 days'],
            ],
            [
                'label' => '02 / CALL US',
                'title' => '+91 94610 43473',
                'text' => 'Speak to our team about plans, orders and your account during office hours.',
                'points' => ['Monday to Friday', '10:00 AM to 5:00 PM IST'],
                'cta' => 'Call Now',
                'href' => 'tel:+919461043473',
                'art' => ['details', 'fa-solid fa-phone', 'Office hours', [['Days', 'Mon to Fri'], ['Time', '10 AM to 5 PM'], ['Zone', 'IST']], 'fa-solid fa-location-dot', 'Jaipur, India'],
            ],
            [
                'label' => '03 / EMAIL US',
                'title' => 'Write to our team',
                'text' => 'Send questions about sales, billing or partnerships.',
                'points' => [$supportEmail],
                'cta' => 'Open a Support Ticket',
                'href' => $client . 'submitticket.php',
                'art' => ['meter', 'Email', 'fa-solid fa-envelope', $supportEmail],
            ],
            [
                'label' => '04 / VISIT US',
                'title' => 'Our office',
                'text' => '31-A Govindpuri-H, Swej Farm, Jaipur 302019, Rajasthan, India.',
                'points' => ['Mon to Fri, 10 AM to 5 PM'],
                'cta' => 'Get Directions',
                'href' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('31-A Govindpuri-H, Swej Farm, Jaipur 302019'),
                'art' => ['chat', 'fa-solid fa-location-dot', 'Swej Farm, Jaipur', 'fa-solid fa-building', 'CloudMate office'],
            ],
        ],
        // [icon, title, text, url, link text]
        'teams' => [
            ['fa-solid fa-file-invoice', 'Billing and renewals', 'Invoices, payments and renewals are in your client area.', $client . 'clientarea.php?action=invoices', 'Open billing'],
            ['fa-solid fa-store', 'Reseller programme', 'Start your own hosting business with CloudMate.', null, 'Reseller hosting'],
            ['fa-solid fa-briefcase', 'Careers', 'Join the team at LHY Technologies.', $company['careers_url'], 'See open roles'],
            ['fa-solid fa-signal', 'Service status', 'Live status of CloudMate services.', $company['status_url'], 'View status'],
        ],
    ],

    /*
    | Compare Plans, Cloud Servers, Reseller Plans and Reseller Support pages.
    | Prices are read from config/cloudmate.php; only copy lives here.
    | Bento cards use the same format as the company pages above.
    */

    'compare' => [
        // Hosting types, in table order. 'plans' is the config/cloudmate.php plans key for the starting price.
        'types' => [
            'shared' => [
                'icon' => 'fa-solid fa-server',
                'name' => 'Shared Hosting',
                'route' => 'shared-hosting',
                'best_for' => 'Personal sites, blogs and small businesses',
                'summary' => 'The easiest and most affordable way to get a website online.',
                'resources' => 'Shared server resources',
                'control' => 'Fully managed, with cPanel',
                'skill' => 'Beginner',
                'scaling' => 'Upgrade to a bigger plan',
            ],
            'wordpress' => [
                'icon' => 'fa-brands fa-wordpress',
                'name' => 'WordPress Hosting',
                'route' => 'wordpress-hosting',
                'best_for' => 'WordPress websites and WooCommerce stores',
                'summary' => 'Hosting tuned for WordPress, with backups and free SSL.',
                'resources' => 'Optimised for WordPress',
                'control' => 'Fully managed WordPress',
                'skill' => 'Beginner',
                'scaling' => 'Plans up to 25 websites',
            ],
            'cloud' => [
                'icon' => 'fa-solid fa-cloud',
                'name' => 'Cloud Hosting',
                'route' => 'cloud-hosting',
                'best_for' => 'Growing businesses and online stores',
                'summary' => 'Scalable NVMe cloud resources that grow with your traffic.',
                'resources' => 'Scalable cloud resources',
                'control' => 'Unmanaged, full control',
                'skill' => 'Beginner to intermediate',
                'scaling' => 'Scale resources as you grow',
            ],
            'vps' => [
                'icon' => 'fa-solid fa-layer-group',
                'name' => 'VPS Hosting',
                'route' => 'vps-hosting',
                'best_for' => 'Developers, apps and high-traffic sites',
                'summary' => 'Dedicated virtual resources with full root access.',
                'resources' => 'Dedicated vCPU and RAM',
                'control' => 'Full root access',
                'skill' => 'Intermediate',
                'scaling' => 'Upgrade CPU, RAM and storage',
            ],
            'dedicated' => [
                'icon' => 'fa-solid fa-hard-drive',
                'name' => 'Dedicated Servers',
                'route' => 'dedicated-server',
                'best_for' => 'Large workloads, databases and enterprises',
                'summary' => 'A whole physical server with every resource to yourself.',
                'resources' => 'An entire physical server',
                'control' => 'Full hardware control',
                'skill' => 'Advanced',
                'scaling' => 'Choose from Intel and AMD servers',
            ],
            'reseller' => [
                'icon' => 'fa-solid fa-store',
                'name' => 'Reseller Hosting',
                'route' => 'reseller-hosting',
                'best_for' => 'Agencies, freelancers and hosting businesses',
                'summary' => 'Host client websites and set your own prices.',
                'resources' => 'Shared among your clients',
                'control' => 'Manage client cPanel accounts',
                'skill' => 'Intermediate',
                'scaling' => 'Master and Alpha reseller tiers',
            ],
        ],
        // Plan finder: [icon, label, hosting type key]
        'finder' => [
            ['fa-solid fa-pen-nib', 'A blog or personal site', 'shared'],
            ['fa-brands fa-wordpress', 'A WordPress website', 'wordpress'],
            ['fa-solid fa-cart-shopping', 'A growing online store', 'cloud'],
            ['fa-solid fa-code', 'An app or developer project', 'vps'],
            ['fa-solid fa-database', 'Heavy workloads or databases', 'dedicated'],
            ['fa-solid fa-briefcase', 'Websites for my clients', 'reseller'],
        ],
        // [icon, label, field in 'types' (or 'price')]
        'rows' => [
            ['fa-solid fa-tag', 'Starting price', 'price'],
            ['fa-solid fa-bullseye', 'Best for', 'best_for'],
            ['fa-solid fa-microchip', 'Server resources', 'resources'],
            ['fa-solid fa-sliders', 'Control', 'control'],
            ['fa-solid fa-graduation-cap', 'Technical skill', 'skill'],
            ['fa-solid fa-arrow-trend-up', 'Room to grow', 'scaling'],
        ],
        'bento' => [
            [
                'label' => '01 / GETTING STARTED',
                'title' => 'Launching your first website?',
                'text' => 'Shared and WordPress hosting give you everything to go live today, with cPanel, free SSL and 24/7 support, and no server skills needed.',
                'points' => ['Best value to get online', 'Fully managed for you', 'Free SSL included'],
                'cta' => 'See Shared Hosting',
                'route' => 'shared-hosting',
                'art' => ['panel', 'fa-solid fa-server', 'yourbusiness.in', ['fa-solid fa-lock', 'yourbusiness.in'], ['Website is live', 'Free SSL active', 'cPanel ready'], 'Online in minutes'],
            ],
            [
                'label' => '02 / GROWING FAST',
                'title' => 'Outgrowing shared hosting?',
                'text' => 'Cloud and VPS hosting give you dedicated resources and room to scale as your traffic grows.',
                'points' => ['Dedicated CPU, RAM and SSD', 'Full root access on VPS', 'Upgrade as you grow'],
                'cta' => 'See VPS Hosting',
                'route' => 'vps-hosting',
                'art' => ['details', 'fa-solid fa-layer-group', 'RG-VPS4', [['vCPU', '2'], ['RAM', '4 GB'], ['Storage', '40 GB SSD']], 'fa-solid fa-circle-check', 'Running'],
            ],
            [
                'label' => '03 / MAXIMUM POWER',
                'title' => 'Need a whole server?',
                'text' => 'Dedicated servers give you the full machine for demanding workloads.',
                'points' => ['Intel Xeon and AMD EPYC', 'No shared resources'],
                'cta' => 'See Dedicated Servers',
                'route' => 'dedicated-server',
                'art' => ['meter', 'Dedicated server', 'fa-solid fa-microchip', 'Up to 128 cores'],
            ],
            [
                'label' => '04 / SELLING HOSTING',
                'title' => 'Hosting for your clients?',
                'text' => 'Reseller plans let you host client websites and set your own prices.',
                'points' => ['cPanel for every client', 'Master and Alpha tiers'],
                'cta' => 'See Reseller Plans',
                'route' => 'reseller-plans',
                'art' => ['chat', 'fa-solid fa-user', 'Can you host my store?', 'fa-solid fa-store', 'Sure, on our reseller plan.'],
            ],
        ],
    ],

    'cloud_servers' => [
        'hero_highlights' => [
            ['fa-solid fa-hard-drive', 'NVMe SSD', '1.5 GB/s disk speed'],
            ['fa-solid fa-network-wired', '1 Gbps port', 'Guaranteed port speed'],
            ['fa-solid fa-right-left', '20 TB traffic', 'Every month'],
            ['fa-solid fa-shield-halved', 'DDoS protection', 'Included free'],
        ],
        'bento' => [
            [
                'label' => '01 / PERFORMANCE',
                'title' => 'Fast where it counts',
                'text' => 'Every instance runs on DDR4 memory and NVMe SSD storage, so pages, databases and builds stay quick.',
                'points' => ['NVMe SSD at 1.5 GB/s', 'DDR4 RAM on every plan', 'Single-core benchmark of 1210'],
                'cta' => 'View Plans',
                'href' => '#cmco-cs-plans',
                'image' => 'assets/images/cs-bento-performance.webp',
                'art' => ['panel', 'fa-solid fa-gauge-high', 'Instance health', ['fa-solid fa-terminal', 'root@cs-3:~#'], ['CPU: 4 vCore @ 2.4 GHz', 'Memory: 8 GB DDR4', 'Disk: 160 GB NVMe'], 'Running smoothly'],
            ],
            [
                'label' => '02 / NETWORK',
                'title' => 'A network built for traffic',
                'text' => 'A guaranteed 1 Gbps port on a 10 Gbps shared uplink, with 20 TB of traffic every month.',
                'points' => ['1 Gbps guaranteed port', '20 TB monthly traffic', 'Free IPv6 address and subnet'],
                'cta' => 'Compare Plans',
                'route' => 'compare-plans',
                'image' => 'assets/images/cs-bento-network.webp',
                'art' => ['details', 'fa-solid fa-network-wired', 'Network', [['Port', '1 Gbps'], ['Uplink', '10 Gbps'], ['Traffic', '20 TB/mo']], 'fa-solid fa-circle-check', 'Connected'],
            ],
            [
                'label' => '03 / PROTECTION',
                'title' => 'DDoS protection included',
                'text' => 'Every cloud server is protected against DDoS attacks at no extra cost.',
                'points' => ['Always-on protection', '99.99% uptime guarantee'],
                'cta' => 'Order a Server',
                'href' => '#cmco-cs-plans',
                'image' => 'assets/images/cs-bento-ddos.webp',
                'art' => ['meter', 'Protection', 'fa-solid fa-shield-halved', 'DDoS protected'],
            ],
            [
                'label' => '04 / CUSTOM SETUP',
                'title' => 'Need something bigger?',
                'text' => 'Tell us about your workload and our team will help you choose the right server.',
                'points' => ['Extra IPv4 addresses', 'Help choosing a plan'],
                'cta' => 'Talk to an Expert',
                'route' => 'contact',
                'image' => 'assets/images/cs-bento-custom.webp',
                'art' => ['chat', 'fa-solid fa-comment', 'Can I add more IPs?', 'fa-solid fa-headset', 'Yes, up to 16 IPv4.'],
            ],
        ],
    ],

    // Managed Hosting page (pages/managed-hosting.blade.php), built from the shared .cmds components.
    // A management service on top of a VPS, cloud or dedicated server. Server starting prices come
    // from config/cloudmate.php; management is quoted per server, so order buttons go to the contact page.
    'managed_hosting' => [
        'hero_highlights' => [
            ['fa-solid fa-user-gear', 'Fully managed', 'We run the server for you'],
            ['fa-solid fa-shield-halved', 'Security updates', 'Patched and hardened'],
            ['fa-solid fa-truck-fast', 'Free migration', 'We move your sites over'],
            ['fa-solid fa-headset', '24x7 support', 'Real server experts'],
        ],

        // Hero illustration: tasks the team has completed on a managed server.
        'hero_tasks' => [
            ['fa-solid fa-shield-halved', 'Security patches applied'],
            ['fa-solid fa-database', 'Nightly backup completed'],
            ['fa-solid fa-gauge-high', 'PHP tuned for traffic'],
            ['fa-solid fa-lock', 'SSL certificate renewed'],
            ['fa-solid fa-fire-flame-simple', 'Firewall rules updated'],
            ['fa-solid fa-hard-drive', 'Disk space healthy'],
        ],

        // Who it's for: [icon, title, text]
        'audiences' => [
            ['fa-solid fa-cart-shopping', 'Online stores', 'Keep your store fast and secure through sales and busy seasons.'],
            ['fa-solid fa-briefcase', 'Businesses without IT staff', 'Get a server team without hiring one. We handle the technical work.'],
            ['fa-solid fa-layer-group', 'Agencies and developers', 'Host client sites on a server we maintain, and spend your time building.'],
            ['fa-solid fa-code', 'Web apps and SaaS', 'Run your application on a tuned, monitored server that grows with you.'],
        ],

        // What we manage: bento cards (components/bento-grid.blade.php; art formats are explained there).
        'bento' => [
            [
                'label' => '01 / SETUP & MIGRATION',
                'title' => 'Ready to use from day one',
                'text' => 'We install and configure your server, then move your websites, databases and email across for free.',
                'points' => ['OS and control panel setup', 'Web server, PHP and database installed', 'Free migration from your current host'],
                'cta' => 'Get a Free Quote',
                'route' => 'contact',
                'image' => 'assets/images/mh-bento-setup.webp',
                'art' => ['panel', 'fa-solid fa-screwdriver-wrench', 'Server setup', ['fa-solid fa-terminal', 'root@vps-01:~#'], ['OS installed and updated', 'cPanel / WHM ready', 'Websites migrated'], 'Ready to go live'],
            ],
            [
                'label' => '02 / SECURITY',
                'title' => 'Locked down and kept up to date',
                'text' => 'Firewall, secure logins and regular security patches, handled by our team.',
                'points' => ['Firewall and secure SSH', 'Regular security patches', 'Malware scanning'],
                'cta' => 'Managed vs Unmanaged',
                'href' => '#cmmh-compare',
                'image' => 'assets/images/mh-bento-security.webp',
                'art' => ['details', 'fa-solid fa-shield-halved', 'Security', [['Firewall', 'Active'], ['Patches', 'Up to date'], ['SSH', 'Hardened']], 'fa-solid fa-circle-check', 'Protected'],
            ],
            [
                'label' => '03 / MONITORING',
                'title' => 'Problems caught early',
                'text' => 'We watch uptime, CPU, memory and disk, and act before issues reach your visitors.',
                'points' => ['Uptime and resource monitoring', 'Performance tuning'],
                'cta' => 'Choose a Server',
                'href' => '#cmmh-servers',
                'image' => 'assets/images/mh-bento-monitoring.webp',
                'art' => ['meter', 'Server health', 'fa-solid fa-heart-pulse', 'All systems healthy'],
            ],
            [
                'label' => '04 / BACKUPS & SUPPORT',
                'title' => 'Help whenever you need it',
                'text' => 'Scheduled backups, help with restores and 24x7 ticket support from server experts.',
                'points' => ['Scheduled backups', '24x7 ticket support'],
                'cta' => 'Talk to an Expert',
                'route' => 'contact',
                'image' => 'assets/images/mh-bento-support.webp',
                'art' => ['chat', 'fa-solid fa-comment', 'Can you restore yesterday\'s backup?', 'fa-solid fa-headset', 'Sure, restoring it now.'],
            ],
        ],

        // Managed vs unmanaged table: [icon, task, unmanaged, managed] (true / false / short note)
        'compare' => [
            ['fa-solid fa-server', 'Server hardware and network', true, true],
            ['fa-solid fa-compact-disc', 'Operating system install', true, true],
            ['fa-solid fa-table-columns', 'Control panel setup (cPanel / WHM)', false, true],
            ['fa-solid fa-shield-halved', 'Security hardening and firewall', false, true],
            ['fa-solid fa-arrows-rotate', 'OS and software updates', false, true],
            ['fa-solid fa-heart-pulse', 'Uptime and resource monitoring', false, true],
            ['fa-solid fa-database', 'Backup setup and restores', false, true],
            ['fa-solid fa-gauge-high', 'Performance tuning', false, true],
            ['fa-solid fa-truck-fast', 'Website and email migration', false, true],
            ['fa-solid fa-headset', 'Support with server problems', 'Hardware and network', 'Everything on the server'],
        ],

        // How it works: [icon, title, text]
        'steps' => [
            ['fa-solid fa-comments', 'Tell us what you run', 'Share your websites, apps and traffic. We recommend a server and send a quote.'],
            ['fa-solid fa-server', 'We build your server', 'Our team sets up and secures the server with the software you need.'],
            ['fa-solid fa-truck-fast', 'We move you over', 'We migrate your sites, databases and email and check everything works.'],
            ['fa-solid fa-heart-pulse', 'We keep it running', 'Updates, monitoring and backups are handled for you, every day.'],
        ],
    ],

    'reseller_plans' => [
        'bento' => [
            [
                'label' => '01 / RESELLER HOSTING',
                'title' => 'Host websites for your clients',
                'text' => 'Give every client their own cPanel account, set your own prices and grow your web design or IT business.',
                'points' => ['cPanel account for each client', 'Unlimited websites', 'Free SSL and Softaculous'],
                'cta' => 'See Reseller Hosting',
                'route' => 'reseller-hosting',
                'art' => ['panel', 'fa-solid fa-users', 'Your clients', ['fa-solid fa-lock', 'clientsite.in'], ['client-one.in: cPanel', 'client-two.com: cPanel', 'client-three.in: cPanel'], 'All accounts active'],
            ],
            [
                'label' => '02 / MASTER RESELLER',
                'title' => 'Create your own resellers',
                'text' => 'Master plans add WHM accounts, so you can sell reseller hosting to other businesses.',
                'points' => ['Up to 20 WHM accounts', 'Unlimited cPanel on M2 and M4'],
                'cta' => 'View Master Plans',
                'href' => '#cmco-master',
                'art' => ['details', 'fa-solid fa-sitemap', 'Master M4 SSD', [['cPanel', 'Unlimited'], ['WHM', '20'], ['Storage', 'Unlimited SSD']], 'fa-solid fa-circle-check', 'Ready to sell'],
            ],
            [
                'label' => '03 / ALPHA RESELLER',
                'title' => 'Run a hosting brand',
                'text' => 'Alpha plans add Master WHM accounts for the largest reseller networks.',
                'points' => ['100 WHM accounts', '10 Master WHM accounts'],
                'cta' => 'View Alpha Plans',
                'href' => '#cmco-alpha',
                'art' => ['meter', 'Alpha tier', 'fa-solid fa-crown', '10 Master WHM'],
            ],
            [
                'label' => '04 / DOMAIN RESELLER',
                'title' => 'Sell domains, free to join',
                'text' => 'No annual, monthly or activation fees. Set your own prices and connect your billing system.',
                'points' => ['WHMCS and API integration', 'Your own branding'],
                'cta' => 'See Domain Pricing',
                'href' => 'https://host.cloudmate.in/reseller-pricing.php',
                'art' => ['chat', 'fa-solid fa-globe', 'yourclient.com', 'fa-solid fa-tag', 'Your price, your brand'],
            ],
        ],
        // Features included with every Master and Alpha plan: [icon, title, text]
        'included' => [
            ['fa-solid fa-sliders', 'cPanel control panel', 'The industry-standard panel for every account.'],
            ['fa-solid fa-terminal', 'Jailshell SSH access', 'Secure shell access, enabled on every plan.'],
            ['fa-solid fa-bolt', 'WordPress LSCache', 'LiteSpeed caching for faster WordPress sites.'],
            ['fa-solid fa-pen-ruler', 'SitePad builder', 'Drag-and-drop website builder for your clients.'],
            ['fa-solid fa-shield-halved', 'Web application firewall', 'Blocks common attacks before they reach sites.'],
            ['fa-solid fa-lock', "Let's Encrypt SSL", 'Free SSL certificates for every website.'],
            ['fa-solid fa-wand-magic-sparkles', 'Softaculous', 'One-click installs for hundreds of apps.'],
            ['fa-solid fa-shield', 'DDoS protection', 'Network-level protection on every plan.'],
            ['fa-solid fa-globe', 'Free dedicated IPv6', 'A dedicated IPv6 address included.'],
            ['fa-solid fa-clock-rotate-left', 'Weekly backups', 'Regular backups of your accounts.'],
            ['fa-solid fa-truck-fast', 'Free migration', 'We help move your existing clients over.'],
            ['fa-brands fa-git-alt', 'Git, PHP and MySQL', 'Latest PHP and MySQL, with Git and SVN support.'],
        ],
        // [icon, label, field]
        'rows' => [
            ['fa-solid fa-users', 'cPanel accounts', 'cpanel'],
            ['fa-solid fa-sitemap', 'WHM accounts', 'whm'],
            ['fa-solid fa-crown', 'Master WHM accounts', 'master_whm'],
            ['fa-solid fa-globe', 'Websites', null],
            ['fa-solid fa-database', 'Storage', 'storage'],
            ['fa-solid fa-microchip', 'RAM and CPU', 'resources'],
        ],
    ],

    'reseller_support' => [
        'bento' => [
            [
                'label' => '01 / RESELLER GUIDES',
                'title' => 'Answers for resellers',
                'text' => 'Guides for WHM, cPanel accounts, DNS and backups, written by our support team.',
                'points' => ['WHM and cPanel guides', 'Account limits explained', 'Backup and SSL fixes'],
                'cta' => 'Browse Guides',
                'href' => 'https://host.cloudmate.in/index.php/knowledgebase/16/Resellers',
                'art' => ['panel', 'fa-solid fa-book', 'Reseller guides', ['fa-solid fa-magnifying-glass', 'Search WHM guides…'], ['How to Enable Backup Manager', 'Change DNS to PowerDNS', 'Fix ERR_SSL_PROTOCOL_ERROR'], 'Guides for WHM and cPanel'],
            ],
            [
                'label' => '02 / SUPPORT TICKET',
                'title' => 'Help around the clock',
                'text' => 'Open a ticket any time for help with your reseller account or a client website.',
                'points' => ['24x7, 365 days', 'Escalation when you need it'],
                'cta' => 'Open a Ticket',
                'href' => 'https://host.cloudmate.in/submitticket.php',
                'art' => ['details', 'fa-solid fa-ticket', 'Reseller ticket', [['Department', 'Technical'], ['Account', 'Reseller'], ['Status', 'Answered']], 'fa-solid fa-reply', 'Reply received'],
            ],
            [
                'label' => '03 / FREE MIGRATION',
                'title' => 'Bring your clients over',
                'text' => 'Moving from another host? Our team helps migrate your client accounts.',
                'points' => ['Free migration', 'Help at every step'],
                'cta' => 'Ask About Migration',
                'route' => 'contact',
                'art' => ['meter', 'Migration', 'fa-solid fa-truck-fast', 'Clients moved'],
            ],
            [
                'label' => '04 / TALK TO US',
                'title' => 'Plans and billing',
                'text' => 'Questions about upgrades, tiers or invoices? Call or email our team.',
                'points' => ['Mon to Fri, 10 AM to 5 PM', 'support@cloudmate.in'],
                'cta' => 'Contact Us',
                'route' => 'contact',
                'art' => ['chat', 'fa-solid fa-comment', 'Can I move to a Master plan?', 'fa-solid fa-headset', 'Yes, we can upgrade you.'],
            ],
        ],
        // [icon, title, text]
        'steps' => [
            ['fa-solid fa-cart-shopping', 'Choose a plan', 'Pick a Reseller, Master or Alpha plan for the number of clients you serve.'],
            ['fa-solid fa-box-open', 'Set up packages', 'Create hosting packages with the limits and prices you want to offer.'],
            ['fa-solid fa-user-plus', 'Add your clients', 'Create a cPanel account for each client and point their domain to it.'],
            ['fa-solid fa-arrow-trend-up', 'Grow your business', 'Upgrade to a bigger tier whenever your client list grows.'],
        ],
        // [topic, title, url]
        'articles' => [
            ['Resellers', 'How Many Accounts are provisioned in 1 cPanel Server?', $client . 'index.php/knowledgebase/39/How-Many-Accounts-are-provisioned-in-1-cPanel-Server.html'],
            ['WHM', 'How to Enable Backup Manager cP/WHM?', $client . 'index.php/knowledgebase/7/How-to-Enable-Backup-Manager-cPorWHM-.html'],
            ['WHM', 'Change DNS to PowerDNS in cPanel', $client . 'index.php/knowledgebase/18/Change-DNS-to-PowerDNS-in-cPanel.html'],
            ['WHM', "How to Fix 'ERR_SSL_PROTOCOL_ERROR' on WHM/cPanel", $client . 'index.php/knowledgebase/27/How-to-Fix-ERR_SSL_PROTOCOL_ERROR-on-WHMorcPanel.html'],
            ['WHM', 'cPanel accounts have unlimited quota whereas setup Package has Limited Resources', $client . 'index.php/knowledgebase/28/cPanel-accounts-have-unlimited-quota-whereas-setup-Package-has-Limited-Resources.html'],
            ['Support', 'Levels of Support and Complaint Escalation', $client . 'index.php/knowledgebase/42/Levels-of-Support-and-Complaint-Escalation.html'],
        ],
        // [icon, title, text, url, link text]
        'resources' => [
            ['fa-solid fa-tags', 'Domain reseller pricing', 'Reseller prices for .com, .net, .org and .info.', $client . 'reseller-pricing.php', 'View pricing'],
            ['fa-solid fa-right-to-bracket', 'Client area', 'Manage your reseller services and invoices.', $client . 'clientarea.php', 'Sign in'],
            ['fa-solid fa-book-open', 'cPanel and WHM guides', 'Every cPanel and WHM article in one place.', $client . 'index.php/knowledgebase/5/cPanelorWHM', 'Browse guides'],
            ['fa-solid fa-users', 'Community', 'Ask questions and read CloudMate news.', $company['community_url'], 'Visit community'],
        ],
    ],

];
