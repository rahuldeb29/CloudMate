<?php
/**
 * CloudMate VPS landing page — configuration loader.
 *
 * Self-contained: this file does not read any configuration from the main
 * CloudMate website. Values are resolved in this order (later wins):
 *
 *   1. The defaults below (safe: tracking off, email delivery off).
 *   2. A PHP file returning an array. Path: the VPS_OFFERS_CONFIG environment
 *      variable if set, otherwise ../config.local.php (next to index.php).
 *      Copy config.sample.php to create it. Never commit it.
 *   3. Environment variables named VPS_OFFERS_<KEY IN UPPER CASE>,
 *      e.g. VPS_OFFERS_SMTP_PASSWORD.
 */

declare(strict_types=1);

if (!defined('VPS_OFFERS')) {
    http_response_code(404);
    exit;
}

function vo_config(): array
{
    static $cfg = null;
    if ($cfg !== null) {
        return $cfg;
    }

    $cfg = [
        // Public URL of this landing page (used for canonical/OG tags and CAPI event_source_url).
        'site_url'                 => 'https://www.cloudmate.in/vps-offers/',
        // INR or USD. Used when no ?currency= parameter or country header is present.
        'default_currency'         => 'USD',
        'auto_currency'            => false,   // true = visitors from India see INR first (country header)

        // Meta Pixel / Conversions API. Leave empty to disable all tracking.
        'meta_pixel_id'            => '',
        'meta_capi_token'          => '',
        'meta_test_event_code'     => '',
        'meta_graph_version'       => 'v21.0',
        // When true, the Pixel loads only after the visitor accepts the cookie banner.
        'require_tracking_consent' => true,

        // Trustpilot TrustBox (renders CloudMate's live reviews; nothing is hard-coded).
        // Defaults are the TrustBox already configured on cloudmate.in. Set the template to a
        // review-carousel TrustBox from Trustpilot Business to show review cards; '' hides it.
        'trustpilot_template_id'     => '5419b6a8b0d04a076446a9ad',
        'trustpilot_businessunit_id' => '5f75feb9accd9d0001fccbf4',
        'trustpilot_height'          => '130px',

        // Email delivery for the contact sales form: 'smtp', 'mail' (PHP mail()), or '' (disabled).
        'mail_transport'           => '',
        'smtp_host'                => '',
        'smtp_port'                => 587,
        'smtp_encryption'          => 'tls',   // 'tls' (STARTTLS), 'ssl' (implicit TLS), or 'none'
        'smtp_username'            => '',
        'smtp_password'            => '',
        'smtp_timeout'             => 15,
        'mail_from'                => '',      // must be a mailbox the SMTP account may send as
        'mail_from_name'           => 'CloudMate VPS Offers',
        'sales_recipients'         => 'support@cloudmate.in',      // comma-separated list of sales inbox addresses

        // Anti-abuse.
        'storage_dir'              => rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'cloudmate-vps-offers',
        'allowed_origins'          => '',      // comma-separated origins; empty = same host as the request
        'rate_limit_submissions'   => 5,       // send attempts per IP per window
        'rate_limit_window'        => 3600,    // seconds
        'min_fill_seconds'         => 4,       // reject forms submitted faster than this after the token was issued
        // Only enable when the site sits behind a trusted proxy/CDN that sets these headers.
        'trust_proxy_headers'      => false,
    ];

    $file = getenv('VPS_OFFERS_CONFIG') ?: dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config.local.php';
    if (is_file($file) && is_readable($file)) {
        $local = require $file;
        if (is_array($local)) {
            foreach ($local as $key => $value) {
                if (array_key_exists($key, $cfg)) {
                    $cfg[$key] = $value;
                }
            }
        }
    }

    foreach ($cfg as $key => $default) {
        $env = getenv('VPS_OFFERS_' . strtoupper($key));
        if ($env === false || $env === '') {
            continue;
        }
        if (is_bool($default)) {
            $cfg[$key] = filter_var($env, FILTER_VALIDATE_BOOLEAN);
        } elseif (is_int($default)) {
            $cfg[$key] = (int) $env;
        } else {
            $cfg[$key] = $env;
        }
    }

    // A Pixel ID is a numeric string; anything else disables tracking instead of loading a broken tag.
    $cfg['meta_pixel_id'] = preg_match('/^\d{10,20}$/', (string) $cfg['meta_pixel_id']) ? (string) $cfg['meta_pixel_id'] : '';
    if ($cfg['meta_pixel_id'] === '') {
        $cfg['meta_capi_token'] = '';
    }
    foreach (['trustpilot_template_id', 'trustpilot_businessunit_id'] as $tp) {
        $cfg[$tp] = preg_match('/^[a-f0-9]{24}$/', (string) $cfg[$tp]) ? (string) $cfg[$tp] : '';
    }
    $cfg['trustpilot_height'] = preg_match('/^\d{2,4}px$/', (string) $cfg['trustpilot_height']) ? (string) $cfg['trustpilot_height'] : '130px';
    $cfg['default_currency'] =strtoupper((string) $cfg['default_currency']) === 'INR' ? 'INR' : 'USD';
    $cfg['auto_currency'] = filter_var($cfg['auto_currency'], FILTER_VALIDATE_BOOLEAN);

    return $cfg;
}
