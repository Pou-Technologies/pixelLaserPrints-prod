<?php
require_once __DIR__ . '/PortalApiClient.php';

// Fallback default values
$heroTitle = "Laser Precision Meets Artistry";
$heroSubtitle = "Transform your ideas into reality with our cutting-edge laser engraving.";
$heroImage = "";
$heroPromotionalText = "";

$heroResponse = PortalApiClient::getHeroContent();

if (!empty($heroResponse['success']) && !empty($heroResponse['data'])) {
    $data = $heroResponse['data'];
    // Handle possible nested data key from Laravel API responses (e.g. ['data' => [...]])
    $content = isset($data['data']) && is_array($data['data']) ? $data['data'] : $data;

    if (!empty($content['hero_title'])) {
        $heroTitle = $content['hero_title'];
    }
    if (!empty($content['hero_subtitle'])) {
        $heroSubtitle = $content['hero_subtitle'];
    }
    if (!empty($content['hero_image'])) {
        $heroImage = $content['hero_image'];
    }
    $promotionEnabled = array_key_exists('promotion_enabled', $content)
        ? filter_var($content['promotion_enabled'], FILTER_VALIDATE_BOOLEAN)
        : true;

    if ($promotionEnabled) {
        $rawPromo = $content['promotion_text']
            ?? $content['promotional_text']
            ?? $content['promo_text']
            ?? '';
        $trimmedPromo = trim((string) $rawPromo);
        if ($trimmedPromo !== '') {
            $heroPromotionalText = $trimmedPromo;
        }
    }
}

$heroStyle = '';
if (!empty($heroImage)) {
    $heroStyle = 'background: url(\'' . htmlspecialchars($heroImage) . '\') no-repeat center center/cover;';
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
<section class="hero d-flex align-items-center justify-content-center position-relative"<?php echo !empty($heroStyle) ? ' style="' . $heroStyle . '"' : ''; ?>>
    <div class="hero-overlay"></div>
    <div class="container text-white position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 text-center">
                <?php if (!empty($heroPromotionalText)): ?>
                <div class="d-inline-flex align-items-center rounded-pill px-4 py-2 mb-4 hero-promo-badge">
                    <img src="<?php echo BASE_URL; ?>/images/general/canada-flag.svg" alt="Canada Flag" class="canada-flag-icon me-2">
                    <span class="small fw-semibold"><?php echo htmlspecialchars($heroPromotionalText); ?></span>
                    <span class="badge-separator mx-2">&bull;</span>
                    <span class="small fw-semibold">Made in Canada</span>
                </div>
                <?php else: ?>
                <div class="d-inline-flex align-items-center rounded-pill px-4 py-2 mb-4 hero-promo-badge">
                    <img src="<?php echo BASE_URL; ?>/images/general/canada-flag.svg" alt="Canada Flag" class="canada-flag-icon me-2">
                    <span class="small fw-semibold text-uppercase tracking-wide">Made in Canada &bull; PEI Studio</span>
                </div>
                <?php endif; ?>
                <h1 class="py-2 hero-title text-white mx-auto"><?php echo htmlspecialchars($heroTitle); ?></h1>
                <p class="hero-description text-white-50 mx-auto mb-5"><?php echo htmlspecialchars($heroSubtitle); ?></p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-gold btn-lg rounded-pill px-5 py-3 fw-semibold shadow">
                        <i class="bi bi-bag-check me-2"></i>Get a Quote
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/services.php"
                        class="btn text-white btn-lg btn-custom-light rounded-pill px-5 py-3 fw-semibold">
                        Explore Our Work <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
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