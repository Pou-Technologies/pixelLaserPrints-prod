<?php
include_once __DIR__ . '/../includes/config.php';

$serviceCategories = [
    'all' => [
        'title' => 'Products & Service Catalog',
        'subtitle' => 'Personalized creations crafted with precision and care across PEI.',
        'description' => 'Explore our full selection of custom signage, architectural house numbers, recognition awards, and precision laser-engraved gifts.',
        'footer_note' => 'Custom quotes and bulk pricing available upon request.',
    ],
    'business-signs' => [
        'title' => 'Business Signs & Displays',
        'subtitle' => 'Section, checkout, pickup, and counter signage.',
        'description' => 'Custom visual branding for your storefront and interior, including vinyl store hours, wall logos, 3D lettering, LED signs, vehicle graphics, and vertical display rentals.',
        'footer_note' => 'Indoor signage packages available, plus custom quotes for storefronts and installations.',
    ],
    'house-numbers' => [
        'title' => 'House Numbers & Property Signs',
        'subtitle' => 'Exterior house numbers in four standard sizes, high-contrast plaques, and replacements.',
        'description' => 'Clean, durable address signage built for curb appeal and visibility, with custom finishes and reflective options suited to your location.',
        'footer_note' => 'Browse finished examples or choose your own size, finish, and mounting style.',
    ],
    'awards-team' => [
        'title' => 'Awards, Name Tags & Team Orders',
        'subtitle' => 'Recognition plaques, trophies, medals, and custom name tags.',
        'description' => 'Streamlined group orders for corporate events, schools, associations, and sports teams—crafted with consistent quality and delivered on schedule.',
        'footer_note' => 'Batch pricing available based on quantity, name list, and delivery date.',
    ],
    'engraving-gifts' => [
        'title' => 'Engraving & Personalized Gifts',
        'subtitle' => 'Precision engraving on tumblers, notebooks, keychains, and customer-supplied items.',
        'description' => 'Thoughtful customization for every occasion, including metal and NFC business cards, corporate gifts, wedding pieces, and personal keepsakes.',
        'footer_note' => 'Browse ready-to-engrave items or bring your own for custom engraving.',
    ],
];

$requestedCategory = isset($_GET['category']) ? trim((string) $_GET['category']) : 'all';
$activeCategory = array_key_exists($requestedCategory, $serviceCategories) ? $requestedCategory : 'all';
$currentCategoryInfo = $serviceCategories[$activeCategory];

