<?php
require_once __DIR__ . '/PortalApiClient.php';
require_once __DIR__ . '/services_catalog_data.php';

$heroResponse = $GLOBALS['plpHeroResponse'] ?? PortalApiClient::getHeroContent(isset($_GET['refresh']) ? 0 : 60);
$content = [];
if (!empty($heroResponse['success']) && !empty($heroResponse['data'])) {
    $data = $heroResponse['data'];
    $content = (isset($data['data']) && is_array($data['data'])) ? $data['data'] : $data;
}

$defaultImage = (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '') . '/images/general/heroIndex.JPG';

$isExternalHeroUrl = static function ($url) {
    $url = trim((string) $url);
    if ($url === '' || !preg_match('#^https?://#i', $url)) {
        return false;
    }
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    return $host !== '' && strpos($host, 'pixellaserprints') === false;
};

$slides = [];
$apiSlides = $content['hero_slides'] ?? null;

if (is_array($apiSlides) && count($apiSlides) > 0) {
    foreach ($apiSlides as $s) {
        if (!is_array($s)) {
            continue;
        }
        $rawImg = trim((string) ($s['image_url'] ?? ''));
        $imgUrl = $rawImg !== '' ? plpResolveMediaUrl($rawImg) : $defaultImage;

        $btnText = trim((string) ($s['button_text'] ?? ''));
        $btnLink = $btnText !== '' ? plpResolveSiteUrl($s['button_link'] ?? '', BASE_URL . '/views/contact.php') : '';

        $secText = trim((string) ($s['secondary_button_text'] ?? ''));
        $secLink = $secText !== '' ? plpResolveSiteUrl($s['secondary_button_link'] ?? '', BASE_URL . '/views/services.php') : '';

        $slides[] = [
            'title' => trim((string) ($s['title'] ?? '')) ?: 'Laser Precision Meets Artistry',
            'subtitle' => trim((string) ($s['subtitle'] ?? '')),
            'badge' => trim((string) ($s['badge'] ?? '')),
            'image_url' => $imgUrl,
            'button_text' => $btnText,
            'button_link' => $btnLink,
            'button_external' => $btnLink !== '' && $isExternalHeroUrl($btnLink),
            'secondary_button_text' => $secText,
            'secondary_button_link' => $secLink,
            'secondary_button_external' => $secLink !== '' && $isExternalHeroUrl($secLink),
        ];
    }
}

if (empty($slides)) {
    $fallbackTitle = !empty($content['hero_title']) ? (string) $content['hero_title'] : 'Laser Precision Meets Artistry';
    $fallbackSubtitle = !empty($content['hero_subtitle']) ? (string) $content['hero_subtitle'] : 'Transform your ideas into reality with our cutting-edge laser engraving.';
    $fallbackImg = !empty($content['hero_image']) ? plpResolveMediaUrl((string) $content['hero_image']) : $defaultImage;

    $slides[] = [
        'title' => $fallbackTitle,
        'subtitle' => $fallbackSubtitle,
        'badge' => 'Made in Canada • PEI Studio',
        'image_url' => $fallbackImg,
        'button_text' => 'Get a Quote',
        'button_link' => BASE_URL . '/views/contact.php',
        'button_external' => false,
        'secondary_button_text' => 'Explore Our Work',
        'secondary_button_link' => BASE_URL . '/views/services.php',
        'secondary_button_external' => false,
    ];
}

