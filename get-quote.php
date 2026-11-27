<?php
require __DIR__ . '/config.php';
require __DIR__ . '/partials/lead-thanks.php';
mmv_lead_load();
$currentPage = 'get-quote';

$service = isset($_GET['service']) && is_string($_GET['service']) ? $_GET['service'] : 'vehicle';

// Prefill from the homepage "start your booking" bar: ?service=car|bike|home|office&from=..&to=..
$prefVehicle = '';
if ($service === 'car' || $service === 'bike') {
    $prefVehicle = ucfirst($service);
    $service = 'vehicle';
}
if (!in_array($service, ['home', 'office', 'vehicle'], true)) {
    $service = 'vehicle';
}
$prefFrom = isset($_GET['from']) && is_string($_GET['from']) ? mb_substr(trim($_GET['from']), 0, 80) : '';
$prefTo = isset($_GET['to']) && is_string($_GET['to']) ? mb_substr(trim($_GET['to']), 0, 80) : '';
$isPrefilled = $prefVehicle !== '' || $prefFrom !== '' || $prefTo !== '';

$isShifting = $service === 'home' || $service === 'office';

if ($service === 'home') {
    $pageTitle = 'Get a Packers and Movers Quote';
    $pageDesc = 'Request a free, no-obligation quote for packers and movers / home shifting services anywhere in India.';
    $heading = 'Get a Free Packers and Movers Quote';
    $lede = 'Tell us about your move — we\'ll get back to you with a fixed price.';
    $submitLabel = 'Request Packers & Movers Quote';
} elseif ($service === 'office') {
    $pageTitle = 'Get an Office Shifting Quote';
    $pageDesc = 'Request a free, no-obligation quote for office and corporate relocation anywhere in India.';
    $heading = 'Get a Free Office Shifting Quote';
    $lede = 'Tell us about your office move — we\'ll get back to you with a fixed price.';
    $submitLabel = 'Request Office Shifting Quote';
} else {
    $pageTitle = 'Get a Free Quote';
    $pageDesc = 'Request a free, no-obligation quote for car or bike transport anywhere in India.';
    $heading = 'Get a Free Transport Quote';
    $lede = 'Tell us about your vehicle and route — we\'ll get back to you with a fixed price.';
    $submitLabel = 'Request Free Quote';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Get a Quote</div>
    <h1><?php echo htmlspecialchars($heading); ?></h1>
    <p><?php echo htmlspecialchars($lede); ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:flex-start;">
      <div class="card">
        <?php if (isset($_GET['sent'])): ?>
          <?php mmv_lead_thanks('quote', 'Thank you! Your quote request has been received. Our team will call you shortly.'); ?>
        <?php elseif (isset($_GET['error'])): ?>
          <div class="form-error">⚠️ Please check the form — a required field is missing or invalid.</div>
        <?php endif; ?>

        <form action="/quote-handler" method="post">
          <input type="hidden" name="form_type" value="quote">
          <input type="hidden" name="service_type" value="<?php echo htmlspecialchars($service); ?>">
          <div class="form-grid">
            <div class="field full">
              <label for="q-name">Full Name *</label>
              <input type="text" id="q-name" name="name" placeholder="Your name" required<?php echo $isPrefilled ? ' autofocus' : ''; ?>>
            </div>
            <div class="field">
              <label for="q-phone">Phone Number *</label>
              <input type="tel" id="q-phone" name="phone" placeholder="10-digit mobile" required>
            </div>
            <div class="field">
              <label for="q-email">Email Address</label>
              <input type="email" id="q-email" name="email" placeholder="you@example.com">
            </div>

            <?php if ($isShifting): ?>
              <div class="field">
                <label for="q-move-type"><?php echo $service === 'home' ? 'Home Size *' : 'Office Size *'; ?></label>
                <select id="q-move-type" name="move_type" required>
                  <option value="">Select</option>
                  <?php if ($service === 'home'): ?>
                    <option value="1 RK">1 RK</option>
                    <option value="1 BHK">1 BHK</option>
                    <option value="2 BHK">2 BHK</option>
                    <option value="3 BHK">3 BHK</option>
                    <option value="4+ BHK / Villa">4+ BHK / Villa</option>
                  <?php else: ?>
                    <option value="Small Office (up to 10 desks)">Small Office (up to 10 desks)</option>
                    <option value="Medium Office (10-30 desks)">Medium Office (10-30 desks)</option>
                    <option value="Large Office (30+ desks)">Large Office (30+ desks)</option>
                  <?php endif; ?>
                </select>
              </div>
              <div class="field">
                <label for="q-pickup">Pickup Location *</label>
                <input type="text" id="q-pickup" name="pickup_city" placeholder="e.g. Sector 21, Delhi" value="<?php echo htmlspecialchars($prefFrom); ?>" required>
              </div>
              <div class="field">
                <label for="q-drop">Drop Location *</label>
                <input type="text" id="q-drop" name="drop_city" placeholder="e.g. Koramangala, Bengaluru" value="<?php echo htmlspecialchars($prefTo); ?>" required>
              </div>
              <div class="field">
                <label for="q-date">Preferred Moving Date</label>
                <input type="date" id="q-date" name="preferred_date">
              </div>
            <?php else: ?>
              <div class="field">
                <label for="q-vehicle-type">Vehicle Type *</label>
                <select id="q-vehicle-type" name="vehicle_type" required>
                  <option value="">Select</option>
                  <option value="Car"<?php echo $prefVehicle === 'Car' ? ' selected' : ''; ?>>Car</option>
                  <option value="Bike"<?php echo $prefVehicle === 'Bike' ? ' selected' : ''; ?>>Bike</option>
                </select>
              </div>
              <div class="field">
                <label for="q-vehicle-model">Vehicle Model</label>
                <input type="text" id="q-vehicle-model" name="vehicle_model" placeholder="e.g. Honda City">
              </div>
              <div class="field">
                <label for="q-pickup">Pickup City *</label>
                <input type="text" id="q-pickup" name="pickup_city" placeholder="e.g. Delhi" value="<?php echo htmlspecialchars($prefFrom); ?>" required>
              </div>
              <div class="field">
                <label for="q-drop">Drop City *</label>
                <input type="text" id="q-drop" name="drop_city" placeholder="e.g. Bengaluru" value="<?php echo htmlspecialchars($prefTo); ?>" required>
              </div>
              <div class="field">
                <label for="q-date">Preferred Pickup Date</label>
                <input type="date" id="q-date" name="preferred_date">
              </div>
            <?php endif; ?>

            <div class="field full">
              <label for="q-message">Additional Details</label>
              <textarea id="q-message" name="message" placeholder="Anything else we should know?"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-accent btn-block" style="margin-top:20px;"><?php echo htmlspecialchars($submitLabel); ?></button>
        </form>
      </div>

      <div>
        <div class="card" style="margin-bottom:24px;">
          <h3>Why Book With Us?</h3>
          <ul style="display:flex; flex-direction:column; gap:12px; margin-top:16px;">
            <li>✅ Fixed, transparent pricing — no last-minute surprises</li>
            <li>✅ Transit insurance included on every booking</li>
            <li>✅ Doorstep pickup and delivery Pan India</li>
            <li>✅ Dedicated support from booking to handover</li>
          </ul>
        </div>
        <div class="card">
          <h3>Prefer to Talk?</h3>
          <p>Call or WhatsApp us directly and our team will help you get a quote in minutes.</p>
          <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>" class="btn btn-outline-dark btn-block" style="margin-bottom:10px;">📞 <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a>
          <a href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" class="btn btn-primary btn-block">💬 Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
