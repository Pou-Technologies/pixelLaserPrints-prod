<?php
include_once __DIR__ . '/config.php';
require_once __DIR__ . '/PortalApiClient.php';

$heroResponse = PortalApiClient::getHeroContent();
$GLOBALS['plpHeroResponse'] = $heroResponse;

$heroContent = [];
if (!empty($heroResponse['success']) && !empty($heroResponse['data'])) {
    $rawData = $heroResponse['data'];
    $heroContent = (isset($rawData['data']) && is_array($rawData['data'])) ? $rawData['data'] : $rawData;
}

$promoEnabled = array_key_exists('promotion_enabled', $heroContent)
    ? filter_var($heroContent['promotion_enabled'], FILTER_VALIDATE_BOOLEAN)
    : false;
$promoText = $promoEnabled
    ? trim((string) ($heroContent['promotion_text'] ?? $heroContent['promotional_text'] ?? $heroContent['promo_text'] ?? ''))
    : '';
$rawPromoLink = $promoEnabled
    ? trim((string) ($heroContent['promotion_link'] ?? $heroContent['promo_link'] ?? ''))
    : '';

$promoLink = '';
$isExternalPromoLink = false;
if ($rawPromoLink !== '' && !preg_match('/^\s*(?:javascript|data|vbscript):/i', $rawPromoLink)) {
    if (preg_match('#^https?://#i', $rawPromoLink)) {
        $promoLink = $rawPromoLink;
        $parsedHost = strtolower((string) parse_url($promoLink, PHP_URL_HOST));
        $isExternalPromoLink = ($parsedHost !== '' && strpos($parsedHost, 'pixellaserprints') === false);
    } elseif (strpos($rawPromoLink, '/') === 0) {
        $basePrefix = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
        $promoLink = ($basePrefix !== '' && strpos($rawPromoLink, $basePrefix . '/') !== 0)
            ? $basePrefix . $rawPromoLink
            : $rawPromoLink;
    }
}

$heroServices = [
    ['icon' => 'bi-vector-pen', 'label' => 'Custom Engraving'],
    ['icon' => 'bi-wifi', 'label' => 'NFC Products'],
    ['icon' => 'bi-heart', 'label' => 'Wedding & Event Decor'],
    ['icon' => 'bi-lightbulb', 'label' => 'LED Lamps'],
    ['icon' => 'bi-easel', 'label' => 'Custom Signs'],
    ['icon' => 'bi-layers', 'label' => 'Dimensional Lettering'],
    ['icon' => 'bi-brightness-high', 'label' => 'Illuminated Signs'],
    ['icon' => 'bi-gift', 'label' => 'Personalized Gifts'],
    ['icon' => 'bi-box', 'label' => 'Custom 3D Printing'],
    ['icon' => 'bi-cup-straw', 'label' => 'Tumbler Engraving'],
    ['icon' => 'bi-house', 'label' => 'Home Decor'],
    ['icon' => 'bi-palette', 'label' => 'Charcuterie Boards'],
    ['icon' => 'bi-fonts', 'label' => 'Vinyl Lettering'],
];
?>
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/html">

