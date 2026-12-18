<?php
/**
 * CloudMate VPS landing page — optional Meta Conversions API relay.
 *
 * script.js posts browser events here (with the same event_id it gives the Pixel, so Meta
 * deduplicates them). Does nothing unless a Pixel ID and CAPI token are configured server-side
 * and the visitor granted tracking consent. The access token never leaves the server.
 * Lead is not accepted here: contact.php sends it only after an enquiry is delivered.
 * Purchase is not accepted here: it must come from the billing system after payment.
 */

declare(strict_types=1);

define('VPS_OFFERS', true);
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/lib.php';

$cfg = vo_config();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    vo_json(405, ['ok' => false]);
}
if ($cfg['meta_pixel_id'] === '' || $cfg['meta_capi_token'] === '') {
    vo_json(200, ['ok' => false, 'reason' => 'capi_disabled']);
}
if (!vo_origin_allowed()) {
    vo_json(403, ['ok' => false]);
}
if (!vo_rate_limit('track', 60, 600)) {
    vo_json(429, ['ok' => false]);
}

$raw = file_get_contents('php://input', false, null, 0, 4096) ?: '';
$in  = json_decode($raw, true);
if (!is_array($in) || ($in['consent'] ?? '') !== 'granted') {
    vo_json(400, ['ok' => false]);
}

$allowed = ['PageView', 'ViewContent', 'InitiateCheckout', 'Contact'];
$name    = (string) ($in['event_name'] ?? '');
if (!in_array($name, $allowed, true)) {
    vo_json(400, ['ok' => false]);
}

$custom = [];
if (isset($in['value']) && is_numeric($in['value']) && (float) $in['value'] >= 0 && (float) $in['value'] < 100000) {
    $custom['value'] = round((float) $in['value'], 2);
}
if (isset($in['currency']) && in_array($in['currency'], ['INR', 'USD'], true)) {
    $custom['currency'] = $in['currency'];
}
if (isset($in['content_ids']) && is_array($in['content_ids'])) {
    $ids = array_values(array_filter($in['content_ids'], static fn ($id) => is_string($id) && preg_match('/^RG-VPS\d{1,2}$/', $id)));
    if ($ids) {
        $custom['content_ids']  = array_slice($ids, 0, 10);
        $custom['content_type'] = 'product';
    }
}
if (isset($in['content_name']) && is_string($in['content_name'])) {
    $custom['content_name'] = mb_substr(preg_replace('/[^\w\s\-.]/u', '', $in['content_name']) ?? '', 0, 80);
}

$source = (string) $cfg['site_url'];
if (isset($in['page_url']) && is_string($in['page_url'])) {
    $p = parse_url($in['page_url']);
    $base = parse_url($source);
    if ($p && $base && ($p['host'] ?? '') === ($base['host'] ?? '')) {
        $source = $in['page_url'];
    }
}

$ok = vo_capi_send($name, vo_event_id((string) ($in['event_id'] ?? '')), [
    'fbc' => (string) ($in['fbc'] ?? ''),
    'fbp' => (string) ($in['fbp'] ?? ''),
], $custom, $source);

vo_json(200, ['ok' => $ok]);
