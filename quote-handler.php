<?php
require __DIR__ . '/config.php';
require __DIR__ . '/partials/review-store.php';


// Strips newlines so user input can never inject extra mail headers.
function clean_header_value($value) {
    return str_replace(["\r", "\n"], '', $value);
}

function mmv_mail_team($subject, $body, $replyTo = '') {
    // Sending "From" a real mailbox on this domain (rather than a made-up no-reply@
    // address that doesn't exist) avoids the message being silently spam-filtered.
    $headers = 'From: ' . SITE_NAME . ' Website <' . SITE_EMAIL . ">\r\n";
    if ($replyTo !== '') {
        $headers .= 'Reply-To: ' . clean_header_value($replyTo) . "\r\n";
    }
    $sent = @mail(SITE_EMAIL, clean_header_value($subject), $body, $headers);
    if (!$sent) {
        error_log('MoveMyVehicle: mail() failed: ' . $subject);
    }
    return $sent;
}

// Appends a real booking event for the homepage's live globe/feed. Best-effort:
// if the file isn't writable, the booking still goes through by email.
function log_activity($entry) {
    $file = __DIR__ . '/data/activity.json';
    $fp = @fopen($file, 'c+');
    if (!$fp) return;
    if (flock($fp, LOCK_EX)) {
        $contents = stream_get_contents($fp);
        $data = json_decode($contents, true);
        if (!is_array($data)) $data = [];
        $data[] = $entry;
        if (count($data) > 30) {
            $data = array_slice($data, -30);
        }
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($data));
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

// Every field is a plain string with a length cap; arrays or huge values are dropped.
function field($key, $max = 200) {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) return '';
    return mb_substr(trim($v), 0, $max);
}

