<?php
/**
 * CloudMate VPS landing page — server helpers (sessions, origin checks,
 * rate limiting, SMTP delivery, Meta Conversions API).
 * Self-contained: no Composer packages, no files from the main website.
 */

declare(strict_types=1);

if (!defined('VPS_OFFERS')) {
    http_response_code(404);
    exit;
}

function vo_json(int $status, array $body): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, max-age=0');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function vo_client_ip(): string
{
    $cfg = vo_config();
    if ($cfg['trust_proxy_headers']) {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $h) {
            if (!empty($_SERVER[$h])) {
                $ip = trim(explode(',', (string) $_SERVER[$h])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
    }
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function vo_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    return vo_config()['trust_proxy_headers'] && strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

function vo_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('cm_vps_offers');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/vps-offers/',
        'secure'   => vo_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    // The default '/' cookie path would not match when served from the site root in local testing.
    $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    if (strpos($script, '/vps-offers/') !== 0) {
        session_set_cookie_params(['path' => '/'] + session_get_cookie_params());
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

/** Same-origin check for state-changing requests (defence in depth alongside the CSRF token). */
function vo_origin_allowed(): bool
{
    $origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origin === '') {
        $ref = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        if ($ref === '') {
            return true; // Some in-app browsers strip both; the CSRF token still applies.
        }
        $p = parse_url($ref);
        if (!$p || empty($p['host'])) {
            return false;
        }
        $origin = ($p['scheme'] ?? 'https') . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '');
    }
    $origin = strtolower(rtrim($origin, '/'));

    $allowed = array_filter(array_map(static fn ($o) => strtolower(rtrim(trim($o), '/')), explode(',', (string) vo_config()['allowed_origins'])));
    if ($allowed) {
        return in_array($origin, $allowed, true);
    }
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $originHost = (string) parse_url($origin, PHP_URL_HOST) . (parse_url($origin, PHP_URL_PORT) ? ':' . parse_url($origin, PHP_URL_PORT) : '');
    return $host !== '' && hash_equals($host, $originHost);
}

/**
 * Sliding-window rate limiter backed by small JSON files (keyed by a hash of the IP, never the raw IP).
 * Returns true when the hit is allowed (and records it).
 */
function vo_rate_limit(string $bucket, int $limit, int $window): bool
{
    $dir = (string) vo_config()['storage_dir'];
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        error_log('[vps-offers] rate limit storage unavailable: ' . $dir);
        return true; // Fail open on storage problems rather than blocking genuine customers.
    }
    $key  = hash('sha256', $bucket . '|' . vo_client_ip() . '|' . __DIR__);
    $file = $dir . DIRECTORY_SEPARATOR . 'rl_' . $key . '.json';
    $fh   = @fopen($file, 'c+');
    if (!$fh) {
        return true;
    }
    flock($fh, LOCK_EX);
    $raw  = stream_get_contents($fh);
    $data = json_decode($raw ?: '{}', true);
    $now  = time();
    $hits = array_values(array_filter((array) ($data['hits'] ?? []), static fn ($t) => is_int($t) && $t > $now - $window));
    $ok   = count($hits) < $limit;
    if ($ok) {
        $hits[] = $now;
    }
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode(['hits' => $hits]));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);

    // Occasional cleanup of stale files.
    if (random_int(1, 50) === 1) {
        foreach ((array) glob($dir . DIRECTORY_SEPARATOR . 'rl_*.json') as $f) {
            if (is_string($f) && @filemtime($f) < $now - 86400) {
                @unlink($f);
            }
        }
    }
    return $ok;
}

/** Removes characters that could inject extra mail headers. */
function vo_header_safe(string $value): string
{
    return trim(preg_replace('/[\r\n\t\x00-\x1F\x7F]+/', ' ', $value) ?? '');
}

function vo_mime_header(string $value): string
{
    $value = vo_header_safe($value);
    return preg_match('/[^\x20-\x7E]/', $value) ? '=?UTF-8?B?' . base64_encode($value) . '?=' : $value;
}

function vo_mail_ready(): bool
{
    $c = vo_config();
    if (!filter_var($c['mail_from'], FILTER_VALIDATE_EMAIL) || vo_recipients() === []) {
        return false;
    }
    if ($c['mail_transport'] === 'mail') {
        return function_exists('mail');
    }
    return $c['mail_transport'] === 'smtp' && $c['smtp_host'] !== '';
}

