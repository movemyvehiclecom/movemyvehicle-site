<?php
require __DIR__ . '/config.php';
$currentPage = 'blog';
$pageTitle = 'Blog — Packers & Movers, Shifting and Vehicle Transport Guides';
$pageDesc = 'Practical guides on home shifting, office shifting, and car and bike transport across India — checklists, city routes, carrier types and how to avoid fake movers.';
require __DIR__ . '/partials/blog-data.php';

usort($blogPosts, function ($a, $b) {
    return strcmp($b['date'], $a['date']);
});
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
    <div class="breadcrumb"><a href="/">Home</a> / Blog</div>
    <h1>Moving &amp; Vehicle Transport Blog</h1>
    <p>Shifting checklists, city guides, carrier explainers and practical tips for moving your home, office, car or bike in India.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section services-3d blog-3d">
  <div class="container">
    <div class="grid grid-3 reveal-3d">
      <?php foreach ($blogPosts as $post): ?>
        <a href="/blog/<?php echo htmlspecialchars($post['slug']); ?>" class="card service-card tilt-3d blog-card" style="text-decoration:none; display:block; color:inherit;">
          <div class="blog-date">
            <?php echo htmlspecialchars(date('d M Y', strtotime($post['date']))); ?> · <?php echo (int) $post['readMins']; ?> min read
          </div>
          <h3><?php echo htmlspecialchars($post['title']); ?></h3>
          <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
          <span class="card-link">Read more →</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-3d-wrap">
    <div class="cta-banner cta-banner--center cta-3d">
      <h2>Ready to Move Your Vehicle?</h2>
      <div class="cta-phone">📞 <?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></div>
      <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
    </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
