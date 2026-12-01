<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Opens every page route and checks it renders. New Route::view pages in
 * routes/web.php are picked up automatically.
 */
class PagesTest extends TestCase
{
    public function test_every_page_renders(): void
    {
        $uris = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods())
                && ! str_contains($route->uri(), '{')
                && ! preg_match('#^(livewire|_|up$|storage|sanctum)#', $route->uri()))
            ->map(fn ($route) => '/' . ltrim($route->uri(), '/'))
            ->values();

        $this->assertGreaterThanOrEqual(16, $uris->count(), 'Expected the home page, 6 built pages and 9 coming-soon pages.');

        foreach ($uris as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_pricing_pages_load_the_pricing_script_once(): void
    {
        foreach (['/', '/shared-hosting', '/wordpress-hosting', '/cloud-hosting', '/vps-hosting', '/reseller-hosting'] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, 'assets/js/pricing.js'), "pricing.js should load exactly once on {$uri}");
        }
    }

    public function test_support_email_comes_from_config(): void
    {
        $this->get('/')->assertSee('mailto:' . config('cloudmate.support_email'), false);
    }

    public function test_footer_help_banner_only_hides_on_design_system_pages(): void
    {
        // Pages that end with the design-system call-to-action hide the footer banner...
        $this->get('/ssl-certificates')->assertOk()->assertDontSee('cm-footer-support-banner', false);

        // ...every other page keeps it.
        foreach (['/', '/domains', '/shared-hosting', '/about-us'] as $uri) {
            $this->get($uri)->assertOk()->assertSee('cm-footer-support-banner', false);
        }
    }
}
