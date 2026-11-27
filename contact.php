<?php
require __DIR__ . '/config.php';
require __DIR__ . '/partials/lead-thanks.php';
mmv_lead_load();
$currentPage = 'contact';
$pageTitle = 'Contact Us';
$pageDesc = 'Get in touch with our team for car and bike transport bookings, quotes and support, Pan India.';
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
    <div class="breadcrumb"><a href="/">Home</a> / Contact</div>
    <h1>Get in Touch</h1>
    <p>Questions about a booking or need a custom quote? We're here to help.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section pages-3d">
  <div class="container">
    <div class="grid grid-2" style="align-items:flex-start;">
      <div class="contact-tiles reveal-3d">
        <div class="contact-info-item contact-tile tilt-3d">
          <span class="icon-circle">📞</span>
          <div>
            <h4>Call Us</h4>
            <p><a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>"><?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a></p>
          </div>
        </div>
        <div class="contact-info-item contact-tile tilt-3d">
          <span class="icon-circle">✉️</span>
          <div>
            <h4>Email Us</h4>
            <p><a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"><?php echo htmlspecialchars(SITE_EMAIL); ?></a></p>
          </div>
        </div>
        <div class="contact-info-item contact-tile tilt-3d">
          <span class="icon-circle">💬</span>
          <div>
            <h4>WhatsApp</h4>
            <p><a href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>">Chat with us</a></p>
          </div>
        </div>
        <div class="contact-info-item contact-tile tilt-3d">
          <span class="icon-circle">📍</span>
          <div>
            <h4>Office Address</h4>
            <p><?php echo htmlspecialchars(SITE_ADDRESS); ?></p>
            <p><strong>Hisar office:</strong> <a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode(SITE_NAME . ' ' . SITE_HISAR_ADDRESS); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars(SITE_HISAR_ADDRESS); ?></a></p>
          </div>
        </div>
        <div class="contact-info-item contact-tile tilt-3d">
          <span class="icon-circle">🕒</span>
          <div>
            <h4>Working Hours</h4>
            <p>Monday – Sunday, 9:00 AM – 8:00 PM</p>
          </div>
        </div>
      </div>

      <div class="form-3d">
        <?php if (isset($_GET['sent'])): ?>
          <?php mmv_lead_thanks('contact', "Thanks for reaching out! We'll respond within a few hours."); ?>
        <?php elseif (isset($_GET['error'])): ?>
          <div class="form-error">⚠️ Please check the form — name and a valid phone number are required.</div>
        <?php endif; ?>

        <h3>Send Us a Message</h3>
        <form action="/quote-handler" method="post">
          <input type="hidden" name="form_type" value="contact">
          <div class="form-grid">
            <div class="field full">
              <label for="c-name">Full Name *</label>
              <input type="text" id="c-name" name="name" placeholder="Your name" required>
            </div>
            <div class="field">
              <label for="c-phone">Phone Number *</label>
              <input type="tel" id="c-phone" name="phone" placeholder="10-digit mobile" required>
            </div>
            <div class="field">
              <label for="c-email">Email Address</label>
              <input type="email" id="c-email" name="email" placeholder="you@example.com">
            </div>
            <div class="field full">
              <label for="c-message">Message *</label>
              <textarea id="c-message" name="message" placeholder="How can we help?" required></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-accent btn-block btn-3d" style="margin-top:20px;">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/instagram-profile.php'; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
