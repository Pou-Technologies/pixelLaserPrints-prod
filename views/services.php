<?php
include_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/services_catalog_data.php';

$pageTitle = COMPANY_NAME . ' - All Services Overview';
include '../includes/header.php';

$catalogData = plpGetServicesCatalog(isset($_GET['refresh']));
$rawServices = is_array($catalogData['services'] ?? null) ? $catalogData['services'] : [];

$servicesOverview = [];
foreach ($rawServices as $idx => $srv) {
    $slug = (string) ($srv['slug'] ?? ('service-' . ($idx + 1)));
    $title = trim((string) ($srv['title'] ?? 'Service'));
    $shortLabel = trim((string) ($srv['short_label'] ?? '')) ?: $title;
    $rawGallery = is_array($srv['gallery'] ?? null) ? $srv['gallery'] : [];
    $resolvedGallery = [];
    foreach ($rawGallery as $imgPath) {
        $imgPathStr = trim((string) $imgPath);
        if ($imgPathStr !== '') {
            $resolvedGallery[] = plpResolveMediaUrl($imgPathStr);
        }
    }
    if (empty($resolvedGallery)) {
        $resolvedGallery[] = plpResolveMediaUrl('');
    }

    $defaultCatalogUrl = BASE_URL . '/views/catalog.php?category=' . rawurlencode($slug);
    $defaultQuoteUrl = BASE_URL . '/views/contact.php?title=' . rawurlencode($title);

    $servicesOverview[] = [
        'slug' => $slug,
        'index' => !empty($srv['index']) ? (string) $srv['index'] : str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
        'tag' => trim((string) ($srv['tag'] ?? '')) ?: 'Custom Service',
        'short_label' => $shortLabel,
        'title' => $title,
        'subtitle' => trim((string) ($srv['subtitle'] ?? '')),
        'description' => trim((string) ($srv['description'] ?? '')),
        'highlights' => is_array($srv['highlights'] ?? null) ? array_values(array_filter(array_map('trim', $srv['highlights']))) : [],
        'footer_note' => trim((string) ($srv['footer_note'] ?? '')),
        'gallery' => $resolvedGallery,
        'alt' => $title . ' crafted by ' . COMPANY_NAME,
        'primary_url' => plpResolveSiteUrl($srv['primary_url'] ?? '', $defaultCatalogUrl),
        'primary_label' => trim((string) ($srv['primary_label'] ?? '')) ?: ('View ' . $shortLabel),
        'secondary_url' => plpResolveSiteUrl($srv['secondary_url'] ?? '', $defaultQuoteUrl),
        'secondary_label' => trim((string) ($srv['secondary_label'] ?? '')) ?: 'Request a Quote',
    ];
}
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
    <?php if (empty($servicesOverview)): ?>
      <div class="text-center py-5">
        <p class="text-muted mb-3">Our services catalog is currently being updated.</p>
        <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn-showcase-primary d-inline-flex">
          <span>Contact Us</span>
          <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
        </a>
      </div>
    <?php else: ?>
    <div class="services-visual-grid">
      <?php foreach ($servicesOverview as $srv): ?>
        <article id="service-<?php echo htmlspecialchars($srv['slug'], ENT_QUOTES, 'UTF-8'); ?>"
                 class="service-visual-card">
          <!-- Top Visual Gallery Stage -->
          <div class="service-visual-media">
            <div class="service-visual-stage">
              <img src="<?php echo htmlspecialchars($srv['gallery'][0], ENT_QUOTES, 'UTF-8'); ?>"
                   class="service-visual-main-img"
                   alt="<?php echo htmlspecialchars($srv['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                   loading="lazy">
              <div class="service-visual-badge">
                <span class="service-visual-badge-num"><?php echo htmlspecialchars($srv['index'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="service-visual-badge-tag"><?php echo htmlspecialchars($srv['tag'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
            </div>

            <div class="service-visual-thumbs" role="list" aria-label="<?php echo htmlspecialchars($srv['title'], ENT_QUOTES, 'UTF-8'); ?> preview images">
              <?php foreach ($srv['gallery'] as $thumbIdx => $fullUrl): ?>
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

            <?php if ($srv['subtitle'] !== ''): ?>
              <p class="service-visual-subtitle">
                <?php echo htmlspecialchars($srv['subtitle'], ENT_QUOTES, 'UTF-8'); ?>
              </p>
            <?php endif; ?>

            <?php if ($srv['description'] !== ''): ?>
              <p class="service-visual-desc">
                <?php echo htmlspecialchars($srv['description'], ENT_QUOTES, 'UTF-8'); ?>
              </p>
            <?php endif; ?>

            <?php if (!empty($srv['highlights'])): ?>
              <ul class="service-editorial-highlights">
                <?php foreach ($srv['highlights'] as $highlight): ?>
                  <li><?php echo htmlspecialchars($highlight, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <div class="service-visual-footer">
              <?php if ($srv['footer_note'] !== ''): ?>
                <p class="service-editorial-note">
                  <i class="bi bi-info-circle" aria-hidden="true"></i>
                  <span><?php echo htmlspecialchars($srv['footer_note'], ENT_QUOTES, 'UTF-8'); ?></span>
                </p>
              <?php endif; ?>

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
    <?php endif; ?>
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
