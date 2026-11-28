<?php $currentPage = isset($currentPage) ? $currentPage : ''; ?>
<div class="topbar">
  <div class="container">
    <div class="topbar-links">
      <span>Pan India Service</span>
      <span>Mon–Sun, 9am–8pm</span>
    </div>
    <a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"><?php echo htmlspecialchars(SITE_EMAIL); ?></a>
  </div>
</div>
<header class="site-header">
  <div class="container nav-row">
    <a href="/" class="brand">
      <span class="brand-mark"><?php require __DIR__ . '/logo-mark.php'; ?></span>
      <span>
        <?php echo htmlspecialchars(SITE_NAME); ?>
        <small class="brand-badge"><span class="badge-full"><?php echo htmlspecialchars(SITE_BADGE); ?></span><span class="badge-short">Packers &amp; Movers</span></small>
      </span>
    </a>

    <nav class="nav-links">
      <a href="/" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a>
      <a href="/services" class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>">Services</a>
      <a href="/how-it-works" class="<?php echo $currentPage === 'how-it-works' ? 'active' : ''; ?>">How It Works</a>
      <a href="/cities" class="<?php echo $currentPage === 'cities' ? 'active' : ''; ?>">Cities We Cover</a>
      <a href="/contact" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a>
      <a href="/payments" class="nav-pay <?php echo $currentPage === 'payments' ? 'active' : ''; ?>">💳 Pay</a>
    </nav>

    <div class="nav-cta">
      <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>" class="nav-call">📞 <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a>
      <a href="/get-quote" class="btn btn-accent">Get Quote</a>
      <button class="nav-toggle" aria-label="Toggle menu"><span></span></button>
    </div>
  </div>
</header>
