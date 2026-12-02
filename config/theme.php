<?php

/*
| Page themes (public/assets/css/theme.css, public/assets/js/theme.js).
|
| Every inner page belongs to a product family. The family sets the page's accent
| colour (hero, labels, icons, tinted sections); buttons, links in the menu and the
| logo stay CloudMate blue. 'hero' picks the hero layout:
|   split    text left, image right (the default)
|   centered heading in the middle, image below it, cropped by the section edge
|   bleed    image runs off the right edge of the screen (hardware pages)
|   price    starting price shown large in the hero
|   search   the search box is the focus (Domains)
|
| The home page has no entry, so it keeps its own design. A page that is not
| listed here also keeps its original look.
|
| ROLLBACK: delete the 'pages' entries (or this whole file) and the site looks as
| it did before the redesign. Git tag "pre-redesign" holds the full previous state.
*/

return [

    // Accent colours are defined in theme.css under [data-family="..."].
    'families' => ['hosting', 'servers', 'infra', 'domains', 'security', 'reseller', 'marketing', 'company'],

    'pages' => [
        // Hosting: teal
        'shared-hosting' => ['family' => 'hosting', 'hero' => 'price'],
        'wordpress-hosting' => ['family' => 'hosting', 'hero' => 'split'],
        'business-hosting' => ['family' => 'hosting', 'hero' => 'split'],
        'cloud-hosting' => ['family' => 'hosting', 'hero' => 'split'],
        'windows-hosting' => ['family' => 'hosting', 'hero' => 'split'],
        'shared-hosting-in-chandigarh' => ['family' => 'hosting', 'hero' => 'split'],
        'shared-hosting-in-jaipur' => ['family' => 'hosting', 'hero' => 'split'],
        'shared-hosting-in-udaipur' => ['family' => 'hosting', 'hero' => 'split'],

        // VPS and cloud servers: indigo
        'vps-hosting' => ['family' => 'servers', 'hero' => 'centered'],
        'cloud-servers' => ['family' => 'servers', 'hero' => 'centered'],
        'vps-india' => ['family' => 'servers', 'hero' => 'centered'],
        'managed-vps' => ['family' => 'servers', 'hero' => 'split'],
        'managed-hosting' => ['family' => 'servers', 'hero' => 'split'],
        'vps-derby' => ['family' => 'servers', 'hero' => 'centered'],
        'vps-manchester' => ['family' => 'servers', 'hero' => 'centered'],

        // Hardware: amber
        'dedicated-server' => ['family' => 'infra', 'hero' => 'bleed'],
        'colocation' => ['family' => 'infra', 'hero' => 'bleed'],
        'data-center' => ['family' => 'infra', 'hero' => 'bleed'],

        // Domains: violet. SSL: emerald
        'domains' => ['family' => 'domains', 'hero' => 'search'],
        'ssl-certificates' => ['family' => 'security', 'hero' => 'split'],

        // Reseller: orange
        'reseller-hosting' => ['family' => 'reseller', 'hero' => 'split'],
        'reseller-plans' => ['family' => 'reseller', 'hero' => 'split'],
        'reseller-support' => ['family' => 'reseller', 'hero' => 'split'],

        // Marketing services: rose
        'web-development' => ['family' => 'marketing', 'hero' => 'split'],
        'seo' => ['family' => 'marketing', 'hero' => 'split'],
        'email-marketing' => ['family' => 'marketing', 'hero' => 'split'],

        // Company and support: CloudMate blue
        'about' => ['family' => 'company', 'hero' => 'split'],
        'contact' => ['family' => 'company', 'hero' => 'split'],
        'help-center' => ['family' => 'company', 'hero' => 'split'],
        'knowledge-base' => ['family' => 'company', 'hero' => 'split'],
        'compare-plans' => ['family' => 'company', 'hero' => 'split'],
        'investor' => ['family' => 'company', 'hero' => 'split'],
        'abuse' => ['family' => 'company', 'hero' => 'split'],
    ],
];
