<?php
header('Content-Type: application/xml; charset=UTF-8');
require __DIR__ . '/config.php';
require __DIR__ . '/partials/blog-data.php';
require __DIR__ . '/partials/locations-data.php';
require __DIR__ . '/partials/route-pages-data.php';

$base = 'https://movemyvehicle.in';

// [path, priority, source file]: lastmod comes from the file's own change date.
$pages = [
    ['/', '1.0', 'index.php'],
    ['/services', '0.9', 'services.php'],
    ['/get-quote', '0.9', 'get-quote.php'],
    ['/how-it-works', '0.8', 'how-it-works.php'],
    ['/cities', '0.8', 'cities.php'],
    ['/blog', '0.7', 'partials/blog-data.php'],
    ['/gallery', '0.5', 'gallery.php'],
    ['/track', '0.6', 'track.php'],
    ['/reviews', '0.6', 'reviews.php'],
    ['/contact', '0.7', 'contact.php'],
    ['/payments', '0.5', 'payments.php'],
    ['/privacy-policy', '0.3', 'privacy-policy.php'],
    ['/terms', '0.3', 'terms.php'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $p) {
    echo '  <url><loc>' . htmlspecialchars($base . $p[0]) . '</loc><lastmod>' . date('Y-m-d', filemtime(__DIR__ . '/' . $p[2])) . '</lastmod><priority>' . $p[1] . '</priority></url>' . "\n";
}

// Local pages: region pages, then every city/area page
$locMod = date('Y-m-d', max(filemtime(__DIR__ . '/partials/locations-data.php'), filemtime(__DIR__ . '/partials/haryana-data.php')));
foreach ($locations as $slug => $r) {
    echo '  <url><loc>' . htmlspecialchars($base . loc_url($slug)) . '</loc><lastmod>' . $locMod . '</lastmod><priority>0.8</priority></url>' . "\n";
}
foreach ($locCities as $slug => $c) {
    $isFocus = $slug === $locations[$c['region']]['focus'];
    echo '  <url><loc>' . htmlspecialchars($base . loc_url($slug)) . '</loc><lastmod>' . $locMod . '</lastmod><priority>' . ($isFocus ? '0.9' : '0.7') . '</priority></url>' . "\n";
}

// Route pages: /packers-and-movers-{from}-to-{to}
$routeMod = date('Y-m-d', filemtime(__DIR__ . '/partials/route-pages-data.php'));
foreach ($routePages as $slug => $rp) {
    echo '  <url><loc>' . htmlspecialchars($base . loc_url($slug)) . '</loc><lastmod>' . $routeMod . '</lastmod><priority>0.7</priority></url>' . "\n";
}

foreach ($blogPosts as $post) {
    echo '  <url><loc>' . htmlspecialchars($base . '/blog/' . $post['slug']) . '</loc><lastmod>' . htmlspecialchars($post['date']) . '</lastmod><priority>0.6</priority></url>' . "\n";
}

echo '</urlset>' . "\n";
