<?php
include_once __DIR__ . '/../includes/config.php';

$pageTitle = COMPANY_NAME . ' - All Services Overview';
include '../includes/header.php';

$servicesOverview = [
    [
        'slug' => 'business-signs',
        'index' => '01',
        'tag' => 'Commercial Branding',
        'short_label' => 'Business Signs',
        'title' => 'Business Signs & Displays',
        'subtitle' => 'Section, checkout, pickup, and counter signage.',
        'description' => 'Custom visual branding for your storefront and interior, including vinyl store hours, wall logos, 3D lettering, LED signs, vehicle graphics, and vertical display rentals.',
        'highlights' => [
            'LED Acrylic Signs',
            'Storefront & Counter Signage',
            'Vinyl Hours & 3D Lettering',
            'Vertical Display Rentals',
        ],
        'footer_note' => 'Indoor signage packages available, plus custom quotes for storefronts and installations.',
        'gallery' => [
            '/images/general/catalog/4001.JPG',
            '/images/general/index/singage.png',
            '/images/general/catalog/8001.jpeg',
        ],
        'alt' => 'Business Signs & Displays crafted by Pixel Laser Prints',
        'primary_url' => BASE_URL . '/views/catalog.php?category=business-signs',
        'primary_label' => 'View Signs & Displays',
        'secondary_url' => BASE_URL . '/views/contact.php?title=' . rawurlencode('Business Signs & Displays'),
        'secondary_label' => 'Request a Quote',
    ],
    [
        'slug' => 'house-numbers',
        'index' => '02',
        'tag' => 'Exterior Architecture',
        'short_label' => 'House Numbers',
        'title' => 'House Numbers & Property Signs',
        'subtitle' => 'Exterior house numbers in four standard sizes, high-contrast plaques, and replacements.',
        'description' => 'Clean, durable address signage built for curb appeal and visibility, with custom finishes and reflective options suited to your location.',
        'highlights' => [
            '4 Standard Sizes (10"×13" to 10"×23.5")',
            'Interactive 3D Studio',
            'Brushed ACM & Mirror Acrylic',
            'Reflective & Property Signs',
        ],
        'footer_note' => 'Browse finished examples or choose your own size, finish, and mounting style.',
        'gallery' => [
            '/images/general/index/homeDecor.png',
            '/images/general/index/homeIndex.png',
            '/images/general/index/localIndex.png',
        ],
        'alt' => 'House Numbers & Property Signs crafted by Pixel Laser Prints',
        'primary_url' => (BASE_URL ?: '') . '/custom-plaques',
        'primary_label' => 'Design Your Own',
        'secondary_url' => BASE_URL . '/views/catalog.php?category=house-numbers',
        'secondary_label' => 'View Examples',
    ],
    [
        'slug' => 'awards-team',
        'index' => '03',
        'tag' => 'Recognition & Groups',
        'short_label' => 'Awards & Team',
        'title' => 'Awards, Name Tags & Team Orders',
        'subtitle' => 'Recognition plaques, trophies, medals, and custom name tags.',
        'description' => 'Streamlined group orders for corporate events, schools, associations, and sports teams—crafted with consistent quality and delivered on schedule.',
        'highlights' => [
            'Acrylic Trophies & Plaques',
            'Magnetic & Pin Name Tags',
            'Tournament Medals',
            'Batch & Roster Pricing',
        ],
        'footer_note' => 'Batch pricing available based on quantity, name list, and delivery date.',
        'gallery' => [
            '/images/general/catalog/1001.png',
            '/images/general/catalog/2001.jpeg',
            '/images/general/index/sports.png',
        ],
        'alt' => 'Awards, Name Tags & Team Orders crafted by Pixel Laser Prints',
        'primary_url' => BASE_URL . '/views/catalog.php?category=awards-team',
        'primary_label' => 'View Awards & Name Tags',
        'secondary_url' => BASE_URL . '/views/contact.php?title=' . rawurlencode('Awards, Name Tags & Team Orders'),
        'secondary_label' => 'Request Batch Quote',
    ],
    [
        'slug' => 'engraving-gifts',
        'index' => '04',
        'tag' => 'Custom Laser Engraving',
        'short_label' => 'Engraving & Gifts',
        'title' => 'Engraving & Personalized Gifts',
        'subtitle' => 'Precision engraving on tumblers, notebooks, keychains, and customer-supplied items.',
        'description' => 'Thoughtful customization for every occasion, including metal and NFC business cards, corporate gifts, wedding pieces, and personal keepsakes.',
        'highlights' => [
            'Insulated Tumblers',
            'Leatherette Agendas',
            'Metal & NFC Cards',
            'Customer-Supplied Items',
        ],
        'footer_note' => 'Browse ready-to-engrave items or bring your own for custom engraving.',
        'gallery' => [
            '/images/general/catalog/3001.jpeg',
            '/images/general/catalog/5001.jpeg',
            '/images/general/catalog/7001.jpeg',
            '/images/general/catalog/6001.jpeg',
        ],
        'alt' => 'Engraving & Personalized Gifts crafted by Pixel Laser Prints',
        'primary_url' => BASE_URL . '/views/catalog.php?category=engraving-gifts',
        'primary_label' => 'Explore Engraved Gifts',
        'secondary_url' => BASE_URL . '/views/contact.php?title=' . rawurlencode('Engraving & Personalized Gifts'),
        'secondary_label' => 'Custom Engraving Quote',
    ],
];
?>