$catalogItems = [
    // ─── Business Signs & Displays ───
    [
        'id' => '4001',
        'category' => 'business-signs',
        'title' => 'LED Illuminated Acrylic Sign',
        'image' => '/images/general/catalog/4001.JPG',
        'alt' => 'LED Illuminated Acrylic Sign',
        'description' => 'Ideal uses for restaurants, bars, shops, boutiques, salons, hotels, offices, events, and trade shows.',
        'modal' => '#productModal4',
    ],
    [
        'id' => '4002',
        'category' => 'business-signs',
        'title' => 'Storefront, Counter & Interior Signage',
        'image' => '/images/general/index/singage.png',
        'alt' => 'Storefront and Interior Business Signage',
        'description' => 'Vinyl store hours, wall logos, 3D lettering, checkout & pickup counter signs, vehicle graphics, and vertical display rentals.',
        'modal' => '#productModal9',
    ],
    [
        'id' => '8001',
        'category' => 'business-signs',
        'title' => 'Maple Leaf Wooden Structure',
        'image' => '/images/general/catalog/8001.jpeg',
        'alt' => 'Maple Leaf Wooden Structure',
        'description' => 'Trade shows, festivals, and public events; store displays and showcases; hotel and restaurant installations; themed photo spots.',
        'modal' => '#productModal8',
    ],

    // ─── House Numbers & Property Signs ───
    [
        'id' => '9001',
        'category' => 'house-numbers',
        'title' => '3D Architectural House Number Plaques',
        'image' => '/images/general/index/homeDecor.png',
        'alt' => '3D Architectural House Number Plaque',
        'description' => 'Exterior house numbers in four standard sizes with brushed ACM backing, mirror or matte acrylic digits, and stainless standoffs.',
        'modal' => '#productModal10',
        'primary_cta_url' => (BASE_URL ?: '') . '/custom-plaques',
        'primary_cta_label' => 'Design Your Own',
    ],
    [
        'id' => '9002',
        'category' => 'house-numbers',
        'title' => 'High-Contrast Exterior & Property Signs',
        'image' => '/images/general/index/localIndex.png',
        'alt' => 'High-Contrast Exterior & Property Signs',
        'description' => 'Weatherproof replacement numbers, driveway & cottage plaques, custom finishes, and high-visibility reflective options.',
        'modal' => '#productModal11',
    ],

    // ─── Awards, Name Tags & Team Orders ───
    [
        'id' => '1001',
        'category' => 'awards-team',
        'title' => 'Acrylic Commemorative Trophy',
        'image' => '/images/general/catalog/1001.png',
        'alt' => 'Acrylic Commemorative Trophy',
        'description' => 'Ideal for corporate recognition, special event awards, anniversary celebrations, and luxury corporate gifts.',
        'modal' => '#productModal1',
    ],
    [
        'id' => '2001',
        'category' => 'awards-team',
        'title' => 'Acrylic Recognition Plaque',
        'image' => '/images/general/catalog/2001.jpeg',
        'alt' => 'Acrylic Recognition Plaque',
        'description' => 'Ideal for employee recognition, corporate awards, educational or sports tributes, and commemorative gifts.',
        'modal' => '#productModal2',
    ],
    [
        'id' => '2002',
        'category' => 'awards-team',
        'title' => 'Custom Name Tags, Medals & Team Orders',
        'image' => '/images/general/index/sports.png',
        'alt' => 'Custom Name Tags, Medals & Team Orders',
        'description' => 'Magnetic or pin-back staff name tags, tournament medals, and streamlined batch orders for schools, teams, and associations.',
        'modal' => '#productModal12',
    ],

    // ─── Engraving & Personalized Gifts ───
    [
        'id' => '3001',
        'category' => 'engraving-gifts',
        'title' => 'Personalized Tumblers with Laser Engraving',
        'image' => '/images/general/catalog/3001.jpeg',
        'alt' => 'Personalized Tumblers with Laser Engraving',
        'description' => 'Corporate gifts, client appreciation, school or sports events, personalized souvenirs, and everyday insulated drinkware.',
        'modal' => '#productModal3',
    ],
    [
        'id' => '5001',
        'category' => 'engraving-gifts',
        'title' => 'Personalized Agendas',
        'image' => '/images/general/catalog/5001.jpeg',
        'alt' => 'Personalized Agendas',
        'description' => 'Employee recognition, corporate and business gifts, special events and anniversaries, personalized client notebooks.',
        'modal' => '#productModal5',
    ],
    [
        'id' => '6001',
        'category' => 'engraving-gifts',
        'title' => 'Custom Acrylic Keychains',
        'image' => '/images/general/catalog/6001.jpeg',
        'alt' => 'Custom Acrylic Keychains',
        'description' => 'Tourist souvenirs, brand promotions, school and sports club keychains, metal & engraved business cards, and personalized gifts.',
        'modal' => '#productModal6',
    ],
    [
        'id' => '7001',
        'category' => 'engraving-gifts',
        'title' => 'Custom NFC Keychains',
        'image' => '/images/general/catalog/7001.jpeg',
        'alt' => 'Custom NFC Keychains',
        'description' => 'Smart NFC keychains and cards for digital business profiles, restaurant menus, brand promotions, and instant contact sharing.',
        'modal' => '#productModal7',
    ],
];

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

        <?php if ($activeCategory === 'house-numbers'): ?>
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

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($visibleItems as $item): ?>
            <div class="col" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                <div class="card product-card h-100">
                    <img src="<?php echo BASE_URL . htmlspecialchars($item['image']); ?>" class="card-img-top product-image"
                        alt="<?php echo htmlspecialchars($item['alt']); ?>">
                    <div class="card-body product-body d-flex flex-column">
                        <span class="product-id">ID: <?php echo htmlspecialchars($item['id']); ?></span>
                        <h5 class="product-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <p class="product-description flex-grow-1"><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2 gap-2 flex-wrap">
                            <?php if (!empty($item['primary_cta_url'])): ?>
                                <a href="<?php echo htmlspecialchars($item['primary_cta_url'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-gold btn-sm rounded-pill px-3 fw-semibold">
                                    <?php echo htmlspecialchars($item['primary_cta_label']); ?>
                                </a>
                            <?php endif; ?>
                            <a href="#" class="btn <?php echo !empty($item['primary_cta_url']) ? 'btn-outline-dark rounded-pill px-3' : 'btn-gold'; ?> btn-sm"
                               data-bs-toggle="modal" data-bs-target="<?php echo htmlspecialchars($item['modal']); ?>">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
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

