<?php

/*
| Hero image, trust strip and bento grid for the pages in products.php and service_pages.php.
| Images are drawn by resources/illustrations/gen_pages.py (public/assets/images/hero-*.webp).
|
| trust: four [icon, text].   bento: heading, text and four cards. Card art: see config/pages.php.
*/

$card = fn (string $label, string $title, string $text, array $points, array $cta, array $art): array => [
    'label' => $label, 'title' => $title, 'text' => $text, 'points' => $points, 'cta' => $cta[0],
    (str_starts_with($cta[1], '#') ? 'href' : 'route') => $cta[1], 'art' => $art,
];
$ticket = ['fa-solid fa-headset', '24x7 ticket support'];

$uk = [
    'image' => ['hero-vps-uk.webp', 'Choosing Derby, United Kingdom as the location for a new VPS'],
    'trust' => [['fa-solid fa-location-dot', 'Hosted in Derby, UK'], ['fa-solid fa-terminal', 'Full root access'], ['fa-solid fa-clock', '99.95% uptime guarantee'], $ticket],
    'popular' => 'RG-VPS5',
    'bento' => [['Why a UK VPS', 'A server near your visitors.', 'Pages load faster when the server is close to the people visiting.'], [
        $card('LOCATION', 'Hosted in Derby', 'Pick Derby at checkout, or Gravelines in France if more of your visitors are on the continent.', ['Derby, United Kingdom', 'Gravelines, France', 'Same price in both'], ['View Plans', '#cmco-product-plans'], ['panel', 'fa-solid fa-location-dot', 'Server location', ['fa-solid fa-server', 'RG-VPS4'], ['Derby, United Kingdom', '3.0 GHz vCores', 'IPv4 and IPv6'], 'Ready to deploy']),
        $card('HARDWARE', 'Memory and disk of your own', 'DDR4 memory and SSD storage, from a test server up to 8 vCores and 32 GB.', ['1 to 8 vCores at 3.0 GHz', 'Up to 640 GB SSD', 'Up to 2 Gbps uplink'], ['Compare All Plans', '#cmco-product-table'], ['details', 'fa-solid fa-server', 'RG-VPS8', [['vCPU', '8 cores'], ['Memory', '32 GB'], ['SSD', '640 GB']], 'fa-solid fa-circle-check', 'In stock']),
        $card('CONTROL', 'Run it your way', 'Root access to install and configure what you like.', ['Full root access', 'Free IPv6 subnet'], ['Order a Server', '#cmco-product-plans'], ['meter', 'Access', 'fa-solid fa-terminal', 'Root']),
        $card('OR LET US', 'Rather not run it?', 'Our team can set up, update and monitor it for you.', ['Setup and updates', 'Unlimited requests'], ['See Managed VPS', 'managed-vps'], ['chat', 'fa-solid fa-comment', 'Can you manage it?', 'fa-solid fa-headset', 'Yes, we can.']),
    ]],
];

$city = [
    'image' => ['hero-city-hosting.webp', 'cPanel hosting dashboard beside the finished business website'],
    'trust' => [['fa-solid fa-bolt', 'LiteSpeed servers'], ['fa-solid fa-table-columns', 'cPanel included'], ['fa-solid fa-indian-rupee-sign', 'Billed in rupees'], $ticket],
    'popular' => 'E-Commerce',
    'bento' => [['What you get', 'Everything a first website needs.', 'Hosting, email and security in one plan, managed from your browser.'], [
        $card('SPEED', 'Fast from the first visit', 'SSD storage and LiteSpeed, with LSCache ready for WordPress.', ['SSD storage', 'LiteSpeed web server', 'LSCache for WordPress'], ['View Plans', '#cmco-product-plans'], ['panel', 'fa-solid fa-gauge-high', 'Your website', ['fa-solid fa-lock', 'yourbusiness.in'], ['LiteSpeed: on', 'LSCache: on', 'SSL: active'], 'Online']),
        $card('EASY', 'No technical knowledge needed', 'Install WordPress in one click, or build pages with drag and drop.', ['cPanel control panel', 'Softaculous 1-click installs', 'SitePad website builder'], ['Compare All Plans', '#cmco-product-table'], ['details', 'fa-solid fa-table-columns', 'cPanel', [['WordPress', '1 click'], ['Email', 'Included'], ['SSL', 'Free']], 'fa-solid fa-circle-check', 'Ready']),
        $card('SAFE', 'Protected and backed up', 'A firewall in front, and weekly backups behind.', ['Web application firewall', 'Weekly backups'], ['View Plans', '#cmco-product-plans'], ['meter', 'Protection', 'fa-solid fa-shield-halved', 'Active']),
        $card('HELP', 'Moving from another host?', 'We move your website for you, free.', ['Free migration', 'Ticket support 24x7'], ['Contact Us', 'contact'], ['chat', 'fa-solid fa-comment', 'Can you move my site?', 'fa-solid fa-headset', 'Yes, it is free.']),
    ]],
];

