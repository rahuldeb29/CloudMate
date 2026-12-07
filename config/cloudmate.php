<?php

/*
| CloudMate site settings: plans, prices and links used across the pages.
| Edit prices here rather than in the Blade templates.
|
| After changing this file on a server that caches config, run:
|     php artisan config:clear
*/

$supportEmail = 'support@cloudmate.in';

/*
| Domain extensions on the Domains page: "starting at" prices in ₹ per year,
| copied from https://www.cloudmate.in/domains (26 Nov 2026).
| [extension, short description, starting price, popular?, type (Generic / Country / Niche)]
| The first five also appear as price pills in the home page hero search.
*/
$domains = [
    ['.com', 'The most popular and professional extension for any kind of website.', 1043.12, true, 'Generic'],
    ['.in', 'India\'s top-level domain. Show customers you are based in India.', 876.03, true, 'Country'],
    ['.net', 'Grow your network, and your business, with a .net domain.', 910, false, 'Generic'],
    ['.org', 'Brand your site as an organisation for the greater good.', 1095.04, false, 'Generic'],
    ['.tech', 'Show you are at the forefront of today\'s tech scene.', 910, false, 'Niche'],
    ['.me', 'Get personal. Show visitors what you are all about.', 376.66, false, 'Niche'],
    ['.eu', 'Europe\'s top-level domain, for reaching customers in the EU.', 674.02, false, 'Country'],
    ['.us', 'America\'s top-level domain, for reaching customers in the US.', 1055.39, false, 'Country'],
];

// ₹ price text: whole rupees stay whole, otherwise two decimals (₹910, ₹1,043.12).
$inr = fn(float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);