<!-- MODALS -->

<!-- 1 -->
<div class="modal fade" id="productModal1" tabindex="-1" aria-labelledby="productModal1Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal1Label">Acrylic Commemorative Trophy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/1001.png" class="img-fluid mb-3"
                    alt="Acrylic Commemorative Trophy">
                <p><strong>Description:</strong> Commemorative acrylic trophy with a
                    modern and elegant design. It combines layers of acrylic with 2D details and engravings, ideal for
                    anniversaries, corporate recognitions, and special events.</p>
                <p><strong>Material:</strong> High quality acrylic (3mm and 6mm).</p>
                <p><strong>Dimensions:</strong> Available in 6”w x 8”h</p>
                <p><strong>Colours:</strong> Black, White, Gold mirror, Silver mirror, Rose Gold mirror</p>
                <p><strong>Customization options:</strong> Corporate logo, Commemorative text, Years or numbers embossed
                    with mirror acrylic</p>
                <p><strong>Identification number:</strong> 1001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 2 -->
<div class="modal fade" id="productModal2" tabindex="-1" aria-labelledby="productModal2Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal2Label">Acrylic Recognition Plaque</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/2001.jpeg" class="img-fluid mb-3"
                    alt="Acrylic Recognition Plaque">
                <p><strong>Description:</strong> Commemorative acrylic recognition plaque with a
                    modern and elegant design. It combines layers of acrylic with 2D details and engravings, ideal for
                    anniversaries, corporate recognitions, and special events.</p>
                <p><strong>Materials:</strong> 3mm thick clear acrylic.</p>
                <p><strong>Dimensions:</strong> 7.5”w x 10”h.</p>
                <p><strong>Engraving:</strong> Text, logo, and design with permanent laser engraving.</p>
                <p><strong>Finish and mounting options:</strong> straight or beveled corners with stainless steel
                    standoffs.</p>
                <p><strong>Colours:</strong> Clear, Black, White, Gold Mirror, Silver Mirror, and Rose Gold Mirror.</p>
                <p><strong>Customize it with:</strong> The honoree’s name, your company logo, years of service,
                    anniversaries, or a special message.</p>
                <p><strong>Identification number:</strong> 2001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 3 -->
<div class="modal fade" id="productModal3" tabindex="-1" aria-labelledby="productModal3Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal3Label">Personalized Tumblers with Laser Engraving</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/3001.jpeg" class="img-fluid mb-3"
                    alt="Personalized Tumblers">
                <p><strong>Description:</strong>
                    High-quality stainless steel tumblers with permanent laser engraving.
                    Keeps your drinks hot or cold for hours.
                    Machine wash safe, break-resistant, insulated, and BPA-free.
                </p>
                <p><strong>Materials:</strong> Food-grade stainless steel (double-wall, vacuum insulated)</p>
                <p><strong>Dimensions:</strong> 20 oz – Other sizes available upon request</p>
                <p><strong>Lid:</strong> Leak-proof screw top</p>
                <p><strong>Finish:</strong> Matte or glossy depending on color</p>
                <p><strong>Available Colors:</strong> Matte Black, White, Blue, Pink, Mint</p>
                <p><strong>Personalization Options:</strong> Individual engraving with name, corporate logos, and
                    designs</p>
                <p><strong>Wholesale Orders:</strong> Available from 3 pieces with special pricing</p>
                <p><strong>Identification number:</strong> 3001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 4 -->
<div class="modal fade" id="productModal4" tabindex="-1" aria-labelledby="productModal4Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal4Label">LED Illuminated Acrylic Sign</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/4001.JPG" class="img-fluid mb-3" alt="LED Illuminated Acrylic Sign">
                <p><strong>Description:</strong>
                    Premium acrylic sign with integrated LED lighting. Designed to highlight your brand identity with a modern, elegant, and highly visible effect.
                </p>
                <p><strong>Materials:</strong> High-quality acrylic (3 mm – 6 mm)</p>
                <p><strong>Dimensions:</strong> Up to 25” x 20” (customizable)</p>
                <p><strong>Lighting:</strong> Integrated LED strip (color of your choice)</p>
                <p><strong>Installation:</strong> Includes wall mount and mounting kit</p>
                <p><strong>Available Colors:</strong> Black, White, Gold Mirror, Silver Mirror, Rose Gold Mirror, Blue, Red, Green</p>
                <p><strong>Power Consumption:</strong> Low voltage, efficient, and safe for indoor use</p>
                <p><strong>Finishes:</strong> Engraving, cutting, and raised letters with mirror options</p>
                <p><strong>Customization Options:</strong> Full brand logo, corporate fonts and colors, raised effects, engraving and mixed cutting</p>
                <p><strong>Identification number:</strong> 4001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 5 -->