<head>
  <meta charset="UTF-8">
  <!-- META -->
  <meta name="description" content="Engraving and design studio services in Charlottetown, PEI. We specialize in personalized products such as custom signage, corporate gifts, wedding décor, trophies, tumblers, and home décor items.
   Our focus is on premium finishes, modern designs, and attention to detail.">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Pou Technologies, all rights reserved">
  <meta name="theme-color" content="">
  <title>
    <?php echo isset($pageTitle) ? $pageTitle : COMPANY_NAME . " | Engraving and design studio services in Charlottetown, PEI"; ?>
  </title>
  <!-- Favicon -->
  <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/images/favicon/favicon.ico" type="image/x-icon">

  <!-- Schema Markup para SEO local -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "<?php echo COMPANY_NAME; ?>",
      "image": "https://www.pixellaserprints.com/images/logo/logo.png",
      "description": "Engraving and design studio services in Charlottetown, PEI",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo COMPANY_ADDRESS; ?>",
        "addressLocality": "<?php echo COMPANY_CITY; ?>",
        "addressRegion": "<?php echo COMPANY_PROVINCE; ?>",
        "postalCode": "<?php echo COMPANY_POSTAL_CODE; ?>",
        "addressCountry": "<?php echo COMPANY_COUNTRY; ?>"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": "46.25648928923273",
        "longitude": "-63.1255973750424"
      },
      "telephone": "<?php echo COMPANY_PHONE_TEL; ?>",
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
        ],
        "opens": "07:00",
        "closes": "18:00"
      },
      "url": "https://www.pixellaserprints.ca/"
    }
  </script>
  <!-- Fin del Schema Markup -->


  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-03VJ2X3RH9"></script>
  <script async src="https://www.googletagmanager.com/gtm.js?id=AW-18203910801"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-03VJ2X3RH9');
    gtag('config', 'AW-18203910801');
  </script>


  <!-- ICONS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Google Fonts nav-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,600;0,700;1,900&family=Rubik+Vinyl&display=swap"
    rel="stylesheet">

  <!-- Google Fonts Body-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <!-- CSS Stylesheet -->
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style/css/css.css?v=16">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>

  <?php if ($promoText !== ''): ?>
    <?php if ($promoLink !== ''): ?>
      <a href="<?php echo htmlspecialchars($promoLink, ENT_QUOTES, 'UTF-8'); ?>"
         class="site-promo-bar site-promo-bar--clickable"
         <?php echo $isExternalPromoLink ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
         aria-label="<?php echo htmlspecialchars($promoText, ENT_QUOTES, 'UTF-8'); ?>">
    <?php else: ?>
      <div class="site-promo-bar" role="region" aria-label="Special Promotion">
    <?php endif; ?>
        <div class="site-promo-track">
          <?php for ($pGroup = 0; $pGroup < 2; $pGroup++): ?>
            <div class="site-promo-group"<?php echo $pGroup === 1 ? ' aria-hidden="true"' : ''; ?>>
              <?php for ($pRepeat = 0; $pRepeat < 4; $pRepeat++): ?>
                <span class="site-promo-item">
                  <i class="bi bi-megaphone-fill site-promo-icon" aria-hidden="true"></i>
                  <span class="site-promo-text"><?php echo htmlspecialchars($promoText, ENT_QUOTES, 'UTF-8'); ?></span>
                  <?php if ($promoLink !== ''): ?>
                    <span class="site-promo-cta">View Offer <i class="bi bi-arrow-right-short" aria-hidden="true"></i></span>
                  <?php endif; ?>
                </span>
                <span class="site-promo-sep" aria-hidden="true">&#10022;</span>
              <?php endfor; ?>
            </div>
          <?php endfor; ?>
        </div>
    <?php echo $promoLink !== '' ? '</a>' : '</div>'; ?>
  <?php endif; ?>

  <div class="hero-services-ticker" role="region" aria-label="Featured Services">
    <div class="hero-services-track">
      <?php for ($group = 0; $group < 2; $group++): ?>
      <div class="hero-services-group"<?php echo $group === 1 ? ' aria-hidden="true"' : ''; ?>>
        <?php foreach ($heroServices as $service): ?>
        <span class="hero-service-item">
          <i class="bi <?php echo htmlspecialchars($service['icon']); ?>"></i>
          <span><?php echo htmlspecialchars($service['label']); ?></span>
        </span>
        <span class="hero-service-sep" aria-hidden="true">&#10022;</span>
        <?php endforeach; ?>
      </div>
      <?php endfor; ?>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100 site-navbar">
    <div class="container">
      <div class="site-nav-brand-wrap order-1">
        <a class="navbar-brand me-0" href="<?php echo BASE_URL; ?>/index.php">
          <img src="<?php echo BASE_URL; ?>/images/logo/logo.png" alt="Pixel logo" class="img-fluid site-logo">
        </a>
      </div>

      <div class="collapse navbar-collapse justify-content-center order-3 order-lg-2" id="navbarNav">
        <ul class="navbar-nav mx-auto site-nav">
          <li class="nav-item"><a class="nav-link text-white" href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white"
              href="<?php echo (BASE_URL ?: ''); ?>/store">Store</a></li>
          <li class="nav-item dropdown site-nav-dropdown">
            <a class="nav-link dropdown-toggle text-white" href="<?php echo BASE_URL; ?>/views/services.php" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Services
            </a>
            <ul class="dropdown-menu dropdown-menu-dark site-dropdown-menu services-dropdown-menu" aria-labelledby="servicesDropdown">
              <li>
                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/catalog.php?category=business-signs">
                  <span class="services-dropdown-title">Business Signs &amp; Displays</span>
                  <span class="services-dropdown-sub">Storefront, interior, 3D &amp; LED signage</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/catalog.php?category=house-numbers">
                  <span class="services-dropdown-title">House Numbers &amp; Property Signs</span>
                  <span class="services-dropdown-sub">4 standard sizes &amp; custom 3D plaques</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/catalog.php?category=awards-team">
                  <span class="services-dropdown-title">Awards, Name Tags &amp; Team Orders</span>
                  <span class="services-dropdown-sub">Plaques, trophies, medals &amp; batch orders</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/catalog.php?category=engraving-gifts">
                  <span class="services-dropdown-title">Engraving &amp; Personalized Gifts</span>
                  <span class="services-dropdown-sub">Tumblers, notebooks, NFC &amp; keepsakes</span>
                </a>
              </li>
              <li><hr class="dropdown-divider opacity-25 my-1"></li>
              <li>
                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/services.php">
                  <span class="services-dropdown-title text-gold">All Services Overview &rarr;</span>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item dropdown site-nav-dropdown">
            <a class="nav-link dropdown-toggle text-white" href="<?php echo BASE_URL; ?>/views/about.php" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              About
            </a>
            <ul class="dropdown-menu dropdown-menu-dark site-dropdown-menu" aria-labelledby="aboutDropdown">
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/about.php">About Us</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/views/contact.php">Contact</a></li>
            </ul>
          </li>
        </ul>
      </div>

      <div class="d-flex align-items-center gap-3 site-header-actions order-2 order-lg-3">
        <!-- Search Button -->
        <button type="button" class="nav-action-btn" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Search" title="Search">
          <i class="bi bi-search fs-5"></i>
        </button>

        <!-- Cart Button with Counter -->
        <a href="<?php echo (BASE_URL ?: ''); ?>/store?cart=1" class="nav-action-btn position-relative" id="cartButton" aria-label="Shopping Cart" title="Cart">
          <i class="bi bi-cart3 fs-5"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-counter" id="cart-count">0</span>
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </div>
  </nav>

  <!-- Search Modal -->
  <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-white border-secondary shadow-lg">
        <div class="modal-header border-secondary">
          <h5 class="modal-title fs-5" id="searchModalLabel">
            <i class="bi bi-search me-2 text-warning"></i>Search Products
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body py-4">
          <form action="<?php echo (BASE_URL ?: ''); ?>/store" method="GET">
            <div class="input-group input-group-lg">
              <input type="text" name="q" class="form-control bg-black text-white border-secondary" placeholder="Search products, signage, gifts..." autofocus required>
              <button class="btn btn-gold px-4" type="submit">
                Search
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>




</body>

</html>