<!-- Section 1: Compact Editorial Hero -->
<section class="services-overview-hero text-center text-white">
  <div class="container" style="max-width: 860px;">
    <span class="services-overview-eyebrow">Charlottetown, PEI &middot; Custom Signage &amp; Laser Studio</span>
    <h1 class="services-overview-heading">All Services Overview</h1>
    <p class="services-overview-lead">
      Minimalist design, commercial-grade materials, and precision CO&#8322; &amp; diode craftsmanship tailored for businesses, homes, teams, and gifts.
    </p>

    <div class="services-jump-pills" role="navigation" aria-label="Service categories">
      <?php foreach ($servicesOverview as $srv): ?>
        <a href="#service-<?php echo htmlspecialchars($srv['slug'], ENT_QUOTES, 'UTF-8'); ?>" class="services-jump-pill">
          <span class="services-jump-num"><?php echo htmlspecialchars($srv['index'], ENT_QUOTES, 'UTF-8'); ?></span>
          <span><?php echo htmlspecialchars($srv['short_label'], ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="mt-4">
      <a href="<?php echo BASE_URL; ?>/views/catalog.php" class="services-browse-link">
        Browse Full Catalog <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</section>

<!-- Section 2: Symmetrical 2x2 Architectural Visual Grid -->
<section class="services-editorial-section">
  <div class="container-xxl">
    <div class="services-visual-grid">
      <?php foreach ($servicesOverview as $srv): ?>
        <article id="service-<?php echo htmlspecialchars($srv['slug'], ENT_QUOTES, 'UTF-8'); ?>"
                 class="service-visual-card">
          <!-- Top Visual Gallery Stage -->
          <div class="service-visual-media">
            <div class="service-visual-stage">
              <img src="<?php echo htmlspecialchars(BASE_URL . $srv['gallery'][0], ENT_QUOTES, 'UTF-8'); ?>"
                   class="service-visual-main-img"
                   alt="<?php echo htmlspecialchars($srv['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                   loading="lazy">
              <div class="service-visual-badge">
                <span class="service-visual-badge-num"><?php echo htmlspecialchars($srv['index'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="service-visual-badge-tag"><?php echo htmlspecialchars($srv['tag'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            </div>

            <div class="service-visual-thumbs" role="list" aria-label="<?php echo htmlspecialchars($srv['title'], ENT_QUOTES, 'UTF-8'); ?> preview images">
              <?php foreach ($srv['gallery'] as $thumbIdx => $imgPath): ?>
                <?php $fullUrl = BASE_URL . $imgPath; ?>
                <button type="button"
                        class="service-visual-thumb<?php echo $thumbIdx === 0 ? ' is-active' : ''; ?>"
                        data-full-src="<?php echo htmlspecialchars($fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
                        data-full-alt="<?php echo htmlspecialchars($srv['title'] . ' preview ' . ($thumbIdx + 1), ENT_QUOTES, 'UTF-8'); ?>"
                        aria-label="Preview <?php echo htmlspecialchars($srv['title'], ENT_QUOTES, 'UTF-8'); ?> photo <?php echo $thumbIdx + 1; ?>"
                        aria-pressed="<?php echo $thumbIdx === 0 ? 'true' : 'false'; ?>">
                  <img src="<?php echo htmlspecialchars($fullUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       alt="<?php echo htmlspecialchars($srv['title'] . ' thumbnail ' . ($thumbIdx + 1), ENT_QUOTES, 'UTF-8'); ?>"
                       loading="lazy">
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Uniform Editorial Body -->
          <div class="service-visual-body">
            <h2 class="service-visual-title">
              <?php echo htmlspecialchars($srv['title'], ENT_QUOTES, 'UTF-8'); ?>
            </h2>

            <p class="service-visual-subtitle">
              <?php echo htmlspecialchars($srv['subtitle'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <p class="service-visual-desc">
              <?php echo htmlspecialchars($srv['description'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <ul class="service-editorial-highlights">
              <?php foreach ($srv['highlights'] as $highlight): ?>
                <li><?php echo htmlspecialchars($highlight, ENT_QUOTES, 'UTF-8'); ?></li>
              <?php endforeach; ?>
            </ul>

            <div class="service-visual-footer">
              <p class="service-editorial-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <span><?php echo htmlspecialchars($srv['footer_note'], ENT_QUOTES, 'UTF-8'); ?></span>
              </p>

              <div class="service-editorial-actions">
                <a href="<?php echo htmlspecialchars($srv['primary_url'], ENT_QUOTES, 'UTF-8'); ?>" class="btn-showcase-primary">
                  <span><?php echo htmlspecialchars($srv['primary_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                </a>
                <a href="<?php echo htmlspecialchars($srv['secondary_url'], ENT_QUOTES, 'UTF-8'); ?>" class="btn-showcase-outline">
                  <span><?php echo htmlspecialchars($srv['secondary_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Section 3: Minimalist 3-Step Process Strip -->
<section class="services-process-strip">
  <div class="container-xxl">
    <div class="services-process-header">
      <span class="services-process-kicker">How Every Order Works</span>
      <h2 class="services-process-title">From Concept to Finished Craftsmanship</h2>
    </div>

    <div class="services-process-grid">
      <div class="services-process-step">
        <span class="services-process-num">01</span>
        <h3 class="services-process-step-title">Share Your Vision</h3>
        <p class="services-process-step-desc">
          Send your logo, dimensions, roster list, or customize live in our 3D plaque studio.
        </p>
      </div>

      <div class="services-process-step">
        <span class="services-process-num">02</span>
        <h3 class="services-process-step-title">Digital Proof Approval</h3>
        <p class="services-process-step-desc">
          We prepare clean layout proofs confirming sizing, finishes, and pricing before production.
        </p>
      </div>

      <div class="services-process-step">
        <span class="services-process-num">03</span>
        <h3 class="services-process-step-title">Crafted in PEI</h3>
        <p class="services-process-step-desc">
          Precision CO&#8322; &amp; diode production with local Charlottetown pickup or Canada-wide shipping.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Section 4: Minimalist Dark Closing CTA -->
<section class="services-closing-cta text-center text-white">
  <div class="container" style="max-width: 720px;">
    <h2 class="services-closing-title">Have a Custom Project in Mind?</h2>
    <p class="services-closing-desc">
      Tell us what you’re building—from a single personalized gift to full storefront signage—and our Charlottetown studio will prepare your quote.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn-showcase-primary px-4">
        <span>Request a Quote</span>
        <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
      </a>
      <a href="tel:<?php echo COMPANY_PHONE_TEL; ?>" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
        <i class="bi bi-telephone me-1" aria-hidden="true"></i> Call Studio
      </a>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.service-visual-card').forEach(card => {
      const mainImg = card.querySelector('.service-visual-main-img');
      const thumbs = card.querySelectorAll('.service-visual-thumb');
      if (!mainImg || thumbs.length === 0) return;

      thumbs.forEach(btn => {
        btn.addEventListener('click', function () {
          const nextSrc = this.getAttribute('data-full-src');
          const nextAlt = this.getAttribute('data-full-alt');
          if (nextSrc) {
            mainImg.src = nextSrc;
          }
          if (nextAlt) {
            mainImg.alt = nextAlt;
          }
          thumbs.forEach(sibling => {
            sibling.classList.remove('is-active');
            sibling.setAttribute('aria-pressed', 'false');
          });
          this.classList.add('is-active');
          this.setAttribute('aria-pressed', 'true');
        });
      });
    });
  });
</script>

<!-- Footer -->
<?php
include '../includes/footer.php';
?>
