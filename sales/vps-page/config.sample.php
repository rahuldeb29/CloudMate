<?php
/**
 * CloudMate VPS landing page — sample configuration.
 *
 * Copy this file to config.local.php (same folder) or to a path outside the web root and point
 * the VPS_OFFERS_CONFIG environment variable at it. Fill in real values on the server only.
 * config.local.php is git-ignored and blocked from web access by this folder's .htaccess.
 *
 * Every key can also be set as an environment variable: VPS_OFFERS_<KEY IN UPPER CASE>.
 * Unset keys keep the safe defaults in inc/config.php (tracking off, email delivery off).
 */

return [
    'site_url'                 => 'https://www.cloudmate.in/vps-offers/',

    // --- Meta Pixel & Conversions API (leave empty to disable tracking entirely) ---
    'meta_pixel_id'            => '',              // e.g. digits only, from Meta Events Manager
    'meta_capi_token'          => '',              // Conversions API access token (server-side only)
    'meta_test_event_code'     => '',              // optional, e.g. TEST12345 while testing in Events Manager
    'require_tracking_consent' => true,            // show the cookie banner and load the Pixel only after "Accept"

    // --- Contact sales form email delivery ---
    'mail_transport'           => 'smtp',          // 'smtp' or 'mail' (PHP mail()); '' disables the form
    'smtp_host'                => 'mail.example.com',
    'smtp_port'                => 587,
    'smtp_encryption'          => 'tls',           // 'tls' = STARTTLS on 587, 'ssl' = implicit TLS on 465
    'smtp_username'            => 'no-reply@example.com',
    'smtp_password'            => 'CHANGE-ME',
    'mail_from'                => 'no-reply@example.com',
    'mail_from_name'           => 'CloudMate VPS Offers',
    'sales_recipients'         => 'support@cloudmate.in',    // comma-separated; where enquiries are emailed

    // --- Trustpilot TrustBox (live reviews; defaults = the TrustBox already used on cloudmate.in) ---
    // 'trustpilot_template_id'     => '5419b6a8b0d04a076446a9ad', // '' hides the widget, link remains
    // 'trustpilot_businessunit_id' => '5f75feb9accd9d0001fccbf4',
    // 'trustpilot_height'          => '130px',

    // --- Anti-abuse ---
    'rate_limit_submissions'   => 5,
    'rate_limit_window'        => 3600,
    'trust_proxy_headers'      => false,           // true only behind a trusted proxy/CDN (e.g. Cloudflare)
    // 'storage_dir'           => '/home/USER/vps-offers-storage', // writable, ideally outside the web root
];
