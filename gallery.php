<?php
require __DIR__ . '/config.php';
$currentPage = 'gallery';
$pageTitle = 'Gallery — Videos & Instagram';
$pageDesc = 'Videos of our car and bike transport process, plus our latest posts from Instagram.';
require __DIR__ . '/partials/gallery-data.php';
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
    <div class="breadcrumb"><a href="/">Home</a> / Gallery</div>
    <h1>Gallery</h1>
    <p>Photos and videos of our transport process, and our latest posts from Instagram.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">On the Road</span>
      <h2>Vehicle Transport in Action</h2>
    </div>
    <div class="grid grid-3 gallery-3d reveal-3d">
      <img class="gal-img" src="/assets/img/gallery-truck-1.jpg" alt="Truck carrying cargo on an Indian highway" style="width:100%; aspect-ratio:4/3; object-fit:cover; object-position:center 75%; border-radius:var(--radius-md); ">
      <img class="gal-img" src="/assets/img/gallery-truck-2.jpg" alt="Truck on an open highway" style="width:100%; aspect-ratio:4/3; object-fit:cover; object-position:center 60%; border-radius:var(--radius-md); ">
      <img class="gal-img" src="/assets/img/gallery-truck-3.jpg" alt="Truck carrying cargo at golden hour" style="width:100%; aspect-ratio:4/3; object-fit:cover; object-position:center 45%; border-radius:var(--radius-md); ">
      <img class="gal-img" src="/assets/img/gallery-car-carrier-2.jpg" alt="Car carrier truck transporting cars on the highway" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
      <img class="gal-img" src="/assets/img/gallery-car-carrier-3.jpg" alt="Cars secured on a two-level car carrier" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
      <img class="gal-img" src="/assets/img/gallery-truck-5.jpg" alt="Truck on a country road at the start of a long-distance route" loading="lazy" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:var(--radius-md); ">
    </div>
    <img class="gal-poster" src="/assets/img/behind-the-scenes.jpg" alt="Behind the scenes: MoveMyVehicle team safely loading and unloading cars on a carrier" loading="lazy" style="display:block; width:100%; max-width:900px; margin:32px auto 0; border-radius:var(--radius-md); ">
    <div class="text-center" style="margin-top:32px;">
      <p style="color:var(--color-muted); margin-bottom:16px;">From short hub-to-hub runs to long Pan India routes, our carriers are on the road every day — insured, tracked, and handled by verified drivers from pickup to delivery.</p>
      <a href="/get-quote" class="btn btn-accent">Get Free Quote</a>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Videos</span>
      <h2>See the Process</h2>
    </div>
    <?php if (!empty($galleryVideos)): ?>
      <div class="grid grid-3">
        <?php foreach ($galleryVideos as $video): ?>
          <div class="card" style="padding:0; overflow:hidden;">
            <?php if (!empty($video['youtube'])): ?>
              <div style="position:relative; padding-top:56.25%;">
                <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video['youtube']); ?>"
                  title="<?php echo htmlspecialchars($video['title']); ?>"
                  style="position:absolute; inset:0; width:100%; height:100%; border:0;"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  loading="lazy" allowfullscreen></iframe>
              </div>
            <?php elseif (!empty($video['mp4'])): ?>
              <video controls style="width:100%; display:block;" preload="metadata">
                <source src="<?php echo htmlspecialchars($video['mp4']); ?>" type="video/mp4">
              </video>
            <?php endif; ?>
            <div style="padding:16px;">
              <h3 style="font-size:1rem; margin:0;"><?php echo htmlspecialchars($video['title']); ?></h3>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="note-box note-3d">
        🎬 We're putting together videos of our pickup, transport and delivery process. Check back soon!
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/partials/instagram-profile.php'; ?>

<section class="section">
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
