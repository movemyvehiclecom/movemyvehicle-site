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

// Saves a new review as "pending". Returns the new review's id, or false.
function mmv_add_review(array $review) {
    $review['id'] = bin2hex(random_bytes(6));
    $review['status'] = 'pending';
    $review['created'] = time();
    $ok = mmv_json_update(MMV_REVIEWS_FILE, function ($all) use ($review) {
        // At most 300 reviews waiting for approval, so spam can't fill the disk
        $pending = count(array_filter($all, function ($r) { return ($r['status'] ?? '') === 'pending'; }));
        if ($pending < 300) $all[] = $review;
        return $all;
    });
    return $ok ? $review['id'] : false;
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