$totalSlides = count($slides);
?>
<section class="hero hero-carousel d-flex align-items-center justify-content-center position-relative" id="plpHeroCarousel" aria-roledescription="carousel" aria-label="Featured Highlights">
    <!-- Background Image Layers -->
    <div class="hero-carousel-bgs" aria-hidden="true">
        <?php foreach ($slides as $idx => $slide): ?>
            <div class="hero-slide-bg<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                 data-slide-index="<?php echo $idx; ?>"
                 style="background-image: url('<?php echo htmlspecialchars($slide['image_url'], ENT_QUOTES, 'UTF-8'); ?>');"></div>
        <?php endforeach; ?>
    </div>

    <div class="hero-overlay"></div>

    <!-- Foreground Slides Content -->
    <div class="container text-white position-relative z-2">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 text-center">
                <div class="hero-carousel-stage">
                    <?php foreach ($slides as $idx => $slide): ?>
                        <div class="hero-slide-content<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                             data-slide-index="<?php echo $idx; ?>"
                             aria-hidden="<?php echo $idx === 0 ? 'false' : 'true'; ?>">
                            <?php if ($slide['badge'] !== ''): ?>
                                <div class="d-inline-flex align-items-center rounded-pill px-4 py-2 mb-4 hero-promo-badge">
                                    <?php if (stripos($slide['badge'], 'canada') !== false): ?>
                                        <img src="<?php echo BASE_URL; ?>/images/general/canada-flag.svg" alt="Canada Flag" class="canada-flag-icon me-2">
                                    <?php else: ?>
                                        <i class="bi bi-stars text-warning me-2" aria-hidden="true"></i>
                                    <?php endif; ?>
                                    <span class="small fw-semibold text-uppercase tracking-wide"><?php echo htmlspecialchars($slide['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($idx === 0): ?>
                                <h1 class="py-2 hero-title text-white mx-auto"><?php echo htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                            <?php else: ?>
                                <h2 class="py-2 hero-title text-white mx-auto"><?php echo htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <?php endif; ?>

                            <?php if ($slide['subtitle'] !== ''): ?>
                                <p class="hero-description text-white-50 mx-auto mb-5"><?php echo htmlspecialchars($slide['subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>

                            <?php if ($slide['button_text'] !== '' || $slide['secondary_button_text'] !== ''): ?>
                                <div class="d-flex justify-content-center gap-3 flex-wrap">
                                    <?php if ($slide['button_text'] !== ''): ?>
                                        <a href="<?php echo htmlspecialchars($slide['button_link'], ENT_QUOTES, 'UTF-8'); ?>"
                                           <?php echo $slide['button_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                           class="btn btn-gold btn-lg rounded-pill px-5 py-3 fw-semibold shadow">
                                            <i class="bi bi-bag-check me-2" aria-hidden="true"></i><?php echo htmlspecialchars($slide['button_text'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($slide['secondary_button_text'] !== ''): ?>
                                        <a href="<?php echo htmlspecialchars($slide['secondary_button_link'], ENT_QUOTES, 'UTF-8'); ?>"
                                           <?php echo $slide['secondary_button_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                                           class="btn text-white btn-lg btn-custom-light rounded-pill px-5 py-3 fw-semibold">
                                            <?php echo htmlspecialchars($slide['secondary_button_text'], ENT_QUOTES, 'UTF-8'); ?> <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($totalSlides > 1): ?>
        <button type="button" class="hero-carousel-arrow hero-carousel-prev" id="heroPrevBtn" aria-label="Previous slide">
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="hero-carousel-arrow hero-carousel-next" id="heroNextBtn" aria-label="Next slide">
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>

        <div class="hero-carousel-dots" role="tablist" aria-label="Hero slide navigation">
            <?php foreach ($slides as $idx => $slide): ?>
                <button type="button"
                        class="hero-carousel-dot<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                        data-slide-to="<?php echo $idx; ?>"
                        aria-label="Go to slide <?php echo $idx + 1; ?>"
                        aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>"></button>
            <?php endforeach; ?>
        </div>

        <script>
        (function () {
            const root = document.getElementById('plpHeroCarousel');
            if (!root) return;

            const bgs = root.querySelectorAll('.hero-slide-bg');
            const contents = root.querySelectorAll('.hero-slide-content');
            const dots = root.querySelectorAll('.hero-carousel-dot');
            const prevBtn = document.getElementById('heroPrevBtn');
            const nextBtn = document.getElementById('heroNextBtn');
            const total = contents.length;
            if (total <= 1) return;

            let current = 0;
            let timer = null;
            let touchStartX = null;

            function goTo(index) {
                current = (index + total) % total;
                bgs.forEach((el, i) => el.classList.toggle('is-active', i === current));
                contents.forEach((el, i) => {
                    const active = i === current;
                    el.classList.toggle('is-active', active);
                    el.setAttribute('aria-hidden', active ? 'false' : 'true');
                });
                dots.forEach((el, i) => {
                    const active = i === current;
                    el.classList.toggle('is-active', active);
                    el.setAttribute('aria-selected', active ? 'true' : 'false');
                });
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(() => goTo(current + 1), 6000);
            }

            function stopAuto() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => { goTo(current - 1); startAuto(); });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', () => { goTo(current + 1); startAuto(); });
            }
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-slide-to') || '0', 10);
                    goTo(idx);
                    startAuto();
                });
            });

            root.addEventListener('mouseenter', stopAuto);
            root.addEventListener('mouseleave', startAuto);
            root.addEventListener('focusin', stopAuto);
            root.addEventListener('focusout', startAuto);

            root.addEventListener('touchstart', (e) => {
                if (e.touches && e.touches.length === 1) {
                    touchStartX = e.touches[0].clientX;
                }
            }, { passive: true });
            root.addEventListener('touchend', (e) => {
                if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
                const diff = e.changedTouches[0].clientX - touchStartX;
                touchStartX = null;
                if (Math.abs(diff) > 45) {
                    goTo(diff > 0 ? current - 1 : current + 1);
                    startAuto();
                }
            }, { passive: true });

            startAuto();
        })();
        </script>
    <?php endif; ?>
</section>
