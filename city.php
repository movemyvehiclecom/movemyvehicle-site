<?php
// Local landing pages: /packers-and-movers-{region} (haryana, punjab,
// chandigarh, goa, mumbai) and /packers-and-movers-{city} for every city in
// partials/locations-data.php.
require __DIR__ . '/config.php';
require __DIR__ . '/partials/locations-data.php';
require __DIR__ . '/partials/route-pages-data.php';

require __DIR__ . '/partials/page-cache.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? strtolower(trim($_GET['slug'])) : '';

// Route pages (/packers-and-movers-hisar-to-delhi) share this URL pattern
if (isset($routePages[$slug]) && (isset($locCities[$routePages[$slug]['from']]) || isset($locations[$routePages[$slug]['from']]))) {
    $currentPage = 'cities';
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $base = 'https://movemyvehicle.in';
    mmv_page_cache_start('packers-and-movers-' . $slug);
    require __DIR__ . '/route.php';
    exit;
}

$isState = isset($locations[$slug]);
$city = $isState ? null : ($locCities[$slug] ?? null);

if (!$isState && !$city) {
    http_response_code(404);
    $currentPage = 'cities';
    $pageTitle = 'Page Not Found';
    $pageDesc = 'This page could not be found.';
    $canonicalPath = '/cities';
    $robotsMeta = 'noindex';
    ?><!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>
<section class="section"><div class="container" style="text-align:center;">
  <h1>Page not found</h1>
  <p>See all the <a href="/cities#local">cities we serve</a> or <a href="/get-quote">get a free quote</a>.</p>
</div></section>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html><?php
    exit;
}

$currentPage = 'cities';
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$base = 'https://movemyvehicle.in';
mmv_page_cache_start('packers-and-movers-' . $slug);

$regionSlug = $isState ? $slug : $city['region'];
$st = $locations[$regionSlug];
$region = $st['name'];
$cityMap = $st['cities'];

if ($isState) {
    $place = $region;
    $inLabel = $region;
    $canonicalPath = loc_url($slug);
    $pageTitle = $st['title'];
    $pageDesc = $st['desc'];
    $kw = loc_keywords($region, $region, $st['hindi'], $st['routes']);
} else {
    $place = $city['name'];
    $inLabel = $city['in'] ?? $region;
    $district = ($city['district'] !== '' && $city['district'] !== $place) ? $city['district'] . ' district, ' : '';
    $canonicalPath = loc_url($slug);
    $pageTitle = $city['title'] ?? loc_title($place);
    // Kept inside 120–160 characters for every city: no district, no phone.
    $pageDesc = $city['desc'] ?? 'Packers and movers in ' . $place . ', ' . $inLabel . ' — home shifting, office shifting, car and bike transport to any city in India. Insured, doorstep pickup.';
    $kw = loc_keywords($place, $inLabel, $city['hindi'], $st['routes']);
}

// Meta keywords: the main phrases plus a few of each other group
$pageKeywords = implode(', ', array_merge($kw['main'], array_slice($kw['shifting'], 0, 3), array_slice($kw['vehicle'], 0, 4), array_slice($kw['route'], 0, 4), array_slice($kw['local'], 0, 2)));

$fromParam = $isState ? '' : '&from=' . rawurlencode($place . ', ' . $inLabel);
$quoteUrl = '/get-quote?service=home' . $fromParam;
$carQuoteUrl = '/get-quote?service=vehicle' . $fromParam;
$waText = rawurlencode('Hi, I need a quote for shifting from ' . ($isState ? $place : $place . ', ' . $inLabel) . '.');

$faqs = $isState ? $st['faqs'] : array_merge($city['faqs'] ?? [], [
    ['What is the cost of packers and movers in ' . $place . '?', 'The cost depends on the volume of goods, the distance and the type of vehicle needed. Tell us your pickup in ' . $place . ' and your drop city on the quote page, or call ' . SITE_PHONE_DISPLAY . ', and we will share a clear estimate free of charge.'],
    ['Do you provide car transport from ' . $place . '?', 'Yes. We transport cars from ' . $place . ' to ' . $st['car_to'] . ' and every major city in India by carrier, with transit insurance and doorstep pickup.'],
    ['Can you shift my bike from ' . $place . ' to another city?', 'Yes, bikes and scooters are packed properly and moved from ' . $place . ' to any city in India. You can send your bike alone or along with your household goods.'],
    ['How long does shifting from ' . $place . ' to ' . $st['quick'][0] . ' take?', 'Moves from ' . $place . ' to ' . $st['quick'][0] . ' are usually delivered in ' . $st['quick'][1] . '. Long-distance routes typically take 3–7 days depending on the distance.'],
    ['Do you serve areas near ' . $place . '?', 'Yes. We pick up from ' . $place . ' and the localities and towns around it' . ($city['district'] !== '' ? ' in ' . $city['district'] . ' district and nearby districts' : '') . '. Call us to confirm your exact location.'],
]);

