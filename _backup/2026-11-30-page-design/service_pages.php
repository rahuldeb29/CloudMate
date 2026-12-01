<?php

/*
| Web Development, SEO, Email Marketing, Data Center and Investor Relations pages
| (pages/service.blade.php). Written from the matching www.cloudmate.in pages.
|
| Left out on purpose because nothing backs them up: portfolio results, team members,
| awards, "50+ experts", ROI percentages, financial performance and partner logos.
| Add them here once there is a source.
|
| 'sections' are shown in order. Types:
|   cards   [icon, title, text] boxes        steps   numbered process
|   bento   the coloured grid (four cards, see config/pages.php)
*/

return [

    'web-development' => [
        'title' => 'Web Development Services in India | CloudMate',
        'description' => 'Custom websites, online stores and web applications from CloudMate: design, development, CMS setup, testing, launch and ongoing maintenance.',
        'name' => 'Web Development',
        'heading' => ['Websites built', 'for your business.'],
        'intro' => 'From a company website to an online store or a custom web app, our developers design it, build it, launch it and look after it.',
        'cta' => ['Discuss Your Project', 'Our Services'],
        'highlights' => [
            ['fa-solid fa-pen-ruler', 'Designed for you', 'Around your brand'],
            ['fa-solid fa-mobile-screen', 'Responsive', 'On every screen size'],
            ['fa-solid fa-vial-circle-check', 'Tested', 'Across devices and browsers'],
            ['fa-solid fa-screwdriver-wrench', 'Maintained', 'After launch too'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-code', 'name' => 'yourbusiness.in', 'text' => 'New website project',
            'specs' => [['fa-solid fa-comments', 'Discovery'], ['fa-solid fa-pen-ruler', 'Design'], ['fa-solid fa-code', 'Development'], ['fa-solid fa-vial', 'Testing'], ['fa-solid fa-rocket', 'Launch'], ['fa-solid fa-screwdriver-wrench', 'Support']],
            'foot' => [['fa-solid fa-circle', 'On track'], ['fa-solid fa-mobile-screen', 'Responsive']],
        ],
        'sections' => [
            ['type' => 'cards', 'eyebrow' => 'What we build', 'heading' => 'Our web development services.', 'text' => 'Pick one, or bring us the whole project.', 'items' => [
                ['fa-solid fa-laptop-code', 'Custom websites', 'Websites designed around your brand and what your visitors need to do.'],
                ['fa-solid fa-cart-shopping', 'Online stores', 'E-commerce with secure payment gateways and inventory management.'],
                ['fa-solid fa-gears', 'Web applications', 'Custom applications that automate your processes and scale with you.'],
                ['fa-solid fa-mobile-screen', 'Responsive design', 'Pages that look right and work properly on phones, tablets and desktops.'],
                ['fa-solid fa-file-pen', 'Content management', 'Edit your own website without technical knowledge.'],
                ['fa-solid fa-screwdriver-wrench', 'Maintenance and support', 'Updates, fixes and technical help to keep it secure and fast.'],
            ]],
            ['type' => 'steps', 'eyebrow' => 'How it works', 'heading' => 'From first call to launch.', 'text' => 'You see progress at each step, before we move to the next.', 'items' => [
                ['fa-solid fa-comments', 'Discovery', 'We learn your goals, audience and requirements.'],
                ['fa-solid fa-sitemap', 'Planning', 'Sitemap, wireframes and design mockups.'],
                ['fa-solid fa-code', 'Development', 'We build it with clean, efficient code.'],
                ['fa-solid fa-vial-circle-check', 'Testing', 'Checked across devices and browsers.'],
                ['fa-solid fa-rocket', 'Launch and support', 'We put it live and stay on to maintain it.'],
            ]],
            ['type' => 'cards', 'eyebrow' => 'Technology', 'heading' => 'The tools we work with.', 'items' => [
                ['fa-solid fa-display', 'Frontend', 'HTML, CSS, JavaScript and TypeScript, with React, Vue, Angular, Bootstrap and Tailwind CSS.'],
                ['fa-solid fa-server', 'Backend', 'PHP and Laravel, Node.js and Express, Python with Django or Flask, Ruby on Rails and .NET Core.'],
                ['fa-solid fa-database', 'Data and infrastructure', 'MySQL, PostgreSQL, MongoDB, Redis, Elasticsearch, Docker, Kubernetes, AWS, Azure and Google Cloud.'],
            ]],
        ],
        'callout' => ['Need somewhere to host it?', 'Put your new website on CloudMate hosting, from shared plans to dedicated servers.', [['Compare Plans', 'compare-plans'], ['WordPress Hosting', 'wordpress-hosting'], ['SEO Services', 'seo']]],
        'final' => ['fa-solid fa-code', 'Tell us what you want to build.', 'Share your idea and we will come back with a plan and a quote.'],
    ],

    'seo' => [
        'title' => 'SEO Services in India | Search Engine Optimization | CloudMate',
        'description' => 'SEO services from CloudMate: keyword research, on-page SEO, link building, local SEO, e-commerce SEO and clear reporting. Book a free consultation.',
        'name' => 'SEO',
        'heading' => ['Help customers', 'find you on search.'],
        'intro' => 'Keyword research, on-page work, link building and local SEO, planned for your business and reported in plain language.',
        'cta' => ['Book a Free Consultation', 'Our Services'],
        'highlights' => [
            ['fa-solid fa-magnifying-glass', 'Keyword research', 'What your customers type'],
            ['fa-solid fa-file-lines', 'On-page SEO', 'Content and code'],
            ['fa-solid fa-location-dot', 'Local SEO', 'For nearby customers'],
            ['fa-solid fa-chart-line', 'Clear reports', 'Easy to understand'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-magnifying-glass-chart', 'name' => 'Site audit', 'text' => 'yourbusiness.in',
            'specs' => [['fa-solid fa-key', 'Keywords'], ['fa-solid fa-heading', 'Titles'], ['fa-solid fa-link', 'Links'], ['fa-solid fa-gauge-high', 'Speed'], ['fa-solid fa-mobile-screen', 'Mobile'], ['fa-solid fa-location-dot', 'Local']],
            'foot' => [['fa-solid fa-circle', 'Audit complete'], ['fa-solid fa-chart-line', 'Report ready']],
        ],
        'sections' => [
            ['type' => 'cards', 'eyebrow' => 'SEO services', 'heading' => 'What we can do for your website.', 'text' => 'Every plan is put together for your site and your market.', 'items' => [
                ['fa-solid fa-magnifying-glass', 'Keyword research', 'We find the searches your customers actually make in your industry.'],
                ['fa-solid fa-file-lines', 'On-page SEO', 'We improve your pages\' content, titles, headings and HTML.'],
                ['fa-solid fa-link', 'Link building', 'We earn links to your website with ethical, lasting methods.'],
                ['fa-solid fa-location-dot', 'Local SEO', 'We help customers near you find your business.'],
                ['fa-solid fa-cart-shopping', 'E-commerce SEO', 'We improve category and product pages so they can be found.'],
                ['fa-solid fa-chart-line', 'Analytics and reporting', 'We track what changes and report it clearly.'],
            ]],
            ['type' => 'steps', 'eyebrow' => 'How it works', 'heading' => 'Start with an audit.', 'text' => 'We look at what is holding your site back before we change anything.', 'items' => [
                ['fa-solid fa-comments', 'Free consultation', 'Tell us about your business and goals.'],
                ['fa-solid fa-clipboard-check', 'Site audit', 'We find the issues affecting your rankings.'],
                ['fa-solid fa-list-check', 'Your plan', 'What we will fix, in what order, and why.'],
                ['fa-solid fa-chart-line', 'Work and reports', 'We do the work and report on the results.'],
            ]],
            ['type' => 'cards', 'eyebrow' => 'Who we help', 'heading' => 'SEO for your sector.', 'items' => [
                ['fa-solid fa-cloud', 'SaaS', 'Reach people searching for what your software does.'],
                ['fa-solid fa-umbrella', 'Insurance', 'Be visible when people compare policies and providers.'],
                ['fa-solid fa-indian-rupee-sign', 'Finance', 'Stand out in one of the most competitive areas of search.'],
                ['fa-solid fa-bag-shopping', 'E-commerce', 'Bring shoppers to your category and product pages.'],
            ]],
        ],
        'callout' => ['Is your website slow or not secure?', 'Speed and HTTPS both matter to search engines. Faster hosting and an SSL certificate are a good place to start.', [['SSL Certificates', 'ssl-certificates'], ['Compare Hosting', 'compare-plans'], ['Web Development', 'web-development']]],
        'final' => ['fa-solid fa-magnifying-glass-chart', 'Book a free SEO consultation.', 'Tell us about your website and we will tell you where to start.'],
    ],

    'email-marketing' => [
        'title' => 'Email Marketing, SMS & WhatsApp Campaigns | CloudMate',
        'description' => 'Email marketing from CloudMate: email, SMS and WhatsApp campaigns, automation, sales pipeline, shared inbox, customer data and a marketing API.',
        'name' => 'Email Marketing',
        'heading' => ['Reach your customers', 'at the right time.'],
        'intro' => 'Send email, SMS and WhatsApp campaigns, automate your follow-ups and keep every customer conversation in one place.',
        'cta' => ['Get a Price', 'What It Does'],
        'highlights' => [
            ['fa-solid fa-envelope', 'Email campaigns', 'Templates and automation'],
            ['fa-solid fa-comment-sms', 'SMS and WhatsApp', 'From the same place'],
            ['fa-solid fa-chart-simple', 'Reports', 'See who engages'],
            ['fa-solid fa-plug', 'API', 'Connect your own systems'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-envelope-open-text', 'name' => 'Festive offer', 'text' => 'Email campaign',
            'specs' => [['fa-solid fa-users', 'Audience'], ['fa-solid fa-pen', 'Content'], ['fa-solid fa-clock', 'Schedule'], ['fa-solid fa-robot', 'Automation'], ['fa-brands fa-whatsapp', 'WhatsApp'], ['fa-solid fa-chart-simple', 'Report']],
            'foot' => [['fa-solid fa-circle', 'Scheduled'], ['fa-solid fa-envelope', 'Ready to send']],
        ],
        'sections' => [
            ['type' => 'cards', 'eyebrow' => 'What it does', 'heading' => 'Five tools that work together.', 'text' => 'Use the ones you need now and add the rest later.', 'items' => [
                ['fa-solid fa-bullhorn', 'Marketing', 'Email, SMS and WhatsApp campaigns with automation and help writing your content.'],
                ['fa-solid fa-handshake', 'Sales', 'A drag-and-drop pipeline, with meetings and call recordings.'],
                ['fa-solid fa-comments', 'Conversations', 'Live chat, a chatbot and one inbox for every channel.'],
                ['fa-solid fa-database', 'Customer data', 'Bring your customer data together, score it and analyse it.'],
                ['fa-solid fa-code', 'Marketing API', 'Send email, SMS and WhatsApp messages from your own systems.'],
                ['fa-solid fa-chart-simple', 'Reports', 'Track engagement, connect your CRM and share custom reports.'],
            ]],
            ['type' => 'steps', 'eyebrow' => 'How it works', 'heading' => 'Your first campaign.', 'items' => [
                ['fa-solid fa-comments', 'Tell us your list size', 'We recommend a setup and send a price.'],
                ['fa-solid fa-users', 'Bring your contacts', 'Import the people who agreed to hear from you.'],
                ['fa-solid fa-pen', 'Create and preview', 'Start from a template and check it before sending.'],
                ['fa-solid fa-chart-simple', 'Send and learn', 'See who opened and clicked, then improve the next one.'],
            ]],
        ],
        'callout' => ['Looking for email on your own domain?', 'Our shared hosting plans include mailboxes such as you@yourbusiness.in.', [['Shared Hosting', 'shared-hosting'], ['Register a Domain', 'domains'], ['Contact Us', 'contact']]],
        'final' => ['fa-solid fa-envelope-open-text', 'Plan your first campaign.', 'Tell us your list size and we will send you a price.'],
    ],

    'data-center' => [
        'title' => 'Data Center Infrastructure & Security | CloudMate',
        'description' => 'The data center behind CloudMate hosting: redundant power, multiple telecom networks, fault-tolerant cooling, fire detection, on-site staff and CCTV.',
        'name' => 'Data Center',
        'heading' => ['The data centers', 'behind your hosting.'],
        'intro' => 'Your website lives on real machines in a real building. Here is how those buildings are powered, cooled, connected and kept secure.',
        'cta' => ['See Hosting Plans', 'What Protects It'],
        'cta_route' => 'compare-plans',
        'highlights' => [
            ['fa-solid fa-bolt', 'Redundant power', 'With standby systems'],
            ['fa-solid fa-network-wired', 'Multiple networks', 'More than one carrier'],
            ['fa-solid fa-temperature-low', 'Cooling', 'Fault-tolerant HVAC'],
            ['fa-solid fa-video', 'Security', 'Monitored in real time'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-building-shield', 'name' => 'Data center status', 'text' => 'Infrastructure overview',
            'specs' => [['fa-solid fa-bolt', 'Power'], ['fa-solid fa-network-wired', 'Network'], ['fa-solid fa-temperature-low', 'Cooling'], ['fa-solid fa-fire-extinguisher', 'Smoke detection'], ['fa-solid fa-video', 'CCTV'], ['fa-solid fa-user-shield', 'On-site staff']],
            'foot' => [['fa-solid fa-circle', 'All systems normal'], ['fa-solid fa-shield-halved', 'Monitored']],
        ],
        'sections' => [
            ['type' => 'cards', 'eyebrow' => 'What protects it', 'heading' => 'Built so one failure does not take you offline.', 'items' => [
                ['fa-solid fa-bolt', 'Redundant power sources', 'More than one source of power feeds the equipment.'],
                ['fa-solid fa-car-battery', 'Standby power systems', 'Backup power takes over when the mains supply fails.'],
                ['fa-solid fa-tower-cell', 'Multiple telecom networks', 'Traffic can take another route if one carrier has a problem.'],
                ['fa-solid fa-temperature-low', 'Fault-tolerant HVAC', 'Cooling keeps servers within a safe temperature.'],
                ['fa-solid fa-server', 'Top-tier equipment', 'Server-grade hardware chosen for continuous use.'],
                ['fa-solid fa-fire-extinguisher', 'Smart smoke detection', 'Smoke is detected early, before it becomes a fire.'],
                ['fa-solid fa-shield-halved', 'Real-time monitoring', 'Security is watched as events happen.'],
                ['fa-solid fa-video', 'Video surveillance', 'A camera network covers the facility.'],
                ['fa-solid fa-user-gear', 'On-premise personnel', 'Skilled staff are on site to respond.'],
            ]],
        ],
        'callout' => ['Want your own machine in there?', 'Place your own server in Noida or Mumbai, or rent a dedicated server from us.', [['Colocation', 'colocation'], ['Dedicated Servers', 'dedicated-server'], ['VPS India', 'vps-india']]],
        'final' => ['fa-solid fa-building-shield', 'Host with us.', 'Find the plan that fits your website or application.'],
    ],

    'investor' => [
        'title' => 'Investor Relations | CloudMate',
        'description' => 'Investor relations at CloudMate, an LHY Technologies company: what we do, how we are governed, our sustainability commitment and how to contact us.',
        'name' => 'Investor Relations',
        'heading' => ['Investor', 'relations.'],
        'intro' => 'CloudMate is a cloud and web hosting provider and part of LHY Technologies. This page explains what we do and how to reach our investor relations team.',
        'cta' => ['Contact Us', 'About the Company'],
        'highlights' => [
            ['fa-solid fa-calendar', 'Since 2020', 'Serving businesses'],
            ['fa-solid fa-building', 'LHY Technologies', 'Parent company'],
            ['fa-solid fa-location-dot', 'Jaipur, India', 'Head office'],
            ['fa-solid fa-envelope', 'ir@cloudmate.in', 'Investor enquiries'],
        ],
        'art' => [
            'icon' => 'fa-solid fa-building-columns', 'name' => 'CloudMate', 'text' => 'An LHY Technologies company',
            'specs' => [['fa-solid fa-server', 'Web hosting'], ['fa-solid fa-layer-group', 'VPS'], ['fa-solid fa-cloud', 'Cloud servers'], ['fa-solid fa-microchip', 'Dedicated'], ['fa-solid fa-globe', 'Domains'], ['fa-solid fa-lock', 'SSL']],
            'foot' => [['fa-solid fa-circle', 'Since 2020'], ['fa-solid fa-location-dot', 'India']],
        ],
        'sections' => [
            ['type' => 'cards', 'eyebrow' => 'About the company', 'heading' => 'What guides us.', 'items' => [
                ['fa-solid fa-cloud', 'Company overview', 'We provide web hosting, virtual and dedicated servers, cloud, domains and SSL to individuals and businesses. Our aim is to make running online services simpler.'],
                ['fa-solid fa-scale-balanced', 'Corporate governance', 'We work to principles of integrity and accountability: ethical decisions, transparent reporting and compliance with the regulations that apply to us.'],
                ['fa-solid fa-leaf', 'Sustainability', 'We aim for energy-efficient infrastructure and modern cooling, and to reduce the carbon footprint of the services we run.'],
            ]],
            ['type' => 'cards', 'eyebrow' => 'Why cloud hosting', 'heading' => 'What our customers get.', 'items' => [
                ['fa-solid fa-up-right-and-down-left-from-center', 'Scalability', 'Move to a bigger plan as needs grow, without buying hardware.'],
                ['fa-solid fa-heart-pulse', 'Reliability', 'Redundant infrastructure with uptime commitments on our plans.'],
                ['fa-solid fa-shield-halved', 'Security', 'Encryption, monitoring and DDoS protection on eligible plans.'],
                ['fa-solid fa-indian-rupee-sign', 'Cost efficiency', 'No physical infrastructure to buy or maintain.'],
            ]],
        ],
        'callout' => ['Investor and partnership enquiries', 'Write to our investor relations team at ir@cloudmate.in.', [['Contact Us', 'contact'], ['About CloudMate', 'about'], ['Data Center', 'data-center']]],
        'final' => ['fa-solid fa-building-columns', 'Talk to us.', 'For investor and partnership enquiries, email ir@cloudmate.in.'],
    ],

];