return [

    'vps-india' => [
        'image' => ['hero-vps-india.webp', 'Terminal and resource usage of a VPS hosted in India'],
        'trust' => [['fa-solid fa-location-dot', 'Bharat Datacenter'], ['fa-solid fa-terminal', 'Full root access'], ['fa-solid fa-clock', '99.95% uptime guarantee'], $ticket],
        'popular' => 'gpc.small',
        'bento' => [['Why VPS India', 'Close to your customers.', 'A server in India answers visitors in India sooner, and it is yours to run.'], [
            $card('LOCATION', 'Hosted in India', 'Your server runs at Bharat Datacenter, close to the people who use your website.', ['Servers in India', 'Billed in rupees, with GST', 'IPv4 and free IPv6'], ['View Plans', '#cmco-product-plans'], ['panel', 'fa-solid fa-location-dot', 'Server location', ['fa-solid fa-server', 'gpc.small'], ['Bharat Datacenter, India', '250 Mbps uplink', '5 TB traffic a month'], 'Running']),
            $card('HARDWARE', 'From a test site to 16 vCores', 'Start at 1 vCore and 2 GB, and move up to 16 vCores, 64 GB and 1 TB SSD.', ['3.0 GHz vCores', 'DDR4 memory', 'SSD storage'], ['Compare All Plans', '#cmco-product-table'], ['details', 'fa-solid fa-microchip', 'gpc.xlarge02', [['vCPU', '16 cores'], ['Memory', '64 GB'], ['SSD', '1 TB']], 'fa-solid fa-circle-check', 'In stock']),
            $card('CONTROL', 'Full root access', 'Choose your Linux system and configure it your way.', ['AlmaLinux, Debian, CentOS', 'Optional BGP access'], ['Order a Server', '#cmco-product-plans'], ['meter', 'Access', 'fa-solid fa-terminal', 'Root']),
            $card('OR LET US', 'Rather not run it?', 'Our team can set up, update and monitor a server for you.', ['Setup and updates', 'Unlimited requests'], ['See Managed VPS', 'managed-vps'], ['chat', 'fa-solid fa-comment', 'Can you manage it?', 'fa-solid fa-headset', 'Yes, we can.']),
        ]],
    ],

    'managed-vps' => [
        'trust' => [['fa-solid fa-user-gear', 'Managed by our team'], ['fa-solid fa-heart-pulse', 'Monitored around the clock'], ['fa-solid fa-truck-fast', '1 site moved free'], $ticket],
        'popular' => 'RG-VPS5',
        'bento' => [['What we take care of', 'You run the business. We run the server.', 'Everything a server admin would do, handled by people who do it every day.'], [
            $card('SETUP', 'Ready to use from the start', 'We install the system, control panel and database, then move your website in.', ['Operating system and control panel', 'MySQL server installed', '1 site moved free, 40% off the rest'], ['Get a Quote', 'contact'], ['panel', 'fa-solid fa-screwdriver-wrench', 'Server setup', ['fa-solid fa-server', 'RG-VPS5'], ['Control panel installed', 'MySQL installed', 'Website moved in'], 'Ready']),
            $card('SECURITY', 'Locked down and kept current', 'Firewall rules, SSL and DNS set up for you, with packages kept up to date.', ['Firewall rules configured', 'SSL installed', 'Packages managed'], ['Managed vs Self-managed', '#cmco-product-compare'], ['details', 'fa-solid fa-shield-halved', 'Security', [['Firewall', 'Active'], ['SSL', 'Installed'], ['Packages', 'Current']], 'fa-solid fa-circle-check', 'Protected']),
            $card('MONITORING', 'Watched every 5 minutes', 'We see problems early and act on them.', ['Alerts and remediation', 'Disk space audits'], ['View Servers', '#cmco-product-plans'], ['meter', 'Server health', 'fa-solid fa-heart-pulse', 'Healthy']),
            $card('HELP', 'Ask as often as you need', 'Service requests are unlimited on managed servers.', ['Unlimited requests', 'MySQL optimization'], ['Talk to an Expert', 'contact'], ['chat', 'fa-solid fa-comment', 'My site feels slow.', 'fa-solid fa-headset', 'On it.']),
        ]],
    ],

    'vps-derby' => $uk,
    'vps-manchester' => $uk,
    'shared-hosting-in-jaipur' => $city,
    'shared-hosting-in-udaipur' => $city,
    'shared-hosting-in-chandigarh' => $city,

    'windows-hosting' => [
        'image' => ['hero-windows-hosting.webp', 'Windows hosting control panel with websites and MS SQL databases'],
        'trust' => [['fa-brands fa-microsoft', 'ASP.NET and MS SQL'], ['fa-solid fa-table-columns', 'Plesk control panel'], ['fa-solid fa-lock', 'Free SSL'], $ticket],
        'popular' => 'WH-3',
        'bento' => [['Why Windows hosting', 'Made for ASP.NET websites.', 'The database, control panel and email your Windows website needs, in one plan.'], [
            $card('DATABASES', 'MS SQL and MySQL together', 'Run your ASP.NET site on MS SQL and your blog on MySQL, side by side.', ['2 to unlimited MS SQL databases', '2 to unlimited MySQL databases', 'Managed from Plesk'], ['View Plans', '#cmco-product-plans'], ['panel', 'fa-solid fa-database', 'Databases', ['fa-brands fa-microsoft', 'MS SQL'], ['orders', 'customers', 'products'], 'Connected']),
            $card('CONTROL PANEL', 'Everything in Plesk', 'Domains, email, files, databases and SSL in one place, in your browser.', ['Websites and subdomains', '10 to 20 email accounts', 'WordPress Toolkit'], ['Compare All Plans', '#cmco-product-table'], ['details', 'fa-solid fa-table-columns', 'Plesk', [['Domains', '3'], ['Email', '20'], ['Traffic', 'Unlimited']], 'fa-solid fa-circle-check', 'Online']),
            $card('PROTECTION', 'Secured and backed up', 'A firewall, DDoS protection and weekly backups.', ['Web application firewall', 'Free SSL'], ['View Plans', '#cmco-product-plans'], ['meter', 'Protection', 'fa-solid fa-shield-halved', 'Active']),
            $card('HELP', 'Moving an existing site?', 'We move your website for you, free.', ['Free migration', 'Ticket support 24x7'], ['Contact Us', 'contact'], ['chat', 'fa-solid fa-comment', 'Can you move my site?', 'fa-solid fa-headset', 'Yes, it is free.']),
        ]],
    ],

    'colocation' => [
        'image' => ['hero-colocation.webp', 'Colocation portal showing bandwidth, power draw, your devices and your server highlighted in its rack (sample data)'],
        'trust' => [['fa-solid fa-location-dot', 'Noida and Mumbai'], ['fa-solid fa-network-wired', '1 Gbps port'], ['fa-solid fa-right-left', '30 TB traffic a month'], $ticket],
        'popular' => '1U to 5U',
        'bento' => [['Why colocate', 'Your hardware, in a better place for it.', 'Keep the server you own and give it the power, network and space it needs.'], [
            $card('SPACE', 'From one server to a full rack', 'Start with 1U and grow to 5U, a half rack or a full rack as you add machines.', ['1U to 5U, ordered online', 'Half and full racks by quote', 'Up to 4 servers in a space'], ['View Plans', '#cmco-product-plans'], ['panel', 'fa-solid fa-server', 'Your space', ['fa-solid fa-location-dot', 'Noida or Mumbai'], ['1U space', 'C13 power @ 220V', '1 Gbps port'], 'Online']),
            $card('NETWORK', 'Connected at 1 Gbps', 'Copper or fiber, with 30 TB of traffic a month and room to add more.', ['1 or 2 Gbps port', '30 TB to unmetered traffic', 'Cross-connects available'], ['See Options', '#cmco-product-specs'], ['details', 'fa-solid fa-network-wired', 'Network', [['Port', '1 Gbps'], ['Traffic', '30 TB'], ['IPv6', '/64']], 'fa-solid fa-circle-check', 'Connected']),
            $card('POWER', 'Pay for what you use', 'Power is billed on use, or included up to 960 W.', ['Single or double feed', 'C13 @ 220V'], ['See Options', '#cmco-product-specs'], ['meter', 'Power', 'fa-solid fa-plug', 'Postpaid']),
            $card('YOUR IPS', 'Bring your own addresses', 'Announce your own block, or take IPv4 from /30 to /26.', ['BGP announcement', 'IPv6 /64 included'], ['Talk to an Expert', 'contact'], ['chat', 'fa-solid fa-comment', 'Can I use my own IPs?', 'fa-solid fa-headset', 'Yes, over BGP.']),
        ]],
    ],

    'web-development' => [
        'image' => ['hero-web-development.webp', 'Fashion store website on a desktop browser, with a product page on a phone'],
        'trust' => [['fa-solid fa-pen-ruler', 'Designed for your brand'], ['fa-solid fa-mobile-screen', 'Works on every screen'], ['fa-solid fa-vial-circle-check', 'Tested before launch'], ['fa-solid fa-screwdriver-wrench', 'Support after launch']],
        'bento' => [['What we build', 'The website you need, not a template.', 'Bring us an idea, a sketch or a website that needs replacing.'], [
            $card('WEBSITES', 'Custom websites', 'Designed around your brand and what your visitors need to do, and easy for you to edit afterwards.', ['Designed for your business', 'Responsive on every screen', 'Edit it yourself with a CMS'], ['Discuss Your Project', 'contact'], ['panel', 'fa-solid fa-pen-ruler', 'Your website', ['fa-solid fa-lock', 'yourbusiness.in'], ['Design approved', 'Responsive layout', 'CMS installed'], 'Ready to launch']),
            $card('E-COMMERCE', 'Online stores', 'Sell online with secure payments and stock that keeps itself up to date.', ['Payment gateways', 'Inventory management', 'Built to be easy to buy from'], ['Plan Your Store', 'contact'], ['details', 'fa-solid fa-bag-shopping', 'New order', [['Items', '2'], ['Payment', 'Received'], ['Stock', 'Updated']], 'fa-solid fa-circle-check', 'Paid']),
            $card('WEB APPS', 'Custom applications', 'Software that automates your own processes.', ['Built for your workflow', 'Scales as you grow'], ['Tell Us Your Idea', 'contact'], ['meter', 'Your app', 'fa-solid fa-gears', 'Automated']),
            $card('AFTER LAUNCH', 'Maintenance and support', 'Updates and fixes to keep it secure and fast.', ['Regular updates', 'Technical support'], ['Talk to Us', 'contact'], ['chat', 'fa-solid fa-comment', 'Can you change the banner?', 'fa-solid fa-headset', 'Done. Have a look.']),
        ]],
    ],

    'seo' => [
        'image' => ['hero-seo.webp', 'Search performance report with rising clicks and top queries, and the store found on a phone (sample data)'],
        'trust' => [['fa-solid fa-comments', 'Free consultation'], ['fa-solid fa-clipboard-check', 'Starts with an audit'], ['fa-solid fa-handshake', 'Ethical methods only'], ['fa-solid fa-chart-line', 'Reports you can read']],
        'bento' => [['What we do', 'Be found by the people looking for you.', 'Research, pages, links and local search, planned for your business.'], [
            $card('RESEARCH', 'Start with what people search', 'We find the words your customers use, and plan which page should answer each one.', ['Keyword research', 'Competitor check', 'A plan for every page'], ['Book a Consultation', 'contact'], ['panel', 'fa-solid fa-magnifying-glass', 'Keyword plan', ['fa-solid fa-magnifying-glass', 'handmade kurta jaipur'], ['Home page', 'Kurta collection', 'Size guide'], 'Planned']),
            $card('ON-PAGE', 'Pages search engines understand', 'Titles, headings, content and code, improved page by page.', ['Titles and descriptions', 'Content and headings', 'Product and category pages'], ['Request an Audit', 'contact'], ['details', 'fa-solid fa-file-lines', 'Page check', [['Title', 'Fixed'], ['Headings', 'Fixed'], ['Images', 'Fixed']], 'fa-solid fa-circle-check', 'Optimized']),
            $card('LOCAL', 'Found nearby', 'Help customers in your area find your business.', ['Local search', 'Maps presence'], ['Talk to Us', 'contact'], ['meter', 'Local search', 'fa-solid fa-location-dot', 'Near you']),
            $card('REPORTS', 'Know what changed', 'Links earned, pages improved and visits, in plain language.', ['Ethical link building', 'Clear reports'], ['Ask a Question', 'contact'], ['chat', 'fa-solid fa-comment', 'What did you do this month?', 'fa-solid fa-chart-line', 'Here is your report.']),
        ]],
    ],

    'email-marketing' => [
        'image' => ['hero-email-marketing.webp', 'A festive email campaign with an automation that follows up on WhatsApp'],
        'trust' => [['fa-solid fa-envelope', 'Email campaigns'], ['fa-solid fa-comment-sms', 'SMS'], ['fa-brands fa-whatsapp', 'WhatsApp'], ['fa-solid fa-code', 'Marketing API']],
        'bento' => [['What it does', 'One place for every customer message.', 'Use the tools you need now and add the rest later.'], [
            $card('CAMPAIGNS', 'Email, SMS and WhatsApp', 'Create a campaign once, personalise it and send it where your customers will see it.', ['Templates and previews', 'Personalised content', 'Automatic follow-ups'], ['Get a Price', 'contact'], ['panel', 'fa-solid fa-bullhorn', 'Diwali offer', ['fa-solid fa-users', 'Customers who opted in'], ['Email: ready', 'SMS: ready', 'WhatsApp: ready'], 'Scheduled']),
            $card('CUSTOMERS', 'Know who you are writing to', 'Bring your customer data together, group it and see who engages.', ['Groups and scoring', 'Connect your CRM', 'Engagement reports'], ['See How It Works', '#cmsv-steps'], ['details', 'fa-solid fa-address-card', 'Asha', [['Bought', 'Last month'], ['Opens', 'Often'], ['Prefers', 'WhatsApp']], 'fa-solid fa-circle-check', 'Opted in']),
            $card('SALES', 'A pipeline you can drag', 'Follow every lead, with meetings and call recordings.', ['Drag and drop', 'Call recordings'], ['Talk to Us', 'contact'], ['meter', 'Pipeline', 'fa-solid fa-handshake', 'Moving']),
            $card('CONVERSATIONS', 'One shared inbox', 'Live chat, a chatbot and every channel together.', ['Live chat and chatbot', 'Every channel'], ['Ask a Question', 'contact'], ['chat', 'fa-solid fa-comment', 'Is this in stock?', 'fa-solid fa-robot', 'Yes, in three colours.']),
        ]],
    ],

    'data-center' => [
        'image' => ['hero-data-center.webp', 'Server racks with the status of power, cooling, network and security'],
        'trust' => [['fa-solid fa-bolt', 'Redundant power'], ['fa-solid fa-network-wired', 'Multiple networks'], ['fa-solid fa-temperature-low', 'Fault-tolerant cooling'], ['fa-solid fa-video', 'Video surveillance']],
        'bento' => [['What protects it', 'One failure should not take you offline.', 'Power, network, cooling and security each have something standing by.'], [
            $card('POWER', 'Electricity from more than one source', 'If the mains supply fails, standby systems take over so your server keeps running.', ['Redundant power sources', 'Standby power systems', 'Server-grade equipment'], ['See Colocation', 'colocation'], ['panel', 'fa-solid fa-bolt', 'Power', ['fa-solid fa-plug', 'Mains supply'], ['Source A: on', 'Source B: on', 'Standby: ready'], 'Protected']),
            $card('NETWORK', 'More than one way in and out', 'Traffic can take another route when one carrier has a problem.', ['Multiple telecom networks', 'IPv4 and IPv6', 'Monitored in real time'], ['Where We Host', '#cmsv-locations'], ['details', 'fa-solid fa-network-wired', 'Network', [['Carrier A', 'Up'], ['Carrier B', 'Up'], ['Traffic', 'Flowing']], 'fa-solid fa-circle-check', 'Connected']),
            $card('CLIMATE', 'Cool and safe', 'Fault-tolerant cooling and early smoke detection.', ['Fault-tolerant HVAC', 'Smart smoke detection'], ['Compare Hosting', 'compare-plans'], ['meter', 'Climate', 'fa-solid fa-temperature-low', 'Stable']),
            $card('PEOPLE', 'Watched, and staffed', 'Cameras across the facility and skilled people on site.', ['Video surveillance', 'On-premise personnel'], ['Contact Us', 'contact'], ['chat', 'fa-solid fa-video', 'Is someone watching?', 'fa-solid fa-user-shield', 'Yes, our staff on site.']),
        ]],
    ],

    'investor' => [
        'image' => ['hero-investor.webp', 'Printed CloudMate company profile with parent company, founding year, locations and investor contact'],
        'trust' => [['fa-solid fa-calendar', 'Since 2020'], ['fa-solid fa-building', 'LHY Technologies'], ['fa-solid fa-location-dot', 'Jaipur, India'], ['fa-solid fa-envelope', 'ir@cloudmate.in']],
        'bento' => [['About the company', 'What we do, and how we do it.', 'CloudMate is a cloud and web hosting provider and part of LHY Technologies.'], [
            $card('COMPANY', 'Making online services simpler', 'We provide hosting, servers, cloud, domains and SSL to individuals and businesses of every size.', ['Web, WordPress and reseller hosting', 'VPS, cloud and dedicated servers', 'Domains and SSL certificates'], ['About CloudMate', 'about'], ['panel', 'fa-solid fa-building', 'CloudMate', ['fa-solid fa-sitemap', 'LHY Technologies'], ['Hosting', 'Servers and cloud', 'Domains and SSL'], 'Since 2020']),
            $card('GOVERNANCE', 'Integrity and accountability', 'We work to ethical decisions, transparent reporting and the regulations that apply to us.', ['Ethical decision-making', 'Transparent reporting', 'Regulatory compliance'], ['Contact Investor Relations', 'contact'], ['details', 'fa-solid fa-scale-balanced', 'Principles', [['Integrity', 'Always'], ['Reporting', 'Open'], ['Compliance', 'Required']], 'fa-solid fa-circle-check', 'Committed']),
            $card('SUSTAINABILITY', 'Using less energy', 'We aim for efficient infrastructure and modern cooling.', ['Energy efficiency', 'Lower carbon footprint'], ['See Data Centers', 'data-center'], ['meter', 'Our aim', 'fa-solid fa-leaf', 'Efficient']),
            $card('CONTACT', 'Talk to us', 'For investor and partnership enquiries, write to our team.', ['ir@cloudmate.in', 'Partnership enquiries'], ['Contact Us', 'contact'], ['chat', 'fa-solid fa-comment', 'Who do I write to?', 'fa-solid fa-envelope', 'ir@cloudmate.in']),
        ]],
    ],

];
