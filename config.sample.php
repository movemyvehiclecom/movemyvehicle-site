<?php
// config.sample.php: copy of config.php with every secret replaced, for the cloud agent and GitHub Actions.
// The real config.php is never committed (see .gitignore).
// Central place to update brand/business details before going live.
define('SITE_NAME', 'MoveMyVehicle');
define('SITE_BADGE', 'Packers, Movers & Transport');
define('SITE_TAGLINE', 'Pan India Packers, Movers & Vehicle Transport');
define('SITE_PHONE', '+918307737937');
define('SITE_PHONE_DISPLAY', '83077 37937');
define('SITE_HELPLINE', '+918307737937');
define('SITE_HELPLINE_DISPLAY', '83077 37937');
define('SITE_EMAIL', 'move@movemyvehicle.in');
define('SITE_WHATSAPP', '918307737937');
define('SITE_INSTAGRAM', 'https://www.instagram.com/movemyvehicle.in/');
// Inferred from the hub list (Amritsar appears first) — confirm/update with the real registered address.
define('SITE_ADDRESS', 'Amritsar, Punjab, India');
define('SITE_WEBSITE_DISPLAY', 'www.movemyvehicle.in');
define('SITE_YEAR_FOUNDED', 2018);

// Hisar branch office (shown on the Hisar page, contact page, footer and in Google's structured data)
define('SITE_HISAR_ADDRESS', 'Opposite Cantt, Hisar, Haryana 125001');

$siteHubs = ['Amritsar', 'Hisar', 'Goa', 'Mumbai', 'Gurugram'];

// Password for /review-admin (where customer reviews are approved). Only a
// hash is stored here; to change the password, replace it with the output of:
//   php -r "echo password_hash('NEW-PASSWORD', PASSWORD_DEFAULT);"
define('REVIEW_ADMIN_PASSWORD_HASH', 'CHANGE_ME_NOT_REAL');

// Login for the private office app at /office (quotations, bills, bilty...).
// To change the password, use Settings inside the app.
define('OFFICE_PASSWORD_HASH', 'CHANGE_ME_NOT_REAL');
define('OFFICE_SECRET', 'CHANGE_ME_NOT_REAL');

// The host caches static files for 7 days (Cache-Control: max-age=604800).
// Appending the file's own last-modified time as a query string forces a
// fresh fetch the moment a CSS/JS file actually changes, with zero manual
// version-bumping needed on future deploys.
function asset_url($path) {
    $file = __DIR__ . $path;
    $v = file_exists($file) ? filemtime($file) : time();
    return $path . '?v=' . $v;
}
