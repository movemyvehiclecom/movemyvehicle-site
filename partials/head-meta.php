<?php
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDesc = isset($pageDesc) ? $pageDesc : 'Pan India packers and movers, car and bike transport, home and office shifting. Insured, doorstep pickup and delivery. Get a free quote today.';
$pageKeywords = isset($pageKeywords) ? $pageKeywords : 'packers and movers, packers and movers near me, car transport, bike transport, vehicle transport, home shifting, office shifting, car carrier service, Pan India relocation';
$canonicalPath = isset($canonicalPath) ? $canonicalPath : (isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '/');
$canonicalUrl = 'https://movemyvehicle.in' . $canonicalPath;
$ogType = isset($ogType) ? $ogType : 'website';
$ogImage = isset($ogImage) ? $ogImage : 'https://movemyvehicle.in/assets/img/logo-large.png';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8RNMY273P4"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-8RNMY273P4');
</script>
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#021c33">
<link rel="icon" type="image/png" href="/assets/img/logo.png">
<link rel="apple-touch-icon" href="/assets/img/logo.png">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
<meta name="robots" content="<?php echo htmlspecialchars($robotsMeta ?? 'index, follow, max-image-preview:large, max-snippet:-1'); ?>">
<link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
<meta property="og:site_name" content="<?php echo htmlspecialchars(SITE_NAME); ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?php echo htmlspecialchars($ogType); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage); ?>">
<meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/tokens.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/base.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/components.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/footer-3d.css'); ?>">
<link rel="stylesheet" href="<?php echo asset_url('/assets/css/header-3d.css'); ?>">
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'MovingCompany',
            '@id' => 'https://movemyvehicle.in/#business',
            'name' => SITE_NAME,
            'description' => 'Pan India packers and movers: home shifting, office shifting, car transport and bike transport with transit insurance and doorstep pickup.',
            'url' => 'https://movemyvehicle.in/',
            'logo' => 'https://movemyvehicle.in/assets/img/logo-large.png',
            'image' => 'https://movemyvehicle.in/assets/img/logo-large.png',
            'telephone' => SITE_PHONE,
            'email' => SITE_EMAIL,
            'foundingDate' => (string) SITE_YEAR_FOUNDED,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Amritsar', 'addressRegion' => 'Punjab', 'addressCountry' => 'IN'],
            'areaServed' => ['@type' => 'Country', 'name' => 'India'],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '09:00',
                'closes' => '20:00',
            ]],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'telephone' => SITE_PHONE,
                'contactType' => 'customer service',
                'areaServed' => 'IN',
                'availableLanguage' => ['English', 'Hindi'],
            ]],
            'knowsAbout' => ['Packers and movers', 'Home shifting', 'Office shifting', 'Car transport', 'Bike transport'],
            'priceRange' => '₹₹',
            'sameAs' => [SITE_INSTAGRAM],
        ],
        [
            '@type' => 'MovingCompany',
            '@id' => 'https://movemyvehicle.in/#hisar-office',
            'name' => SITE_NAME . ' Hisar',
            'description' => 'Hisar office of ' . SITE_NAME . ': packers and movers, home shifting, car and bike transport in Hisar and across Haryana.',
            'url' => 'https://movemyvehicle.in/packers-and-movers-hisar',
            'image' => 'https://movemyvehicle.in/assets/img/logo-large.png',
            'telephone' => SITE_PHONE,
            'email' => SITE_EMAIL,
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Opposite Cantt', 'addressLocality' => 'Hisar', 'addressRegion' => 'Haryana', 'postalCode' => '125001', 'addressCountry' => 'IN'],
            'areaServed' => ['@type' => 'State', 'name' => 'Haryana'],
            'parentOrganization' => ['@id' => 'https://movemyvehicle.in/#business'],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '09:00',
                'closes' => '20:00',
            ]],
            'priceRange' => '₹₹',
        ],
        [
            '@type' => 'WebSite',
            '@id' => 'https://movemyvehicle.in/#website',
            'name' => SITE_NAME,
            'url' => 'https://movemyvehicle.in/',
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => 'https://movemyvehicle.in/#business'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
