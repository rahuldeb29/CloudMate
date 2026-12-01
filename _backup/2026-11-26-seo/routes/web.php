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
