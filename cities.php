<?php
require __DIR__ . '/config.php';
$currentPage = 'cities';
$pageTitle = 'Cities We Cover — Pan India Vehicle Transport';
$pageDesc = 'We transport cars and bikes across 500+ Indian cities, connecting all major metros, state capitals and industrial hubs.';

$regions = [
    'North India' => ['Delhi', 'Gurugram', 'Noida', 'Chandigarh', 'Hisar', 'Karnal', 'Panipat', 'Sonipat', 'Ambala', 'Kurukshetra', 'Rohtak', 'Bhiwani', 'Sirsa', 'Jaipur', 'Lucknow', 'Kanpur', 'Amritsar', 'Ludhiana', 'Dehradun', 'Srinagar', 'Agra'],
    'West India' => ['Mumbai', 'Navi Mumbai', 'Pune', 'Ahmedabad', 'Surat', 'Nagpur', 'Nashik', 'Vadodara', 'Rajkot', 'Goa', 'Indore', 'Bhopal', 'Jodhpur'],
    'South India' => ['Bengaluru', 'Chennai', 'Hyderabad', 'Kochi', 'Coimbatore', 'Madurai', 'Mysuru', 'Visakhapatnam', 'Vijayawada', 'Thiruvananthapuram', 'Mangaluru', 'Puducherry'],
    'East India' => ['Kolkata', 'Patna', 'Ranchi', 'Bhubaneswar', 'Guwahati', 'Siliguri', 'Jamshedpur', 'Cuttack', 'Durgapur', 'Dhanbad', 'Asansol', 'Agartala'],
];

require __DIR__ . '/partials/routes-data.php';
require __DIR__ . '/partials/locations-data.php';
// City name => local page, so the region lists below link to it
$localByName = [];
foreach ($locations as $rs => $r) $localByName[$r['name']] = $rs;
foreach ($locCities as $cs => $c) $localByName[$c['name']] = $cs;

require __DIR__ . '/partials/map-positions.php';

// Small truck used on every route card (kept light since it repeats)
$miniTruck = '<svg viewBox="0 0 64 30" aria-hidden="true">'
    . '<rect x="2" y="4" width="38" height="17" rx="2" fill="#ffffff" stroke="#123a5c" stroke-width="1.5"/>'
    . '<rect x="2" y="15" width="38" height="2.5" fill="#f06203"/>'
    . '<path d="M41,9 L52,9 L60,16 L60,21 L41,21 Z" fill="#f06203"/>'
    . '<path d="M44,11 L51,11 L56,16 L44,16 Z" fill="#bfe0ff"/>'
    . '<circle cx="12" cy="23" r="4.5" fill="#111417"/><circle cx="12" cy="23" r="1.8" fill="#c3cad2"/>'
    . '<circle cx="50" cy="23" r="4.5" fill="#111417"/><circle cx="50" cy="23" r="1.8" fill="#c3cad2"/>'
    . '</svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/cities-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/local-seo.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header cities-header">
  <div class="cta-map" aria-hidden="true">
    <div class="cta-map-body">
      <?php for ($i = 0; $i <= 10; $i++): ?><span class="cta-map-layer" style="--i:<?php echo $i; ?>"></span><?php endfor; ?>
      <span class="cta-map-top"></span>
      <svg class="map-routes" viewBox="0 0 100 100" preserveAspectRatio="none">
        <?php foreach ($routes as $route): $d = routeArc($route[0], $route[1], $mapPos); if ($d): ?>
          <path d="<?php echo $d; ?>" vector-effect="non-scaling-stroke"/>
        <?php endif; endforeach; ?>
      </svg>
      <?php foreach ($mapPos as $city => $xy): $isHub = in_array($city, $siteHubs, true); ?>
        <span class="<?php echo $isHub ? 'cta-hub' : 'map-city'; ?>" style="left:<?php echo $xy[0]; ?>%; top:<?php echo $xy[1]; ?>%;" title="<?php echo htmlspecialchars($city); ?>"></span>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Cities We Cover</div>
    <h1>Pan India Coverage — 500+ Cities</h1>
    <p>From metros to smaller towns, our carrier network connects every major region of India.</p>
    <div class="cities-legend">
      <span><i class="lg-hub"></i> Our hubs</span>
      <span><i class="lg-city"></i> Major cities</span>
      <span><i class="lg-route"></i> Popular routes</span>
    </div>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section cities-3d">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">By Region</span>
      <h2>Cities We Cover</h2>
      <p>Highlighted cities are our operational hubs.</p>
    </div>
    <div class="grid grid-4 reveal-3d">
      <?php foreach ($regions as $regionName => $cityList): ?>
        <div class="card region-card tilt-3d">
          <div class="region-head">
            <h4><?php echo htmlspecialchars($regionName); ?></h4>
            <span class="region-count"><?php echo count($cityList); ?> cities</span>
          </div>
          <ul>
            <?php foreach ($cityList as $city): ?>
              <li<?php echo in_array($city, $siteHubs, true) ? ' class="is-hub"' : ''; ?>><?php if (isset($localByName[$city])): ?><a href="<?php echo htmlspecialchars(loc_url($localByName[$city])); ?>"><?php echo htmlspecialchars($city); ?></a><?php else: echo htmlspecialchars($city); endif; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="note-box" style="margin-top:28px;">
      Don't see your city listed? We likely still cover it — call or WhatsApp us and we'll confirm availability for your exact pickup and drop locations.
    </div>
  </div>
</section>

<section class="section" id="local">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Local Packers &amp; Movers</span>
      <h2>Packers and Movers in Hisar, Haryana, Punjab, Chandigarh, Goa &amp; Mumbai</h2>
      <p>Home shifting, office relocation, car transport and bike transport with doorstep pickup, transit insurance and shipment tracking. Pick your region or city for local details.</p>
    </div>
    <?php foreach ($locations as $rs => $r): ?>
      <div class="ls-group" style="margin-bottom:var(--space-5);">
        <h3><a href="<?php echo htmlspecialchars(loc_url($rs)); ?>">Packers and Movers in <?php echo htmlspecialchars($r['name']); ?> →</a></h3>
        <div class="ls-chips">
          <?php foreach ($r['cities'] as $cs => $c): ?>
            <a class="ls-chip<?php echo $cs === $r['focus'] ? ' is-focus' : ''; ?>" href="<?php echo htmlspecialchars(loc_url($cs)); ?>"><?php echo htmlspecialchars($c['name']); ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section-alt routes-3d">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Popular Routes</span>
      <h2>Frequently Booked Transport Routes</h2>
    </div>
    <ul class="route-grid reveal-3d">
      <?php foreach ($routes as $i => $route): ?>
        <li class="route-card tilt-3d">
          <div class="route-ends">
            <span class="route-city"><small>From</small><?php echo htmlspecialchars($route[0]); ?></span>
            <span class="route-city route-city--to"><small>To</small><?php echo htmlspecialchars($route[1]); ?></span>
          </div>
          <div class="route-lane" aria-hidden="true">
            <span class="route-truck" style="animation-delay:-<?php echo ($i * 0.7); ?>s"><?php echo $miniTruck; ?></span>
          </div>
          <span class="route-time">⏱️ <?php echo htmlspecialchars($route[2]); ?> <small>typical transit</small></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-banner hiw-cta">
      <div>
        <h2>Check Your Route Today</h2>
        <p>Tell us your pickup and drop city for an instant estimate.</p>
      </div>
      <div class="cta-actions">
        <a href="/get-quote" class="btn btn-primary">Get Free Quote</a>
        <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>" class="btn btn-outline-dark">📞 Call Us</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
