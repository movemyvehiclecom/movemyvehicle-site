<?php
require __DIR__ . '/config.php';
$currentPage = 'home';
$pageTitle = 'Pan India Packers, Movers & Vehicle Transport';
$pageDesc = 'Trusted packers and movers, car and bike transport, home and office shifting anywhere in India. Insured, doorstep pickup & delivery. Get a free quote in minutes.';
$pageKeywords = 'packers and movers, packers and movers near me, car transport, bike transport, home shifting, office shifting, vehicle relocation, packers and movers Mumbai, packers and movers Pune, packers and movers Gurgaon';
require __DIR__ . '/partials/reviews-data.php';
require __DIR__ . '/partials/map-positions.php';
require __DIR__ . '/partials/routes-data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/cine-hero.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/coverage-3d.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="cine-hero">
  <div class="cine-backdrop"></div>
  <div class="cine-vignette"></div>
  <div class="hero-floor" aria-hidden="true"><div class="hero-floor-plane"><div class="hero-road"></div></div></div>
  <div class="cine-copy">
    <h1 class="cine-eyebrow">Pan India Packers, Movers &amp; Vehicle Transport</h1>
    <p class="cine-title"><span class="cine-mask"><span class="cine-line">CARS</span></span></p>
    <div class="cine-rule"></div>
    <p class="cine-lede">Hatchback to SUV — every car travels on an insured carrier with doorstep pickup and delivery, anywhere in India.</p>
    <div class="cine-cta-row">
      <a href="/get-quote" class="cine-cta">Get Free Quote</a>
    </div>
  </div>

  <button class="cine-side cine-side-l" type="button" data-planet="bike" aria-label="Show Bike Transport">
    <?php require __DIR__ . '/partials/vehicle-icons.php'; ?>
  </button>
  <button class="cine-side cine-side-r" type="button" data-planet="dealer" aria-label="Show Dealer Transport">
    <?php require __DIR__ . '/partials/vehicle-icons.php'; ?>
  </button>
  <span class="cine-label cine-label-l">Bike Transport</span>
  <span class="cine-label cine-label-r">Dealer Transport</span>
</section>

<div class="trust-strip">
  <div class="container">
    <div class="trust-item"><span class="icon-circle"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span> 100% Verified Partners</div>
    <div class="trust-item"><span class="icon-circle"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3.24L4 3a1 1 0 0 0-1 1l.24 5.59a2 2 0 0 0 .59 1.41l9.58 9.59a2 2 0 0 0 2.83 0l4.35-4.35a2 2 0 0 0 0-2.83Z"/><circle cx="7.5" cy="7.5" r="1.5" fill="currentColor" stroke="none"/></svg></span> Best Price Guarantee</div>
    <div class="trust-item"><span class="icon-circle"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span> Quick Response Time</div>
    <div class="trust-item"><span class="icon-circle"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 13a9 9 0 0 1 18 0"/><path d="M21 13v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3Z"/><path d="M3 13v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H3Z"/></svg></span> 24/7 Support</div>
  </div>
</div>

<?php require __DIR__ . '/partials/pay-strip.php'; ?>

