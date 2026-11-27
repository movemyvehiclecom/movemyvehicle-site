<?php
require __DIR__ . '/config.php';
$currentPage = 'privacy-policy';
$pageTitle = 'Privacy Policy';
$pageDesc = 'How ' . SITE_NAME . ' collects, uses and protects your information.';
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
    <div class="breadcrumb"><a href="/">Home</a> / Privacy Policy</div>
    <h1>Privacy Policy</h1>
    <p>Last updated: <?php echo date('F Y'); ?></p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section">
  <div class="container legal-3d reveal-3d" style="max-width:760px;">
    <div class="legal-card"><h3>Information We Collect</h3>
    <p>When you request a quote or contact us, we collect the details you submit — name, phone number, email address, pickup/drop cities, vehicle details and any message you send. We also collect anonymous usage data through cookies, as described below.</p></div>

    <div class="legal-card"><h3>Cookies, Analytics and Advertising</h3>
    <p>We use Google Analytics to understand how visitors use our website (pages visited, approximate city, device and how you found us). This uses cookies and does not tell us who you are. We may also use Google Ads, including remarketing, which means people who visited our website may later see our ads on Google Search, YouTube and other websites. Google may use cookies to show these ads based on your past visits.</p>
    <p>You can turn off personalised ads at <a href="https://adssettings.google.com" target="_blank" rel="noopener">adssettings.google.com</a>, block Google Analytics with the <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Google Analytics opt-out add-on</a>, or clear and block cookies in your browser settings.</p></div>

    <div class="legal-card"><h3>Emails and WhatsApp Messages</h3>
    <p>When you send a quote request or a message and give your email address, we send one confirmation email to that address. We contact you on WhatsApp or by phone only about your own enquiry or booking, and we do not send promotional messages to people who have not contacted us.</p></div>

    <div class="legal-card"><h3>How We Use Your Information</h3>
    <p>We use your information only to respond to your enquiry, prepare a transport quote, coordinate pickup and delivery, and share booking updates. We do not sell or rent your personal information to third parties.</p></div>

    <div class="legal-card"><h3>Information Sharing</h3>
    <p>Your details may be shared with our verified transport partners and drivers solely for the purpose of fulfilling your booking.</p></div>


    <div class="legal-card"><h3>Data Security</h3>
    <p>We take reasonable measures to protect the information you share with us. However, no method of transmission over the internet is completely secure, and we cannot guarantee absolute security.</p></div>

    <div class="legal-card"><h3>Your Choices</h3>
    <p>You can contact us at <a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"><?php echo htmlspecialchars(SITE_EMAIL); ?></a> at any time to ask what information we hold about you or to request that it be deleted.</p></div>

    <div class="legal-card"><h3>Contact Us</h3>
    <p>If you have questions about this policy, reach us at <a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"><?php echo htmlspecialchars(SITE_EMAIL); ?></a> or call <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>"><?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a>.</p></div>

    <div class="note-box note-3d" style="margin-top:24px;">
      📋 This is a general-purpose policy template. Have it reviewed by a legal professional before relying on it for compliance.
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
