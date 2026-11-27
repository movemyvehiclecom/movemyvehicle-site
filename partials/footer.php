<section class="helpline-band" aria-label="Customer helpline">
  <div class="container">
    <a class="helpline-card" href="tel:<?php echo htmlspecialchars(SITE_HELPLINE); ?>">
      <span class="helpline-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 13a9 9 0 0 1 18 0"/><path d="M21 13v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3Z"/><path d="M3 13v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H3Z"/><path d="M19 19v.5a2.5 2.5 0 0 1-2.5 2.5H13"/></svg>
      </span>
      <span class="helpline-text">
        <span class="helpline-label">Customer Helpline</span>
        <span class="helpline-number"><?php echo htmlspecialchars(SITE_HELPLINE_DISPLAY); ?></span>
        <span class="helpline-sub">Questions about a booking, pickup or delivery? Call us directly.</span>
      </span>
      <span class="helpline-btn">📞 Call Now</span>
    </a>
    <a class="helpline-ig" href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" data-track="helpline-instagram">
      <span class="helpline-ig-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.5" cy="6.5" r="1.2" fill="#fff" stroke="none"/></svg></span>
      Follow us on Instagram <strong>@<?php echo htmlspecialchars(trim(parse_url(SITE_INSTAGRAM, PHP_URL_PATH), '/')); ?></strong>
    </a>
  </div>
</section>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="/" class="brand">
          <span class="brand-mark"><?php require __DIR__ . '/logo-mark.php'; ?></span>
          <span><?php echo htmlspecialchars(SITE_NAME); ?></span>
        </a>
        <p style="font-size:0.85rem; color:rgba(255,255,255,0.6); margin-top:12px;">Packers, Movers &amp; Transport Experts</p>
        <ul style="margin-top:16px; display:flex; flex-direction:column; gap:10px;">
          <li><a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>">✉️ <?php echo htmlspecialchars(SITE_EMAIL); ?></a></li>
          <li><a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>">📞 <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a></li>
          <li><a href="/packers-and-movers-hisar">📍 Hisar office: <?php echo htmlspecialchars(SITE_HISAR_ADDRESS); ?></a></li>
        </ul>
        <div class="footer-social">
          <a href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="MoveMyVehicle on Instagram">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#fff" stroke-width="1.8" aria-hidden="true">
              <rect x="2.5" y="2.5" width="19" height="19" rx="5"/>
              <circle cx="12" cy="12" r="4.2"/>
              <circle cx="17.4" cy="6.6" r="1.1" fill="#fff" stroke="none"/>
            </svg>
          </a>
          <a href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" target="_blank" rel="noopener" aria-label="MoveMyVehicle on WhatsApp">
            <svg viewBox="0 0 32 32" width="18" height="18" fill="#fff" aria-hidden="true">
              <path d="M16.004 3C9.107 3 3.5 8.607 3.5 15.504c0 2.61.78 5.036 2.116 7.06L4 29l6.617-1.578a12.44 12.44 0 0 0 5.387 1.235h.005c6.897 0 12.504-5.607 12.504-12.504C28.513 9.256 22.907 3 16.004 3Zm0 22.86h-.004a10.33 10.33 0 0 1-5.264-1.44l-.378-.226-3.925.937.956-3.826-.247-.393a10.31 10.31 0 0 1-1.586-5.408c0-5.703 4.641-10.344 10.353-10.344 2.766 0 5.365 1.08 7.32 3.036a10.28 10.28 0 0 1 3.032 7.32c0 5.703-4.64 10.344-10.257 10.344Zm5.668-7.735c-.31-.155-1.833-.904-2.116-1.007-.284-.104-.49-.155-.697.155-.207.31-.8 1.007-.98 1.213-.181.207-.362.233-.672.078-1.815-.908-3.005-1.62-4.202-3.674-.318-.548.318-.51.91-1.697.1-.207.05-.387-.052-.542-.104-.155-.697-1.68-.955-2.294-.253-.598-.51-.517-.697-.527-.181-.01-.387-.01-.594-.01-.207 0-.542.078-.826.387-.284.31-1.084 1.06-1.084 2.584 0 1.524 1.11 2.996 1.266 3.203.155.207 2.14 3.264 5.253 4.446 2.607.985 3.144.79 3.71.74.567-.052 1.833-.75 2.09-1.472.259-.723.259-1.343.181-1.472-.078-.128-.284-.207-.594-.362Z"/>
            </svg>
          </a>
        </div>
      </div>

      <div class="footer-col">
        <h3>Our Hubs</h3>
        <ul>
          <?php foreach ($siteHubs as $hub): ?>
            <li><a href="/cities"><?php echo htmlspecialchars($hub); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-col">
        <h3>Services</h3>
        <ul>
          <li><a href="/services#home">Packers and Movers</a></li>
          <li><a href="/services#office">Office Shifting</a></li>
          <li><a href="/services#car">Car Transport</a></li>
          <li><a href="/services#bike">Bike Transport</a></li>
          <li><a href="/track">Track Shipment</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h3>Support</h3>
        <ul>
          <li><a href="/track">Track Shipment</a></li>
          <li><a href="/reviews">Reviews</a></li>
          <li><a href="/blog">Blog</a></li>
          <li><a href="/gallery">Gallery</a></li>
          <li><a href="/how-it-works#faq">FAQs</a></li>
          <li><a href="/payments">Payments</a></li>
          <li><a href="/privacy-policy">Privacy Policy</a></li>
          <li><a href="/terms">Terms</a></li>
          <li><a href="/contact">Contact</a></li>
        </ul>
      </div>
    </div>

    <nav class="footer-local" aria-label="Local packers and movers">
      <strong>Packers &amp; Movers:</strong>
      <?php foreach (['hisar' => 'Hisar', 'haryana' => 'Haryana', 'amritsar' => 'Amritsar', 'ludhiana' => 'Ludhiana', 'jalandhar' => 'Jalandhar', 'punjab' => 'Punjab', 'chandigarh' => 'Chandigarh', 'mohali' => 'Mohali', 'goa' => 'Goa', 'mumbai' => 'Mumbai', 'thane' => 'Thane', 'navi-mumbai' => 'Navi Mumbai'] as $fs => $fn): ?>
        <a href="/packers-and-movers-<?php echo $fs; ?>"><?php echo $fn; ?></a>
      <?php endforeach; ?>
      <a href="/cities#local">All cities →</a>
    </nav>

    <div class="footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(SITE_NAME); ?>. All rights reserved.</span>
      <span>Serving customers Pan India since <?php echo SITE_YEAR_FOUNDED; ?></span>
    </div>
  </div>
