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

// Same address as config/cloudmate.php, defined there once.
$supportEmail = (require __DIR__ . '/cloudmate.php')['support_email'];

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
                'href' => 'mailto:' . $supportEmail,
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
            [
                'icon' => 'fa-solid fa-cart-shopping',
                'title' => 'E-commerce Stores',
                'text' => 'Keep your online store responsive as customer demand grows.',
            ],
            ['icon' => 'fa-solid fa-code', 'title' => 'SaaS Applications', 'text' => 'Deploy and scale modern software applications.'],
            ['icon' => 'fa-solid fa-building', 'title' => 'Business Websites', 'text' => 'Host business-critical websites and digital services.'],
            ['icon' => 'fa-solid fa-users', 'title' => 'Developers & Agencies', 'text' => 'Build, test and manage multiple client projects.'],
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
                'button' => 'Configure Your Cloud',
                'url' => '#cloud-configurator',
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
                'url' => 'mailto:' . $supportEmail,
            ],
        ],
        'comparison_rows' => [
            ['icon' => 'fa-solid fa-microchip', 'label' => 'vCPU', 'key' => 'cpu', 'unit' => ' vCPU'],
            ['icon' => 'fa-solid fa-memory', 'label' => 'RAM', 'key' => 'ram', 'unit' => ' GB'],
            ['icon' => 'fa-solid fa-database', 'label' => 'NVMe SSD Storage', 'key' => 'storage', 'unit' => ' GB'],
            ['icon' => 'fa-solid fa-network-wired', 'label' => 'Bandwidth', 'key' => 'bandwidth', 'unit' => ' TB'],
        ],
    ],

    // VPS hosting page
    'vps' => [
        'hero_highlights' => [
            ['cpu', 'NVMe SSD', 'Blazing-fast storage'],
            ['sliders', 'Full Root Access', 'Complete control'],
            ['layers', 'Scalable Resources', 'Upgrade as you grow'],
            ['headset', '24/7 Support', 'Expert assistance'],
        ],
        'trust_points' => [['bolt', 'High Performance'], ['shield', 'Secure & Reliable'], ['scale', 'Flexible & Scalable'], ['headset', 'India-based Support']],
        'features' => [
            ['bolt', 'NVMe SSD Storage', 'Ultra-fast storage designed for responsive applications and better performance.'],
            ['terminal', 'Full Root Access', 'Complete control to install, configure and run your own applications.'],
            ['shield', 'Built-in Security', 'Help protect your infrastructure with network-level security and firewall controls.'],
            ['layers', 'Scalable Resources', 'Upgrade CPU, RAM and storage as your business and workloads grow.'],
            ['database', 'Snapshots & Backups', 'Protect your important data and simplify recovery when needed.'],
            ['headset', 'Expert Support', 'Get assistance from our technical support team whenever you need it.'],
        ],
        'use_cases' => [
            ['laptop', 'Business Applications', 'Host internal tools, CRM platforms, databases and custom business applications.'],
            ['cart', 'E-commerce Websites', 'Give your online store the performance and control it needs to grow.'],
            ['code', 'Developers & Agencies', 'A flexible environment for development, staging and application deployment.'],
            ['users', 'Hosting Agencies', 'Run and manage multiple client projects on isolated virtual servers.'],
        ],
        // Comparison rows: [icon, label, plan field to show | true for "included"].
        'comparison' => [
            ['cpu', 'vCPU', 'cpu'],
            ['memory', 'RAM', 'ram'],
            ['server', 'NVMe SSD Storage', 'storage'],
            ['network', 'Bandwidth', 'bandwidth'],
            ['terminal', 'Full Root Access', true],
            ['database', 'Snapshots & Backups', true],
            ['shield', 'DDoS Protection', true],
            ['headset', '24/7 Support', true],
        ],
        // Custom VPS configurator
        'configurator_resources' => [
            ['key' => 'cpu', 'label' => 'Processor', 'icon' => 'cpu', 'min' => 1, 'max' => 16, 'step' => 1, 'default' => 4, 'unit' => 'vCPU'],
            ['key' => 'ram', 'label' => 'Memory', 'icon' => 'memory', 'min' => 2, 'max' => 32, 'step' => 2, 'default' => 8, 'unit' => 'GB'],
            [
                'key' => 'storage',
                'label' => 'NVMe SSD Storage',
                'icon' => 'database',
                'min' => 50,
                'max' => 500,
                'step' => 50,
                'default' => 200,
                'unit' => 'GB',
            ],
            ['key' => 'bandwidth', 'label' => 'Bandwidth', 'icon' => 'scale', 'min' => 1, 'max' => 8, 'step' => 1, 'default' => 4, 'unit' => 'TB'],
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
        'hero_checks' => ['Exclusive Resources', 'Full Root Access', 'Enterprise Hardware'],
    ],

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
            ['icon' => 'fa-solid fa-database', 'label' => 'NVMe SSD Storage', 'field' => 'storage'],
            ['icon' => 'fa-solid fa-right-left', 'label' => 'Bandwidth', 'field' => 'bandwidth'],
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
            ['slug' => 'dv', 'label' => '01 / DOMAIN VALIDATION (DV)', 'title' => 'Secure your site in minutes',
                'text' => 'Confirms you control the domain. Issued automatically, with no paperwork, so your site shows the padlock almost instantly.',
                'points' => ['Issued in minutes', 'Checks domain ownership only', 'Best for blogs, portfolios and personal sites'],
                'cta' => 'Compare DV certificates', 'type' => 'dv'],
            ['slug' => 'ov', 'label' => '02 / ORGANISATION VALIDATION (OV)', 'title' => 'Show customers who you are.',
                'text' => 'The certificate authority also verifies your registered business, and your company name appears in the certificate details.',
                'points' => ['Issued in 1–3 business days', 'Checks domain + business registration', 'Best for business sites and customer logins'],
                'cta' => 'Compare OV certificates', 'type' => 'ov'],
            ['slug' => 'ev', 'label' => '03 / EXTENDED VALIDATION (EV)', 'title' => 'The highest level of trust',
                'text' => 'The most thorough checks of your organisation, for sites that take payments.',
                'points' => ['Issued in 3–7 business days', 'Best for stores, payments and finance'],
                'cta' => 'Compare EV certificates', 'type' => 'ev'],
            ['slug' => 'help', 'label' => '04 / NOT SURE?', 'title' => 'Let our experts choose',
                'text' => 'Tell us about your website and we will recommend the right certificate and help you install it.',
                'points' => ['Free advice from our team', 'Help with installation'],
                'cta' => 'Talk to an Expert', 'type' => null],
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
            ['slug' => 'dns', 'label' => '01 / DNS MANAGEMENT', 'title' => 'Full control of your DNS',
                'text' => 'Point your domain to CloudMate, another host or dedicated IPs, and manage every record from one simple dashboard.',
                'points' => ['A, CNAME, MX and TXT records', 'Connect any website or email', 'Changes in a few clicks'],
                'cta' => 'Search Your Domain', 'href' => '#cmds-domain-search'],
            ['slug' => 'lock', 'label' => '02 / DOMAIN LOCK', 'title' => 'Your name stays yours.',
                'text' => 'Domain lock prevents unauthorised transfers, and you can unlock your domain yourself whenever you need to.',
                'points' => ['Free registrar lock', 'Privacy protection available', 'Status alerts on important changes'],
                'cta' => 'Transfer to CloudMate', 'href' => '#cmds-domain-transfer'],
            ['slug' => 'renew', 'label' => '03 / AUTO-RENEWAL', 'title' => 'Never lose your domain',
                'text' => 'Turn on auto-renewal and your domain renews before it expires.',
                'points' => ['Automatic renewals', 'Renewal reminders'],
                'cta' => 'See Domain Prices', 'href' => '#cmds-domain-pricing'],
            ['slug' => 'email', 'label' => '04 / EMAIL FORWARDING', 'title' => 'Professional email, instantly',
                'text' => 'Forward hello@yourbusiness.in to the inbox you already use.',
                'points' => ['Free email forwarding', 'Use any existing inbox'],
                'cta' => 'Talk to Our Team', 'href' => 'mailto:' . $supportEmail],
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

];
