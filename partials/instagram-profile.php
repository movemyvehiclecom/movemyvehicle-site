<?php
// Instagram profile section: profile header (logo, handle, bio, Follow button)
// and a grid of our own job photos that link to the profile. Real Instagram
// posts listed in partials/gallery-data.php ($instagramPosts) are embedded
// instead of the photos when there are any. No follower numbers are shown,
// because they would go out of date.
if (!isset($instagramPosts)) require __DIR__ . '/gallery-data.php';
$igHandle = '@' . trim(parse_url(SITE_INSTAGRAM, PHP_URL_PATH), '/');
// Illustrative photos (not claimed as our own jobs). Replace them by listing
// real post URLs in $instagramPosts in partials/gallery-data.php.
$igPhotos = [
    ['behind-the-scenes.jpg', 'MoveMyVehicle: car loading and unloading on a carrier'],
    ['gallery-car-carrier.jpg', 'Car carrier truck on the highway'],
    ['gallery-truck-1.jpg', 'Container truck for household goods'],
    ['gallery-car-carrier-3.jpg', 'Cars loaded on a two-deck car carrier'],
    ['gallery-truck-2.jpg', 'Truck on a long-distance road'],
    ['gallery-truck-5.jpg', 'Goods truck on the road'],
];
?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/instagram.css'); ?>">
<section class="section ig-section" id="instagram" aria-labelledby="ig-title">
  <div class="container">
    <div class="ig-card">
      <div class="ig-head">
        <a class="ig-avatar" href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="Open <?php echo htmlspecialchars($igHandle); ?> on Instagram">
          <img src="/assets/img/logo-large.png" alt="<?php echo htmlspecialchars(SITE_NAME); ?> logo" width="96" height="96" loading="lazy">
        </a>
        <div class="ig-info">
          <div class="ig-top">
            <h2 id="ig-title" class="ig-handle"><?php echo htmlspecialchars($igHandle); ?></h2>
            <a class="btn ig-follow" href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" data-track="instagram-follow">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/></svg>
              Follow on Instagram
            </a>
          </div>
          <p class="ig-name"><?php echo htmlspecialchars(SITE_NAME); ?> · <?php echo htmlspecialchars(SITE_BADGE); ?></p>
          <p class="ig-bio">🚚 Packers &amp; movers · 🚗 Car &amp; bike transport across India<br>📍 Hisar · Amritsar · Gurugram · Mumbai · Goa<br>📞 <a href="tel:<?php echo htmlspecialchars(SITE_PHONE); ?>"><?php echo htmlspecialchars(SITE_PHONE_DISPLAY); ?></a> · <a href="https://movemyvehicle.in">movemyvehicle.in</a></p>
        </div>
      </div>
      <?php if (!empty($instagramPosts)): ?>
        <div class="ig-posts">
          <?php foreach (array_slice($instagramPosts, 0, 6) as $postUrl): ?>
            <blockquote class="instagram-media" data-instgrm-permalink="<?php echo htmlspecialchars($postUrl); ?>" data-instgrm-version="14"></blockquote>
          <?php endforeach; ?>
        </div>
        <script async src="https://www.instagram.com/embed.js"></script>
      <?php else: ?>
        <div class="ig-grid">
          <?php foreach ($igPhotos as $p): ?>
            <a class="ig-tile" href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener" aria-label="<?php echo htmlspecialchars($p[1]); ?>: see more on Instagram">
              <img src="/assets/img/<?php echo htmlspecialchars($p[0]); ?>" alt="<?php echo htmlspecialchars($p[1]); ?>" loading="lazy" width="400" height="400">
              <span class="ig-tile-hover" aria-hidden="true">View on Instagram</span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <p class="ig-foot">Shifting tips, delivery updates and offers on Instagram: <a href="<?php echo htmlspecialchars(SITE_INSTAGRAM); ?>" target="_blank" rel="noopener">follow <?php echo htmlspecialchars($igHandle); ?></a></p>
    </div>
  </div>
</section>
