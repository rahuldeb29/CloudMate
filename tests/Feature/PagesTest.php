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
            // Old cloudmate.in addresses redirect; the page they lead to must render.
            $response = $this->get($uri);
            if ($response->isRedirect()) {
                $response = $this->get($response->headers->get('Location'));
            }
            $response->assertOk();
        }
    }

    public function test_old_addresses_redirect_and_keep_the_query_string(): void
    {
        $moved = ['/vps' => 'vps-hosting', '/ssl' => 'ssl-certificates', '/about' => 'about', '/cloud' => 'cloud-servers',
            '/dedi-servers' => 'dedicated-server', '/managed-vps.php' => 'managed-vps', '/seo.php' => 'seo', '/shared-hosting.php' => 'shared-hosting'];

        foreach ($moved as $old => $name) {
            $this->get($old)->assertStatus(301)->assertRedirect(route($name));
        }

        $this->get('/master-reseller')->assertRedirect(route('reseller-plans') . '#cmco-master');
        $this->get('/shared-hosting.php?promo=NEWUSER')->assertRedirect(route('shared-hosting') . '?promo=NEWUSER');
    }

    public function test_home_plan_buttons_lead_somewhere(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (config('cloudmate.plans.home') as $plan) {
            $url = config('cloudmate.home_checkout_urls.' . $plan['key']) ?? route('contact');
            $this->assertStringContainsString('<a href="' . e($url) . '" class="cm-plan-cta"', $html, $plan['name']);
        }
    }

    public function test_product_pages_list_every_plan_and_link_only_to_our_store(): void
    {
        foreach (config('products') as $slug => $page) {
            $html = $this->get('/' . $slug)->assertOk()->getContent();

            foreach ($page['plans'] as $plan) {
                $this->assertStringContainsString('<h3 class="cm-plan-name">' . e($plan['name']) . '</h3>', $html);
                // An out-of-stock plan has no order link, only an "Out of stock" note
                if (! ($plan['in_stock'] ?? true)) {
                    $this->assertStringNotContainsString('href="' . e($plan['url']) . '"', $html, $plan['name']);
                    continue;
                }
                $this->assertStringContainsString('href="' . e($plan['url'] ?? route('contact')) . '"', $html, $plan['name']);

                if ($plan['url']) {
                    $this->assertStringStartsWith('https://host.cloudmate.in/', $plan['url']);
                }
            }
        }

        $this->get('/vps-india.php')->assertRedirect(route('vps-india'));
        $this->get('/wordpress')->assertRedirect(route('wordpress-hosting'));
    }

    public function test_city_pages_point_search_engines_to_the_main_page(): void
    {
        $site = rtrim(config('cloudmate.site_url'), '/');
        $sitemap = $this->get('/sitemap.xml')->getContent();

        foreach (array_filter(config('products'), fn ($page) => isset($page['canonical'])) as $slug => $page) {
            $this->get('/' . $slug)->assertOk()->assertSee('<link rel="canonical" href="' . $site . $page['canonical'] . '">', false);
            $this->assertStringNotContainsString('/' . $slug . '<', $sitemap);
        }
    }

    public function test_managed_vps_has_the_animated_hero(): void
    {
        $this->get('/managed-vps')->assertSee('assets/lottie/managed-vps.json')->assertSee('lottie-hero.js');
        $this->assertFileExists(public_path('assets/lottie/managed-vps.json'));
    }

    public function test_shared_and_dedicated_buttons_lead_somewhere(): void
    {
        foreach (config('cloudmate.plans.shared') as $plan) {
            $this->get('/shared-hosting')->assertSee(config('cloudmate.shared_hosting_checkout_urls.' . $plan['key']));
        }

        $this->get('/dedicated-server')->assertDontSee('href="#" class="cmdedi-order-btn"', false);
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
        // Shown as plain text: the site deliberately has no mailto links.
        config(['cloudmate.support_email' => 'from-config@example.com']);

        foreach (['/', '/contact'] as $uri) {
            $this->get($uri)->assertSee('from-config@example.com')->assertDontSee('mailto:', false);
        }
    }
}
