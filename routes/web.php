<?php

use App\Http\Controllers\AbuseReportController;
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
    // While developing, browsers check for a newer page every time (otherwise edits look broken for 10 minutes).
    ->middleware(app()->isLocal() ? 'cache.headers:public;max_age=0;must_revalidate;etag' : 'cache.headers:public;max_age=600;etag')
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
        Route::view('/managed-hosting', 'pages.managed-hosting')->name('managed-hosting');
        Route::view('/cloud-servers', 'pages.cloud-servers')->name('cloud-servers');

        // VPS India, Managed VPS, Windows, Colocation and city pages share one view (content: config/products.php)
        foreach (array_keys(config('products')) as $product) {
            Route::view('/' . $product, 'pages.product', ['product' => $product])->name($product);
        }

        // Web Development, SEO, Email Marketing, Data Center, Investor (content: config/service_pages.php)
        foreach (['web-development', 'seo', 'email-marketing', 'data-center', 'investor'] as $service) {
            Route::view('/' . $service, 'pages.service', ['service' => $service])->name($service);
        }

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

        /*
        | Old cloudmate.in addresses, so search rankings and inbound links carry over.
        | The old site also answered to each address with .php on the end. The query
        | string (such as ?promo=NEWUSER) is kept. Old pages with no equivalent here
        | (mega-offer, templates/abuse, ...) are deliberately left out.
        */
        $moved = [
            // old address => [route, section on that page, status]
            'shared-hosting' => ['shared-hosting', '', 301], // .php only
            'reseller-hosting' => ['reseller-hosting', '', 301], // .php only
            'contact' => ['contact', '', 301], // .php only
            'domains' => ['domains', '', 301], // .php only
            'vps' => ['vps-hosting', '', 301],
            'vps-india' => ['vps-india', '', 301], // .php only
            'windows-hosting' => ['windows-hosting', '', 301], // .php only
            'colocation' => ['colocation', '', 301], // .php only
            'wordpress' => ['wordpress-hosting', '', 301],
            'cloud' => ['cloud-servers', '', 301],
            'dedi-servers' => ['dedicated-server', '', 301],
            'master-reseller' => ['reseller-plans', '#cmco-master', 301],
            'alpha-reseller' => ['reseller-plans', '#cmco-alpha', 301],
            'ssl' => ['ssl-certificates', '', 301],
            'about' => ['about', '', 301],
        ];

        foreach ([...array_keys(config('products')), 'web-development', 'seo', 'email-marketing', 'data-center', 'investor', 'abuse'] as $slug) {
            $moved[$slug] ??= [$slug, '', 301]; // .php only
            $newPages[] = $slug;
        }

        $sameAddress = [...$newPages, 'shared-hosting', 'reseller-hosting', 'contact', 'domains', 'vps-india', 'windows-hosting', 'colocation'];

        foreach ($moved as $old => [$name, $section, $status]) {
            $redirect = function () use ($name, $section, $status) {
                $query = request()->getQueryString();

                return redirect(route($name) . ($query ? '?' . $query : '') . $section, $status);
            };

            Route::get('/' . $old . '.php', $redirect);

            if (! in_array($old, $sameAddress, true)) {
                Route::get('/' . $old, $redirect);
            }
        }

        // Not built yet: these render the shared "coming soon" page.
        $comingSoon = [
            // 'slug' => 'Heading',
        ];

        foreach ($comingSoon as $slug => $heading) {
            Route::view('/' . $slug, 'pages.coming-soon', ['heading' => $heading])->name($slug);
        }

        /*
        | sitemap.xml: every page route except the "coming soon" ones (those are
        | noindex). New Route::view pages are added automatically. URLs use
        | config('cloudmate.site_url'); lastmod is the date the page's view last changed.
        */
        Route::get('/sitemap.xml', function () {
            $siteUrl = rtrim(config('cloudmate.site_url'), '/');

            $pages = collect(Route::getRoutes()->getRoutes())
                ->filter(fn ($route) => in_array('GET', $route->methods())
                    && isset($route->defaults['view'])
                    && $route->defaults['view'] !== 'pages.coming-soon'
                    && ! config('products.' . ($route->defaults['data']['product'] ?? '-') . '.canonical'))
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
            $pages->push(['loc' => $siteUrl . '/abuse', 'lastmod' => null, 'priority' => '0.5']);

            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL . view('sitemap', ['pages' => $pages])->render();

            return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
        })->name('sitemap');
    });

// Report Abuse has a form, so it needs the session and is outside the cached group.
Route::get('/abuse', [AbuseReportController::class, 'show'])->name('abuse');
Route::post('/abuse', [AbuseReportController::class, 'store'])->middleware('throttle:5,10')->name('abuse.store');
