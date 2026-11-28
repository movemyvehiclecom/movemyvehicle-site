<?php
// Storage for customer reviews submitted on /reviews, plus the list of phone
// numbers that have sent a quote/contact enquiry (used to mark a review as
// "Verified Customer"). Everything lives in /data, which .htaccess blocks from
// the web. Phone numbers are stored only as hashes, never in plain text.
//
// NOTE for deploys: never upload local data/*.json over the server's copies —
// the live files hold real submissions.

define('MMV_REVIEWS_FILE', __DIR__ . '/../data/reviews.json');
define('MMV_PHONES_FILE', __DIR__ . '/../data/enquiry-phones.json');

// Last 10 digits, so +91 98765 43210 and 9876543210 match each other
function mmv_phone_key($phone) {
    $digits = preg_replace('/\D/', '', (string) $phone);
    if (strlen($digits) < 7) return '';
    return hash('sha256', 'mmv|' . substr($digits, -10));
}

// Read-modify-write a JSON file under an exclusive lock. Returns false if the
// file can't be opened (e.g. folder not writable on the host).
function mmv_json_update($file, callable $change) {
    $fp = @fopen($file, 'c+');
    if (!$fp) return false;
    $result = false;
    if (flock($fp, LOCK_EX)) {
        $data = json_decode(stream_get_contents($fp), true);
        if (!is_array($data)) $data = [];
        $data = $change($data);
        ftruncate($fp, 0);
        rewind($fp);
        $result = fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
    return $result;
}

function mmv_json_read($file) {
    if (!is_readable($file)) return [];
    $data = json_decode((string) @file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function mmv_remember_phone($phone) {
    $key = mmv_phone_key($phone);
    if ($key === '') return;
    mmv_json_update(MMV_PHONES_FILE, function ($keys) use ($key) {
        if (!in_array($key, $keys, true)) $keys[] = $key;
        return array_slice($keys, -5000);
    });
}

function mmv_is_known_phone($phone) {
    $key = mmv_phone_key($phone);
    return $key !== '' && in_array($key, mmv_json_read(MMV_PHONES_FILE), true);
}

function mmv_load_reviews() {
    return mmv_json_read(MMV_REVIEWS_FILE);
}

// Why a review should wait for a manual check instead of going live at once ('' = publish now).
// Every star rating is published the same way; only spam and abuse signals hold a review back.
function mmv_review_hold_reason(array $review, array $existing) {
    $text = (string) ($review['text'] ?? '');
    $all = ($review['name'] ?? '') . ' ' . ($review['city'] ?? '') . ' ' . $text;
    if (mb_strlen(trim($text)) < 8) return 'very short';
    if (preg_match('~https?://|www\.|\b[a-z0-9-]+\.(com|in|net|org|xyz|co|io|info|biz|site|online|top|ru|cn)\b~i', $all)) return 'contains a link';
    if (preg_match('~[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}~i', $all)) return 'contains an e-mail address';
    if (preg_match('~(\d[\s\-().]*){7,}~', $all)) return 'contains a phone number';
    if (preg_match('~[<>{}]|\[url|\[link~i', $all)) return 'contains code or markup';
    if (preg_match('~(.)\1{7,}~u', $text)) return 'repeated characters';
    $bad = ['fuck', 'shit', 'bitch', 'bastard', 'asshole', 'porn', 'sex', 'casino', 'betting', 'crypto', 'bitcoin', 'loan',
            'viagra', 'madarchod', 'bhenchod', 'behenchod', 'chutiya', 'chutiye', 'gandu', 'randi', 'harami', 'kamina',
            'bsdk', 'mc ', 'bc ', 'lodu', 'lund'];
    $lower = ' ' . mb_strtolower($all) . ' ';
    foreach ($bad as $w) {
        if (mb_strpos($lower, ' ' . $w) !== false) return 'possible abuse or spam word';
    }
    $norm = function ($s) { return preg_replace('/\s+/', ' ', mb_strtolower(trim((string) $s))); };
    $mineKey = $review['phone_key'] ?? '';
    foreach ($existing as $r) {
        if ($norm($r['text'] ?? '') === $norm($text)) return 'same text as an earlier review';
        if ($mineKey !== '' && ($r['phone_key'] ?? '') === $mineKey && ($r['status'] ?? '') === 'approved'
            && ($review['created'] ?? time()) - (int) ($r['created'] ?? 0) < 30 * 86400) return 'second review from the same phone within 30 days';
    }
    return '';
}

// Saves a new review. Clean reviews are published at once ("approved", auto => true);
// ones with spam/abuse signals wait as "pending" for /review-admin.
// Returns ['id' => ..., 'status' => ..., 'hold' => reason] or false.
function mmv_add_review(array $review) {
    $review['id'] = bin2hex(random_bytes(6));
    $review['created'] = time();
    $saved = null;
    $ok = mmv_json_update(MMV_REVIEWS_FILE, function ($all) use ($review, &$saved) {
        $reason = mmv_review_hold_reason($review, $all);
        $review['status'] = $reason === '' ? 'approved' : 'pending';
        $review['auto'] = $reason === '';
        if ($reason !== '') $review['hold'] = $reason;
        // At most 300 reviews waiting for approval, so spam can't fill the disk
        $pending = count(array_filter($all, function ($r) { return ($r['status'] ?? '') === 'pending'; }));
        // and at most 30 auto-published reviews a day, so a flood still needs a human look
        $today = count(array_filter($all, function ($r) { return !empty($r['auto']) && (int) ($r['created'] ?? 0) > time() - 86400; }));
        if ($review['status'] === 'approved' && $today >= 30) {
            $review['status'] = 'pending'; $review['auto'] = false; $review['hold'] = 'more than 30 reviews today';
        }
        if ($review['status'] === 'approved' || $pending < 300) {
            $all[] = $review;
            $saved = ['id' => $review['id'], 'status' => $review['status'], 'hold' => $review['hold'] ?? ''];
        }
        return $all;
    });
    return $ok && $saved ? $saved : false;
}

function mmv_set_review_status($id, $status) {
    return mmv_json_update(MMV_REVIEWS_FILE, function ($all) use ($id, $status) {
        foreach ($all as $i => $r) {
            if (($r['id'] ?? '') === $id) {
                if ($status === 'delete') {
                    unset($all[$i]);
                } else {
                    $all[$i]['status'] = $status;
                    $all[$i]['updated'] = time();
                }
            }
        }
        return array_values($all);
    });
}

// Approved reviews in the format the site displays (newest first, no phone data)
function mmv_published_reviews() {
    $out = [];
    foreach (mmv_load_reviews() as $r) {
        if (($r['status'] ?? '') !== 'approved') continue;
        $out[] = [
            'name' => $r['name'],
            'city' => $r['city'] ?? '',
            'service' => $r['service'] ?? '',
            'rating' => (int) ($r['rating'] ?? 5),
            'text' => $r['text'],
            'verified' => !empty($r['verified']),
            'date' => (int) ($r['created'] ?? 0),
        ];
    }
    usort($out, function ($a, $b) { return $b['date'] - $a['date']; });
    return $out;
}