</footer>

<a class="float-btn helpline float-helpline" href="tel:<?php echo htmlspecialchars(SITE_HELPLINE); ?>" aria-label="Call our customer helpline <?php echo htmlspecialchars(SITE_HELPLINE_DISPLAY); ?>">
  <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 13a9 9 0 0 1 18 0"/><path d="M21 13v4a2 2 0 0 1-2 2h-1a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3Z"/><path d="M3 13v4a2 2 0 0 0 2 2h1a1 1 0 0 0 1-1v-4a1 1 0 0 0-1-1H3Z"/><path d="M19 19v.5a2.5 2.5 0 0 1-2.5 2.5H13"/></svg>
  <span class="float-helpline-label"><small>Helpline</small><?php echo htmlspecialchars(SITE_HELPLINE_DISPLAY); ?></span>
</a>

<a class="float-btn float-instagram" href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="MoveMyVehicle on Instagram" data-track="floating-instagram">
  <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.5" cy="6.5" r="1.2" fill="#fff" stroke="none"/></svg>
  <span class="float-helpline-label float-ig-label"><small>Instagram</small>@<?php echo htmlspecialchars(trim(parse_url(SITE_INSTAGRAM, PHP_URL_PATH), '/')); ?></span>
</a>

<div class="float-actions">
  <a class="float-btn whatsapp" href="https://wa.me/<?php echo htmlspecialchars(SITE_WHATSAPP); ?>" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 32 32" width="26" height="26" fill="#fff" aria-hidden="true">
      <path d="M16.004 3C9.107 3 3.5 8.607 3.5 15.504c0 2.61.78 5.036 2.116 7.06L4 29l6.617-1.578a12.44 12.44 0 0 0 5.387 1.235h.005c6.897 0 12.504-5.607 12.504-12.504C28.513 9.256 22.907 3 16.004 3Zm0 22.86h-.004a10.33 10.33 0 0 1-5.264-1.44l-.378-.226-3.925.937.956-3.826-.247-.393a10.31 10.31 0 0 1-1.586-5.408c0-5.703 4.641-10.344 10.353-10.344 2.766 0 5.365 1.08 7.32 3.036a10.28 10.28 0 0 1 3.032 7.32c0 5.703-4.64 10.344-10.257 10.344Zm5.668-7.735c-.31-.155-1.833-.904-2.116-1.007-.284-.104-.49-.155-.697.155-.207.31-.8 1.007-.98 1.213-.181.207-.362.233-.672.078-1.815-.908-3.005-1.62-4.202-3.674-.318-.548.318-.51.91-1.697.1-.207.05-.387-.052-.542-.104-.155-.697-1.68-.955-2.294-.253-.598-.51-.517-.697-.527-.181-.01-.387-.01-.594-.01-.207 0-.542.078-.826.387-.284.31-1.084 1.06-1.084 2.584 0 1.524 1.11 2.996 1.266 3.203.155.207 2.14 3.264 5.253 4.446 2.607.985 3.144.79 3.71.74.567-.052 1.833-.75 2.09-1.472.259-.723.259-1.343.181-1.472-.078-.128-.284-.207-.594-.362Z"/>
    </svg>
  </a>
  <a class="float-btn call" href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>" aria-label="Call us">
    <svg viewBox="0 0 24 24" width="22" height="22" fill="#fff" aria-hidden="true">
      <path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.2.5 2.5.8 3.8.9.6 0 1 .5 1 1V21c0 .6-.5 1-1 1C9.9 22 2 14.1 2 4.1c0-.6.5-1 1-1h3.1c.6 0 1 .4 1 1 .1 1.3.4 2.6.9 3.8.1.4 0 .8-.2 1.1l-2.2 2.1Z"/>
    </svg>
  </a>
</div>

<script src="<?php echo asset_url('/assets/js/nav.js'); ?>"></script>
<script>
  // GA4 events for calls and WhatsApp chats (importable into Google Ads as conversions)
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="tel:"], a[href*="wa.me/"], a[href*="instagram.com/"]');
    if (!a || typeof gtag !== 'function') return;
    var wa = a.href.indexOf('wa.me/') !== -1, ig = a.href.indexOf('instagram.com/') !== -1;
    gtag('event', ig ? 'instagram_click' : (wa ? 'whatsapp_click' : 'phone_call_click'), { link_location: a.getAttribute('data-track') || (a.closest('.float-actions') ? 'floating-button' : 'page') });
  });
</script>
