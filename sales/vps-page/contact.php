<?php
/**
 * CloudMate VPS landing page — contact sales form endpoint.
 *
 *   POST contact.php?action=token  → { token }            (issues a CSRF token for this browser session)
 *   POST contact.php               → { ok, message, ... } (validates and emails the enquiry)
 *
 * Success is reported only after the configured mail transport accepted the message.
 */

declare(strict_types=1);

define('VPS_OFFERS', true);
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/lib.php';

header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: strict-origin-when-cross-origin');

$cfg      = vo_config();
$isFetch  = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'fetch';
$fallback = 'Please email support@cloudmate.in or call +91 94610 43473.';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    vo_json(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

if (!$isFetch) {
    // The form needs JavaScript for its CSRF token; answer plain form posts with a readable page.
    http_response_code(400);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>CloudMate</title>'
        . '<p style="font:16px/1.5 sans-serif;max-width:560px;margin:60px auto">Please enable JavaScript to send the form, or contact our team directly: '
        . 'call <a href="tel:+919461043473">+91 94610 43473</a> or email <a href="mailto:support@cloudmate.in">support@cloudmate.in</a>. '
        . '<a href="./#contact">Back to the form</a></p>';
    exit;
}

if (!vo_origin_allowed()) {
    vo_json(403, ['ok' => false, 'message' => 'This request was blocked. Please reload the page and try again.']);
}

$action = (string) ($_GET['action'] ?? 'submit');

/* ---------------------------------------------------------------- token */
if ($action === 'token') {
    if (!vo_rate_limit('token', 40, 600)) {
        vo_json(429, ['ok' => false, 'message' => 'Too many requests. Please wait a few minutes and try again.']);
    }
    vo_session_start();
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $_SESSION['csrf_at'] = time();
    vo_json(200, ['ok' => true, 'token' => $_SESSION['csrf']]);
}

if ($action !== 'submit') {
    vo_json(400, ['ok' => false, 'message' => 'Unknown action.']);
}

/* ---------------------------------------------------------------- submit */
vo_session_start();

$token = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    vo_json(419, ['ok' => false, 'message' => 'Your session has expired. Please reload the page and try again.']);
}

// Honeypot: real visitors never see or fill this field.
if (trim((string) ($_POST['website_url'] ?? '')) !== '') {
    vo_json(400, ['ok' => false, 'message' => 'We could not accept this submission.']);
}

// Time trap: the token is fetched when the form is first used; instant submissions are automated.
if (time() - (int) ($_SESSION['csrf_at'] ?? 0) < (int) $cfg['min_fill_seconds']) {
    vo_json(400, ['ok' => false, 'message' => 'That was quick! Please check your details and press Send again.']);
}

$clean = static function (string $key, int $max): string {
    $v = $_POST[$key] ?? '';
    $v = is_string($v) ? $v : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    return mb_substr(trim($v), 0, $max);
};

$name     = vo_header_safe($clean('name', 120));
$email    = vo_header_safe($clean('email', 260));
$service  = $clean('service_type', 40);
$message  = str_replace("\r\n", "\n", $clean('message', 1200));
$consent  = ($_POST['consent'] ?? '') === '1';

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !preg_match("/^[\\p{L}\\p{M}][\\p{L}\\p{M} .'\\-]*$/u", $name)) {
    $errors['name'] = 'Please enter your full name (letters, spaces, apostrophes and hyphens only).';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
$services = vo_services();
if (!array_key_exists($service, $services)) {
    $errors['service_type'] = 'Please select the service you are interested in.';
}
$len = mb_strlen($message);
if ($len < 50) {
    $errors['message'] = 'Please tell us a little more (at least 50 characters).';
} elseif ($len > 1000) {
    $errors['message'] = 'Please keep your message under 1,000 characters.';
}
if (!$consent) {
    $errors['consent'] = 'Please confirm that we may contact you about this enquiry.';
}
if ($errors) {
    vo_json(422, ['ok' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $errors]);
}

if (!vo_mail_ready()) {
    error_log('[vps-offers] contact form submitted but email delivery is not configured');
    vo_json(503, ['ok' => false, 'message' => 'Our enquiry form is temporarily unavailable. ' . $fallback]);
}

// Duplicate prevention: the same enquiry from the same session within 15 minutes is not re-sent.
$hash = hash('sha256', strtolower($email) . '|' . $service . '|' . $message);
if (($_SESSION['last_hash'] ?? '') === $hash && time() - (int) ($_SESSION['last_hash_at'] ?? 0) < 900) {
    vo_json(409, ['ok' => false, 'duplicate' => true, 'message' => 'We have already received this enquiry. Our sales team will be in touch soon.']);
}

if (!vo_rate_limit('submit', max(1, (int) $cfg['rate_limit_submissions']), max(60, (int) $cfg['rate_limit_window']))) {
    vo_json(429, ['ok' => false, 'message' => 'You have sent several enquiries recently. Please try again later. ' . $fallback]);
}

// Campaign attribution (optional, strictly filtered).
$attr = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'] as $k) {
    $v = $clean($k, 200);
    if ($v !== '' && preg_match('/^[\w\-.~:%+\/ |]{1,200}$/u', $v)) {
        $attr[$k] = $v;
    }
}

$when = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('d M Y, H:i') . ' IST';
$body = "New VPS sales enquiry from the Meta Ads landing page\n"
    . str_repeat('=', 52) . "\n\n"
    . 'Name:     ' . $name . "\n"
    . 'Email:    ' . $email . "\n"
    . 'Service:  ' . $services[$service] . "\n"
    . 'Received: ' . $when . "\n\n"
    . "Message:\n" . str_repeat('-', 8) . "\n" . $message . "\n\n";
if ($attr) {
    $body .= "Campaign attribution:\n";
    foreach ($attr as $k => $v) {
        $body .= '  ' . str_pad($k . ':', 14) . $v . "\n";
    }
    $body .= "\n";
}
$body .= "Reply directly to this email to respond to the customer.\n";

$subject = 'VPS enquiry: ' . $services[$service] . ' - ' . $name;

try {
    vo_send_mail($subject, $body, $email, $name);
} catch (Throwable $e) {
    error_log('[vps-offers] enquiry delivery failed: ' . $e->getMessage());
    vo_json(502, ['ok' => false, 'message' => 'Sorry, we could not send your message right now. ' . $fallback]);
}

$_SESSION['last_hash']    = $hash;
$_SESSION['last_hash_at'] = time();
$_SESSION['csrf']         = bin2hex(random_bytes(32)); // one token per accepted enquiry
$_SESSION['csrf_at']      = time();

// Server-side Lead event (deduplicated with the browser Pixel via event_id), only with tracking consent.
$eventId = vo_event_id((string) ($_POST['event_id'] ?? ''));
if (($_POST['tracking_consent'] ?? '') === 'granted') {
    vo_capi_send('Lead', $eventId, [
        'em'  => $email,
        'fn'  => strtok($name, ' ') ?: '',
        'fbc' => (string) ($_POST['fbc'] ?? ''),
        'fbp' => (string) ($_POST['fbp'] ?? ''),
    ], ['content_name' => 'VPS contact sales', 'content_category' => $services[$service]], (string) $cfg['site_url']);
}

vo_json(200, [
    'ok'       => true,
    'message'  => 'Thank you, ' . $name . '! Your enquiry has been sent. Our sales team will contact you soon.',
    'event_id' => $eventId,
    'token'    => $_SESSION['csrf'],
]);
