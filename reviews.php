<?php
require __DIR__ . '/config.php';
$currentPage = 'reviews';
$pageTitle = 'Customer Reviews';
$pageDesc = 'What customers say about car, bike, home and office shifting with ' . SITE_NAME . ', Pan India.';
require __DIR__ . '/partials/reviews-data.php';

$serviceIcons = ['Car Transport' => '🚗', 'Bike Transport' => '🏍️', 'Home Shifting' => '🏠', 'Office Shifting' => '🏢'];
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
    <div class="breadcrumb"><a href="/">Home</a> / Reviews</div>
    <h1>Customer Reviews</h1>
    <p>What customers across India say about moving their car, bike, home or office with us.</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section pages-3d">
  <div class="container">
    <?php if (!empty($reviews)): ?>
      <div class="grid grid-3 reveal-3d review-grid">
        <?php foreach ($reviews as $review): $rating = max(1, min(5, (int) ($review['rating'] ?? 5))); ?>
          <div class="review-card tilt-3d">
            <?php if (!empty($review['service'])): ?>
              <span class="review-service"><?php echo $serviceIcons[$review['service']] ?? '🚚'; ?> <?php echo htmlspecialchars($review['service']); ?></span>
            <?php endif; ?>
            <div class="review-stars" aria-label="<?php echo $rating; ?> out of 5 stars"><?php echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating); ?></div>
            <p class="review-text"><?php echo htmlspecialchars($review['text']); ?></p>
            <div class="testimonial-author">
              <div class="avatar"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($review['name'], 0, 1))); ?></div>
              <div>
                <div class="name">
                  <?php echo htmlspecialchars($review['name']); ?>
                  <?php if (!empty($review['verified'])): ?><span class="verified-badge" title="This customer has booked or enquired with us">✔ Verified Customer</span><?php endif; ?>
                </div>
                <div class="role"><?php echo htmlspecialchars($review['role']); ?><?php if (!empty($review['date'])): ?> · <?php echo date('M Y', $review['date']); ?><?php endif; ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="reviews-empty">
        <div class="reviews-empty-stars" aria-hidden="true">★★★★★</div>
        <h2>Verified Reviews Coming Soon</h2>
        <p>We only publish reviews from real customers after their move is complete. Moved with us recently? Your review helps other families and businesses choose with confidence.</p>
        <a href="#write-review" class="btn btn-accent">Write a Review</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-alt pages-3d" id="write-review">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Share Your Experience</span>
        <h2>Moved With Us? Tell Others How It Went</h2>
        <p>Whether we moved your car, bike, home or office, we'd love to hear from you — the good and the not-so-good. Our team reads every review.</p>
        <ul class="review-promises">
          <li>✅ Your phone number is only used to confirm you're a real customer — it's never published</li>
          <li>✅ We publish reviews as written, without editing your words</li>
          <li>✅ Takes less than a minute</li>
        </ul>
      </div>

      <div class="form-3d">
        <?php if (isset($_GET['sent'])): ?>
          <?php if (isset($_GET['live'])): ?>
          <div class="form-success">✅ Thank you! Your review is now live on this page.</div>
          <?php else: ?>
          <div class="form-success">✅ Thank you! Your review has reached our team and will appear on this page shortly.</div>
          <?php endif; ?>
        <?php elseif (isset($_GET['error'])): ?>
          <div class="form-error">⚠️ Please check the form — name, a valid phone number, service, rating and your review are required.</div>
        <?php endif; ?>

        <h3>Write a Review</h3>
        <form action="/quote-handler" method="post">
          <input type="hidden" name="form_type" value="review">
          <div class="hp-field" aria-hidden="true"><label for="r-website">Leave this empty</label><input type="text" id="r-website" name="website" tabindex="-1" autocomplete="off"></div>
          <div class="form-grid">
            <div class="field">
              <label for="r-name">Your Name *</label>
              <input type="text" id="r-name" name="name" placeholder="Your name" required>
            </div>
            <div class="field">
              <label for="r-phone">Phone Number *</label>
              <input type="tel" id="r-phone" name="phone" placeholder="10-digit mobile" required>
            </div>
            <div class="field">
              <label for="r-city">Your City</label>
              <input type="text" id="r-city" name="city" placeholder="e.g. Amritsar">
            </div>
            <div class="field">
              <label for="r-service">Service Used *</label>
              <select id="r-service" name="review_service" required>
                <option value="">Choose a service</option>
                <option>Car Transport</option>
                <option>Bike Transport</option>
                <option>Home Shifting</option>
                <option>Office Shifting</option>
              </select>
            </div>
            <div class="field full">
              <span class="field-label" id="r-rating-label">Your Rating *</span>
              <div class="star-input" role="radiogroup" aria-labelledby="r-rating-label">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                  <input type="radio" id="r-star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
                  <label for="r-star<?php echo $i; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">★</label>
                <?php endfor; ?>
              </div>
            </div>
            <div class="field full">
              <label for="r-message">Your Review *</label>
              <textarea id="r-message" name="message" placeholder="How was your experience with pickup, packing, delivery and our team?" required></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-accent btn-block btn-3d" style="margin-top:20px;">Submit Review</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?php echo asset_url('/assets/js/home-3d.js'); ?>"></script>
</body>
</html>