/** @return string[] */
function vo_recipients(): array
{
    $list = array_map('trim', explode(',', (string) vo_config()['sales_recipients']));
    return array_values(array_filter($list, static fn ($e) => (bool) filter_var($e, FILTER_VALIDATE_EMAIL)));
}

/**
 * Sends a plain-text email. Returns true only when the server accepted the message.
 * Throws RuntimeException with a non-sensitive reason on failure.
 */
function vo_send_mail(string $subject, string $body, string $replyToEmail, string $replyToName): bool
{
    $c    = vo_config();
    $from = vo_header_safe((string) $c['mail_from']);
    $to   = vo_recipients();
    $host = parse_url((string) $c['site_url'], PHP_URL_HOST) ?: 'localhost';

    $headers = [
        'Date: ' . date('r'),
        'From: ' . vo_mime_header((string) $c['mail_from_name']) . ' <' . $from . '>',
        'Reply-To: ' . vo_mime_header($replyToName) . ' <' . vo_header_safe($replyToEmail) . '>',
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $host . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        'X-Mailer: CloudMate-VPS-Offers',
    ];
    $encodedBody = rtrim(chunk_split(base64_encode($body), 76, "\r\n"));

    if ($c['mail_transport'] === 'mail') {
        $ok = mail(implode(', ', $to), vo_mime_header($subject), $encodedBody, implode("\r\n", array_slice($headers, 1)), '-f' . $from);
        if (!$ok) {
            throw new RuntimeException('mail() returned false');
        }
        return true;
    }

    $message = implode("\r\n", array_merge(
        $headers,
        ['To: ' . implode(', ', $to), 'Subject: ' . vo_mime_header($subject), '', $encodedBody]
    ));
    vo_smtp_send($from, $to, $message);
    return true;
}

/** Minimal SMTP client (AUTH LOGIN/PLAIN, STARTTLS or implicit TLS). */
function vo_smtp_send(string $from, array $to, string $message): void
{
    $c       = vo_config();
    $enc     = strtolower((string) $c['smtp_encryption']);
    $timeout = max(5, (int) $c['smtp_timeout']);
    $remote  = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $c['smtp_host'] . ':' . (int) $c['smtp_port'];
    $ctx     = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true]]);

    $fp = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        throw new RuntimeException('SMTP connect failed (' . $errno . ')');
    }
    stream_set_timeout($fp, $timeout);

    $read = static function () use ($fp): array {
        $lines = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $lines .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return [(int) substr($lines, 0, 3), $lines];
    };
    $cmd = static function (string $command, array $expect) use ($fp, $read): string {
        fwrite($fp, $command . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $expect, true)) {
            // Never echo the command itself: AUTH steps carry encoded credentials.
            $label = preg_match('/^(EHLO|STARTTLS|AUTH|MAIL|RCPT|DATA|QUIT)\b/', $command, $m) ? $m[1] : 'step';
            throw new RuntimeException('SMTP ' . $label . ' rejected (' . $code . ')');
        }
        return $text;
    };

    try {
        [$code] = $read();
        if ($code !== 220) {
            throw new RuntimeException('SMTP greeting rejected (' . $code . ')');
        }
        $ehloHost = parse_url((string) $c['site_url'], PHP_URL_HOST) ?: 'localhost';
        $ehlo = $cmd('EHLO ' . $ehloHost, [250]);

        if ($enc === 'tls') {
            $cmd('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('SMTP STARTTLS negotiation failed');
            }
            $ehlo = $cmd('EHLO ' . $ehloHost, [250]);
        }

        if ($c['smtp_username'] !== '') {
            if (stripos($ehlo, 'AUTH') !== false && preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $ehlo) && !preg_match('/AUTH[ =][^\r\n]*LOGIN/i', $ehlo)) {
                $cmd('AUTH PLAIN ' . base64_encode("\0" . $c['smtp_username'] . "\0" . $c['smtp_password']), [235]);
            } else {
                $cmd('AUTH LOGIN', [334]);
                $cmd(base64_encode((string) $c['smtp_username']), [334]);
                $cmd(base64_encode((string) $c['smtp_password']), [235]);
            }
        }

        $cmd('MAIL FROM:<' . $from . '>', [250]);
        foreach ($to as $rcpt) {
            $cmd('RCPT TO:<' . $rcpt . '>', [250, 251]);
        }
        $cmd('DATA', [354]);
        // Dot-stuffing for any line beginning with "." (headers/body are base64, but be safe).
        $data = preg_replace('/^\./m', '..', $message);
        $cmd($data . "\r\n.", [250]);
        $cmd('QUIT', [221, 250]);
    } finally {
        fclose($fp);
    }
}