<section class="section services-3d" id="services">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">What We Do</span>
      <h2>Our Services</h2>
      <p>Packers &amp; movers, home and office shifting, and vehicle transport — tailored to your needs</p>
    </div>
    <div class="grid grid-4 reveal-3d">
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🚗</span>
        <h3>Car Transport</h3>
        <p>Safe and secure car carrier services across India.</p>
        <a href="/services#car" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🏍️</span>
        <h3>Bike Transport</h3>
        <p>Professional bike transportation with crate packing.</p>
        <a href="/services#bike" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d svc-orange">
        <span class="icon-circle icon-circle--orange">🏠</span>
        <h3>Packers and Movers</h3>
        <p>Complete household relocation with packing, loading and unpacking.</p>
        <a href="/services#home" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d svc-orange">
        <span class="icon-circle icon-circle--orange">🏬</span>
        <h3>Office Shifting</h3>
        <p>Corporate relocation planned around your business downtime.</p>
        <a href="/services#office" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🚛</span>
        <h3>Open Carrier</h3>
        <p>Economical multi-vehicle transport for regular cars.</p>
        <a href="/services#open-carrier" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">📦</span>
        <h3>Enclosed Carrier</h3>
        <p>Premium fully-enclosed transport for luxury vehicles.</p>
        <a href="/services#enclosed-carrier" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🏢</span>
        <h3>Dealer Transport</h3>
        <p>Bulk vehicle transport for showrooms and dealerships.</p>
        <a href="/services#dealer" class="card-link">Learn more →</a>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🌐</span>
        <h3>Intercity Move</h3>
        <p>Long-distance car and bike relocation, Pan India.</p>
        <a href="/services#intercity" class="card-link">Learn more →</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">How It Works</span>
      <h2>Booking Your Transport Takes Just 4 Steps</h2>
    </div>
    <div class="steps steps-3d">
      <a class="step step-link" href="#quick-quote" data-focus-quote>
        <span class="step-number">1</span>
        <h3>Get a Quote</h3>
        <p>Share vehicle and route details online or over a call.</p>
        <span class="step-go">Start now →</span>
      </a>
      <a class="step step-link" href="/how-it-works#journey">
        <span class="step-number">2</span>
        <h3>Book & Confirm</h3>
        <p>Confirm your slot with a small advance and fixed pricing.</p>
        <span class="step-go">How booking works →</span>
      </a>
      <a class="step step-link" href="/how-it-works#journey">
        <span class="step-number">3</span>
        <h3>Pickup & Inspection</h3>
        <p>Our team inspects and picks up your vehicle from your doorstep.</p>
        <span class="step-go">See the process →</span>
      </a>
      <a class="step step-link" href="/how-it-works#journey">
        <span class="step-number">4</span>
        <h3>Safe Delivery</h3>
        <p>Your vehicle is delivered and handed over at the destination.</p>
        <span class="step-go">See the process →</span>
      </a>
    </div>

    <form class="quick-quote" id="quick-quote" action="/get-quote" method="get">
      <div class="quick-quote-title">
        <strong>Start Your Booking</strong>
        <span>Pick a service and route — we'll fill in the rest of the form for you.</span>
      </div>
      <div class="quick-quote-fields">
        <label class="qq-field">
          <span>Service</span>
          <select name="service" id="qq-service" required>
            <option value="car">🚗 Car Transport</option>
            <option value="bike">🏍️ Bike Transport</option>
            <option value="home">🏠 Home Shifting</option>
            <option value="office">🏢 Office Shifting</option>
          </select>
        </label>
        <label class="qq-field">
          <span>From</span>
          <input type="text" name="from" placeholder="Pickup city" autocomplete="address-level2">
        </label>
        <label class="qq-field">
          <span>To</span>
          <input type="text" name="to" placeholder="Drop city" autocomplete="address-level2">
        </label>
        <button type="submit" class="btn btn-accent qq-submit">Get Free Quote →</button>
      </div>
    </form>

    <div class="text-center" style="margin-top:28px;">
      <a href="/how-it-works" class="btn btn-outline-dark">See Full Process →</a>
    </div>
  </div>
</section>

