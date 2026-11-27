<?php
require __DIR__ . '/config.php';
require __DIR__ . '/partials/blog-data.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
$post = null;
foreach ($blogPosts as $p) {
    if ($p['slug'] === $slug) {
        $post = $p;
        break;
    }
}

if (!$post) {
    header('Location: /blog');
    exit;
}

require __DIR__ . '/partials/page-cache.php';
mmv_page_cache_start('blog-' . $post['slug']);

$currentPage = 'blog';
$pageTitle = $post['title'];
$pageDesc = $post['metaDesc'];
if (!empty($post['keywords'])) {
    $pageKeywords = $post['keywords'];
}
$canonicalPath = '/blog/' . $post['slug'];
$ogType = 'article';
$isHomeMove = preg_match('/home|office|packers/', $post['slug']);
$ogImage = 'https://movemyvehicle.in/assets/img/' . ($isHomeMove ? 'packers-movers-1.jpg' : 'gallery-car-carrier.jpg');

// Related posts: guides first (they link out to city pages), newest first.
$related = array_values(array_filter($blogPosts, function ($p) use ($post) { return $p['slug'] !== $post['slug']; }));
usort($related, function ($a, $b) {
    $ga = strpos($a['slug'], 'car-bike-transport-') === 0 ? 1 : 0;
    $gb = strpos($b['slug'], 'car-bike-transport-') === 0 ? 1 : 0;
    return $ga !== $gb ? $ga - $gb : strcmp($b['date'], $a['date']);
});
$related = array_slice($related, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/partials/head-meta.php'; ?>
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/home-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/hiw-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/pages-3d.css'); ?>">
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            'headline' => $post['title'],
            'description' => $post['metaDesc'],
            'image' => $ogImage,
            'datePublished' => $post['date'],
            'dateModified' => $post['date'],
            'inLanguage' => 'en-IN',
            'author' => ['@type' => 'Organization', 'name' => SITE_NAME, 'url' => 'https://movemyvehicle.in/'],
            'publisher' => ['@id' => 'https://movemyvehicle.in/#business'],
            'mainEntityOfPage' => 'https://movemyvehicle.in' . $canonicalPath,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://movemyvehicle.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => 'https://movemyvehicle.in/blog'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title']],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
</head>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

<section class="page-header hiw-header">
  <div class="container">
    <div class="breadcrumb"><a href="/">Home</a> / <a href="/blog">Blog</a> / <?php echo htmlspecialchars($post['title']); ?></div>
    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
    <p><?php echo htmlspecialchars(date('d M Y', strtotime($post['date']))); ?> · <?php echo (int) $post['readMins']; ?> min read</p>
  </div>
  <div class="hiw-drive" aria-hidden="true">
    <span class="hiw-vehicle"><?php require __DIR__ . '/partials/vehicle-icons.php'; ?></span>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:760px;">
    <article class="blog-content article-3d"><?php echo $post['content']; ?></article>
  </div>
</section>

<section class="section services-3d blog-3d" style="padding-top:0;">
  <div class="container">
    <div class="section-head">
      <h2>Related Guides</h2>
    </div>
    <div class="grid grid-3 reveal-3d">
      <?php foreach ($related as $r): ?>
        <a href="/blog/<?php echo htmlspecialchars($r['slug']); ?>" class="card service-card tilt-3d blog-card" style="text-decoration:none; display:block; color:inherit;">
          <div class="blog-date"><?php echo (int) $r['readMins']; ?> min read</div>
          <h3><?php echo htmlspecialchars($r['title']); ?></h3>
          <p><?php echo htmlspecialchars($r['excerpt']); ?></p>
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