// Structured data: the service in this place, breadcrumb trail and FAQs
$crumbs = [['Home', '/'], ['Packers and Movers in ' . $region, loc_url($regionSlug)]];
if (!$isState) $crumbs[] = ['Packers and Movers in ' . $place, $canonicalPath];
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Packers and Movers in ' . $place,
            'serviceType' => 'Packers and movers, home shifting, car and bike transport',
            'provider' => ['@id' => $base . '/#business'],
            'areaServed' => $isState
                ? ['@type' => in_array($regionSlug, ['haryana', 'punjab', 'goa'], true) ? 'State' : 'City', 'name' => $region, 'containedInPlace' => ['@type' => 'Country', 'name' => 'India']]
                : ['@type' => 'City', 'name' => $place, 'containedInPlace' => ['@type' => 'AdministrativeArea', 'name' => $inLabel]],
            'url' => $base . $canonicalPath,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(function ($c, $i) use ($base) {
                return ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $base . $c[1]];
            }, $crumbs, array_keys($crumbs)),
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(function ($f) {
                return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
            }, $faqs),
        ],
    ],
];

$services = [
    ['🏠', 'Home Shifting', 'Packing, loading, transport and unloading of your complete household: furniture, appliances, kitchen and fragile items.', $quoteUrl],
    ['🚗', 'Car Transport', 'Safe car carrier service with doorstep pickup and delivery, transit insurance and shipment tracking.', $carQuoteUrl],
    ['🏍️', 'Bike Transport', 'Bikes and scooters packed with foam, bubble wrap and corrugated sheets, then moved to any city.', $carQuoteUrl],
    ['🏢', 'Office & Shop Shifting', 'Office, shop and godown goods moved with labelled packing so you can restart work quickly.', '/get-quote?service=office' . $fromParam],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<script type="application/ld+json">
<?php echo json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/local-seo.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="/">Home</a> /
      <a href="/cities">Cities</a> /
      <?php if ($isState): ?>Packers and Movers in <?php echo $h($region); ?><?php else: ?>
        <a href="<?php echo $h(loc_url($regionSlug)); ?>"><?php echo $h($region); ?></a> / <?php echo $h($place); ?>
      <?php endif; ?>
    </div>
    <h1>Packers and Movers in <?php echo $h($place); ?></h1>
    <p><?php echo $isState
        ? $h($st['hero'])
        : 'Home shifting, car transport and bike transport in ' . $h($place) . ', ' . $h($district . $inLabel) . ' — to anywhere in India.'; ?></p>
    <div class="ls-hero-actions">
      <a href="<?php echo $h($quoteUrl); ?>" class="btn btn-accent">Get Free Quote</a>
      <a href="tel:<?php echo $h(SITE_PHONE); ?>" class="btn ls-btn-light">📞 <?php echo $h(SITE_PHONE_DISPLAY); ?></a>
      <a href="https://wa.me/<?php echo $h(SITE_WHATSAPP); ?>?text=<?php echo $waText; ?>" class="btn ls-btn-light" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section">
  <div class="container ls-intro">
    <?php if ($isState): ?>
      <h2><?php echo $h($st['heading']); ?></h2>
      <?php foreach ($st['intro'] as $para): ?><p><?php echo $h($para); ?></p><?php endforeach; ?>
      <?php foreach ($st['local'] ?? [] as $sec): ?>
        <h3><?php echo $h($sec[0]); ?></h3>
        <p><?php echo $h($sec[1]); ?></p>
      <?php endforeach; ?>
      <p class="ls-hinglish"><?php echo $h($region); ?> (<?php echo $h($st['hindi']); ?>) mein kahin se bhi ghar ka saman shift karna ho ya car/bike doosre shehar bhejni ho, <?php echo $h(SITE_NAME); ?> packing se delivery tak sab sambhalta hai. Free quote ke liye call karein: <a href="tel:<?php echo $h(SITE_PHONE); ?>"><?php echo $h(SITE_PHONE_DISPLAY); ?></a>.</p>
    <?php else: ?>
      <h2>Reliable Packers and Movers in <?php echo $h($place); ?></h2>
      <p><?php echo $h($city['about']); ?></p>
      <?php foreach ($city['local'] ?? [] as $sec): ?>
        <h3><?php echo $h($sec[0]); ?></h3>
        <p><?php echo $h($sec[1]); ?></p>
      <?php endforeach; ?>
      <p>Our <?php echo $h($place); ?> service covers everything from a single room to a full house: packing with bubble wrap, corrugated sheets and cartons, careful loading, transport in a suitable vehicle and unloading at your new home. You get transit insurance, doorstep pickup and delivery, and can follow your shipment on our <a href="/track">tracking page</a>.</p>
      <p class="ls-hinglish"><?php echo $h($place); ?> (<?php echo $h($city['hindi']); ?>) mein ghar ka saman shift karna ho ya car/bike doosre shehar bhejni ho, <?php echo $h(SITE_NAME); ?> packing se delivery tak sab sambhalta hai. Free quote ke liye call karein: <a href="tel:<?php echo $h(SITE_PHONE); ?>"><?php echo $h(SITE_PHONE_DISPLAY); ?></a>.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Services in <?php echo $h($place); ?></span>
      <h2>What We Move From <?php echo $h($place); ?></h2>
    </div>
    <div class="grid grid-4">
      <?php foreach ($services as $sv): ?>
        <div class="card ls-service">
          <span class="ls-service-icon" aria-hidden="true"><?php echo $sv[0]; ?></span>
          <h3><?php echo $h($sv[1]); ?> in <?php echo $h($place); ?></h3>
          <p><?php echo $h($sv[2]); ?></p>
          <a class="card-link" href="<?php echo $h($sv[3]); ?>">Get quote →</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($isState): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?php echo $h($st['cities_label']); ?></span>
      <h2>Choose Your <?php echo $regionSlug === 'mumbai' || $regionSlug === 'chandigarh' ? 'Area' : 'City'; ?></h2>
      <p><?php echo $h($st['cities_note']); ?></p>
    </div>
    <?php if (!empty($st['areas'])): ?>
      <p style="text-align:center; margin-bottom:var(--space-5);">Doorstep pickup from every part of <?php echo $h($region); ?>, including <?php echo $h(implode(', ', $st['areas'])); ?>.</p>
    <?php endif; ?>
    <div class="ls-groups">
      <?php foreach ($st['groups'] as $gk => $gname): ?>
        <div class="ls-group">
          <h3><?php echo $h($gname); ?></h3>
          <div class="ls-chips">
            <?php foreach ($cityMap as $cs => $c): if ($c['group'] !== $gk) continue; ?>
              <a class="ls-chip<?php echo $cs === $st['focus'] ? ' is-focus' : ''; ?>" href="<?php echo $h(loc_url($cs)); ?>">Packers and Movers in <?php echo $h($c['name']); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php else: ?>
<section class="section">
  <div class="container ls-two">
    <?php if ($slug === 'hisar'): ?>
      <div class="ls-office">
        <h2>Our Office in Hisar</h2>
        <p class="ls-office-addr">📍 <strong><?php echo $h(SITE_NAME); ?></strong><br><?php echo $h(SITE_HISAR_ADDRESS); ?></p>
        <p>📞 <a href="tel:<?php echo $h(SITE_PHONE); ?>"><?php echo $h(SITE_PHONE_DISPLAY); ?></a> · 🕒 Mon–Sun, 9am–8pm</p>
        <a class="btn btn-accent" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode(SITE_NAME . ' ' . SITE_HISAR_ADDRESS); ?>" target="_blank" rel="noopener">Get Directions</a>
      </div>
    <?php endif; ?>
    <?php if (!empty($city['areas'])): ?>
      <div>
        <h2>Areas We Cover in <?php echo $h($place); ?></h2>
        <p>Doorstep pickup from every sector and colony of <?php echo $h($place); ?>, including:</p>
        <ul class="ls-areas">
          <?php foreach ($city['areas'] as $a): ?><li><?php echo $h($a); ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <div>
      <h2>Packers and Movers Near <?php echo $h($place); ?></h2>
      <p>We also serve the towns around <?php echo $h($place); ?>:</p>
      <div class="ls-chips">
        <?php foreach ($city['near'] as $ns): if (!isset($locCities[$ns])) continue; ?>
          <a class="ls-chip" href="<?php echo $h(loc_url($ns)); ?>">Packers and Movers in <?php echo $h($locCities[$ns]['name']); ?></a>
        <?php endforeach; ?>
        <a class="ls-chip is-focus" href="<?php echo $h(loc_url($regionSlug)); ?>">All <?php echo $h($region); ?> <?php echo $regionSlug === 'mumbai' || $regionSlug === 'chandigarh' ? 'areas' : 'cities'; ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Popular Routes</span>
      <h2>Shifting From <?php echo $h($place); ?> to Other Cities</h2>
      <p>Typical road transit times. Exact dates are confirmed when you book.</p>
    </div>
    <div class="ls-routes">
      <?php foreach ($st['routes'] as $r): ?>
        <a class="ls-route" href="/get-quote?service=home<?php echo $h($fromParam); ?>&amp;to=<?php echo $h(rawurlencode($r[0])); ?>">
          <span><?php echo $h($place); ?> → <?php echo $h($r[0]); ?></span>
          <b><?php echo $h($r[1]); ?></b>
        </a>
      <?php endforeach; ?>
    </div>
    <?php $myRoutes = array_filter(array_keys($routePages), function ($s) use ($routePages, $slug) { return $routePages[$s]['from'] === $slug || $routePages[$s]['to_page'] === $slug; }); ?>
    <?php if ($myRoutes): ?>
      <div class="ls-chips" style="justify-content:center; margin-top:var(--space-5);">
        <?php foreach ($myRoutes as $rs): ?>
          <a class="ls-chip is-focus" href="<?php echo $h(loc_url($rs)); ?>">Packers and Movers from <?php echo $h(($locCities[$routePages[$rs]['from']] ?? $locations[$routePages[$rs]['from']])['name']); ?> to <?php echo $h($routePages[$rs]['to']); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why<?php echo $h(SITE_NAME); ?></span>
      <h2>Why Families in <?php echo $h($place); ?> Choose Us</h2>
    </div>
    <div class="grid grid-3">
      <div class="card"><h3>📦 Proper Packing</h3><p>Bubble wrap, foam, corrugated sheets and strong cartons for furniture, electronics and kitchen items.</p></div>
      <div class="card"><h3>🛡️ Transit Insurance</h3><p>Insurance cover is available on every move, so your goods and vehicles are protected on the road.</p></div>
      <div class="card"><h3>🚚 Doorstep Pickup</h3><p>We collect from your home in <?php echo $h($place); ?> and deliver to your new address, not a far-off godown.</p></div>
      <div class="card"><h3>📍 Shipment Tracking</h3><p>Track every stage of your move with your Bilty (LR) number on our <a href="/track">tracking page</a>.</p></div>
      <div class="card"><h3>💬 Clear Quotes</h3><p>A written quotation before you book, so you know exactly what is included.</p></div>
      <div class="card"><h3>🇮🇳 Pan India Network</h3><p>From <?php echo $h($place); ?> to 500+ cities across India, with our own hubs in <?php echo $h(implode(', ', array_slice($siteHubs, 0, -1)) . ' and ' . end($siteHubs)); ?>.</p></div>
    </div>
  </div>
</section>

<section class="section section-alt" id="searches">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Popular Searches</span>
      <h2>Popular Searches for Packers and Movers in <?php echo $h($place); ?></h2>
      <p>People looking for these services in <?php echo $h($place); ?> often search for:</p>
    </div>
    <div class="ls-groups">
      <?php foreach (['main' => 'Packers and Movers', 'shifting' => 'Home & Office Shifting', 'vehicle' => 'Car & Bike Transport', 'route' => 'Shifting Routes', 'local' => 'Hindi & Hinglish'] as $kk => $kl): if (empty($kw[$kk])) continue; ?>
        <div class="ls-group">
          <h3><?php echo $h($kl); ?></h3>
          <ul class="ls-searches">
            <?php foreach ($kw[$kk] as $k): ?><li><?php echo $h($k); ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="faq">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">FAQs</span>
      <h2>Packers and Movers in <?php echo $h($place); ?>: Common Questions</h2>
    </div>
    <div style="max-width:760px; margin:0 auto;">
      <?php foreach ($faqs as $f): ?>
        <details class="faq-item">
          <summary><?php echo $h($f[0]); ?></summary>
          <p><?php echo $h($f[1]); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-banner hiw-cta">
      <div>
        <h2>Moving From <?php echo $h($place); ?>?</h2>
        <p>Tell us your pickup and drop address for a free, no-obligation quote.</p>
      </div>
      <div class="cta-actions">
        <a href="<?php echo $h($quoteUrl); ?>" class="btn btn-primary">Get Free Quote</a>
        <a href="tel:<?php echo $h(SITE_PHONE); ?>" class="btn btn-outline-dark">📞 Call <?php echo $h(SITE_PHONE_DISPLAY); ?></a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
