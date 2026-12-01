<?php

use Illuminate\Support\Facades\Route;

/*
| Finished pages each have their own view in resources/views/pages.
| Pages that aren't built yet share pages.coming-soon, so menu links
| show a proper page instead of an error. When one of them is built,
| point its route at the new view.
*/

Route::view('/', 'pages.home')->name('home');

// Hosting
Route::view('/shared-hosting', 'pages.shared-hosting')->name('shared-hosting');
Route::view('/wordpress-hosting', 'pages.wordpress-hosting')->name('wordpress-hosting');
Route::view('/cloud-hosting', 'pages.cloud-hosting')->name('cloud-hosting');

// Servers
Route::view('/vps-hosting', 'pages.vps-hosting')->name('vps-hosting');
Route::view('/dedicated-server', 'pages.dedicated-server')->name('dedicated-server');

// Business
Route::view('/reseller-hosting', 'pages.reseller-hosting')->name('reseller-hosting');
Route::view('/business-hosting', 'pages.business-hosting')
    ->name('business-hosting');

// Not built yet: these render the shared "coming soon" page.
$comingSoon = [
    'compare-plans' => 'Compare Plans',
    'cloud-servers' => 'Cloud Servers',
    'managed-hosting' => 'Managed Hosting',
    'reseller-plans' => 'Reseller Plans',
    'reseller-support' => 'Reseller Support',
    'help-center' => 'Help Center',
    'knowledge-base' => 'Knowledge Base',
    'contact-support' => 'Contact Support',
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
            && $route->defaults['view'] !== 'pages.coming-soon')
        ->map(function ($route) use ($siteUrl) {
            $view = resource_path('views/' . str_replace('.', '/', $route->defaults['view']) . '.blade.php');

            return [
                'loc' => $siteUrl . ($route->uri() === '/' ? '/' : '/' . $route->uri()),
                'lastmod' => is_file($view) ? date('Y-m-d', filemtime($view)) : null,
                'priority' => $route->uri() === '/' ? '1.0' : '0.8',
            ];
        })
        ->values();

    return response()
        ->view('sitemap', ['pages' => $pages])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');
