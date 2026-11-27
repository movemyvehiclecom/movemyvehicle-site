<?php
// Real, verified customer reviews only. Used on the homepage (testimonials)
// and the /reviews page. An empty array is fine — both places then show an
// honest "collecting reviews" message instead.
//
// Reviews submitted on the /reviews form are approved on /review-admin and
// show up automatically. You can also add a review by hand here, one entry
// per review (e.g. one a customer sent on WhatsApp):
//
//   [
//       'name'    => 'Customer name',
//       'city'    => 'Their city',
//       'service' => 'Car Transport',   // Car Transport | Bike Transport | Home Shifting | Office Shifting
//       'rating'  => 5,                 // 1–5
//       'text'    => 'What they wrote, unedited.',
//   ],
$reviews = [];

// Plus reviews submitted on the /reviews form and approved on /review-admin
require_once __DIR__ . '/review-store.php';
$reviews = array_merge(mmv_published_reviews(), $reviews);

// Short label shown under the reviewer's name, e.g. "Car Transport · Amritsar"
foreach ($reviews as $i => $r) {
    if (empty($reviews[$i]['role'])) {
        $reviews[$i]['role'] = trim(($r['service'] ?? 'Customer') . (!empty($r['city']) ? ' · ' . $r['city'] : ''));
    }
}
