<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Search-engine basics: one title, description and canonical per page, valid
 * structured data, a sitemap without the "coming soon" pages, and a real 404.
 */
class SeoTest extends TestCase
{
    private const PAGES = ['/', '/shared-hosting', '/wordpress-hosting', '/cloud-hosting', '/vps-hosting',
        '/dedicated-server', '/managed-hosting', '/reseller-hosting', '/business-hosting', '/domains', '/ssl-certificates',
        '/about-us', '/contact', '/help-center', '/knowledge-base',
        '/vps-india', '/windows-hosting', '/colocation', '/managed-vps', '/vps-derby',
        '/web-development', '/seo', '/email-marketing', '/data-center', '/investor',
        '/compare-plans', '/cloud-servers', '/reseller-plans', '/reseller-support'];

    public function test_every_page_has_one_title_description_and_canonical(): void
    {
        $site = rtrim(config('cloudmate.site_url'), '/');

        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, '<title>'), "one <title> on {$uri}");
            $this->assertSame(1, substr_count($html, 'name="description"'), "one description on {$uri}");
            $this->assertStringNotContainsString('Reliable hosting solutions in India from CloudMate.', $html, "{$uri} uses the generic description");
            $this->assertStringContainsString('<link rel="canonical" href="' . $site . ($uri === '/' ? '/' : $uri) . '">', $html, "canonical on {$uri}");
            $this->assertStringContainsString('property="og:image"', $html, "share image on {$uri}");
        }
    }

    public function test_structured_data_is_valid_json(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);

            $this->assertNotEmpty($blocks[1], "structured data on {$uri}");
            foreach ($blocks[1] as $json) {
                $data = json_decode($json, true);
                $this->assertIsArray($data, "valid JSON-LD on {$uri}");
                $this->assertSame('https://schema.org', $data['@context'] ?? null, "JSON-LD @context on {$uri}");
                $this->assertStringNotContainsString('?php', $json, "raw PHP in JSON-LD on {$uri}");
            }
        }
    }

    public function test_coming_soon_pages_are_not_indexed(): void
    {
        // No page uses the placeholder at the moment, so open it through a test-only route.
        Route::view('/test-coming-soon', 'pages.coming-soon', ['heading' => 'Test page']);
        $html = $this->get('/test-coming-soon')->assertOk()->getContent();

        $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $html);
        $this->assertStringNotContainsString('googlebot', $html);
    }

    public function test_sitemap_lists_real_pages_only(): void
    {
        Route::view('/test-coming-soon', 'pages.coming-soon', ['heading' => 'Test page']);

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap is valid XML');

        $urls = [];
        foreach ($xml->url as $url) {
            $urls[] = (string) $url->loc;
        }
        $site = rtrim(config('cloudmate.site_url'), '/');

        foreach (['vps', 'ssl', 'about', 'shared-hosting.php'] as $old) {
            $this->assertNotContains($site . '/' . $old, $urls, 'redirected addresses stay out of the sitemap');
        }

        foreach (self::PAGES as $uri) {
            $this->assertContains($site . ($uri === '/' ? '/' : $uri), $urls, "{$uri} in sitemap");
        }
        $this->assertNotContains($site . '/test-coming-soon', $urls, 'coming-soon pages stay out of the sitemap');
    }

    public function test_pages_are_cacheable_and_set_no_cookies(): void
    {
        foreach ([...self::PAGES, '/sitemap.xml'] as $uri) {
            $response = $this->get($uri)->assertOk();

            $this->assertStringContainsString('public', $response->headers->get('Cache-Control'), "public cache on {$uri}");
            $this->assertNotNull($response->headers->get('ETag'), "ETag on {$uri}");
            $this->assertEmpty($response->headers->getCookies(), "no cookies on {$uri}");
        }
    }

    public function test_every_image_has_a_size_and_titles_fit_search_results(): void
    {
        foreach (self::PAGES as $uri) {
            $html = $this->get($uri)->getContent();

            preg_match_all('/<img\b[^>]*>/s', $html, $images);
            foreach ($images[0] as $img) {
                $this->assertMatchesRegularExpression('/\bwidth="\d+"/', $img, "image without width on {$uri}");
                $this->assertMatchesRegularExpression('/\bheight="\d+"/', $img, "image without height on {$uri}");
            }

            preg_match('#<title>(.*?)</title>#s', $html, $title);
            $this->assertLessThanOrEqual(65, mb_strlen(html_entity_decode($title[1])), "title too long on {$uri}");
        }
    }

    public function test_stylesheets_and_scripts_carry_a_version(): void
    {
        foreach ([...self::PAGES, '/abuse'] as $uri) {
            preg_match_all('#(?:href|src)="([^"]*/assets/(?:css|js)/[^"]+)"#', $this->get($uri)->getContent(), $files);

            $this->assertNotEmpty($files[1]);
            foreach ($files[1] as $file) {
                $this->assertMatchesRegularExpression('/\?v=\d+$/', $file, "unversioned file on {$uri}");
            }
        }
    }

    public function test_missing_pages_return_the_branded_404(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('noindex, follow', false);
    }
}
