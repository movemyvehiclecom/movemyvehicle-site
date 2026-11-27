<?php
require __DIR__ . '/config.php';
$currentPage = 'services';
$pageTitle = 'Packers, Movers & Vehicle Transport Services';
$pageDesc = 'Packers and movers, home and office shifting, car and bike transport — insurance and doorstep pickup on every booking.';
$pageKeywords = 'packers and movers, home shifting, office shifting, car transport, bike transport, packers and movers near me, relocation services';

// Service showroom turntable: [section id, icon, name, tagline, accent colour].
// Each face opens the matching section below.
$showroom = [
    ['car', '🚗', 'Car Transport', 'Hatchback to luxury SUV', '#f06203'],
    ['bike', '🏍️', 'Bike Transport', 'Crated or strapped, any bike', '#e0218a'],
    ['home', '🏠', 'Home Shifting', 'Packers & movers for your home', '#0ea5a4'],
    ['office', '🏢', 'Office Shifting', 'Moves with minimal downtime', '#7b2ff7'],
    ['open-carrier', '🚛', 'Open Carrier', 'Economical car transport', '#f59e0b'],
    ['enclosed-carrier', '🛡️', 'Enclosed Carrier', 'Fully covered premium moves', '#1d4a72'],
    ['dealer', '🏬', 'Dealer Transport', 'Bulk loads for showrooms', '#16a34a'],
    ['intercity', '🛣️', 'Intercity Move', 'Cars & bikes, Pan India', '#2563eb'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pages-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/services-showroom.css'); ?>">
<script>document.documentElement.classList.add('svc-js');</script>
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Services</div>
    <h1>Packers, Movers &amp; Vehicle Transport Services</h1>
    <p>Reliable packers &amp; movers, home and office shifting, and car/bike transport across India.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="svc-showroom" aria-label="Choose a service">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Service Showroom</span>
      <h2>Spin to Pick Your Service</h2>
      <p>Drag, swipe or tap a service — its full details open right below.</p>
    </div>
    <div class="sr-stage">
      <button type="button" class="sr-arrow sr-prev" aria-label="Previous service">‹</button>
      <div class="sr-viewport" id="sr-viewport">
        <div class="sr-turntable" aria-hidden="true">
          <?php for ($k = 0; $k < 8; $k++): ?><span class="sr-plate" style="--k:<?php echo $k; ?>"></span><?php endfor; ?>
          <span class="sr-plate-top" id="sr-plate"></span>
        </div>
        <div class="sr-ring" id="sr-ring">
          <?php foreach ($showroom as $i => $sv): ?>
            <a class="sr-face" href="#<?php echo $sv[0]; ?>" data-index="<?php echo $i; ?>" style="--i:<?php echo $i; ?>; --c:<?php echo $sv[4]; ?>; --c-soft:<?php echo $sv[4]; ?>88" tabindex="-1">
              <span class="sr-face-num"><?php echo sprintf('%02d', $i + 1); ?></span>
              <span class="sr-face-icon" aria-hidden="true"><?php echo $sv[1]; ?></span>
              <span class="sr-face-name"><?php echo htmlspecialchars($sv[2]); ?></span>
              <span class="sr-face-tag"><?php echo htmlspecialchars($sv[3]); ?></span>
              <span class="sr-face-cta">View details ↓</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <button type="button" class="sr-arrow sr-next" aria-label="Next service">›</button>
    </div>
    <div class="sr-counter" aria-hidden="true"><b id="sr-count">01</b> / <?php echo sprintf('%02d', count($showroom)); ?></div>
    <div class="sr-chips" role="tablist" aria-label="Services">
      <?php foreach ($showroom as $i => $sv): ?>
        <a class="sr-chip" role="tab" href="#<?php echo $sv[0]; ?>" data-index="<?php echo $i; ?>" aria-controls="<?php echo $sv[0]; ?>" style="--c:<?php echo $sv[4]; ?>"><?php echo $sv[1]; ?> <?php echo htmlspecialchars($sv[2]); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="svc-panels" id="svc-panels">
<section class="section svc-3d svc-panel" id="car" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Car Transport</span>
        <h2>Move Your Car Safely, Anywhere in India</h2>
        <p>From hatchbacks to luxury SUVs, your car travels on a dedicated carrier truck with wheel locks, straps and padded contact points to prevent damage in transit.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Open carrier — economical, ideal for regular cars</li>
          <li>✅ Enclosed carrier — extra protection for premium & luxury cars</li>
          <li>✅ Door-to-door pickup and delivery</li>
          <li>✅ Transit insurance included</li>
          <li>✅ Bulk transport for showrooms & dealerships</li>
          <li>✅ Long-distance intercity moves, Pan India</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get a Car Transport Quote</a>
      </div>
      <div>
        <img class="svc-img" src="/assets/img/gallery-car-carrier.jpg" alt="Car carrier truck loading a car and SUV" style="width:100%; border-radius:var(--radius-md); margin-bottom:20px;">
        <div class="grid grid-3" style="gap:12px;">
          <div class="contact-info-item" style="margin-bottom:0;">
            <span class="icon-circle">🚛</span>
            <div><h4>Carrier</h4><p>Open or enclosed</p></div>
          </div>
          <div class="contact-info-item" style="margin-bottom:0;">
            <span class="icon-circle">🛡️</span>
            <div><h4>Insurance</h4><p>Included always</p></div>
          </div>
          <div class="contact-info-item" style="margin-bottom:0;">
            <span class="icon-circle">⏱️</span>
            <div><h4>Transit</h4><p>2–7 days</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt svc-3d svc-panel" id="bike" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div class="card svc-glance tilt-3d" style="order:2;">
        <h3>Bike Transport at a Glance</h3>
        <div class="grid" style="gap:16px; margin-top:16px;">
          <div class="contact-info-item">
            <span class="icon-circle">📦</span>
            <div><h4>Packing</h4><p>Wooden/cardboard crating or secured mounting, based on route</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🏍️</span>
            <div><h4>Bike Types</h4><p>Standard, premium and superbikes</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">💰</span>
            <div><h4>Multi-bike Discount</h4><p>Better rates when shipping more than one bike</p></div>
          </div>
        </div>
      </div>
      <div style="order:1;">
        <span class="eyebrow">Bike Transport</span>
        <h2>Send Your Bike Without the Worry</h2>
        <p>Every bike is inspected, photographed and securely crated or strapped before loading, so it reaches your new city exactly as it left.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Careful crating to prevent scratches and transit damage</li>
          <li>✅ Suitable for standard, premium and superbikes</li>
          <li>✅ Door-to-door pickup and delivery</li>
          <li>✅ Transit insurance included</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get a Bike Transport Quote</a>
      </div>
    </div>
  </div>
</section>

<section class="section svc-3d svc-panel" id="home" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Packers and Movers</span>
        <h2>Trusted Packers and Movers for Your Home</h2>
        <p>From careful packing to loading, transport and unpacking at your new home — our packers and movers team handles the full move so you don't have to.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Professional packing with quality materials</li>
          <li>✅ Loading, transport and unloading</li>
          <li>✅ Unpacking and furniture placement on request</li>
          <li>✅ Insurance cover for your household goods</li>
        </ul>
        <a href="/get-quote?service=home" class="btn btn-accent btn-3d">Get a Packers &amp; Movers Quote</a>
      </div>
      <div class="card svc-glance tilt-3d">
        <h3>Packers and Movers at a Glance</h3>
        <div class="grid" style="gap:16px; margin-top:16px;">
          <div class="contact-info-item">
            <span class="icon-circle">📦</span>
            <div><h4>Packing Materials</h4><p>Boxes, bubble wrap and protective padding included</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🛡️</span>
            <div><h4>Insurance</h4><p>Covers your household goods in transit</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🏠</span>
            <div><h4>Full Service</h4><p>Packing to unpacking, or just the parts you need</p></div>
          </div>
        </div>
      </div>
    </div>
    <div class="grid grid-2" style="margin-top:32px;">
      <img class="svc-img" src="/assets/img/packers-movers-1.jpg" alt="MoveMyVehicle packers carrying boxes and a wrapped sofa to the moving truck" loading="lazy" style="width:100%; aspect-ratio:2/1; object-fit:cover; border-radius:var(--radius-md); ">
      <img class="svc-img" src="/assets/img/packers-movers-2.jpg" alt="MoveMyVehicle packers and movers team loading household goods into a branded truck" loading="lazy" style="width:100%; aspect-ratio:2/1; object-fit:cover; border-radius:var(--radius-md); ">
    </div>
  </div>
</section>

<section class="section section-alt svc-3d svc-panel" id="office" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div class="card svc-glance tilt-3d" style="order:2;">
        <h3>Office Shifting at a Glance</h3>
        <div class="grid" style="gap:16px; margin-top:16px;">
          <div class="contact-info-item">
            <span class="icon-circle">🕒</span>
            <div><h4>Planned Around You</h4><p>Weekend or after-hours moves to minimise downtime</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">💻</span>
            <div><h4>IT & Equipment Care</h4><p>Careful handling of computers, servers and office equipment</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🛡️</span>
            <div><h4>Insurance</h4><p>Covers office assets in transit</p></div>
          </div>
        </div>
      </div>
      <div style="order:1;">
        <span class="eyebrow">Office Shifting</span>
        <h2>Corporate Relocation With Minimal Downtime</h2>
        <p>We plan your office move around your business hours — desks, equipment and files packed, moved and set up at your new location with minimal disruption.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Scheduled around your business hours</li>
          <li>✅ Careful handling of IT equipment and files</li>
          <li>✅ Furniture and workstation setup at the new site</li>
          <li>✅ Insurance cover for office assets</li>
        </ul>
        <a href="/get-quote?service=office" class="btn btn-accent btn-3d">Get an Office Shifting Quote</a>
      </div>
    </div>
  </div>
</section>

<section class="section svc-3d svc-panel" id="open-carrier" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Open Carrier</span>
        <h2>Economical Open Carrier Car Transport</h2>
        <p>The most popular and budget-friendly way to move a regular car. Your car is loaded onto a multi-vehicle carrier truck and secured with wheel locks and straps for the full journey.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Economical option, ideal for hatchbacks, sedans and SUVs</li>
          <li>✅ Wheel locks, straps and padded contact points</li>
          <li>✅ Door-to-door pickup and delivery</li>
          <li>✅ Transit insurance included</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get an Open Carrier Quote</a>
      </div>
      <img class="svc-img" src="/assets/img/gallery-car-carrier-3.jpg" alt="Cars secured on a two-level open car carrier" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
    </div>
  </div>
</section>

<section class="section section-alt svc-3d svc-panel" id="enclosed-carrier" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div class="card svc-glance tilt-3d" style="order:2;">
        <h3>Enclosed Carrier at a Glance</h3>
        <div class="grid" style="gap:16px; margin-top:16px;">
          <div class="contact-info-item">
            <span class="icon-circle">📦</span>
            <div><h4>Fully Covered</h4><p>Protected from dust, rain and road debris for the whole trip</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🏎️</span>
            <div><h4>Best For</h4><p>Premium, luxury and new cars</p></div>
          </div>
          <div class="contact-info-item">
            <span class="icon-circle">🛡️</span>
            <div><h4>Insurance</h4><p>Transit insurance included</p></div>
          </div>
        </div>
      </div>
      <div style="order:1;">
        <span class="eyebrow">Enclosed Carrier</span>
        <h2>Enclosed Transport for Premium &amp; Luxury Cars</h2>
        <p>For cars that deserve extra care, an enclosed carrier keeps your vehicle fully covered from pickup to delivery — no exposure to weather, dust or stones on the highway.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Fully enclosed container for extra protection</li>
          <li>✅ Ideal for luxury, premium and brand-new cars</li>
          <li>✅ Door-to-door pickup and delivery</li>
          <li>✅ Transit insurance included</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get an Enclosed Carrier Quote</a>
      </div>
    </div>
  </div>
</section>

<section class="section svc-3d svc-panel" id="dealer" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Dealer Transport</span>
        <h2>Bulk Vehicle Transport for Showrooms &amp; Dealerships</h2>
        <p>Moving stock between showrooms, yards or cities? We plan bulk loads on our carriers and schedule pickups and deliveries around your dealership's timelines.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Multiple vehicles moved in one planned load</li>
          <li>✅ Scheduled pickup and delivery, door to door</li>
          <li>✅ Condition report with photos at pickup and delivery</li>
          <li>✅ Transit insurance included</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get a Dealer Transport Quote</a>
      </div>
      <img class="svc-img" src="/assets/img/gallery-car-carrier-2.jpg" alt="Car carrier truck moving multiple vehicles on the highway" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
    </div>
  </div>
</section>

<section class="section section-alt svc-3d svc-panel" id="intercity" role="tabpanel">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <img class="svc-img" src="/assets/img/gallery-truck-4.jpg" alt="Truck ready for a long-distance intercity route in India" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
      <div>
        <span class="eyebrow">Intercity Move</span>
        <h2>Long-Distance Car &amp; Bike Relocation, Pan India</h2>
        <p>Shifting to a new city? We move your car or bike between cities anywhere in India, with doorstep pickup at your old address and delivery at your new one.</p>
        <ul style="display:flex; flex-direction:column; gap:12px; margin:20px 0;">
          <li>✅ Long-distance routes across India</li>
          <li>✅ Cars and bikes, moved together or separately</li>
          <li>✅ Typical transit time of 2–7 days, depending on route</li>
          <li>✅ Transit insurance included</li>
        </ul>
        <a href="/get-quote" class="btn btn-accent btn-3d">Get an Intercity Move Quote</a>
      </div>
    </div>
  </div>
</section>
</div>

<section class="section services-3d">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">What's Included</span>
      <h2>Every Booking Comes With</h2>
    </div>
    <div class="grid grid-4 reveal-3d">
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🛡️</span>
        <h3>Transit Insurance</h3>
        <p>Covered against damage or loss during transport.</p>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🏠</span>
        <h3>Doorstep Service</h3>
        <p>Pickup and delivery at the address of your choice.</p>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">📋</span>
        <h3>Condition Report</h3>
        <p>Photo documentation before pickup and after delivery.</p>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">☎️</span>
        <h3>Dedicated Support</h3>
        <p>One point of contact for your entire booking.</p>
      </div>
    </div>

    <div class="note-box note-3d" style="margin-top:32px;">
      📍 <a href="/track">Track your shipment online</a> with your Bilty number — our team updates every stage of the journey. Live GPS tracking is coming soon.
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner hiw-cta">
      <div>
        <h2>Not Sure Which Service Fits?</h2>
        <p>Tell us your route and vehicle — we'll recommend the best option.</p>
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
<script src="<?php echo asset_url('/assets/js/services-showroom.js'); ?>"></script>
</body>
</html>