// Only a place name goes on the public homepage feed: letters, spaces and
// , . - ( ) — no digits, links or phone numbers, so nobody can post an ad there.
function public_place($s) {
    $clean = function ($p) {
        $p = trim(preg_replace('/\s+/u', ' ', (string) $p));
        if ($p === '' || preg_match('/[0-9@]|https?:|www\.|\.(com|in|net|org|xyz)\b/i', $p)) return '';
        if (!preg_match('/^[\p{L}\p{M} ,.\-()]+$/u', $p)) return '';
        return mb_substr($p, 0, 40);
    };
    $whole = $clean($s);
    if ($whole !== '') return $whole;
    // "Sector 14, Hisar" -> "Hisar": fall back to the last comma-separated part
    $parts = explode(',', (string) $s);
    return count($parts) > 1 ? $clean(end($parts)) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

// Forms may only be sent from this website's own pages (blocks cross-site and scripted spam).
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

// Per-connection limit: 5 forms in 10 minutes and 20 a day, so the inbox,
// reviews and homepage feed can't be flooded by a bot.
function mmv_form_rate_limited() {
    $ipKey = hash('sha256', 'form-ip|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $limited = false;
    mmv_json_update(__DIR__ . '/data/form-limits.json', function ($d) use ($ipKey, &$limited) {
        $now = time();
        foreach ($d as $k => $hits) {
            $d[$k] = array_values(array_filter((array) $hits, function ($t) use ($now) { return $t > $now - 86400; }));
            if (!$d[$k]) unset($d[$k]);
        }
        $mine = $d[$ipKey] ?? [];
        $recent = count(array_filter($mine, function ($t) use ($now) { return $t > $now - 600; }));
        if ($recent >= 5 || count($mine) >= 20) { $limited = true; return $d; }
        $d[$ipKey][] = $now;
        return $d;
    });
    return $limited;
}

$formType = field('form_type');
if (!in_array($formType, ['contact', 'review'], true)) {
    $formType = 'quote';
}
$redirectPages = ['contact' => '/contact', 'review' => '/reviews', 'quote' => '/get-quote'];
$redirectPage = $redirectPages[$formType];

if (mmv_form_rate_limited()) {
    header('Location: ' . $redirectPage . '?error=1');
    exit;
}

// Honeypot: real visitors never see or fill the "website" field; bots usually do.
if (field('website') !== '') {
    header('Location: ' . $redirectPage . '?sent=1');
    exit;
}

$name = field('name', 80);
$phone = field('phone', 20);
$email = field('email', 120);
$message = field('message', 3000);

$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($phone === '' || !preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) $errors[] = 'A valid phone number is required.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email address is not valid.';

$serviceType = field('service_type');
if (!in_array($serviceType, ['home', 'office', 'vehicle'], true)) {
    $serviceType = 'vehicle';
}
$isShifting = $serviceType === 'home' || $serviceType === 'office';

$vehicleType = '';
$vehicleModel = '';
$moveType = '';
$pickupCity = '';
$dropCity = '';
$preferredDate = '';

if ($formType === 'quote') {
    $pickupCity = field('pickup_city');
    $dropCity = field('drop_city');
    $preferredDate = field('preferred_date');

    if ($pickupCity === '') $errors[] = 'Pickup location is required.';
    if ($dropCity === '') $errors[] = 'Drop location is required.';

    if ($isShifting) {
        $moveType = field('move_type');
        if ($moveType === '') $errors[] = 'Please select a home/office size.';
    } else {
        $vehicleType = field('vehicle_type');
        $vehicleModel = field('vehicle_model');
        if ($vehicleType === '') $errors[] = 'Please select a vehicle type.';
    }
}

// Customer review submissions: emailed to the team to verify before publishing
$reviewCity = '';
$reviewService = '';
$reviewRating = 0;
if ($formType === 'review') {
    $reviewCity = field('city');
    $reviewService = field('review_service');
    if (!in_array($reviewService, ['Car Transport', 'Bike Transport', 'Home Shifting', 'Office Shifting'], true)) {
        $errors[] = 'Please choose the service you used.';
    }
    $reviewRating = (int) field('rating');
    if ($reviewRating < 1 || $reviewRating > 5) $errors[] = 'Please choose a rating.';
    if ($message === '') $errors[] = 'Please write your review.';
}

if (!empty($errors)) {
    header('Location: ' . $redirectPage . '?error=1');
    exit;
}

// Clean reviews go live at once; reviews with spam/abuse signals wait on /review-admin
// (see mmv_review_hold_reason). A review is marked verified when its phone number has
// sent us a quote/contact enquiry.
$reviewVerified = false;
$reviewSaved = false;
$reviewResult = false;
if ($formType === 'review') {
    $reviewVerified = mmv_is_known_phone($phone);
    $reviewResult = mmv_add_review([
        'name' => mb_substr($name, 0, 60),
        'city' => mb_substr($reviewCity, 0, 60),
        'service' => $reviewService,
        'rating' => $reviewRating,
        'text' => mb_substr($message, 0, 1500),
        'phone_key' => mmv_phone_key($phone),
        'verified' => $reviewVerified,
    ]);
    $reviewSaved = $reviewResult !== false;
} else {
    mmv_remember_phone($phone);
}

$subjectLabels = [
    'home' => 'New Packers & Movers Quote Request — ',
    'office' => 'New Office Shifting Quote Request — ',
    'vehicle' => 'New Transport Quote Request — ',
];
if ($formType === 'quote') {
    $subject = $subjectLabels[$serviceType] . $name;
} elseif ($formType === 'review') {
    $subject = 'New Customer Review (' . $reviewRating . '/5) — ' . $name;
} else {
    $subject = 'New Contact Message — ' . $name;
}

$bodyLines = [
    'Name: ' . $name,
    'Phone: ' . $phone,
    'Email: ' . ($email !== '' ? $email : 'Not provided'),
];

if ($formType === 'quote') {
    if ($isShifting) {
        $bodyLines[] = 'Service: ' . ($serviceType === 'home' ? 'Packers & Movers (Home Shifting)' : 'Office Shifting');
        $bodyLines[] = ($serviceType === 'home' ? 'Home Size' : 'Office Size') . ': ' . $moveType;
        $bodyLines[] = 'Pickup Location: ' . $pickupCity;
        $bodyLines[] = 'Drop Location: ' . $dropCity;
        $bodyLines[] = 'Preferred Moving Date: ' . ($preferredDate !== '' ? $preferredDate : 'Not specified');
    } else {
        $bodyLines[] = 'Vehicle Type: ' . $vehicleType;
        $bodyLines[] = 'Vehicle Model: ' . ($vehicleModel !== '' ? $vehicleModel : 'Not provided');
        $bodyLines[] = 'Pickup City: ' . $pickupCity;
        $bodyLines[] = 'Drop City: ' . $dropCity;
        $bodyLines[] = 'Preferred Date: ' . ($preferredDate !== '' ? $preferredDate : 'Not specified');
    }
}

if ($formType === 'review') {
    $bodyLines[] = 'City: ' . ($reviewCity !== '' ? $reviewCity : 'Not provided');
    $bodyLines[] = 'Service Used: ' . $reviewService;
    $bodyLines[] = 'Rating: ' . str_repeat('★', $reviewRating) . str_repeat('☆', 5 - $reviewRating) . ' (' . $reviewRating . '/5)';
    $bodyLines[] = 'Verified customer: ' . ($reviewVerified ? 'YES — this phone number has enquired with us before' : 'No match — this phone number has not enquired before, please check');
    $bodyLines[] = '';
    if (!$reviewSaved) {
        $bodyLines[] = 'Could not save automatically (data folder not writable). To publish, add it to partials/reviews-data.php.';
    } elseif ($reviewResult['status'] === 'approved') {
        $bodyLines[] = 'PUBLISHED automatically on https://movemyvehicle.in/reviews. To remove it: https://movemyvehicle.in/review-admin';
    } else {
        $bodyLines[] = 'HELD for a check (' . $reviewResult['hold'] . '). Approve or reject it here: https://movemyvehicle.in/review-admin';
    }
}

$bodyLines[] = '';
$bodyLines[] = 'Message:';
$bodyLines[] = $message !== '' ? $message : '(none)';

$body = implode("\n", $bodyLines);

mmv_mail_team($subject, $body, $email);

// ---- Follow-up for the customer (quote and contact forms only) ----
// Plain text the customer typed may be repeated back to them, so strip links
// and cap the length: the form can't be used to send someone else an ad.
function mmv_echo_text($s, $max = 60) {
    $s = preg_replace('#(https?://|www\.)\S*#i', '', (string) $s);
    $s = trim(preg_replace('/[\r\n\t]+/', ' ', $s));
    return mb_substr($s, 0, $max);
}
if ($formType === 'quote' || $formType === 'contact') {
    $what = $formType === 'quote'
        ? ($isShifting ? ($serviceType === 'home' ? 'home shifting' : 'office shifting') . ($moveType !== '' ? ' (' . mmv_echo_text($moveType, 30) . ')' : '') : mmv_echo_text($vehicleType, 20) . ' transport')
        : 'your message';
    $route = ($formType === 'quote' && $pickupCity !== '') ? mmv_echo_text($pickupCity) . ' to ' . mmv_echo_text($dropCity) : '';
    $waText = 'Hi MoveMyVehicle, I just sent a ' . ($formType === 'quote' ? 'quote request for ' . $what . ($route !== '' ? ' from ' . $route : '') : 'message on your website')
        . '. Name: ' . mmv_echo_text($name, 40) . '.';

    // 1) WhatsApp button with these details on the thank-you page (kept in a short-lived session, never in the URL)
    session_name('mmvlead');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    if (@session_start()) {
        $_SESSION['lead'] = ['wa' => $waText, 'form' => $formType, 'time' => time()];
        session_write_close();
    }

    // 2) Confirmation email to the customer, only to the address they entered themselves
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $first = mmv_echo_text(strtok($name, ' '), 30);
        $lines = [
            'Hi ' . ($first !== '' ? $first : 'there') . ',',
            '',
            'Thank you for contacting ' . SITE_NAME . '. We have received ' . ($formType === 'quote' ? 'your quote request for ' . $what . ($route !== '' ? ' from ' . $route : '') : 'your message') . '.',
            'Our team will call you on the number you gave us, usually within a few working hours.',
            '',
            'Want a faster reply? WhatsApp us: https://wa.me/' . SITE_WHATSAPP,
            'Or call: ' . SITE_PHONE_DISPLAY,
            '',
            'For your safety: we accept payments only through movemyvehicle.in/payments (our UPI QR or Razorpay link). We never ask you to pay into a personal bank account.',
            '',
            'Team ' . SITE_NAME,
            'https://movemyvehicle.in',
            '',
            '(You received this one email because this address was entered on our website. If that was not you, please ignore it.)',
        ];
        $headers = 'From: ' . SITE_NAME . ' <' . SITE_EMAIL . ">\r\n" . 'Reply-To: ' . SITE_EMAIL . "\r\n" . "Content-Type: text/plain; charset=UTF-8\r\n";
        @mail(clean_header_value($email), 'We received your request - ' . SITE_NAME, implode("\n", $lines), $headers);
    }
}

if ($formType === 'quote' && public_place($pickupCity) !== '') {
    log_activity([
        'city' => public_place($pickupCity),
        'drop' => public_place($dropCity),
        'vehicle' => $isShifting ? ($serviceType === 'home' ? 'Home' : 'Office') : $vehicleType,
        'time' => time(),
    ]);
}

header('Location: ' . $redirectPage . '?sent=1' . ($reviewResult && $reviewResult['status'] === 'approved' ? '&live=1' : ''));
exit;