<section class="section why-grid why-3d" id="why-us">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why Us</span>
      <h2>Why Choose <?php echo htmlspecialchars(SITE_NAME); ?>?</h2>
      <p>We make car & bike transport simple, safe and stress-free across India. Tap any card to learn more.</p>
    </div>
    <div class="grid grid-4 reveal-3d">
      <div class="card tilt-3d why-card">
        <span class="icon-circle icon-circle--orange">🚚</span>
        <h3>Door-to-Door Delivery</h3>
        <p>We pick up and deliver your vehicle at your doorstep.</p>
        <button type="button" class="why-more" aria-haspopup="dialog">Read more <span aria-hidden="true">+</span></button>
        <div class="why-detail" hidden>
          <p>No depots, no queues. We collect your vehicle or household goods from the address you choose and deliver them to the address you choose at the destination.</p>
          <h4>How it works</h4>
          <ul>
            <li><strong>Pickup at your doorstep</strong> — from your home, office or showroom, at a time agreed with you.</li>
            <li><strong>Inspection before loading</strong> — we check your vehicle and take photos for a condition report.</li>
            <li><strong>Safe loading and transport</strong> — secured on our carrier with straps, wheel locks and padding.</li>
            <li><strong>Delivery at your new address</strong> — handed over after a final check against the condition report.</li>
          </ul>
          <div class="why-detail-actions">
            <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
            <a href="/how-it-works" class="btn btn-outline-dark">See Full Process</a>
          </div>
        </div>
      </div>
      <div class="card tilt-3d why-card">
        <span class="icon-circle">🛡️</span>
        <h3>Insured Transport</h3>
        <p>Your vehicle is fully insured for complete peace of mind.</p>
        <button type="button" class="why-more" aria-haspopup="dialog">Read more <span aria-hidden="true">+</span></button>
        <div class="why-detail" hidden>
          <p>Every booking comes with transit insurance, so your vehicle or household goods are covered against damage or loss while they are with us.</p>
          <h4>What this means for you</h4>
          <ul>
            <li><strong>Included on every booking</strong> — transit insurance is part of the service, not a hidden add-on.</li>
            <li><strong>Condition report</strong> — photos taken at pickup and at delivery record the exact condition of your vehicle.</li>
            <li><strong>Careful handling</strong> — trained, verified partners load, secure and unload every vehicle.</li>
            <li><strong>Support if something goes wrong</strong> — our team guides you through the process using the condition report.</li>
          </ul>
          <div class="why-detail-actions">
            <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
            <a href="/how-it-works#faq" class="btn btn-outline-dark">Read FAQs</a>
          </div>
        </div>
      </div>
      <div class="card tilt-3d why-card">
        <span class="icon-circle icon-circle--orange">🎯</span>
        <h3>Online Tracking</h3>
        <p>Track your shipment online with your Bilty number at every stage.</p>
        <button type="button" class="why-more" aria-haspopup="dialog">Read more <span aria-hidden="true">+</span></button>
        <div class="why-detail" hidden>
          <p>You always know where your shipment is. Enter your Bilty number on our tracking page, or open the tracking link we send on WhatsApp — our team updates it at every stage from pickup to delivery.</p>
          <h4>Updates you receive</h4>
          <ul>
            <li><strong>Pickup confirmed</strong> — when your vehicle is inspected and loaded.</li>
            <li><strong>In transit</strong> — regular updates while your vehicle is on the road.</li>
            <li><strong>Out for delivery</strong> — a heads-up before we reach your destination address.</li>
            <li><strong>One point of contact</strong> — a dedicated support person for your entire booking.</li>
          </ul>
          <p class="why-detail-note">📍 <a href="/track">Track your shipment</a> — updated by our team at each stage. Live GPS tracking is coming soon.</p>
          <div class="why-detail-actions">
            <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
            <a href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" class="btn btn-outline-dark">Chat on WhatsApp</a>
          </div>
        </div>
      </div>
      <div class="card tilt-3d why-card">
        <span class="icon-circle">🇮🇳</span>
        <h3>Pan India Service</h3>
        <p>Reliable transport services to every corner of India.</p>
        <button type="button" class="why-more" aria-haspopup="dialog">Read more <span aria-hidden="true">+</span></button>
        <div class="why-detail" hidden>
          <p>Whether you are moving within your state or across the country, we transport cars, bikes and household goods between cities all over India.</p>
          <h4>Coverage at a glance</h4>
          <ul>
            <li><strong>Operational hubs</strong> — <?php echo htmlspecialchars(implode(', ', $siteHubs)); ?>.</li>
            <li><strong>Long-distance routes</strong> — intercity moves for cars, bikes and households, Pan India.</li>
            <li><strong>Typical transit time</strong> — 2–7 days, depending on the route.</li>
            <li><strong>Same service everywhere</strong> — doorstep pickup, delivery and insurance on every route.</li>
          </ul>
          <div class="why-detail-actions">
            <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
            <a href="/cities" class="btn btn-outline-dark">View All Cities</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <dialog class="why-modal" aria-labelledby="why-modal-title">
    <div class="why-modal-panel">
      <button type="button" class="why-modal-close" aria-label="Close">×</button>
      <div class="why-modal-head">
        <span class="icon-circle why-modal-icon"></span>
        <h3 id="why-modal-title"></h3>
      </div>
      <div class="why-modal-body"></div>
    </div>
  </dialog>
</section>

