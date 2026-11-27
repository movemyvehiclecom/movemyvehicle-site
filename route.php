<?php
// Route landing page: /packers-and-movers-{from}-to-{to}. Included by city.php
// when the slug is a key of $routePages (partials/route-pages-data.php), so
// config, $locations, $locCities, $routePages, $slug, $base and $h are set.
$rt = $routePages[$slug];
// 'from' is a city slug, or a region hub slug (chandigarh, mumbai, goa…) for searches like "chandigarh to delhi"
$fromIsRegion = !isset($locCities[$rt['from']]);
$fromCity = $fromIsRegion ? ['name' => $locations[$rt['from']]['name'], 'region' => $rt['from']] : $locCities[$rt['from']];
$from = $fromCity['name'];
$to = $rt['to'];
$regionSlug = $fromCity['region'];
$region = $locations[$regionSlug]['name'];
// "Local team" only where we really have an office or hub (config.php $siteHubs)
$hasLocalTeam = in_array($from, $siteHubs, true) || in_array($region, $siteHubs, true) || ($rt['from'] === 'gurugram' && in_array('Gurugram', $siteHubs, true));

$canonicalPath = loc_url($slug);
$pageTitle = $rt['title'];
$pageDesc = $rt['desc'];
$pageKeywords = implode(', ', [
    "packers and movers from $from to $to", "packers and movers $from to $to", "$from to $to shifting",
    "house shifting from $from to $to", "car transport $from to $to", "bike transport $from to $to",
]);

$fromParam = '&from=' . rawurlencode($from . ', ' . $region) . '&to=' . rawurlencode($to);
$quoteUrl = '/get-quote?service=home' . $fromParam;
$carQuoteUrl = '/get-quote?service=vehicle' . $fromParam;
$waText = rawurlencode('Hi, I need a quote for shifting from ' . $from . ' to ' . $to . '.');

$crumbs = $fromIsRegion
    ? [['Home', '/'], ['Packers and Movers in ' . $region, loc_url($regionSlug)], [$from . ' to ' . $to, $canonicalPath]]
    : [['Home', '/'], ['Packers and Movers in ' . $region, loc_url($regionSlug)], ['Packers and Movers in ' . $from, loc_url($rt['from'])], [$from . ' to ' . $to, $canonicalPath]];
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Packers and Movers from ' . $from . ' to ' . $to,
            'serviceType' => 'Packers and movers, home shifting, car and bike transport',
            'provider' => ['@id' => $base . '/#business'],
            'areaServed' => [['@type' => 'City', 'name' => $from], ['@type' => 'City', 'name' => $to]],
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
            }, $rt['faqs']),
        ],
    ],
];

$services = [
    ['🏠', 'House Shifting', 'Packing, loading, transport and unloading of your complete household, with every carton labelled by room.', $quoteUrl],
    ['🚗', 'Car Transport', 'Car carrier with doorstep pickup in ' . $from . ', a condition report, and delivery to your ' . $to . ' address.', $carQuoteUrl],
    ['🏍️', 'Bike Transport', 'Bikes and scooters packed in foam and corrugated sheets, alone or with your household goods.', $carQuoteUrl],
    ['🏢', 'Office & Shop Shifting', 'Office, shop and godown goods packed and labelled so you can restart work quickly at the new address.', '/get-quote?service=office' . $fromParam],
];

// Other route pages from the same city, for internal links
$siblings = array_filter(array_keys($routePages), function ($s) use ($rt, $slug, $routePages) {
    return $s !== $slug && $routePages[$s]['from'] === $rt['from'];
});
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
      <a href="<?php echo $h(loc_url($regionSlug)); ?>"><?php echo $h($region); ?></a> /
      <?php if (!$fromIsRegion): ?><a href="<?php echo $h(loc_url($rt['from'])); ?>"><?php echo $h($from); ?></a> /<?php endif; ?>
      <?php echo $h($from . ' to ' . $to); ?>
    </div>
    <h1>Packers and Movers from <?php echo $h($from); ?> to <?php echo $h($to); ?></h1>
    <p>House shifting, car transport and bike transport from <?php echo $h($from); ?> to <?php echo $h($to); ?>: <?php echo $hasLocalTeam ? 'packed by our local ' . $h($from) . ' team' : 'packed and moved by our own crew'; ?>, insured, door to door.</p>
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
  <div class="container">
    <div class="ls-routes">
      <div class="ls-route"><span>Distance</span><b><?php echo $h($rt['distance']); ?></b></div>
      <div class="ls-route"><span>Route</span><b><?php echo $h($rt['via']); ?></b></div>
      <div class="ls-route"><span>Transit time</span><b><?php echo $h($rt['transit']); ?></b></div>
    </div>
  </div>
  <div class="container ls-intro">
    <h2><?php echo $h($from); ?> to <?php echo $h($to); ?> Shifting<?php echo $hasLocalTeam ? ', Handled by a Local Team' : ', Door to Door'; ?></h2>
    <p><?php echo $h($rt['intro']); ?></p>
    <?php foreach ($rt['sections'] as $sec): ?>
      <h3><?php echo $h($sec[0]); ?></h3>
      <p><?php echo $h($sec[1]); ?></p>
    <?php endforeach; ?>
    <p>Every move includes transit insurance on request, doorstep pickup and delivery, and shipment tracking with your Bilty (LR) number on our <a href="/track">tracking page</a>.</p>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?php echo $h($from); ?> → <?php echo $h($to); ?></span>
      <h2>What We Move From <?php echo $h($from); ?> to <?php echo $h($to); ?></h2>
    </div>
    <div class="grid grid-4">
      <?php foreach ($services as $sv): ?>
        <div class="card ls-service">
          <span class="ls-service-icon" aria-hidden="true"><?php echo $sv[0]; ?></span>
          <h3><?php echo $h($sv[1]); ?></h3>
          <p><?php echo $h($sv[2]); ?></p>
          <a class="card-link" href="<?php echo $h($sv[3]); ?>">Get quote →</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Related Pages</span>
      <h2>More From <?php echo $h($from); ?></h2>
    </div>
    <div class="ls-chips" style="justify-content:center;">
      <a class="ls-chip is-focus" href="<?php echo $h(loc_url($rt['from'])); ?>">Packers and Movers in <?php echo $h($from); ?></a>
      <?php if ($rt['to_page'] !== '' && isset($locCities[$rt['to_page']])): ?>
        <a class="ls-chip" href="<?php echo $h(loc_url($rt['to_page'])); ?>">Packers and Movers in <?php echo $h($locCities[$rt['to_page']]['name']); ?></a>
      <?php endif; ?>
      <?php foreach ($siblings as $s): ?>
        <a class="ls-chip" href="<?php echo $h(loc_url($s)); ?>">Packers and Movers from <?php echo $h($from); ?> to <?php echo $h($routePages[$s]['to']); ?></a>
      <?php endforeach; ?>
      <a class="ls-chip" href="<?php echo $h(loc_url($regionSlug)); ?>">All <?php echo $h($region); ?> cities</a>
    </div>
  </div>
</section>

<section class="section section-alt" id="faq">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">FAQs</span>
      <h2><?php echo $h($from); ?> to <?php echo $h($to); ?> Shifting: Common Questions</h2>
    </div>
    <div style="max-width:760px; margin:0 auto;">
      <?php foreach ($rt['faqs'] as $f): ?>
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
        <h2>Moving From <?php echo $h($from); ?> to <?php echo $h($to); ?>?</h2>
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
