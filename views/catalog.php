<?php
include_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/services_catalog_data.php';

$catalogData = plpGetServicesCatalog(isset($_GET['refresh']));
$dynamicServices = is_array($catalogData['services'] ?? null) ? $catalogData['services'] : [];
$dynamicProducts = is_array($catalogData['products'] ?? null) ? $catalogData['products'] : [];

$serviceCategories = [
    'all' => [
        'title' => 'Products & Service Catalog',
        'subtitle' => 'Personalized creations crafted with precision and care across PEI.',
        'description' => 'Explore our full selection of custom signage, architectural house numbers, recognition awards, and precision laser-engraved gifts.',
        'footer_note' => 'Custom quotes and bulk pricing available upon request.',
        'primary_url' => '',
    ],
];

foreach ($dynamicServices as $srv) {
    $slug = (string) ($srv['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $serviceCategories[$slug] = [
        'title' => (string) ($srv['title'] ?? 'Service'),
        'subtitle' => (string) ($srv['subtitle'] ?? ''),
        'description' => (string) ($srv['description'] ?? ''),
        'footer_note' => (string) ($srv['footer_note'] ?? ''),
        'primary_url' => (string) ($srv['primary_url'] ?? ''),
    ];
}

$requestedCategory = isset($_GET['category']) ? trim((string) $_GET['category']) : 'all';
$activeCategory = array_key_exists($requestedCategory, $serviceCategories) ? $requestedCategory : 'all';
$currentCategoryInfo = $serviceCategories[$activeCategory];

$catalogItems = [];
foreach ($dynamicProducts as $idx => $p) {
    $uid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($p['id'] ?? ($idx + 1))) ?: (string) ($idx + 1);
    $refCode = trim((string) ($p['reference_code'] ?? ''));
    $displayId = $refCode !== '' ? $refCode : $uid;
    $rawGallery = is_array($p['gallery'] ?? null) ? $p['gallery'] : [];
    $resolvedGallery = [];
    foreach ($rawGallery as $gPath) {
        $gStr = trim((string) $gPath);
        if ($gStr !== '') {
            $resolvedGallery[] = plpResolveMediaUrl($gStr);
        }
    }
    if (empty($resolvedGallery)) {
        $resolvedGallery[] = plpResolveMediaUrl($p['image'] ?? '');
    }

    $title = trim((string) ($p['title'] ?? 'Custom Product'));
    $rawSpecs = is_array($p['specs'] ?? null) ? $p['specs'] : [];
    $cleanSpecs = [];
    foreach ($rawSpecs as $sp) {
        if (!is_array($sp)) {
            continue;
        }
        $spLabel = trim((string) ($sp['label'] ?? ''));
        $spValue = trim((string) ($sp['value'] ?? ''));
        if ($spLabel === '' && $spValue === '') {
            continue;
        }
        $cleanSpecs[] = [
            'label' => $spLabel !== '' ? $spLabel : 'Detail',
            'value' => $spValue,
        ];
    }

    $catalogItems[] = [
        'uid' => $uid,
        'id' => $displayId,
        'category' => (string) ($p['service_slug'] ?? ''),
        'title' => $title,
        'tagline' => trim((string) ($p['tagline'] ?? '')),
        'image' => $resolvedGallery[0],
        'gallery' => $resolvedGallery,
        'alt' => $title,
        'description' => trim((string) ($p['description'] ?? '')),
        'long_description' => trim((string) ($p['long_description'] ?? '')) ?: trim((string) ($p['description'] ?? '')),
        'applications' => is_array($p['applications'] ?? null) ? array_values(array_filter(array_map('trim', $p['applications']))) : [],
        'reference_note' => trim((string) ($p['reference_note'] ?? '')),
        'quality_note' => trim((string) ($p['quality_note'] ?? '')),
        'production_time' => trim((string) ($p['production_time'] ?? '')),
        'shipping_time' => trim((string) ($p['shipping_time'] ?? '')),
        'modal' => '#productModal-' . $uid,
        'modal_id' => 'productModal-' . $uid,
        'primary_cta_url' => plpResolveSiteUrl($p['primary_cta_url'] ?? '', ''),
        'primary_cta_label' => trim((string) ($p['primary_cta_label'] ?? '')),
        'modal_description' => trim((string) ($p['modal_description'] ?? '')) ?: trim((string) ($p['description'] ?? '')),
        'specs' => $cleanSpecs,
        'modal_cta_label' => trim((string) ($p['modal_cta_label'] ?? '')),
        'modal_cta_url' => plpResolveSiteUrl($p['modal_cta_url'] ?? '', ''),
    ];
}