/**
 * Sends one server-side event to the Meta Conversions API, if configured.
 * Never throws; returns true when Meta accepted the event.
 */
function vo_capi_send(string $eventName, string $eventId, array $userData = [], array $customData = [], string $sourceUrl = ''): bool
{
    $c = vo_config();
    if ($c['meta_pixel_id'] === '' || $c['meta_capi_token'] === '' || !function_exists('curl_init')) {
        return false;
    }

    $user = [
        'client_ip_address' => vo_client_ip(),
        'client_user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
    ];
    foreach (['em', 'ph', 'fn', 'country'] as $k) {
        if (!empty($userData[$k])) {
            $user[$k] = [hash('sha256', strtolower(trim((string) $userData[$k])))];
        }
    }
    foreach (['fbc', 'fbp'] as $k) {
        if (!empty($userData[$k]) && preg_match('/^fb\.\d\.\d+\.[A-Za-z0-9_\-.]+$/', (string) $userData[$k])) {
            $user[$k] = (string) $userData[$k];
        }
    }

    $event = [
        'event_name'       => $eventName,
        'event_time'       => time(),
        'event_id'         => $eventId,
        'action_source'    => 'website',
        'event_source_url' => $sourceUrl !== '' ? $sourceUrl : (string) $c['site_url'],
        'user_data'        => $user,
    ];
    if ($customData) {
        $event['custom_data'] = $customData;
    }
    $payload = ['data' => [$event]];
    if ($c['meta_test_event_code'] !== '') {
        $payload['test_event_code'] = (string) $c['meta_test_event_code'];
    }

    $url = 'https://graph.facebook.com/' . rawurlencode((string) $c['meta_graph_version']) . '/' . $c['meta_pixel_id'] . '/events';
    $ch  = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query(['data' => json_encode($payload['data']), 'access_token' => $c['meta_capi_token']] + (isset($payload['test_event_code']) ? ['test_event_code' => $payload['test_event_code']] : [])),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_CONNECTTIMEOUT => 2,
    ]);
    $res  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200) {
        error_log('[vps-offers] CAPI ' . $eventName . ' failed with HTTP ' . $code);
        return false;
    }
    return is_string($res);
}

/** Options for the contact form "Service" field (shared by the form and its validator). */
function vo_services(): array
{
    return [
        'vps'         => 'VPS Hosting',
        'managed-vps' => 'Managed VPS',
        'dedicated'   => 'Dedicated Server',
        'cloud'       => 'Cloud Server',
        'colocation'  => 'Server Colocation',
        'hosting'     => 'Shared / Reseller Hosting',
        'other'       => 'Other',
    ];
}

/** Dial codes offered next to the phone field (India first). */
function vo_dial_codes(): array
{
    return [
        '+91'  => 'India',        '+1'   => 'United States / Canada', '+44'  => 'United Kingdom',
        '+971' => 'UAE',          '+966' => 'Saudi Arabia',           '+974' => 'Qatar',
        '+965' => 'Kuwait',       '+968' => 'Oman',                   '+973' => 'Bahrain',
        '+65'  => 'Singapore',    '+60'  => 'Malaysia',               '+61'  => 'Australia',
        '+64'  => 'New Zealand',  '+49'  => 'Germany',                '+33'  => 'France',
        '+31'  => 'Netherlands',  '+353' => 'Ireland',                '+977' => 'Nepal',
        '+880' => 'Bangladesh',   '+94'  => 'Sri Lanka',              '+27'  => 'South Africa',
        '+234' => 'Nigeria',      '+254' => 'Kenya',
    ];
}

/** Accepts Meta-style event IDs generated by script.js. */
function vo_event_id(string $value): string
{
    return preg_match('/^[A-Za-z0-9_\-]{8,64}$/', $value) ? $value : bin2hex(random_bytes(12));
}
