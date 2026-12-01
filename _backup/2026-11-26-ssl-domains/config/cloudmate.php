<?php

/*
| CloudMate site settings: plans, prices and links used across the pages.
| Edit prices here rather than in the Blade templates.
|
| After changing this file on a server that caches config, run:
|     php artisan config:clear
*/

$supportEmail = 'support@cloudmate.in';

return [

    // Public address of the live site. Canonical links, the sitemap and social
    // share tags always use it, whichever host serves the request.
    'site_url' => env('SITE_URL', 'https://cloudmate.in'),

    // Support phone number (shown on pages and in search-engine structured data).
    'support_phone' => '+91 94610 43473',

    // Support address used for every "email us" link and enquiry on the site.
    'support_email' => $supportEmail,

    // CloudMate client area (billing system): checkout fallback and domain search.
    'client_area_url' => 'https://host.cloudmate.in/',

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
                'yearly_price' => 42348, // yearly total, shown when "Yearly" is selected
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
        'cloud' => [
            [
                'key' => 'starter',
                'name' => 'Cloud Starter',
                'description' => 'For small businesses and growing websites.',
                'monthly' => 699,
                'cpu' => 2,
                'ram' => 4,
                'storage' => 60,
                'bandwidth' => 2,
                'icon' => 'fa-solid fa-cloud',
                'ribbon' => '',
            ],
            [
                'key' => 'business',
                'name' => 'Cloud Business',
                'description' => 'For established businesses and online stores.',
                'monthly' => 1299,
                'cpu' => 4,
                'ram' => 8,
                'storage' => 120,
                'bandwidth' => 4,
                'icon' => 'fa-solid fa-briefcase',
                'ribbon' => 'MOST POPULAR',
            ],
            [
                'key' => 'pro',
                'name' => 'Cloud Pro',
                'description' => 'For demanding applications and high-traffic sites.',
                'monthly' => 2499,
                'cpu' => 8,
                'ram' => 16,
                'storage' => 240,
                'bandwidth' => 8,
                'icon' => 'fa-solid fa-bolt',
                'ribbon' => 'HIGH PERFORMANCE',
            ],
            [
                'key' => 'enterprise',
                'name' => 'Cloud Enterprise',
                'description' => 'For large-scale and resource-intensive workloads.',
                'monthly' => 4899,
                'cpu' => 16,
                'ram' => 32,
                'storage' => 480,
                'bandwidth' => 16,
                'icon' => 'fa-solid fa-layer-group',
                'ribbon' => 'BUILT FOR SCALE',
            ],
        ],

        // VPS hosting page. Checkout links come from vps_checkout_urls below.
        'vps' => [
            ['key' => 'starter', 'name' => 'VPS Starter', 'icon' => 'layers', 'popular' => false, 'ribbon' => '', 'description' => 'Ideal for small projects and testing.', 'price' => 499, 'yearly_price' => 399.20, 'cpu' => '1 vCPU', 'ram' => '2 GB', 'storage' => '50 GB', 'bandwidth' => '1 TB'],
            ['key' => 'business', 'name' => 'VPS Business', 'icon' => 'layers', 'popular' => true, 'ribbon' => 'MOST POPULAR', 'description' => 'A perfect fit for growing businesses.', 'price' => 899, 'yearly_price' => 719.20, 'cpu' => '2 vCPU', 'ram' => '4 GB', 'storage' => '100 GB', 'bandwidth' => '2 TB'],
            ['key' => 'pro', 'name' => 'VPS Pro', 'icon' => 'server', 'popular' => false, 'ribbon' => 'HIGH PERFORMANCE', 'description' => 'For high-traffic sites and applications.', 'price' => 1699, 'yearly_price' => 1359.20, 'cpu' => '4 vCPU', 'ram' => '8 GB', 'storage' => '200 GB', 'bandwidth' => '4 TB'],
            ['key' => 'elite', 'name' => 'VPS Elite', 'icon' => 'server', 'popular' => false, 'ribbon' => 'BUILT FOR SCALE', 'description' => 'Maximum resources for demanding workloads.', 'price' => 3299, 'yearly_price' => 2639.20, 'cpu' => '8 vCPU', 'ram' => '16 GB', 'storage' => '400 GB', 'bandwidth' => '8 TB'],
        ],

        // Reseller hosting page.
        'reseller' => [
            [
                'key' => 'starter',
                'name' => 'Starter',
                'description' => 'A great start for new resellers.',
                'monthly' => 749,
                'accounts' => 10,
                'storage' => '50 GB',
                'bandwidth' => '500 GB',
                'icon' => 'fa-solid fa-rocket',
                'popular' => false,
            ],
            [
                'key' => 'growth',
                'name' => 'Growth',
                'description' => 'More resources for growing businesses.',
                'monthly' => 1499,
                'accounts' => 25,
                'storage' => '150 GB',
                'bandwidth' => '1.5 TB',
                'icon' => 'fa-solid fa-chart-simple',
                'popular' => false,
            ],
            [
                'key' => 'business',
                'name' => 'Business',
                'description' => 'The ideal plan for serious resellers.',
                'monthly' => 2499,
                'accounts' => 50,
                'storage' => '300 GB',
                'bandwidth' => '3 TB',
                'icon' => 'fa-solid fa-layer-group',
                'popular' => true,
            ],
            [
                'key' => 'enterprise',
                'name' => 'Enterprise',
                'description' => 'Maximum power and flexibility.',
                'monthly' => 4999,
                'accounts' => 100,
                'storage' => '600 GB',
                'bandwidth' => '6 TB',
                'icon' => 'fa-regular fa-gem',
                'popular' => false,
            ],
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

    // Domain extensions and yearly prices shown in the home page hero search.
    'domain_prices' => [
        ['.com', '₹899/yr'],
        ['.in', '₹499/yr'],
        ['.co.in', '₹399/yr'],
        ['.org', '₹999/yr'],
        ['.net', '₹1,199/yr'],
    ],

    // Trustpilot summary shown in the hero and testimonials sections.
    'trustpilot' => [
        'url' => 'https://www.trustpilot.com/review/cloudmate.in',
        'rating' => '4.1/5',
        'review_count' => 28,
    ],

    /*
    | VPS checkout links per plan key and billing period, for example:
    |     'starter' => ['monthly' => 'https://...', 'yearly' => 'https://...'],
    | Plans without a link fall back to an enquiry email.
    */
    'vps_checkout_urls' => [],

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
                'Illustrative Monthly Estimate: {monthly}',
                'Illustrative Billing Total: {total}',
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
                'Illustrative monthly estimate: {monthly}',
                'Illustrative billing total: {total}',
                '',
                'Please confirm resource availability, final pricing, applicable taxes and deployment details.',
                '',
                'Thank you.',
            ],
        ],
    ],

    // Shows the promotional banner at the top of the shared hosting page.
    'shared_hosting_promo_active' => false,

];