<div class="modal fade" id="productModal5" tabindex="-1" aria-labelledby="productModal5Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal5Label">Personalized Agendas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/5001.jpeg" class="img-fluid mb-3"
                    alt="Personalized Agendas">
                <p><strong>Description:</strong>
                    Professional agendas with a synthetic leather cover and permanent laser engraving.
                    The perfect gift for employees, clients, or corporate events — elegant, durable, and designed to impress.
                </p>
                <p><strong>Materials:</strong> PU synthetic leather cover</p>
                <p><strong>Dimensions:</strong> 5 3/4"W x 8 1/4"H x 5/8"D – other sizes available</p>
                <p><strong>Engraving:</strong> Personalization with name, logo, years of service, or special message</p>
                <p><strong>Available Colors:</strong> Upon request</p>
                <p><strong>Customization Options:</strong> Logo and text engraving on the cover, individual name engraving for each collaborator, and gold-painted engraving</p>
                <p><strong>Identification number:</strong> 5001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 6 -->
<div class="modal fade" id="productModal6" tabindex="-1" aria-labelledby="productModal6Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal6Label">Custom Acrylic Keychains</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/6001.jpeg" class="img-fluid mb-3"
                    alt="Custom Acrylic Keychains">
                <p><strong>Description:</strong>
                    Precision laser-cut and engraved keychains tailored for tourist souvenirs, brand promotions, school clubs, corporate giveaways, and personalized gifts.
                </p>
                <p><strong>Materials:</strong> 3 mm cast &amp; mirror acrylic (metal and wood options also available)</p>
                <p><strong>Finishes:</strong> Clear, frosted, matte black, gold mirror, silver mirror, and custom colour fill</p>
                <p><strong>Hardware:</strong> Durable metal split ring and clasp</p>
                <p><strong>Customization Options:</strong> Custom shapes, logos, names, QR codes, and bulk batch orders</p>
                <p><strong>Identification number:</strong> 6001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 7 -->
<div class="modal fade" id="productModal7" tabindex="-1" aria-labelledby="productModal7Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal7Label">Custom NFC Keychains</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/7001.jpeg" class="img-fluid mb-3"
                    alt="Custom NFC Keychains">
                <p><strong>Description:</strong>
                    Smart keychains with an integrated NFC chip, allowing you to instantly share information by simply tapping the keychain on a smartphone — perfect for websites, digital menus, promotions, contacts, or social media links.
                </p>
                <p><strong>Materials:</strong> 3 mm premium acrylic</p>
                <p><strong>Dimensions:</strong> 2 x 5 in (customizable in size and shape)</p>
                <p><strong>Technology:</strong> Integrated NFC chip compatible with most smartphones</p>
                <p><strong>Available Colors:</strong> Black, White, Gold Mirror, Silver Mirror, Rose Gold Mirror, Blue, Red, Green</p>
                <p><strong>Design:</strong> Laser-cut and engraved with raised details</p>
                <p><strong>Assembly:</strong> Metal chain and clasp in gold or silver finish</p>
                <p><strong>NFC Chip Programming:</strong> Link to website or social media, digital menu or promotions, direct contact or reservations</p>
                <p><strong>Identification number:</strong> 7001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 8 -->
<div class="modal fade" id="productModal8" tabindex="-1" aria-labelledby="productModal8Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal8Label">Maple Leaf Wooden Structure</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/catalog/8001.jpeg" class="img-fluid mb-3"
                    alt="Maple Leaf Wooden Structure">
                <p><strong>Description:</strong>
                    Decorative maple leaf structure standing 8 feet tall, crafted from pine wood and designed in modular sections for easy transport and assembly. Perfect for events, exhibitions, and themed indoor or outdoor decorations.
                </p>
                <p><strong>Design:</strong> Laser-cut Canadian maple leaf in interlocking sections</p>
                <p><strong>Materials:</strong> 2” treated pine wood for durability</p>
                <p><strong>Finish:</strong> Natural or varnished upon request</p>
                <p><strong>Dimensions:</strong> 8 ft (2.44 m), Available from 4 ft to 10 ft</p>
                <p><strong>Assembly:</strong> Modular system for easy setup and disassembly</p>
                <p><strong>Identification number:</strong> 8001</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 9 -->
