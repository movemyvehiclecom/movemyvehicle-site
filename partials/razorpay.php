<?php
// Hosted Razorpay pages (cards, UPI, net banking, wallets): work without API keys.
if (!defined('MMV_PAY_PAGE')) define('MMV_PAY_PAGE', 'https://rzp.io/rzp/pwXcp3Ov');
if (!defined('MMV_PAY_LINK')) define('MMV_PAY_LINK', 'https://razorpay.me/@movemyvehicle');

// Razorpay Standard Checkout helpers. Keys come from the server environment or
// from the .env file in the site root (never served: .htaccess blocks dot-files).
// The key secret is only ever used here, on the server.

function rzp_env($name) {
    static $file = null;
    $v = getenv($name);
    if ($v !== false && $v !== '') return $v;
    if ($file === null) {
        $file = [];
        $path = dirname(__DIR__) . '/.env';
        if (is_readable($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) continue;
                [$k, $val] = explode('=', $line, 2);
                $file[trim($k)] = trim(trim($val), "\"'");
            }
        }
    }
    return $file[$name] ?? '';
}

function rzp_key_id() { return rzp_env('RAZORPAY_KEY_ID'); }

function rzp_configured() {
    return rzp_env('RAZORPAY_KEY_ID') !== '' && rzp_env('RAZORPAY_KEY_SECRET') !== '';
}

// Sends a JSON response and stops.
function rzp_json($status, $data) {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($data);
    exit;
}

// Reads a JSON (or form-encoded) POST body. Anything other than POST gets 405.
function rzp_read_post() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        rzp_json(405, ['error' => 'Method not allowed']);
    }
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $_POST;
}

// Calls the Razorpay REST API. Returns [httpStatus, decodedBody].
function rzp_api($method, $path, $body = null) {
    $ch = curl_init('https://api.razorpay.com/v1' . $path);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => rzp_env('RAZORPAY_KEY_ID') . ':' . rzp_env('RAZORPAY_KEY_SECRET'),
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ];
    if ($body !== null) $opts[CURLOPT_POSTFIELDS] = json_encode($body);
    curl_setopt_array($ch, $opts);
    $res = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    if ($res === false) {
        error_log('MoveMyVehicle Razorpay: request failed: ' . $err);
        return [0, null];
    }
    return [$status, json_decode($res, true)];
}

// HMAC-SHA256(order_id|payment_id, key_secret) must equal the signature Checkout returned.
function rzp_signature_valid($orderId, $paymentId, $signature) {
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, rzp_env('RAZORPAY_KEY_SECRET'));
    return hash_equals($expected, (string) $signature);
}

// Small per-IP rate limit for the payment endpoints (files in the system temp dir).
function rzp_rate_limited($bucket, $max, $windowSecs) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $file = sys_get_temp_dir() . '/mmv_rzp_' . $bucket . '_' . md5($ip);
    $now = time();
    $hits = [];
    if (is_readable($file)) {
        $hits = array_filter(explode(',', (string) @file_get_contents($file)), function ($t) use ($now, $windowSecs) {
            return $t !== '' && (int) $t > $now - $windowSecs;
        });
    }
    if (count($hits) >= $max) return true;
    $hits[] = $now;
    @file_put_contents($file, implode(',', $hits), LOCK_EX);
    return false;
}