<section class="section truck3d-section" id="packers-3d">
  <div class="container">
    <div>
      <span class="eyebrow">Packers &amp; Movers</span>
      <h2 class="pk-title">Packed With Care. Delivered With Pride.</h2>
      <p>Our trained team packs every item in quality boxes, loads it into our own branded trucks and delivers it safely to your new home — anywhere in India.</p>
      <ul class="truck3d-list pk-list reveal-3d">
        <li><span class="pk-ico">📦</span><span><b>Quality packing</b>Boxes, bubble wrap and furniture covers</span></li>
        <li><span class="pk-ico">🏋️</span><span><b>Careful loading</b>By a trained, uniformed team</span></li>
        <li><span class="pk-ico">🛡️</span><span><b>Insured transport</b>From doorstep to doorstep</span></li>
        <li><span class="pk-ico">🛋️</span><span><b>Unpacking on request</b>Furniture placed at your new home</span></li>
      </ul>
      <a href="/get-quote?service=home" class="btn btn-accent pk-btn">Get a Packers &amp; Movers Quote →</a>
    </div>
    <div class="truck-stage" aria-hidden="true">
      <div class="pk-floor"></div>
      <span class="pk-badge pk-badge--a">🛡️ Insured</span>
      <span class="pk-badge pk-badge--b">📦 Packed with care</span>
      <span class="pk-badge pk-badge--c">🚚 Doorstep pickup</span>
      <div class="truck3d-scene">
        <div class="t-shadow"></div>
        <div class="cuboid t-chassis"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div>
        <div class="cuboid t-cargo">
          <div class="f f-front"><div class="t-brand"><strong>MoveMyVehicle.in</strong><span>Packers &amp; Movers</span><i></i></div></div>
          <div class="f f-back"><div class="t-brand"><strong>MoveMyVehicle.in</strong><span>Packers &amp; Movers</span><i></i></div></div>
          <div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div>
        </div>
        <div class="cuboid t-cab"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div>
        <div class="t-wheel w1 near"></div><div class="t-wheel w2 near"></div><div class="t-wheel w3 near"></div>
        <div class="t-wheel w1 far"></div><div class="t-wheel w2 far"></div><div class="t-wheel w3 far"></div>
        <div class="cuboid t-box t-box1"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div>
        <div class="cuboid t-box t-box2"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div>
        <div class="cuboid t-box t-box3"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div>
      </div>
    </div>
  </div>
</section>

<section class="section cov-3d" id="coverage">
  <div class="container cov-grid">
    <div class="cov-copy">
      <span class="eyebrow">Coverage</span>
      <h2 class="cov-title">Live Across India</h2>
      <p>We operate from key hubs and respond to bookings Pan India. Recent enquiries from our website show up here, alongside the routes we run most.</p>
      <div class="cov-stats">
        <span class="cov-stat"><b><?php echo count($siteHubs); ?></b>Operational hubs</span>
        <span class="cov-stat"><b>500+</b>Cities covered</span>
        <span class="cov-stat"><b>Since <?php echo SITE_YEAR_FOUNDED; ?></b>Serving India</span>
      </div>
      <div class="cov-feed">
        <div class="cov-feed-head"><span class="cov-live"></span> Recent enquiries &amp; popular routes</div>
        <ul class="activity-feed" id="activity-feed" aria-live="polite"
            data-routes="<?php echo htmlspecialchars(json_encode($routes, JSON_UNESCAPED_UNICODE)); ?>"></ul>
      </div>
      <div class="cov-hubs">
        <?php foreach ($siteHubs as $city): ?>
          <span class="cov-hub-chip">📍 <?php echo htmlspecialchars($city); ?></span>
        <?php endforeach; ?>
      </div>
      <a href="/cities" class="btn btn-accent cov-btn">View All Cities →</a>
    </div>

    <div class="cov-stage" aria-hidden="true">
      <div class="cov-map" id="cov-map">
        <?php for ($i = 0; $i <= 20; $i++): ?><span class="cov-layer" style="--i:<?php echo $i; ?>"></span><?php endfor; ?>
        <span class="cov-top" id="india-map"></span>
        <span class="cov-radar"></span>
        <svg class="cov-routes" viewBox="0 0 100 100" preserveAspectRatio="none">
          <?php
          $hubRoutes = [['Hisar', 'Gurugram'], ['Amritsar', 'Gurugram'], ['Gurugram', 'Mumbai'], ['Mumbai', 'Goa'], ['Amritsar', 'Mumbai'], ['Gurugram', 'Kolkata'], ['Goa', 'Bengaluru']];
          foreach ($hubRoutes as $n => $r): $d = routeArc($r[0], $r[1], $mapPos); if (!$d) continue; ?>
            <path id="cov-route-<?php echo $n; ?>" d="<?php echo $d; ?>" vector-effect="non-scaling-stroke"/>
            <circle r="0.9" class="cov-runner"><animateMotion dur="<?php echo 3 + $n * 0.7; ?>s" repeatCount="indefinite"><mpath href="#cov-route-<?php echo $n; ?>"/></animateMotion></circle>
          <?php endforeach; ?>
        </svg>
        <?php foreach ($mapPos as $city => $xy): if (in_array($city, $siteHubs, true)) continue; ?>
          <span class="cov-city" style="left:<?php echo $xy[0]; ?>%; top:<?php echo $xy[1]; ?>%;"></span>
        <?php endforeach; ?>
        <?php
        // Label offset (px), stem height, and phone stem height per hub, so
        // neighbouring hubs (Amritsar/Gurugram, Mumbai/Goa) don't stack their
        // labels. Phones stagger heights instead of offsets: Chrome clips the
        // tilted map's contents to its own box, and narrow screens hit that.
        $pinLayout = ['Amritsar' => [-36, 64, 86], 'Hisar' => [-66, 46, 58], 'Gurugram' => [36, 34, 34], 'Mumbai' => [-36, 60, 44], 'Goa' => [36, 30, 28]];
        foreach ($siteHubs as $n => $city): if (!isset($mapPos[$city])) continue; $xy = $mapPos[$city]; $pl = $pinLayout[$city] ?? [0, 46, 46]; ?>
          <span class="cov-pin" style="left:<?php echo $xy[0]; ?>%; top:<?php echo $xy[1]; ?>%; --d:<?php echo $n * -0.6; ?>s; --lx:<?php echo $pl[0]; ?>px; --stem:<?php echo $pl[1]; ?>px; --stem-m:<?php echo $pl[2]; ?>px">
            <span class="cov-pin-stand">
              <span class="cov-pin-label"><?php echo htmlspecialchars($city); ?></span>
              <span class="cov-pin-stem"></span>
            </span>
          </span>
        <?php endforeach; ?>
      </div>
      <span class="cov-shadow"></span>
    </div>
  </div>