return [

    // Public address of the live site. Canonical links, the sitemap and social
    // share tags always use it, whichever host serves the request.
    'site_url' => env('SITE_URL', 'https://www.cloudmate.in'),

    // Support phone number (shown on pages and in search-engine structured data).
    'support_phone' => '+91 94610 43473',

    // Support address used for every "email us" link and enquiry on the site.
    'support_email' => $supportEmail,

    // CloudMate client area (billing system): checkout fallback and domain search.
    'client_area_url' => 'https://host.cloudmate.in/',

    // Company and contact details (from www.cloudmate.in/about and /contact).
    'company' => [
        'parent' => 'LHY Technologies',
        'parent_url' => 'https://lhytechnologies.com/',
        'since' => 2020,
        'address' => ['Floor 3, 313, Okay Plus, Sunder Singh Bhandari Nagar', 'Ganesh Nagar, Big Benn, Jaipur', 'Jaipur Nagar Nigam Area, Rajasthan 302019'],
        // Office pin on Google Maps (LHY Technologies): the contact page map and its directions link.
        'map' => [
            'query' => 'LHY Technologies, Okay Plus, Sunder Singh Bhandari Nagar, Jaipur 302019',
            'lat' => 26.8912013,
            'lng' => 75.7726238,
            'place_url' => 'https://www.google.com/maps/place/LHY+Technologies/@26.8912013,75.7726238,17z/data=!4m6!3m5!1s0x396db54f132fdc6d:0xef82ef2948b114f9!8m2!3d26.8912013!4d75.7726238!16s%2Fg%2F11t2cnr_gj',
        ],
        'office_hours' => 'Monday to Friday, 10:00 AM to 5:00 PM IST',
        'ticket_hours' => '24x7, 365 days',
        'linkedin' => 'https://www.linkedin.com/company/cloudmate-softwares/',
        'facebook' => 'https://www.facebook.com/cloudmatesoftwares',
        'careers_url' => 'https://lhytechnologies.com/careers/',
        'community_url' => 'https://community.lhytechnologies.com/',
        'legal' => [
            'Terms' => 'https://lhytechnologies.com/terms-and-conditions/',
            'Privacy Policy' => 'https://lhytechnologies.com/privacy-policy/',
            'System Policies' => 'https://lhytechnologies.com/system-policies/',
            'Legal Notice' => 'https://lhytechnologies.com/legal-notice/',
        ],
        'status_url' => 'https://status.cloudmate.in',
    ],

    // Client-area links in the site footer (same URLs as the live cloudmate.in footer).
    'footer_links' => [
        'login' => 'https://host.cloudmate.in/clientarea.php',
        'services' => 'https://host.cloudmate.in/clientarea.php?action=services',
        'invoices' => 'https://host.cloudmate.in/clientarea.php?action=invoices',
        'register' => 'https://host.cloudmate.in/register.php',
        'whois' => 'https://host.cloudmate.in/index.php?m=whois',
        'speed_test' => 'https://host.cloudmate.in/internetspeed.php',
        'affiliates' => 'https://host.cloudmate.in/affiliates.php',
    ],

    /*
    | Hosting plans, one list per page. Verify prices against the live
    | billing system before publishing.
    */
    'plans' => [

        // Home page pricing section (components/pricing.blade.php).
        'home' => [
            [
                'key' => 'basic',
                'name' => 'Basic Plan',
                'tagline' => 'When you just need a web presence.',
                'price' => '1,319',
                'yearly_price' => 13216, // yearly total, shown when "Yearly" is selected
                'popular' => false,
                'button' => 'Choose Basic',
                'groups' => [
                    'Top Features' => [
                        ['1 Website', 'Host one website on this hosting plan.'],
                        ['10 GB Storage', '10 GB of storage for your website files, images, databases, and other content.'],
                        ['Shared Hosting', 'Your website is hosted on a shared hosting environment.'],
                        ['2 Email Addresses', 'Create up to 2 email addresses using your domain name.'],
                        ['Managed Services', 'CloudMate handles essential hosting management and maintenance for you.'],
                    ],
                    'Website Builder Available' => [
                        ['WordPress Integration', 'Connect and manage your WordPress website with CloudMate hosting.'],
                        ['Drag and Drop Functionality', 'Build pages using an easy drag-and-drop website builder.'],
                        ['AI-Driven Templates', 'Use pre-designed templates powered by AI to create websites faster.'],
                    ],
                    'Also Includes' => [
                        ['Free Domain – 1 year', 'Get a free domain registration for the first year.'],
                        ['Free SSL Certificate', 'Free SSL certificate to secure your website with HTTPS.'],
                    ],
                ],
            ],
            [
                'key' => 'advanced',
                'name' => 'Advanced Plan',
                'tagline' => 'For those running multiple sites.',
                'price' => '4,287',
                'yearly_price' => 51448, // yearly total, shown when "Yearly" is selected
                'popular' => true,
                'button' => 'Choose Advanced',
                'groups' => [
                    'Top Features' => [
                        ['Unlimited Websites', 'The number of websites you can host on this hosting plan.'],
                        ['100 GB Storage', '100 GB of storage for your website files, images, databases, emails, and other content.'],
                        ['Shared Hosting', 'Your websites are hosted on a shared server environment alongside other customers.'],
                        ['20 Email Addresses', 'Create up to 20 professional email addresses using your domain names.'],
                        ['Managed Services', 'CloudMate handles essential hosting management and maintenance so you can focus on your website.'],
                        ['24/7 Customer Support', 'Get access to customer support 24 hours a day, 7 days a week.'],
                    ],
                    'Website Builder Available' => [
                        ['WordPress Integration', 'Connect and manage WordPress websites with your CloudMate hosting plan.'],
                        ['Drag and Drop Functionality', 'Build and customize your website easily using a visual drag-and-drop editor.'],
                        ['AI-Driven Templates', 'Use AI-powered website templates to create and launch your website faster.'],
                    ],
                    'Also Includes' => [
                        ['Free Domain – 1 year', 'Get a domain name included with your hosting plan at no additional cost for the first year.'],
                        ['Free RapidSSL Wildcard SSL', 'A Wildcard SSL certificate helps secure your main domain and its subdomains with HTTPS.'],
                    ],
                ],
            ],
            [
                'key' => 'enterprise',
                'name' => 'Enterprise Plan',
                'tagline' => 'With added privacy and security features.',
                'price' => null,
                'popular' => false,
                'button' => 'Choose Enterprise',
                'groups' => [
                    'Top Features' => [
                        ['Unlimited Websites', 'Host multiple websites without being limited to a fixed number of websites.'],
                        ['Unlimited Scalable SSD Storage', 'Scalable SSD storage that can grow with your website and application needs.'],
                        ['Public Cloud Instances', 'Access publicly available cloud computing instances for hosting websites and applications.'],
                        ['Unlimited Email Addresses', 'Create and manage as many professional email addresses as your hosting plan supports.'],
                        ['Managed Services', 'CloudMate handles essential server management and maintenance for you.'],
                        ['24/7 Customer Support', 'Get access to customer support 24 hours a day, 7 days a week.'],
                    ],
                    'Website Builder Available' => [
                        ['WordPress Integration', 'Connect and manage WordPress websites with your CloudMate hosting plan.'],
                        ['Drag and Drop Functionality', 'Build and customize your website easily using a visual drag-and-drop editor.'],
                        ['AI-Driven Templates', 'Use AI-powered website templates to create and launch your website faster.'],
                    ],
                    'Also Includes' => [
                        ['Free Domain – 1 year', 'Get a domain name included with your hosting plan at no additional cost for the first year.'],
                        ['Dedicated IPv4 and IPv6 Address', 'Get a dedicated IPv4 and IPv6 address assigned to your hosting environment.'],
                        ['Free RapidSSL SSL Certificate', 'A free SSL certificate helps encrypt your website traffic and secure connections using HTTPS.'],
                        ['Daily Backup', 'Your website and important data are automatically backed up daily for easier recovery.'],
                    ],
                ],
            ],
            [
                'key' => 'premium',
                'name' => 'Premium Plan',
                'tagline' => 'Get more power with optimized web resources.',
                'price' => null,
                'popular' => false,
                'button' => 'Choose Premium',
                'groups' => [
                    'Top Features' => [
                        ['Unlimited Websites', 'Host as many websites as your available server resources can support.'],
                        ['Unlimited Scalable SSD Storage', 'Flexible SSD storage that can scale with your website and application needs.'],
                        ['Bare Metal Cloud', 'Dedicated physical server hardware providing maximum control and performance.'],
                        ['Unlimited Email Addresses', 'Create and manage as many professional email accounts as your business requires.'],
                        ['Managed Services', 'CloudMate handles server and hosting management so you can focus on your business.'],
                        ['24/7 Customer Support', 'Get assistance from the CloudMate support team whenever you need help.'],
                    ],
                    'Website Builder Available' => [
                        ['WordPress Integration', 'Connect and manage your WordPress website with your hosting environment.'],
                        ['Drag and Drop Functionality', 'Build pages visually by adding, moving and arranging website elements without coding.'],
                        ['AI-Driven Templates', 'Use AI-assisted website templates to create and customize your website faster.'],
                    ],
                    'Also Includes' => [
                        ['Free Domain – 1 year', 'Register a new eligible domain at no additional cost for the first year.'],
                        ['Dedicated IPv4 and IPv6 Subnet', 'Dedicated IPv4 and IPv6 networking addresses for your hosting environment.'],
                        ['CDN Integration', 'Connect your website to a CDN to improve content delivery and performance for visitors.'],
                        ['Daily Backup', 'Automatic daily copies of your website and hosting data for recovery when needed.'],
                    ],
                ],
            ],
        ],

        // Shared hosting page.
        'shared' => [
            ['key' => 'bronze', 'name' => 'Bronze', 'price' => '70.80', 'websites' => '3', 'storage' => '10 GB', 'resources' => '2 GB RAM + 1 Core', 'mailboxes' => '3', 'popular' => false, 'description' => 'A great place to launch your first websites.'],
            ['key' => 'ecommerce', 'name' => 'E-Commerce', 'price' => '141.60', 'websites' => '8', 'storage' => '20 GB', 'resources' => '2 GB RAM + 1 Core', 'mailboxes' => '5', 'popular' => true, 'description' => 'More room for growing sites and stores.'],
            ['key' => 'elite', 'name' => 'Elite', 'price' => '188.80', 'websites' => '15', 'storage' => '40 GB', 'resources' => '2 GB RAM + 1 Core', 'mailboxes' => '10', 'popular' => false, 'description' => 'For multiple websites and bigger projects.'],
            ['key' => 'alpha', 'name' => 'Alpha', 'price' => '283.20', 'websites' => 'Unlimited', 'storage' => 'Unlimited', 'resources' => '2 GB RAM + 1 Core', 'mailboxes' => 'Unlimited', 'popular' => false, 'description' => 'Flexible hosting for ambitious projects.'],
        ],

        // WordPress hosting page. 'price' = per-month price billed yearly, 'yearly' = yearly total.
        'wordpress' => [
            ['name' => 'Starter', 'price' => '149', 'yearly' => '1,788', 'popular' => false, 'icon' => 'fa-layer-group', 'description' => 'Perfect for personal websites and small businesses.', 'features' => ['1 WordPress Website', '10 GB NVMe SSD storage', 'Unmetered bandwidth', 'Free SSL certificate', 'Daily backups', '24/7 expert support']],
            ['name' => 'Business', 'price' => '299', 'yearly' => '3,588', 'popular' => true, 'icon' => 'fa-briefcase', 'description' => 'Ideal for growing businesses and professional websites.', 'features' => ['Up to 5 WordPress websites', '50 GB NVMe SSD storage', 'Unmetered bandwidth', 'Free SSL & daily backups', 'Free website migration', 'Priority support']],
            ['name' => 'WooCommerce', 'price' => '599', 'yearly' => '7,188', 'popular' => false, 'icon' => 'fa-cart-shopping', 'description' => 'Built for online stores and e-commerce businesses.', 'features' => ['Up to 10 WordPress websites', '100 GB NVMe SSD storage', 'WooCommerce optimized', 'Higher server resources', 'Free SSL, backups & migration', 'Priority support']],
            ['name' => 'Scale', 'price' => '1,199', 'yearly' => '14,388', 'popular' => false, 'icon' => 'fa-layer-group', 'description' => 'For high-traffic websites, agencies and multiple stores.', 'features' => ['Up to 25 WordPress websites', '250 GB NVMe SSD storage', 'Higher performance resources', 'Staging environment', 'Free SSL, backups & migration', 'VIP support']],
        ],

        // Cloud hosting page.
        // Cloud hosting page: CS-1 to CS-4 from www.cloudmate.in/cloud (same plans as the Cloud Servers page).
        // Monthly prices in rupees, including 18% GST for Indian customers. bandwidth = monthly traffic (TB).
        'cloud' => [
            [
                'key' => 'starter',
                'name' => 'CS-1',
                'description' => 'For small businesses and growing websites.',
                'monthly' => 944.00,
                'cpu' => 2,
                'ram' => 4,
                'storage' => 40,
                'bandwidth' => 20,
                'icon' => 'fa-solid fa-cloud',
                'ribbon' => '',
            ],
            [
                'key' => 'business',
                'name' => 'CS-2',
                'description' => 'For established businesses and online stores.',
                'monthly' => 1321.60,
                'cpu' => 2,
                'ram' => 4,
                'storage' => 80,
                'bandwidth' => 20,
                'icon' => 'fa-solid fa-briefcase',
                'ribbon' => 'MOST POPULAR',
            ],
            [
                'key' => 'pro',
                'name' => 'CS-3',
                'description' => 'For demanding applications and high-traffic sites.',
                'monthly' => 2643.20,
                'cpu' => 4,
                'ram' => 8,
                'storage' => 160,
                'bandwidth' => 20,
                'icon' => 'fa-solid fa-bolt',
                'ribbon' => 'HIGH PERFORMANCE',
            ],
            [
                'key' => 'enterprise',
                'name' => 'CS-4',
                'description' => 'For large-scale and resource-intensive workloads.',
                'monthly' => 4248.00,
                'cpu' => 8,
                'ram' => 16,
                'storage' => 320,
                'bandwidth' => 20,
                'icon' => 'fa-solid fa-layer-group',
                'ribbon' => 'BUILT FOR SCALE',
            ],
        ],

        /*
        | VPS hosting page: the self-managed "Regular" plans from www.cloudmate.in/vps,
        | checked against the client-area store (host.cloudmate.in) on 3 Dec 2026.
        | price = rupees a month, including 18% GST for Indian customers.
        | pid = client-area product id; the Order button opens cart.php?a=add&pid=<pid>
        |       (see vps_order_url below). The billing period is chosen in the cart.
        | Where the live page and the store differ, the store's figure is used
        | (RG-VPS5 traffic: the store says Unmetered).
        | Server locations (flags on the cards and in the table): vps_locations below.
        */
        'vps' => [
            ['key' => 'rg-vps1', 'name' => 'RG-VPS1', 'pid' => 302, 'icon' => 'layers', 'popular' => false, 'ribbon' => '', 'description' => 'Test instance for learning and trying ideas out.', 'price' => 472.00, 'cpu' => '1 vCore', 'ram' => '512 MB', 'storage' => '10 GB', 'uplink' => '50 Mbps', 'traffic' => '1 TB'],
            ['key' => 'rg-vps2', 'name' => 'RG-VPS2', 'pid' => 303, 'icon' => 'layers', 'popular' => false, 'ribbon' => '', 'description' => 'For a small website, bot or tool.', 'price' => 566.40, 'cpu' => '1 vCore', 'ram' => '1 GB', 'storage' => '20 GB', 'uplink' => '100 Mbps', 'traffic' => '2 TB'],
            ['key' => 'rg-vps3', 'name' => 'RG-VPS3', 'pid' => 304, 'icon' => 'layers', 'popular' => false, 'ribbon' => '', 'description' => 'More memory, less disk, same price.', 'price' => 566.40, 'cpu' => '1 vCore', 'ram' => '2 GB', 'storage' => '10 GB', 'uplink' => '100 Mbps', 'traffic' => '2 TB'],
            ['key' => 'rg-vps4', 'name' => 'RG-VPS4', 'pid' => 305, 'icon' => 'layers', 'popular' => true, 'ribbon' => 'RECOMMENDED', 'description' => 'For growing websites and online stores.', 'price' => 944.00, 'cpu' => '2 vCore', 'ram' => '4 GB', 'storage' => '40 GB', 'uplink' => '250 Mbps', 'traffic' => '5 TB'],
            ['key' => 'rg-vps5', 'name' => 'RG-VPS5', 'pid' => 306, 'icon' => 'server', 'popular' => false, 'ribbon' => '', 'description' => 'For busy stores, apps and databases.', 'price' => 1510.40, 'cpu' => '4 vCore', 'ram' => '8 GB', 'storage' => '80 GB', 'uplink' => '500 Mbps', 'traffic' => 'Unmetered'],
            ['key' => 'rg-vps6', 'name' => 'RG-VPS6', 'pid' => 307, 'icon' => 'server', 'popular' => false, 'ribbon' => '', 'description' => 'For memory-hungry applications.', 'price' => 2265.60, 'cpu' => '4 vCore', 'ram' => '16 GB', 'storage' => '160 GB', 'uplink' => '1 Gbps', 'traffic' => 'Unmetered'],
            ['key' => 'rg-vps7', 'name' => 'RG-VPS7', 'pid' => 308, 'icon' => 'server', 'popular' => false, 'ribbon' => '', 'description' => 'For CPU-heavy workloads and builds.', 'price' => 3020.80, 'cpu' => '8 vCore', 'ram' => '16 GB', 'storage' => '320 GB', 'uplink' => '1 Gbps', 'traffic' => 'Unmetered'],
            ['key' => 'rg-vps8', 'name' => 'RG-VPS8', 'pid' => 309, 'icon' => 'server', 'popular' => false, 'ribbon' => '', 'description' => 'For the heaviest workloads.', 'price' => 6041.60, 'cpu' => '8 vCore', 'ram' => '32 GB', 'storage' => '640 GB', 'uplink' => '2 Gbps', 'traffic' => 'Unmetered'],
        ],

        // Reseller hosting page: R1-R4 from www.cloudmate.in/reseller-hosting.
        // Monthly prices in rupees, including 18% GST for Indian customers.
        // Order links: reseller_checkout_urls below.
        'reseller' => [
            ['key' => 'starter', 'name' => 'R1 HDD', 'description' => '40 cPanel accounts on HDD storage.', 'monthly' => 708, 'accounts' => '40', 'storage' => 'Unlimited HDD', 'resources' => '1 GB RAM + 1 Core', 'icon' => 'fa-solid fa-rocket', 'popular' => false],
            ['key' => 'growth', 'name' => 'R2 HDD', 'description' => 'Unlimited cPanel accounts on HDD storage.', 'monthly' => 1416, 'accounts' => 'Unlimited', 'storage' => 'Unlimited HDD', 'resources' => '1 GB RAM + 1 Core', 'icon' => 'fa-solid fa-chart-simple', 'popular' => false],
            ['key' => 'business', 'name' => 'R3 SSD', 'description' => '40 cPanel accounts on fast SSD storage.', 'monthly' => 944, 'accounts' => '40', 'storage' => 'Unlimited SSD', 'resources' => '2 GB RAM + 1 Core', 'icon' => 'fa-solid fa-layer-group', 'popular' => true],
            ['key' => 'enterprise', 'name' => 'R4 SSD', 'description' => 'Unlimited cPanel accounts on fast SSD storage.', 'monthly' => 1652, 'accounts' => 'Unlimited', 'storage' => 'Unlimited SSD', 'resources' => '2 GB RAM + 1 Core', 'icon' => 'fa-regular fa-gem', 'popular' => false],
        ],

        // Dedicated server page: [id, processor, "cores / threads @ clock", RAM (GB), storage, storage type, brand, monthly price (₹)]
        'dedicated' => [
            ['ECG-73V3', 'Intel Xeon E5-2673v3', '10C / 20T @ 2.4 GHz', 32, '2 × 480 GB SATA SSD', 'sata', 'intel', 6500],
            ['EEG-70V3', 'Dual Intel Xeon E5-2670v3', '24C / 48T @ 2.3 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 9400],
            ['ECG-I5', 'Intel Core i5-12400', '6C / 12T @ 2.5 GHz', 32, '2 × 1 TB NVMe SSD', 'nvme', 'intel', 9600],
            ['ICG-RZ5', 'AMD Ryzen 5 5600G', '6C / 12T @ 3.9 GHz', 32, '2 × 1 TB NVMe SSD', 'nvme', 'amd', 9700],
            ['EEG-80V4', 'Dual Intel Xeon E5-2680v4', '28C / 56T @ 2.4 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 9800],
            ['EEG-99V4', 'Dual Intel Xeon E5-2699v4', '44C / 88T @ 2.2 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 11100],
            ['HCG-RZ9', 'AMD Ryzen 9 5950X', '16C / 32T @ 3.4 GHz', 32, '2 × 1 TB NVMe SSD', 'nvme', 'amd', 12900],
            ['EEG-PT68', 'Dual Intel Platinum 8168', '48C / 96T @ 2.7 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 15400],
            ['EEG-GD50', 'Dual Intel Xeon Gold 6150', '36C / 72T @ 2.7 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 17800],
            ['EEG-PT76', 'Dual Intel Platinum 8176', '56C / 112T @ 2.1 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'intel', 17800],
            ['IEG-EP7542', 'AMD EPYC 7542', '32C / 64T @ 2.9 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'amd', 31200],
            ['IEG-EP7742', 'AMD EPYC 7742', '64C / 128T @ 2.25 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'amd', 34300],
            ['EEG-EP7313', 'AMD EPYC 7313', '16C / 32T @ 3.0 GHz', 64, '2 × 480 GB SATA SSD', 'sata', 'amd', 34600],
            ['HEG-EP7542', 'Dual AMD EPYC 7542', '64C / 128T @ 2.9 GHz', 128, '2 × 480 GB SATA SSD', 'sata', 'amd', 40300],
            ['HEG-EP7742', 'Dual AMD EPYC 7742', '128C / 256T @ 2.25 GHz', 128, '2 × 480 GB SATA SSD', 'sata', 'amd', 45800],
            ['HEG-EP7763', 'Dual AMD EPYC 7763', '128C / 256T @ 2.45 GHz', 128, '2 × 480 GB SATA SSD', 'sata', 'amd', 53200],
        ],
    ],

    // Domains page: full extension list (see $domains at the top of this file).
    /*
    | Cloud servers page (from www.cloudmate.in/cloud, unmanaged "High Performance Instance").
    | Monthly prices in rupees, including 18% GST for Indian customers.
    | 'pid' is the product id in the client area: cart.php?a=add&pid=...
    */
    'cloud_servers' => [
        'plans' => [
            ['name' => 'CS-1', 'cpu' => '2 vCore @ 2.4 GHz', 'ram' => '4 GB DDR4', 'storage' => '40 GB NVMe SSD', 'price' => 944.00, 'pid' => 311],
            ['name' => 'CS-2', 'cpu' => '2 vCore @ 2.4 GHz', 'ram' => '4 GB DDR4', 'storage' => '80 GB NVMe SSD', 'price' => 1321.60, 'pid' => 312],
            ['name' => 'CS-3', 'cpu' => '4 vCore @ 2.4 GHz', 'ram' => '8 GB DDR4', 'storage' => '160 GB NVMe SSD', 'price' => 2643.20, 'pid' => 313],
            ['name' => 'CS-4', 'cpu' => '8 vCore @ 2.4 GHz', 'ram' => '16 GB DDR4', 'storage' => '320 GB NVMe SSD', 'price' => 4248.00, 'pid' => 314],
        ],
        // Included with every cloud server: [icon, value, label]
        'included' => [
            ['fa-solid fa-gauge-high', '1210', 'Single-core benchmark'],
            ['fa-solid fa-hard-drive', '1.5 GB/s', 'NVMe disk speed'],
            ['fa-solid fa-network-wired', '1 Gbps', 'Guaranteed port'],
            ['fa-solid fa-tower-broadcast', '10 Gbps', 'Shared uplink'],
            ['fa-solid fa-right-left', '20 TB', 'Monthly traffic'],
            ['fa-solid fa-location-crosshairs', '1 IPv4', 'Upgradable up to 16'],
            ['fa-solid fa-globe', 'Free IPv6', 'Address and subnet'],
            ['fa-solid fa-shield-halved', 'DDoS', 'Protection included'],
        ],
        'uptime' => '99.99%',
    ],

    /*
    | Reseller plans page (from www.cloudmate.in/master-reseller and /alpha-reseller).
    | Monthly prices in rupees, including 18% GST for Indian customers.
    */
    'reseller_tiers' => [
        'master' => [
            ['name' => 'M1 HDD', 'tagline' => 'The smallest plan for starting reseller onboarding.', 'price' => 1062, 'pid' => 155, 'cpanel' => '50', 'whm' => '10', 'master_whm' => null, 'storage' => 'Unlimited HDD', 'resources' => '1 GB RAM + 1 Core'],
            ['name' => 'M2 HDD', 'tagline' => 'Best choice for getting unlimited cPanel accounts.', 'price' => 1770, 'pid' => 156, 'cpanel' => 'Unlimited', 'whm' => '20', 'master_whm' => null, 'storage' => 'Unlimited HDD', 'resources' => '1 GB RAM + 1 Core'],
            ['name' => 'M3 SSD', 'tagline' => 'Start reseller onboarding with 20x fast speed.', 'price' => 1416, 'pid' => 73, 'cpanel' => '50', 'whm' => '10', 'master_whm' => null, 'storage' => 'Unlimited SSD', 'resources' => '2 GB RAM + 1 Core'],
            ['name' => 'M4 SSD', 'tagline' => 'The premium pick for unlimited benefits.', 'price' => 2124, 'pid' => 34, 'cpanel' => 'Unlimited', 'whm' => '20', 'master_whm' => null, 'storage' => 'Unlimited SSD', 'resources' => '2 GB RAM + 1 Core'],
        ],
        'alpha' => [
            ['name' => 'A1 HDD', 'tagline' => 'The smallest plan for starting master reseller onboarding.', 'price' => 4720, 'pid' => 157, 'cpanel' => 'Unlimited', 'whm' => '100', 'master_whm' => '10', 'storage' => 'Unlimited HDD', 'resources' => '1 GB RAM + 1 Core'],
            ['name' => 'A2 SSD', 'tagline' => 'Start master reseller onboarding with 20x fast speed.', 'price' => 5900, 'pid' => 75, 'cpanel' => 'Unlimited', 'whm' => '100', 'master_whm' => '10', 'storage' => 'Unlimited SSD', 'resources' => '2 GB RAM + 1 Core'],
        ],
    ],

    'domains' => $domains,

    // Home page hero search: price pills for the first five extensions.
    'domain_prices' => array_map(
        fn(array $domain): array => [$domain[0], $inr($domain[2]) . '/yr'],
        array_slice($domains, 0, 5)
    ),

    /*
    | SSL certificates, copied from https://www.cloudmate.in/ssl (26 Nov 2026).
    | Prices are ₹ per year and INCLUDE 18% GST for Indian customers.
    | Order links: client_area_url + 'index.php/store/' + the path.
    |
    | 'ssl_catalogue': every certificate, grouped like the live page's tabs.
    |     [name, price, "from" price?, store path, brand, validation, coverage]
    | 'ssl': the four featured cards. Each points at a catalogue entry by store
    |     path, so prices are only written once (in the catalogue).
    */
    // Rows: [name, price, "from" price?, store path, brand, validation (DV/OV/EV), coverage]
    'ssl_catalogue' => [
        'dv' => [
            'label' => 'Domain Validated',
            'certificates' => [
                ['Comodo PositiveSSL', 723.94, false, 'dv-ssl-certificate/comodo-positivessl', 'Comodo', 'DV', 'Single domain'],
                ['Essential SSL Certificate (DV)', 1544.4, false, 'dv-ssl-certificate/essential-ssl-certificate-dv', 'Comodo', 'DV', 'Single domain'],
                ['Thawte SSL123', 3861, false, 'dv-ssl-certificate/thawte-ssl123', 'Thawte', 'DV', 'Single domain'],
                ['Comodo SSL Certificate (DV)', 5308.88, false, 'dv-ssl-certificate/comodo-ssl-certificate-dv', 'Comodo', 'DV', 'Single domain'],
                ['Sectigo SSL', 5308.88, false, 'dv-ssl-certificate/sectigo-ssl', 'Sectigo', 'DV', 'Single domain'],
                ['GeoTrust QuickSSL Premium', 5791.5, false, 'dv-ssl-certificate/geotrust-quickssl-premium-1', 'GeoTrust', 'DV', 'Single domain'],
                ['GeoTrust True BusinessID', 7915.05, false, 'dv-ssl-certificate/geotrust-true-businessid-1', 'GeoTrust', 'OV', 'Single domain'],
                ['Comodo Unified Communications Certificate', 9555.98, true, 'dv-ssl-certificate/comodo-unified-communications-certificate', 'Comodo', 'DV', 'Multiple domains'],
                ['Comodo Domain Validated UCC SSL', 9555.98, false, 'dv-ssl-certificate/comodo-domain-validated-ucc-ssl', 'Comodo', 'DV', 'Multiple domains'],
                ['Enterprise SSL', 26061.75, false, 'dv-ssl-certificate/enterprise-ssl', 'Comodo', 'OV', 'Single domain'],
                ['Enterprise SSL Pro', 67470.98, false, 'dv-ssl-certificate/enterprise-ssl-pro', 'Comodo', 'OV', 'Single domain'],
            ]
        ],
        'wildcard' => [
            'label' => 'Wildcard',
            'certificates' => [
                ['Comodo PositiveSSL Wildcard', 8011.58, false, 'wildcard-ssl-certificate/comodo-positivessl-wildcard', 'Comodo', 'DV', 'Domain + subdomains'],
                ['EssentialSSL Wildcard (DV)', 8590.73, false, 'wildcard-ssl-certificate/essentialssl-wildcard-dv', 'Comodo', 'DV', 'Domain + subdomains'],
                ['GeoTrust QuickSSL Premium SAN', 10617.75, false, 'wildcard-ssl-certificate/geotrust-quickssl-premium-san', 'GeoTrust', 'DV', 'Multiple domains'],
                ['Sectigo SSL Wildcard', 16891.88, false, 'wildcard-ssl-certificate/sectigo-ssl-wildcard', 'Sectigo', 'DV', 'Domain + subdomains'],
                ['Comodo Wildcard SSL Certificate (DV)', 17277.98, false, 'wildcard-ssl-certificate/comodo-wildcard-ssl-certificate-dv', 'Comodo', 'DV', 'Domain + subdomains'],
                ['Thawte SSL123 Wildcard', 20270.25, false, 'wildcard-ssl-certificate/thawte-ssl123-wildcard', 'Thawte', 'DV', 'Domain + subdomains'],
                ['GeoTrust QuickSSL Premium Wildcard', 20752.88, false, 'wildcard-ssl-certificate/geotrust-quickssl-premium-wildcard-1', 'GeoTrust', 'DV', 'Domain + subdomains'],
                ['Thawte SSL123 (FLEX)', 24141, false, 'wildcard-ssl-certificate/thawte-ssl123-flex', 'Thawte', 'DV', 'Domain + subdomains'],
                ['Thawte Wildcard SSL', 28860.98, false, 'wildcard-ssl-certificate/thawte-wildcard-ssl', 'Thawte', 'DV', 'Domain + subdomains'],
                ['GeoTrust True BusinessID Wildcard', 34652.48, false, 'wildcard-ssl-certificate/geotrust-true-businessid-wildcard', 'GeoTrust', 'OV', 'Domain + subdomains'],
                ['Enterprise SSL Pro Wildcard', 115733.48, false, 'wildcard-ssl-certificate/enterprise-ssl-pro-wildcard', 'Comodo', 'OV', 'Domain + subdomains'],
            ]
        ],
        'ov' => [
            'label' => 'Organisation Validated',
            'certificates' => [
                ['InstantSSL (OV)', 3378.38, false, 'organization-validated-ssl/instantssl-ov', 'Comodo', 'OV', 'Single domain'],
                ['InstantSSL Pro (OV)', 4633.2, false, 'organization-validated-ssl/instantssl-pro-ov', 'Comodo', 'OV', 'Single domain'],
                ['InstantSSL Premium (OV)', 7239.38, false, 'organization-validated-ssl/instantssl-premium-ov', 'Comodo', 'OV', 'Single domain'],
                ['GeoTrust True BusinessID (FLEX)', 7915.05, false, 'organization-validated-ssl/geotrust-true-businessid-flex', 'GeoTrust', 'OV', 'Single domain'],
                ['Thawte SSL Web Server (Flex)', 8011.58, false, 'organization-validated-ssl/thawte-ssl-web-server-flex', 'Thawte', 'OV', 'Single domain'],
                ['Sectigo OV SSL', 9266.4, false, 'organization-validated-ssl/sectigo-ov-ssl', 'Sectigo', 'OV', 'Single domain'],
                ['Elite SSL (OV)', 9555.98, false, 'organization-validated-ssl/elite-ssl-ov', 'Comodo', 'OV', 'Single domain'],
                ['InstantSSL Premium Wildcard (OV)', 14478.75, false, 'organization-validated-ssl/instantssl-premium-wildcard-ov', 'Comodo', 'OV', 'Domain + subdomains'],
                ['Comodo OV Unified Communications Wildcard', 26061.76, false, 'organization-validated-ssl/comodo-ov-unified-communications-wildcard', 'Comodo', 'OV', 'Multi-domain wildcard'],
                ['DigiCert Secure Site OV (FLEX)', 30810.78, false, 'organization-validated-ssl/digicert-secure-site-ov-flex', 'DigiCert', 'OV', 'Single domain'],
                ['Sectigo OV Wildcard SSL', 46235.48, false, 'organization-validated-ssl/sectigo-ov-wildcard-ssl', 'Sectigo', 'OV', 'Domain + subdomains'],
                ['Secure Site Pro SSL (FLEX)', 76833.9, false, 'organization-validated-ssl/secure-site-pro-ssl-flex', 'DigiCert', 'OV', 'Single domain'],
            ]
        ],
        'multi' => [
            'label' => 'Multi-Domain',
            'certificates' => [
                ['Sectigo Multi-Domain/UCC Wildcard (DV)', 26061.75, true, 'dv-ssl-certificate/sectigo-multi-domainucc-wildcard-dv', 'Sectigo', 'DV', 'Multi-domain wildcard'],
                ['Comodo PositiveSSL Multi-Domain', 1882.24, true, 'dv-ssl-certificate/comodo-positivessl-multi-domain', 'Comodo', 'DV', 'Multiple domains'],
                ['Sectigo SSL Multi-Domain/UCC', 9169.88, true, 'dv-ssl-certificate/sectigo-ssl-multi-domainucc', 'Sectigo', 'DV', 'Multiple domains'],
                ['GeoTrust True BusinessID Multi-Domain', 20849.4, true, 'dv-ssl-certificate/geotrust-true-businessid-multi-domain', 'GeoTrust', 'OV', 'Multiple domains'],
                ['Comodo PositiveSSL Multi-Domain Wildcard', 16409.25, false, 'wildcard-ssl-certificate/comodo-positivessl-multi-domain-wildcard', 'Comodo', 'DV', 'Multi-domain wildcard'],
                ['Thawte SSL Web Server Multi-Domain Wildcard', 44884.13, false, 'wildcard-ssl-certificate/thawte-ssl-web-server-multi-domain-wildcard', 'Thawte', 'DV', 'Multi-domain wildcard'],
                ['GeoTrust True BusinessID with Multi-Domain Wildcard', 45366.75, true, 'wildcard-ssl-certificate/geotrust-true-businessid-with-multi-domain-wildcard', 'GeoTrust', 'OV', 'Multi-domain wildcard'],
                ['Comodo Multi-Domain SSL (OV)', 9169.88, false, 'organization-validated-ssl/comodo-multi-domain-ssl-ov', 'Comodo', 'OV', 'Multiple domains'],
                ['Sectigo OV SSL Multi-Domain/UCC', 9169.88, false, 'organization-validated-ssl/sectigo-ov-ssl-multi-domainucc', 'Sectigo', 'OV', 'Multiple domains'],
                ['Comodo Multi-Domain Wildcard (OV)', 26061.75, false, 'organization-validated-ssl/comodo-multi-domain-wildcard-ov', 'Comodo', 'OV', 'Multi-domain wildcard'],
                ['Sectigo OV SSL Multi-Domain Wildcard', 26061.75, false, 'organization-validated-ssl/sectigo-ov-ssl-multi-domain-wildcard', 'Sectigo', 'OV', 'Multi-domain wildcard'],
                ['Comodo EV Multi-Domain', 23359.05, false, 'extended-validation-ssl/comodo-ev-multi-domain', 'Comodo', 'EV', 'Multiple domains'],
                ['Sectigo EV Multi-Domain/UCC', 23359.05, false, 'extended-validation-ssl/sectigo-ev-multi-domainucc', 'Sectigo', 'EV', 'Multiple domains'],
                ['Positive SSL EV Multi-Domain', 15830.1, false, 'extended-validation-ssl/positive-ssl-ev-multi-domain', 'Comodo', 'EV', 'Multiple domains'],
                ['GeoTrust True BusinessID w/ EV Multi-Domain', 33783.75, false, 'extended-validation-ssl/geotrust-true-businessid-w-ev-multi-domain', 'GeoTrust', 'EV', 'Multiple domains'],
                ['Enterprise SSL Pro with EV Multi-Domain', 270173.48, false, 'extended-validation-ssl/enterprise-ssl-pro-with-ev-multi-domain', 'Comodo', 'EV', 'Multiple domains'],
            ]
        ],
        'ev' => [
            'label' => 'Extended Validation',
            'certificates' => [
                ['PositiveSSL EV', 8687.25, false, 'extended-validation-ssl/positivessl-ev', 'Comodo', 'EV', 'Single domain'],
                ['Comodo EV SSL', 13416.98, false, 'extended-validation-ssl/comodo-ev-ssl', 'Comodo', 'EV', 'Single domain'],
                ['Sectigo EV SSL', 13416.98, false, 'extended-validation-ssl/sectigo-ev-ssl', 'Sectigo', 'EV', 'Single domain'],
                ['Thawte SSL Web Server with EV', 15444, false, 'extended-validation-ssl/thawte-ssl-web-server-with-ev', 'Thawte', 'EV', 'Single domain'],
                ['GeoTrust True BusinessID with EV', 15444, false, 'extended-validation-ssl/geotrust-true-businessid-with-ev', 'GeoTrust', 'EV', 'Single domain'],
                ['Thawte SSL Web Server with EV (FLEX)', 15444, false, 'extended-validation-ssl/thawte-ssl-web-server-with-ev-flex', 'Thawte', 'EV', 'Single domain'],
                ['GeoTrust True BusinessID with EV (FLEX)', 15444, false, 'extended-validation-ssl/geotrust-true-businessid-with-ev-flex', 'GeoTrust', 'EV', 'Single domain'],
                ['DigiCert Secure Site EV (FLEX)', 76833.9, false, 'extended-validation-ssl/digicert-secure-site-ev-flex', 'DigiCert', 'EV', 'Single domain'],
                ['Enterprise SSL Pro with EV', 103764.38, false, 'extended-validation-ssl/enterprise-ssl-pro-with-ev', 'Comodo', 'EV', 'Single domain'],
            ]
        ],
    ],

    'ssl' => [
        [
            'key' => 'standard',
            'product' => 'dv-ssl-certificate/comodo-positivessl',
            'validation' => 'DV',
            'popular' => true,
            'ribbon' => 'MOST POPULAR',
            'icon' => 'fa-solid fa-lock',
            'description' => 'Issued in minutes, with a dynamic site seal and unlimited server licensing.',
            'covers' => '1 domain + www',
            'issued' => 'In minutes',
            'company' => false,
            'best_for' => 'Blogs & small business sites'
        ],
        [
            'key' => 'wildcard',
            'product' => 'wildcard-ssl-certificate/comodo-positivessl-wildcard',
            'validation' => 'DV',
            'popular' => false,
            'ribbon' => 'ALL SUBDOMAINS',
            'icon' => 'fa-solid fa-asterisk',
            'description' => 'Secure your domain and all of its subdomains with one certificate.',
            'covers' => 'Domain + all subdomains',
            'issued' => 'In minutes',
            'company' => false,
            'best_for' => 'Sites with many subdomains'
        ],
        [
            'key' => 'business',
            'product' => 'organization-validated-ssl/instantssl-ov',
            'validation' => 'OV',
            'popular' => false,
            'ribbon' => 'VERIFIED BUSINESS',
            'icon' => 'fa-solid fa-building-shield',
            'description' => 'Verified business details in the certificate. Ideal for light e-commerce.',
            'covers' => '1 domain + www',
            'issued' => '1–3 business days',
            'company' => true,
            'best_for' => 'Business websites'
        ],
        [
            'key' => 'extended',
            'product' => 'extended-validation-ssl/positivessl-ev',
            'validation' => 'EV',
            'popular' => false,
            'ribbon' => 'HIGHEST ASSURANCE',
            'icon' => 'fa-solid fa-shield-halved',
            'description' => 'The strictest checks, for online stores, payments and financial services.',
            'covers' => '1 domain + www',
            'issued' => '3–7 business days',
            'company' => true,
            'best_for' => 'E-commerce & finance'
        ],
    ],

    // Trustpilot summary shown in the hero and testimonials sections.
    'trustpilot' => [
        'url' => 'https://www.trustpilot.com/review/cloudmate.in',
        'rating' => '4.1/5',
        'review_count' => 28,
    ],

    // VPS hosting page: order link for a plan's pid (plans.vps above), as on www.cloudmate.in/vps.
    'vps_order_url' => 'https://host.cloudmate.in/cart.php?a=add&pid=',

    // Where the VPS plans run, shown as flags: [flag file in public/assets/images/flags, name].
    // cloudmate.in shows these two for every Regular VPS plan.
    'vps_locations' => [['united-kingdom', 'United Kingdom'], ['france', 'France']],

    // Order links for the reseller and cloud hosting pages (client-area products from the live site).
    // The billing period is chosen in the client-area cart, so monthly and yearly use the same link.
    'reseller_checkout_urls' => [
        'starter' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=26', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=26'],
        'growth' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=27', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=27'],
        'business' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=74', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=74'],
        'enterprise' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=72', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=72'],
    ],
    // Home page plans: the links on www.cloudmate.in. Enterprise and Premium have no product
    // there (custom pricing), so plans without a link go to the contact page.
    'home_checkout_urls' => [
        'basic' => 'https://host.cloudmate.in/cart.php?a=add&pid=300',
        'advanced' => 'https://host.cloudmate.in/cart.php?a=add&pid=301',
    ],
    // Shared hosting: the same products the live site links to. The client-area product names,
    // prices and limits differ from this site's plans; align them before launch.
    'shared_hosting_checkout_urls' => [
        'bronze' => 'https://host.cloudmate.in/cart.php?a=add&pid=1',
        'ecommerce' => 'https://host.cloudmate.in/cart.php?a=add&pid=4',
        'elite' => 'https://host.cloudmate.in/cart.php?a=add&pid=38',
        'alpha' => 'https://host.cloudmate.in/cart.php?a=add&pid=39',
    ],
    'cloud_checkout_urls' => [
        'starter' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=311', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=311'],
        'business' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=312', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=312'],
        'pro' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=313', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=313'],
        'enterprise' => ['monthly' => 'https://host.cloudmate.in/cart.php?a=add&pid=314', 'yearly' => 'https://host.cloudmate.in/cart.php?a=add&pid=314'],
    ],

    // "Need help choosing a plan?" button on the shared hosting page.
    'contact_url' => 'https://host.cloudmate.in/',

    /*
    | Custom resource configurators (read by public/assets/js/pricing.js).
    | Rates are illustrative, in ₹ per month: replace them with actual
    | CloudMate resource prices. yearly_discount 0.20 = 20% off yearly.
    | Enquiry placeholders: {cpu} {ram} {storage} {bandwidth} {os}
    | {billing} {monthly} {total}
    */
    'configurators' => [
        // VPS page, "Build your own VPS" section.
        'vps' => [
            // Real VPS plans sold in the WHMCS store (same as cloudmate.in/vps).
            // The configurator picks the cheapest plan that meets the chosen
            // resources and links to its cart page. price = rupees per month before GST,
            // ram in GB, storage in GB, traffic = TB per month (null = unmetered).
            'store_plans' => [
                ['name' => 'RG-VPS1', 'pid' => 302, 'cpu' => 1, 'ram' => 0.5, 'storage' => 10, 'traffic' => 1, 'price' => 400],
                ['name' => 'RG-VPS2', 'pid' => 303, 'cpu' => 1, 'ram' => 1, 'storage' => 20, 'traffic' => 2, 'price' => 480],
                ['name' => 'RG-VPS3', 'pid' => 304, 'cpu' => 1, 'ram' => 2, 'storage' => 10, 'traffic' => 2, 'price' => 480],
                ['name' => 'RG-VPS4', 'pid' => 305, 'cpu' => 2, 'ram' => 4, 'storage' => 40, 'traffic' => 5, 'price' => 800],
                ['name' => 'RG-VPS5', 'pid' => 306, 'cpu' => 4, 'ram' => 8, 'storage' => 80, 'traffic' => 20, 'price' => 1280],
                ['name' => 'RG-VPS6', 'pid' => 307, 'cpu' => 4, 'ram' => 16, 'storage' => 160, 'traffic' => null, 'price' => 1920],
                ['name' => 'RG-VPS7', 'pid' => 308, 'cpu' => 8, 'ram' => 16, 'storage' => 320, 'traffic' => null, 'price' => 2560],
                ['name' => 'RG-VPS8', 'pid' => 309, 'cpu' => 8, 'ram' => 32, 'storage' => 640, 'traffic' => null, 'price' => 5120],
            ],
            'base_price' => 99,
            'cpu' => 150,
            'ram' => 75,
            'storage' => 1.5,
            'bandwidth' => 25,
            'yearly_discount' => 0.20,
            'enquiry_email' => $supportEmail,
            'enquiry_subject' => 'Custom VPS Hosting Enquiry',
            'enquiry_lines' => [
                'Hello CloudMate Team,',
                '',
                'I am interested in the following custom VPS configuration:',
                '',
                'Processor: {cpu} vCPU',
                'RAM: {ram} GB',
                'Storage: {storage} GB NVMe SSD',
                'Bandwidth: {bandwidth} TB',
                'Operating System: {os}',
                'Billing: {billing}',
                'Estimated Monthly Price: {monthly}',
                'Estimated Billing Total: {total}',
                '',
                'Please confirm availability, licensing charges, GST, final pricing and deployment details.',
                '',
                'Thank you.',
            ],
        ],

        // Cloud page: rates from the old cloud-hosting.js. The page has no
        // configurator section yet; these are kept ready for when it does.
        'cloud' => [
            'base_price' => 99,
            'cpu' => 100,
            'ram' => 60,
            'storage' => 2,
            'bandwidth' => 20,
            'yearly_discount' => 0.20,
            'enquiry_email' => $supportEmail,
            'enquiry_subject' => 'Custom Cloud Hosting Enquiry',
            'enquiry_lines' => [
                'Hello CloudMate Team,',
                '',
                'I am interested in the following cloud hosting configuration:',
                '',
                'Processor: {cpu} vCPU',
                'Memory: {ram} GB RAM',
                'Storage: {storage} GB NVMe SSD',
                'Bandwidth: {bandwidth} TB',
                'Billing: {billing}',
                '',
                'Estimated monthly price: {monthly}',
                'Estimated billing total: {total}',
                '',
                'Please confirm resource availability, final pricing, applicable taxes and deployment details.',
                '',
                'Thank you.',
            ],
        ],
    ],

    // Tawk.to live chat. Off by default, as on the live site (its snippet is commented out there).
    // Set TAWK_ENABLED=true in .env once someone is answering chats.
    'tawk' => [
        'enabled' => (bool) env('TAWK_ENABLED', false),
        'src' => 'https://embed.tawk.to/62f28a2737898912e9621877/1ga1mnblr',
    ],

    // Shows the promotional banner at the top of the shared hosting page.
    'shared_hosting_promo_active' => false,

];