$visibleItems = array_values(array_filter($catalogItems, function ($item) use ($activeCategory) {
    return $activeCategory === 'all' || $item['category'] === $activeCategory;
}));

$pageTitle = COMPANY_NAME . ' - ' . $currentCategoryInfo['title'];
include '../includes/header.php';
?>

<section class="catalog-hero-minimal text-center text-white bg-black">
    <div class="container py-4" style="max-width: 820px;">
        <span class="section-badge section-badge-dark mb-3">Pixel Laser Prints &bull; Services</span>
        <h1 class="display-5 fw-bold mb-2 text-white"><?php echo htmlspecialchars($currentCategoryInfo['title']); ?></h1>
        <p class="fw-semibold text-gold mb-2"><?php echo htmlspecialchars($currentCategoryInfo['subtitle']); ?></p>
        <p class="text-white-50 mb-3"><?php echo htmlspecialchars($currentCategoryInfo['description']); ?></p>
        <p class="small text-secondary mb-0">
            <i class="bi bi-info-circle me-1 text-gold"></i><?php echo htmlspecialchars($currentCategoryInfo['footer_note']); ?>
        </p>

        <?php if ($activeCategory === 'house-numbers' || (!empty($currentCategoryInfo['primary_url']) && strpos($currentCategoryInfo['primary_url'], 'custom-plaques') !== false)): ?>
            <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
                <a href="<?php echo (BASE_URL ?: ''); ?>/custom-plaques" class="btn btn-gold rounded-pill px-4 py-2 fw-semibold shadow-sm">
                    Design Your Own <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                    Request Custom Quote
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="container section-wrapper">
    <!-- Minimalist Category Filter Tabs -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <?php foreach ($serviceCategories as $slug => $catInfo): ?>
            <?php
            $tabUrl = $slug === 'all'
                ? BASE_URL . '/views/catalog.php'
                : BASE_URL . '/views/catalog.php?category=' . urlencode($slug);
            $tabLabel = $slug === 'all' ? 'All Products' : $catInfo['title'];
            $isTabActive = ($activeCategory === $slug);
            ?>
            <a href="<?php echo htmlspecialchars($tabUrl, ENT_QUOTES, 'UTF-8'); ?>"
               class="catalog-filter-pill <?php echo $isTabActive ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($tabLabel); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="text-center mb-4">
        <p class="text-muted mb-0" id="catalogResultMeta">
            Showing <?php echo count($visibleItems); ?> item<?php echo count($visibleItems) === 1 ? '' : 's'; ?>
            <?php if ($activeCategory !== 'all'): ?>
                in <strong><?php echo htmlspecialchars($currentCategoryInfo['title']); ?></strong>
            <?php endif; ?>
        </p>
    </div>

    <div class="catalog-showcase-section">
        <?php if (empty($visibleItems)): ?>
            <div class="text-center py-5">
                <p class="text-muted mb-3">No products are listed under this service yet. Reach out for a custom quote tailored to your project.</p>
                <a href="<?php echo BASE_URL; ?>/views/contact.php?title=<?php echo rawurlencode((string) $currentCategoryInfo['title']); ?>" class="btn-showcase-primary d-inline-flex">
                    <span>Request a Custom Quote</span>
                    <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
        <?php endif; ?>
        <?php foreach ($visibleItems as $item): ?>
            <?php
            $galleryImages = !empty($item['gallery']) ? $item['gallery'] : [$item['image']];
            $primaryUrl = !empty($item['primary_cta_url'])
                ? $item['primary_cta_url']
                : BASE_URL . '/views/contact.php?product=' . rawurlencode($item['id']) . '&title=' . rawurlencode($item['title']);
            $primaryLabel = !empty($item['primary_cta_label']) ? $item['primary_cta_label'] : 'Request a Quote';
            $expertHelpUrl = BASE_URL . '/views/contact.php?product=' . rawurlencode($item['id']) . '&title=' . rawurlencode($item['title']);
            ?>
            <article class="product-showcase-item"
                     data-category="<?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>"
                     data-product-id="<?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>">
                <!-- Left Column: Vertical Thumbnail Rail + Dominant Hero Photo -->
                <div class="product-showcase-media">
                    <div class="product-gallery-layout">
                        <div class="product-thumb-rail" role="list" aria-label="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?> gallery thumbnails">
                            <?php foreach ($galleryImages as $thumbIndex => $thumbUrl): ?>
                                <button type="button"
                                        class="product-thumb-btn<?php echo $thumbIndex === 0 ? ' is-active' : ''; ?>"
                                        data-full-src="<?php echo htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                        data-full-alt="<?php echo htmlspecialchars($item['alt'] . ' - View ' . ($thumbIndex + 1), ENT_QUOTES, 'UTF-8'); ?>"
                                        aria-label="Show <?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?> view <?php echo $thumbIndex + 1; ?>"
                                        aria-pressed="<?php echo $thumbIndex === 0 ? 'true' : 'false'; ?>">
                                    <img src="<?php echo htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($item['alt'] . ' thumbnail ' . ($thumbIndex + 1), ENT_QUOTES, 'UTF-8'); ?>"
                                         loading="lazy">
                                </button>
                            <?php endforeach; ?>
                            <span class="product-thumb-chevron" aria-hidden="true">
                                <i class="bi bi-chevron-down"></i>
                            </span>
                        </div>

                        <div class="product-main-stage">
                            <img src="<?php echo htmlspecialchars($galleryImages[0], ENT_QUOTES, 'UTF-8'); ?>"
                                 class="product-main-img"
                                 alt="<?php echo htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                 loading="lazy">
                        </div>
                    </div>
                </div>

                <!-- Right Column: Architectural Specification Details -->
                <div class="product-showcase-details">
                    <h2 class="product-showcase-title">
                        <span class="product-showcase-code"><?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span aria-hidden="true">&middot;</span>
                        <?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </h2>

                    <?php if ($item['tagline'] !== ''): ?>
                        <p class="product-showcase-tagline">
                            <?php echo htmlspecialchars($item['tagline'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($item['long_description'] !== ''): ?>
                        <p class="product-showcase-desc">
                            <?php echo htmlspecialchars($item['long_description'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($item['applications'])): ?>
                        <h3 class="product-showcase-subheading">Commonly Used In These Applications</h3>
                        <ul class="product-showcase-apps">
                            <?php foreach ($item['applications'] as $appItem): ?>
                                <li><?php echo htmlspecialchars($appItem, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ($item['reference_note'] !== ''): ?>
                        <p class="product-showcase-ref-note">
                            <?php echo htmlspecialchars($item['reference_note'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    <?php endif; ?>

                    <div class="product-showcase-ctas">
                        <a href="<?php echo htmlspecialchars($primaryUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn-showcase-primary">
                            <span><?php echo htmlspecialchars($primaryLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                            <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                        </a>
                        <button type="button"
                                class="btn-showcase-outline"
                                data-bs-toggle="modal"
                                data-bs-target="<?php echo htmlspecialchars($item['modal'], ENT_QUOTES, 'UTF-8'); ?>">
                            <span>View Full Specs</span>
                            <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                        </button>
                    </div>

                    <?php if ($item['quality_note'] !== ''): ?>
                        <div class="product-quality-line">
                            <i class="bi bi-patch-check" aria-hidden="true"></i>
                            <span><?php echo htmlspecialchars($item['quality_note'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="product-trust-block">
                        <div class="product-trust-title">WHY BUYERS TRUST US</div>
                        <div class="product-trust-grid">
                            <div class="product-trust-item">
                                <i class="bi bi-shop" aria-hidden="true"></i>
                                <span>PEI Studio Direct</span>
                            </div>
                            <div class="product-trust-item">
                                <i class="bi bi-sliders" aria-hidden="true"></i>
                                <span>Custom Precision</span>
                            </div>
                            <div class="product-trust-item">
                                <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                                <span>Fast Turnaround</span>
                            </div>
                            <div class="product-trust-item">
                                <i class="bi bi-headset" aria-hidden="true"></i>
                                <span>Direct Support</span>
                            </div>
                        </div>

                        <?php if ($item['production_time'] !== '' || $item['shipping_time'] !== ''): ?>
                            <div class="product-logistics-meta">
                                <?php if ($item['production_time'] !== ''): ?>
                                    <div>Production Time: <?php echo htmlspecialchars($item['production_time'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                                <?php if ($item['shipping_time'] !== ''): ?>
                                    <div>Pickup &amp; Shipping: <?php echo htmlspecialchars($item['shipping_time'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                                <div class="product-logistics-subnote">Note: Digital proof provided for your approval before production.</div>
                            </div>
                        <?php endif; ?>

                        <a href="<?php echo htmlspecialchars($expertHelpUrl, ENT_QUOTES, 'UTF-8'); ?>" class="product-expert-help">
                            <i class="bi bi-question-circle" aria-hidden="true"></i>
                            <span>Need Expert Help?</span>
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <section class="section-wrapper text-center mt-4">
        <div class="container">
            <h2 class="fw-bold mb-3 text-black">Bring Your Ideas to Life with Pixel Laser Prints</h2>
            <p class="mb-4 text-secondary">Whether it’s a personalized gift, custom signage, or a team order,
                we’re here to create something truly unique for you.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="tel:<?php echo COMPANY_PHONE_TEL; ?>" class="btn btn-lg btn-gold px-4 rounded-pill">
                    <i class="bi bi-telephone-fill me-1"></i> Call Us
                </a>
                <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-lg btn-outline-dark px-4 rounded-pill">Contact Us
                    Today</a>
            </div>
        </div>
    </section>
</div>

<!-- DYNAMIC MODALS -->
<?php foreach ($visibleItems as $item): ?>
    <?php
    $modalId = $item['modal_id'];
    $modalLabelId = $modalId . 'Label';
    $modalCtaUrl = $item['modal_cta_url'] !== ''
        ? $item['modal_cta_url']
        : BASE_URL . '/views/contact.php?product=' . rawurlencode($item['id']) . '&title=' . rawurlencode($item['title']);
    $modalCtaLabel = $item['modal_cta_label'] !== '' ? $item['modal_cta_label'] : 'Request Quote';
    ?>
    <div class="modal fade" id="<?php echo htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" aria-labelledby="<?php echo htmlspecialchars($modalLabelId, ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="<?php echo htmlspecialchars($modalLabelId, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid mb-3"
                         alt="<?php echo htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?php if ($item['modal_description'] !== ''): ?>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars($item['modal_description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <?php foreach ($item['specs'] as $spec): ?>
                        <p><strong><?php echo htmlspecialchars($spec['label'], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($spec['value'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                    <p><strong>Identification number:</strong> <?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class="modal-footer">
                    <a href="<?php echo htmlspecialchars($modalCtaUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-gold"><?php echo htmlspecialchars($modalCtaLabel, ENT_QUOTES, 'UTF-8'); ?></a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gallery thumbnail switching per product showcase
        document.querySelectorAll('.product-showcase-item').forEach(showcase => {
            const mainImg = showcase.querySelector('.product-main-img');
            const thumbButtons = showcase.querySelectorAll('.product-thumb-btn');
            if (!mainImg || thumbButtons.length === 0) return;

            thumbButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const nextSrc = this.getAttribute('data-full-src');
                    const nextAlt = this.getAttribute('data-full-alt');
                    if (nextSrc) {
                        mainImg.src = nextSrc;
                    }
                    if (nextAlt) {
                        mainImg.alt = nextAlt;
                    }
                    thumbButtons.forEach(sibling => {
                        sibling.classList.remove('is-active');
                        sibling.setAttribute('aria-pressed', 'false');
                    });
                    this.classList.add('is-active');
                    this.setAttribute('aria-pressed', 'true');
                });
            });
        });

        // Search filter via ?q=
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = (urlParams.get('q') || '').trim().toLowerCase();
        if (searchQuery) {
            let matchCount = 0;
            document.querySelectorAll('.product-showcase-item').forEach(item => {
                const title = (item.querySelector('.product-showcase-title')?.textContent || '').toLowerCase();
                const tagline = (item.querySelector('.product-showcase-tagline')?.textContent || '').toLowerCase();
                const desc = (item.querySelector('.product-showcase-desc')?.textContent || '').toLowerCase();
                const apps = (item.querySelector('.product-showcase-apps')?.textContent || '').toLowerCase();
                const id = (item.getAttribute('data-product-id') || '').toLowerCase();

                if (title.includes(searchQuery) || tagline.includes(searchQuery) || desc.includes(searchQuery) || apps.includes(searchQuery) || id.includes(searchQuery)) {
                    item.style.display = '';
                    matchCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            const meta = document.getElementById('catalogResultMeta');
            if (meta) {
                const safeQuery = searchQuery.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                meta.innerHTML = `Showing results for: <strong>"${safeQuery}"</strong> (${matchCount} found). <a href="catalog.php" class="text-decoration-underline ms-2" style="color: #d4af37;">Clear filter</a>`;
            }
        }
    });
</script>

<!-- Footer -->
<?php
include '../includes/footer.php';
?>