</section>

<?php if (!empty($reviews)): ?>
<section class="section" id="testimonials">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Customer Stories</span>
      <h2>What Our Customers Say</h2>
    </div>
    <div class="grid grid-3">
      <?php foreach ($reviews as $review): ?>
        <div class="testimonial-card">
          <div class="stars">★★★★★</div>
          <p>"<?php echo htmlspecialchars($review['text']); ?>"</p>
          <div class="testimonial-author">
            <div class="avatar"><?php echo htmlspecialchars(strtoupper(substr($review['name'], 0, 1))); ?></div>
            <div>
              <div class="name"><?php echo htmlspecialchars($review['name']); ?></div>
              <div class="role"><?php echo htmlspecialchars($review['role']); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/partials/instagram-profile.php'; ?>

<?php require __DIR__ . '/partials/pay-section.php'; ?>

<section class="section">
  <div class="container">
    <div class="cta-3d-wrap">
    <div class="cta-banner cta-banner--center cta-3d">
      <div class="cta-map" aria-hidden="true">
        <div class="cta-map-body">
          <span class="cta-map-layer" style="--i:0"></span><span class="cta-map-layer" style="--i:1"></span><span class="cta-map-layer" style="--i:2"></span><span class="cta-map-layer" style="--i:3"></span><span class="cta-map-layer" style="--i:4"></span><span class="cta-map-layer" style="--i:5"></span><span class="cta-map-layer" style="--i:6"></span><span class="cta-map-layer" style="--i:7"></span><span class="cta-map-layer" style="--i:8"></span><span class="cta-map-layer" style="--i:9"></span><span class="cta-map-layer" style="--i:10"></span>
          <span class="cta-map-top"></span>
          <span class="cta-hub" style="left:23.6%; top:18.6%;" title="Amritsar"></span><span class="cta-hub" style="left:26.4%; top:26.7%;" title="Hisar"></span><span class="cta-hub" style="left:30.9%; top:29%;" title="Gurugram"></span><span class="cta-hub" style="left:18%; top:59.5%;" title="Mumbai"></span><span class="cta-hub" style="left:21.5%; top:71.2%;" title="Goa"></span>
        </div>
      </div>
      <div class="cta-float cta-float-l" aria-hidden="true"><div class="cuboid t-box"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div></div>
      <div class="cta-float cta-float-r" aria-hidden="true"><div class="cuboid t-box"><div class="f f-front"></div><div class="f f-back"></div><div class="f f-left"></div><div class="f f-right"></div><div class="f f-top"></div><div class="f f-bottom"></div></div></div>
      <h2>Get a Free Quote Today!</h2>
      <div class="cta-phone">📞 <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></div>
      <div class="cta-website">Or Chat With Us<strong><a href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" style="color:inherit;">WhatsApp: <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a></strong></div>
      <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
    </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/cine-hero.js'); ?>"></script>
<script src="<?php echo asset_url('/assets/js/globe.js'); ?>"></script>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
