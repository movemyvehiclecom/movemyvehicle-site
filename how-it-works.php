<?php
require __DIR__ . '/config.php';
$currentPage = 'how-it-works';
$pageTitle = 'How It Works';
$pageDesc = 'From quote to delivery — see the step-by-step process for booking car and bike transport with us, plus insurance and FAQs.';

$faqs = [
    ['How long does vehicle transport take?', 'Typically 2–7 days depending on distance and route, e.g. metro-to-metro moves are usually faster than routes involving smaller towns.'],
    ['Is my vehicle insured during transit?', 'Yes, every booking includes transit insurance covering damage or loss while the vehicle is with us.'],
    ['Do you offer doorstep pickup and delivery?', 'Yes, we pick up and deliver at the address you provide, subject to road access for the carrier vehicle.'],
    ['Can I track my vehicle during transport?', 'Yes. Enter your Bilty (LR) number and mobile number on our Track Shipment page (movemyvehicle.in/track) to see each stage of your journey, updated by our team. Live GPS tracking is coming soon.'],
    ['What documents do I need at pickup and delivery?', "A valid ID proof and your vehicle's RC (registration certificate) copy are required at both pickup and delivery."],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    }, $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / How It Works</div>
    <h1>How Vehicle Transport Works</h1>
    <p>A simple, transparent process from quote to doorstep delivery.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section hiw-journey-section" id="journey">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Step by Step</span>
      <h2>Your Vehicle's Journey</h2>
      <p>Scroll to follow your vehicle from quote to doorstep delivery.</p>
    </div>
    <div class="journey-3d">
      <div class="journey-road" aria-hidden="true">
        <span class="journey-truck"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
      </div>
    <div class="steps steps-5 journey-steps">
      <div class="step">
        <span class="step-number">1</span>
        <h3>Get a Quote</h3>
        <p>Share your vehicle type, model and route online or on call. We give you a fixed price upfront.</p>
      </div>
      <div class="step">
        <span class="step-number">2</span>
        <h3>Book & Confirm</h3>
        <p>Confirm your booking with a small advance. You'll get a booking ID and pickup window.</p>
      </div>
      <div class="step">
        <span class="step-number">3</span>
        <h3>Inspection & Pickup</h3>
        <p>Our team inspects your vehicle, notes existing condition with photos, and picks it up from your doorstep.</p>
      </div>
      <div class="step">
        <span class="step-number">4</span>
        <h3>Safe Transport</h3>
        <p>Your vehicle travels on an insured carrier with a verified driver. Support keeps you updated on progress.</p>
      </div>
      <div class="step">
        <span class="step-number">5</span>
        <h3>Delivery & Handover</h3>
        <p>We deliver to your new address, match the condition report, and complete final handover on the spot.</p>
      </div>
    </div>
    </div>
  </div>
</section>

<section class="section section-alt services-3d">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Safety First</span>
      <h2>Insurance & Vehicle Safety</h2>
      <p>Every booking is protected end-to-end, so you can move without worrying about your vehicle.</p>
    </div>
    <div class="grid grid-3 reveal-3d">
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🛡️</span>
        <h3>Transit Insurance</h3>
        <p>Covers damage or loss while your vehicle is in our custody, included in every quote.</p>
      </div>
      <div class="card service-card tilt-3d svc-orange">
        <span class="icon-circle icon-circle--orange">📸</span>
        <h3>Condition Report</h3>
        <p>Photos taken before pickup and after delivery so any change is clearly documented.</p>
      </div>
      <div class="card service-card tilt-3d">
        <span class="icon-circle">🔒</span>
        <h3>Secure Loading</h3>
        <p>Wheel locks, straps and padded contact points for cars; crating or racking for bikes.</p>
      </div>
    </div>
  </div>
</section>

<section class="section hiw-faq" id="faq">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">FAQs</span>
      <h2>Common Questions</h2>
    </div>
    <div style="max-width:760px; margin:0 auto;">
      <?php foreach ($faqs as $f): ?>
      <details class="faq-item">
        <summary><?php echo htmlspecialchars($f[0]); ?></summary>
        <p><?php echo htmlspecialchars($f[1]); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner hiw-cta">
      <div>
        <h2>Ready to Get Started?</h2>
        <p>Get a free quote and lock in your transport date.</p>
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
