<?php
// Serves the last real quote-request events (logged by quote-handler.php) for
// the homepage globe. Returns [] until real bookings exist — no fake data.
header('Content-Type: application/json');

$file = __DIR__ . '/data/activity.json';
$data = [];

if (is_file($file)) {
    $raw = file_get_contents($file);
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

$cutoff = time() - 30 * 86400; // enquiries from the last 30 days
$data = array_values(array_filter($data, function ($entry) use ($cutoff) {
    return isset($entry['time']) && $entry['time'] >= $cutoff;
}));

usort($data, function ($a, $b) {
    return $b['time'] - $a['time'];
});

echo json_encode(array_slice($data, 0, 10));