<div class="modal fade" id="productModal9" tabindex="-1" aria-labelledby="productModal9Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal9Label">Storefront, Counter &amp; Interior Signage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/index/singage.png" class="img-fluid mb-3"
                    alt="Storefront and Interior Signage">
                <p><strong>Description:</strong> Custom visual branding for storefronts and interiors, including section, checkout, pickup, and counter signage, vinyl store hours, wall logos, 3D lettering, vehicle graphics, and vertical display rentals.</p>
                <p><strong>Materials:</strong> ACM panels, architectural acrylic, PVC, and high-durability outdoor vinyl.</p>
                <p><strong>Packages:</strong> Complete indoor signage packages and custom installation quotes.</p>
                <p><strong>Identification number:</strong> 4002</p>
            </div>
            <div class="modal-footer">
                <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-gold">Request Quote</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 10 -->
<div class="modal fade" id="productModal10" tabindex="-1" aria-labelledby="productModal10Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal10Label">3D Architectural House Number Plaques</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/index/homeDecor.png" class="img-fluid mb-3"
                    alt="3D Architectural House Number Plaques">
                <p><strong>Description:</strong> Exterior house numbers in four standard sizes (10&quot;×13&quot;, 10&quot;×15&quot;, 10&quot;×17&quot;, 10&quot;×23.5&quot; plus vertical column) built with exterior-grade ACM, 3D laser-cut acrylic digits, and machined standoffs.</p>
                <p><strong>Finishes:</strong> Matte Black, Brushed Silver, or White ACM paired with Mirror Gold, Mirror Silver, Matte White, or Matte Black numerals.</p>
                <p><strong>Identification number:</strong> 9001</p>
            </div>
            <div class="modal-footer">
                <a href="<?php echo (BASE_URL ?: ''); ?>/custom-plaques" class="btn btn-gold">Design Your Own</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 11 -->
<div class="modal fade" id="productModal11" tabindex="-1" aria-labelledby="productModal11Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal11Label">High-Contrast Exterior &amp; Property Signs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/index/localIndex.png" class="img-fluid mb-3"
                    alt="High-Contrast Exterior &amp; Property Signs">
                <p><strong>Description:</strong> High-visibility address plaques, replacement numbers, cottage &amp; commercial property signs crafted with UV-stable and reflective options suited to PEI weather.</p>
                <p><strong>Mounting:</strong> Architectural standoffs, flush mount, or pre-drilled hardware options.</p>
                <p><strong>Identification number:</strong> 9002</p>
            </div>
            <div class="modal-footer">
                <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-gold">Request Quote</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- 12 -->
<div class="modal fade" id="productModal12" tabindex="-1" aria-labelledby="productModal12Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModal12Label">Custom Name Tags, Medals &amp; Team Orders</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="<?php echo BASE_URL; ?>/images/general/index/sports.png" class="img-fluid mb-3"
                    alt="Custom Name Tags, Medals &amp; Team Orders">
                <p><strong>Description:</strong> Custom engraved name tags, recognition plaques, trophies, and tournament medals crafted in consistent batches for companies, schools, associations, and sports leagues.</p>
                <p><strong>Batch Pricing:</strong> Tailored quotes based on quantity, individual name list, and event delivery date.</p>
                <p><strong>Identification number:</strong> 2002</p>
            </div>
            <div class="modal-footer">
                <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-gold">Request Batch Quote</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Search filter via ?q=
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = (urlParams.get('q') || '').trim().toLowerCase();
        if (searchQuery) {
            let matchCount = 0;
            document.querySelectorAll('.product-card').forEach(card => {
                const title = (card.querySelector('.product-title')?.textContent || '').toLowerCase();
                const desc = (card.querySelector('.product-description')?.textContent || '').toLowerCase();
                const id = (card.querySelector('.product-id')?.textContent || '').toLowerCase();
                const col = card.closest('.col');
                if (title.includes(searchQuery) || desc.includes(searchQuery) || id.includes(searchQuery)) {
                    if (col) col.style.display = '';
                    matchCount++;
                } else {
                    if (col) col.style.display = 'none';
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
