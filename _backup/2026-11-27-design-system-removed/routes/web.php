<?php

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
| Finished pages each have their own view in resources/views/pages.
| Pages that aren't built yet share pages.coming-soon, so menu links
| show a proper page instead of an error. When one of them is built,
| point its route at the new view.
|
| Every page here is read-only: no logins and no forms that post to this
| site. So they skip the session (no cookies) and send public cache headers,
| which lets browsers and CDNs cache them. A route that needs a session or a
| form later must go outside this group.
*/

Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, ValidateCsrfToken::class])
    ->middleware('cache.headers:public;max_age=600;etag')
    ->group(function () {

        Route::view('/', 'pages.home')->name('home');

        // Hosting
        Route::view('/shared-hosting', 'pages.shared-hosting')->name('shared-hosting');
        Route::view('/wordpress-hosting', 'pages.wordpress-hosting')->name('wordpress-hosting');
        Route::view('/cloud-hosting', 'pages.cloud-hosting')->name('cloud-hosting');
        Route::view('/compare-plans', 'pages.compare-plans')->name('compare-plans');

        // Servers
        Route::view('/vps-hosting', 'pages.vps-hosting')->name('vps-hosting');
        Route::view('/dedicated-server', 'pages.dedicated-server')->name('dedicated-server');
        Route::view('/cloud-servers', 'pages.cloud-servers')->name('cloud-servers');

        // Business
        Route::view('/reseller-hosting', 'pages.reseller-hosting')->name('reseller-hosting');
        Route::view('/business-hosting', 'pages.business-hosting')->name('business-hosting');
        Route::view('/reseller-plans', 'pages.reseller-plans')->name('reseller-plans');
        Route::view('/reseller-support', 'pages.reseller-support')->name('reseller-support');

        // Domains & security
        Route::view('/domains', 'pages.domains')->name('domains');
        Route::view('/ssl-certificates', 'pages.ssl-certificates')->name('ssl-certificates');

        // Company and support
        Route::view('/about-us', 'pages.about')->name('about');
        Route::view('/contact', 'pages.contact')->name('contact');
        Route::view('/help-center', 'pages.help-center')->name('help-center');
        Route::view('/knowledge-base', 'pages.knowledge-base')->name('knowledge-base');

        // Not built yet: these render the shared "coming soon" page.
        $comingSoon = [
            'managed-hosting' => 'Managed Hosting',
        ];

        // Design system style guide: internal, not indexed, not in the sitemap.
        Route::view('/styleguide', 'pages.styleguide')->name('styleguide');

        foreach ($comingSoon as $slug => $heading) {
            Route::view('/' . $slug, 'pages.coming-soon', ['heading' => $heading])->name($slug);
        }

        /*
        | sitemap.xml: every page route except the "coming soon" ones and the
        | style guide (those are noindex). New Route::view pages are added automatically. URLs use
        | config('cloudmate.site_url'); lastmod is the date the page's view last changed.
        */
        Route::get('/sitemap.xml', function () {
            $siteUrl = rtrim(config('cloudmate.site_url'), '/');

            $pages = collect(Route::getRoutes()->getRoutes())
                ->filter(fn ($route) => in_array('GET', $route->methods())
                    && isset($route->defaults['view'])
                    && ! in_array($route->defaults['view'], ['pages.coming-soon', 'pages.styleguide'], true))
                ->map(function ($route) use ($siteUrl) {
                    $view = resource_path('views/' . str_replace('.', '/', $route->defaults['view']) . '.blade.php');

                    return [
                        'loc' => $siteUrl . ($route->uri() === '/' ? '/' : '/' . $route->uri()),
                        'lastmod' => is_file($view) ? date('Y-m-d', filemtime($view)) : null,
                        'priority' => $route->uri() === '/' ? '1.0' : '0.8',
                    ];
                })
                ->values();

            // The XML declaration is added here, not in the view: "<?xml" inside a
            // Blade file breaks on servers where PHP's short_open_tag is on.
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL . view('sitemap', ['pages' => $pages])->render();

            return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
        })->name('sitemap');
    });
