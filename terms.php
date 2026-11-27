<?php
require __DIR__ . '/config.php';
$currentPage = 'terms';
$pageTitle = 'Terms & Conditions';
$pageDesc = 'Terms and conditions for booking car and bike transport with ' . SITE_NAME . '.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pages-3d.css'); ?>">
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / Terms &amp; Conditions</div>
    <h1>Terms &amp; Conditions</h1>
    <p>Last updated: <?php echo date('F Y'); ?></p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section">
  <div class="container legal-3d reveal-3d" style="max-width:760px;">
    <div class="legal-card"><h3>Booking &amp; Quotes</h3>
    <p>Quotes are estimates based on the vehicle, route and details you provide. The final price is confirmed at the time of booking and may vary if the vehicle condition or details differ from what was shared.</p></div>

    <div class="legal-card"><h3>Pickup &amp; Delivery</h3>
    <p>You must provide a valid ID proof and your vehicle's RC (registration certificate) copy at both pickup and delivery. Delivery timelines are estimates and can vary due to weather, road conditions or other factors outside our control.</p></div>

    <div class="legal-card"><h3>Payments</h3>
    <p>80% of the transportation charges are payable as advance at the time of pickup, and the balance 20% at the time of delivery. The total is as per your written quotation or bill. See all payment options on our <a href="/payments">Payments page</a>.</p></div>

    <div class="legal-card" id="payment-security"><h3>Payment Methods &amp; Security</h3>
    <p>Payments are accepted <strong>only</strong> through the payment details and methods shown on our website at <a href="/payments">movemyvehicle.in/payments</a>: our official UPI QR code, or the Razorpay payment page / payment link provided by us. These are the only payment details we provide.</p>
    <p>For security reasons, we do not share bank account numbers or any other payment details separately, by phone, SMS, WhatsApp or email. You must pay through the website, our QR code or the payment link we provide. Please do not pay to any other account, UPI ID, number or link, even if someone claims to be from <?php echo htmlspecialchars(SITE_NAME); ?>. Our staff never ask for your card number, CVV, OTP or UPI PIN.</p></div>

    <div class="legal-card"><h3>Insurance &amp; Liability</h3>
    <p>Every booking includes transit insurance covering damage or loss while your vehicle is in our custody. Claims must be reported at the time of delivery with supporting photos/documentation.</p></div>

    <div class="legal-card"><h3>Cancellations</h3>
    <p>Once the booking amount has been paid, it is not refundable if you cancel the booking, whether before or after pickup. Only a duplicate or excess payment made by mistake is refunded in full. See the <a href="/payments#terms">payment terms</a> for details.</p></div>

    <div class="legal-card"><h3>Changes to These Terms</h3>
    <p>We may update these terms from time to time. Continued use of our services after an update means you accept the revised terms.</p></div>

    <div class="legal-card"><h3>Contact Us</h3>
    <p>Questions about these terms can be sent to <a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"><?php echo htmlspecialchars(SITE_EMAIL); ?></a> or <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>"><?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a>.</p></div>

    <div class="note-box note-3d" style="margin-top:24px;">
      📋 This is a general-purpose terms template. Have it reviewed by a legal professional before relying on it for compliance.
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
