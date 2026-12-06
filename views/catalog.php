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
        'tagline' => 'Designed to stand out, day or night.',
        'image' => '/images/general/catalog/4001.JPG',
        'gallery' => [
            '/images/general/catalog/4001.JPG',
            '/images/general/index/restaurants.png',
            '/images/general/index/singage.png',
            '/images/general/index/laserP.JPG',
        ],
        'alt' => 'LED Illuminated Acrylic Sign',
        'description' => 'Ideal uses for restaurants, bars, shops, boutiques, salons, hotels, offices, events, and trade shows.',
        'long_description' => 'Precision laser-cut acrylic illuminated with clean, low-voltage LED halo or edge lighting for maximum storefront and interior visibility. Built with smooth polished edges, custom brand colors, and hidden or standoff mounting hardware suited for high-traffic commercial spaces.',
        'applications' => [
            'Restaurants, Cafés & Cocktail Bars',
            'Boutiques, Salons & Retail Storefronts',
            'Corporate Reception Walls & Lobbies',
            'Trade Show Booths & Event Backdrops',
            'Hospitality Suites & Hotel Corridors',
        ],
        'reference_note' => 'For reference only. Dimensions, LED color temperature, acrylic finishes, and mounting hardware are tailored to your space before production.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Commercial-grade cast acrylic, UL-listed LED components & precision laser finishing.',
        'production_time' => '5–8 business days (rush orders available)',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal4',
    ],
    [
        'id' => '4002',
        'category' => 'business-signs',
        'title' => 'Storefront, Counter & Interior Signage',
        'tagline' => 'Clear brand presence at every customer touchpoint.',
        'image' => '/images/general/index/singage.png',
        'gallery' => [
            '/images/general/index/singage.png',
            '/images/general/catalog/Sen%20ales%20ban%20os.jpeg',
            '/images/general/index/localIndex.png',
            '/images/general/index/modernDesigns.jpg',
        ],
        'alt' => 'Storefront and Interior Business Signage',
        'description' => 'Vinyl store hours, wall logos, 3D lettering, checkout & pickup counter signs, vehicle graphics, and vertical display rentals.',
        'long_description' => 'Complete interior and exterior visual branding packages engineered for clarity and daily durability. From dimensional wall logos and checkout directionals to custom vinyl store hours, restroom signs, vehicle graphics, and vertical display rentals.',
        'applications' => [
            'Section, Checkout & Order Pickup Counters',
            'Vinyl Window Store Hours & Door Graphics',
            'Dimensional Wall Logos & 3D Acrylic Lettering',
            'Restroom, Suite & Directional Office Plaques',
            'Fleet Vehicle Decals & Vertical Display Rentals',
        ],
        'reference_note' => 'For reference only. Indoor signage packages, exterior vinyl ratings, and dimensional thicknesses are matched to your brand guidelines.',
        'quality_note' => 'Crafted in Charlottetown, PEI — UV-stable architectural vinyl, brushed ACM & layered acrylic systems.',
        'production_time' => '3–7 business days (installation support available)',
        'shipping_time' => 'Local Charlottetown pickup, PEI install or Canada-wide shipping',
        'modal' => '#productModal9',
    ],
    [
        'id' => '8001',
        'category' => 'business-signs',
        'title' => 'Maple Leaf Wooden Structure',
        'tagline' => 'Architectural centerpiece crafted for memorable spaces.',
        'image' => '/images/general/catalog/8001.jpeg',
        'gallery' => [
            '/images/general/catalog/8001.jpeg',
            '/images/general/index/restaurantsIndex.png',
            '/images/general/index/decor.png',
            '/images/general/index/laserP.JPG',
        ],
        'alt' => 'Maple Leaf Wooden Structure',
        'description' => 'Trade shows, festivals, and public events; store displays and showcases; hotel and restaurant installations; themed photo spots.',
        'long_description' => 'Freestanding or wall-mounted wooden sculptural displays precision-cut and assembled for visual impact in retail, hospitality, and public events. Custom scaled to your venue footprint with stained, natural, or sealed architectural finishes.',
        'applications' => [
            'Trade Shows, Festivals & Tourism Attractions',
            'Retail Window Displays & Feature Showcases',
            'Hotel Lobbies & Restaurant Feature Walls',
            'Themed Event Backdrops & Photo Installations',
        ],
        'reference_note' => 'For reference only. Overall height, wood species, stain finish, and indoor/outdoor sealing are customized per venue.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Structural CNC & laser woodwork built for repeat event handling.',
        'production_time' => '5–10 business days based on scale',
        'shipping_time' => 'Local Charlottetown delivery or custom crated freight',
        'modal' => '#productModal8',
    ],

    // ─── House Numbers & Property Signs ───
    [
        'id' => '9001',
        'category' => 'house-numbers',
        'title' => '3D Architectural House Number Plaques',
        'tagline' => 'Precision-cut for lasting curb appeal.',
        'image' => '/images/general/index/homeDecor.png',
        'gallery' => [
            '/images/general/index/homeDecor.png',
            '/images/general/index/homeIndex.png',
            '/images/general/index/modernDesigns.jpg',
            '/images/general/index/customIndex.png',
        ],
        'alt' => '3D Architectural House Number Plaque',
        'description' => 'Exterior house numbers in four standard sizes with brushed ACM backing, mirror or matte acrylic digits, and stainless standoffs.',
        'long_description' => 'Weatherproof architectural address plaques crafted with a rigid brushed aluminum composite backplate, raised precision-cut digits, and stainless steel mounting standoffs. Available in four standard proportions (Small 10"×13", Medium 10"×15", Large 10"×17", Extra Large 10"×23.5") designed in our interactive 3D studio.',
        'applications' => [
            'Modern Residential Front Porches & Garages',
            'Cottages, Coastal Homes & Vacation Rentals',
            'Townhouse, Condo & Multi-Unit Entrances',
            'Mailbox Posts, Gates & Driveway Monuments',
        ],
        'reference_note' => 'Design live in our 3D studio with instant size, finish, font, and layout preview before ordering.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Maritime-weather tested ACM backplate, UV acrylic & rust-resistant standoffs.',
        'production_time' => '3–5 business days from 3D order approval',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal10',
        'primary_cta_url' => (BASE_URL ?: '') . '/custom-plaques',
        'primary_cta_label' => 'Design Your Own',
    ],
    [
        'id' => '9002',
        'category' => 'house-numbers',
        'title' => 'High-Contrast Exterior & Property Signs',
        'tagline' => 'Readable from the street, built for PEI weather.',
        'image' => '/images/general/index/localIndex.png',
        'gallery' => [
            '/images/general/index/localIndex.png',
            '/images/general/index/homeDecor.png',
            '/images/general/index/singage.png',
            '/images/general/index/modernDesigns.jpg',
        ],
        'alt' => 'High-Contrast Exterior & Property Signs',
        'description' => 'Weatherproof replacement numbers, driveway & cottage plaques, custom finishes, and high-visibility reflective options.',
        'long_description' => 'High-contrast exterior signage and replacement house numbers engineered for day and night legibility in maritime conditions. Ideal for long rural driveways, cottage lanes, property rules, and emergency-visible reflective civic numbering.',
        'applications' => [
            'Rural Driveway & Emergency-Visible Civic Numbers',
            'Custom Cottage Name & Beach House Plaques',
            'Replacement Digits & Heritage Property Signage',
            'Parking, Private Lane & Trail Wayfinding Markers',
        ],
        'reference_note' => 'For reference only. Reflective sheeting grades, substrate thickness, and hole patterns match existing or new posts.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Fade-resistant exterior aluminum composite & high-contrast reflective films.',
        'production_time' => '3–6 business days',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal11',
    ],

    // ─── Awards, Name Tags & Team Orders ───
    [
        'id' => '1001',
        'category' => 'awards-team',
        'title' => 'Acrylic Commemorative Trophy',
        'tagline' => 'Layered depth crafted for standout milestones.',
        'image' => '/images/general/catalog/1001.png',
        'gallery' => [
            '/images/general/catalog/1001.png',
            '/images/general/index/corporate.png',
            '/images/general/index/corporateIndex.png',
            '/images/general/index/laserP.JPG',
        ],
        'alt' => 'Acrylic Commemorative Trophy',
        'description' => 'Ideal for corporate recognition, special event awards, anniversary celebrations, and luxury corporate gifts.',
        'long_description' => 'Freestanding commemorative trophy combining thick optical acrylic layers with crisp 2D laser engraving and raised mirror-acrylic accents. Individually personalized per recipient for galas, service milestones, and executive recognition.',
        'applications' => [
            'Annual Corporate Excellence & Gala Awards',
            'Years of Service & Retirement Milestones',
            'Industry Association & Chamber Recognitions',
            'Donor Appreciation & VIP Sponsor Keepsakes',
        ],
        'reference_note' => 'For reference only. Standard 6"×8" profile with custom silhouettes, mirror accents, and individual recipient engraving.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Optical-grade 3mm & 6mm cast acrylic with precision multi-layer bonding.',
        'production_time' => '4–7 business days (batch team pricing available)',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal1',
    ],
    [
        'id' => '2001',
        'category' => 'awards-team',
        'title' => 'Acrylic Recognition Plaque',
        'tagline' => 'Clean architectural framing for lasting honors.',
        'image' => '/images/general/catalog/2001.jpeg',
        'gallery' => [
            '/images/general/catalog/2001.jpeg',
            '/images/general/index/corporateIndex.png',
            '/images/general/index/corporate.png',
            '/images/general/catalog/1001.png',
        ],
        'alt' => 'Acrylic Recognition Plaque',
        'description' => 'Ideal for employee recognition, corporate awards, educational or sports tributes, and commemorative gifts.',
        'long_description' => 'Wall-mounted or desk-display recognition plaque cut from crystal-clear acrylic with permanent frost-white laser engraving and stainless steel standoffs. Available with straight or beveled corners and mirror-accented backplates.',
        'applications' => [
            'Employee of the Year & Team Member Tributes',
            'Academic Scholarships & School Honors',
            'Hospitality, Sponsor & Community Appreciation',
            'Clinic & Office Certification Displays',
        ],
        'reference_note' => 'For reference only. Available in 7.5"×10" or custom wall sizes with gold, silver, or rose-gold mirror highlights.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Permanent laser-etched typography with brushed stainless mounting standoffs.',
        'production_time' => '3–6 business days',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal2',
    ],
    [
        'id' => '2002',
        'category' => 'awards-team',
        'title' => 'Custom Name Tags, Medals & Team Orders',
        'tagline' => 'Consistent batch quality delivered on schedule.',
        'image' => '/images/general/index/sports.png',
        'gallery' => [
            '/images/general/index/sports.png',
            '/images/general/catalog/2001.jpeg',
            '/images/general/index/corporate.png',
            '/images/general/index/skuP.JPG',
        ],
        'alt' => 'Custom Name Tags, Medals & Team Orders',
        'description' => 'Magnetic or pin-back staff name tags, tournament medals, and streamlined batch orders for schools, teams, and associations.',
        'long_description' => 'Streamlined group personalization for sports leagues, schools, hospitality teams, and conferences. Upload your roster or name list once and receive uniformly crisp engraved name tags, tournament medals, or event badges with tiered batch pricing.',
        'applications' => [
            'Retail, Healthcare & Hospitality Staff Name Tags',
            'Youth Sports Tournaments & League Medals',
            'School Graduation & Club Member Badges',
            'Corporate Conferences, Workshops & Staff Onboarding',
        ],
        'reference_note' => 'For reference only. Batch pricing scales with quantity, magnetic or pin backing choice, and your roster spreadsheet.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Scratch-resistant two-tone engraving stock & heavy-duty magnetic fasteners.',
        'production_time' => '3–7 business days depending on roster size',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal12',
    ],

    // ─── Engraving & Personalized Gifts ───
    [
        'id' => '3001',
        'category' => 'engraving-gifts',
        'title' => 'Personalized Tumblers with Laser Engraving',
        'tagline' => 'Permanent branding wrapped around everyday essentials.',
        'image' => '/images/general/catalog/3001.jpeg',
        'gallery' => [
            '/images/general/catalog/3001.jpeg',
            '/images/general/index/customIndex.png',
            '/images/general/index/corporate.png',
            '/images/general/index/laserP.JPG',
        ],
        'alt' => 'Personalized Tumblers with Laser Engraving',
        'description' => 'Corporate gifts, client appreciation, school or sports events, personalized souvenirs, and everyday insulated drinkware.',
        'long_description' => 'Double-wall, vacuum-insulated stainless steel tumblers precision-engraved directly through the powder coat for a crisp metallic finish that never peels or fades. Great for individual gifts or wholesale branded sets starting from 3 pieces.',
        'applications' => [
            'Client Appreciation & Real Estate Closing Gifts',
            'Corporate Welcome Kits & Employee Milestones',
            'Sports Team Rosters & Coach Thank-You Gifts',
            'Wedding Party Keepsakes & PEI Souvenirs',
        ],
        'reference_note' => 'For reference only. Available in 20 oz and custom capacities across matte black, white, blue, pink, and mint finishes.',
        'quality_note' => 'Crafted in Charlottetown, PEI — BPA-free food-grade stainless steel with rotary-aligned permanent laser engraving.',
        'production_time' => '2–5 business days (wholesale tiers from 3+ units)',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal3',
    ],
    [
        'id' => '5001',
        'category' => 'engraving-gifts',
        'title' => 'Personalized Agendas',
        'tagline' => 'Executive stationery tailored to every recipient.',
        'image' => '/images/general/catalog/5001.jpeg',
        'gallery' => [
            '/images/general/catalog/5001.jpeg',
            '/images/general/index/corporateIndex.png',
            '/images/general/index/customIndex.png',
            '/images/general/index/weddingIndex.png',
        ],
        'alt' => 'Personalized Agendas',
        'description' => 'Employee recognition, corporate and business gifts, special events and anniversaries, personalized client notebooks.',
        'long_description' => 'Tactile leatherette notebooks and daily agendas deeply debossed by laser with company crests, monograms, or event branding. Available in classic matte black, camel, navy, burgundy, or gray with individual name customization.',
        'applications' => [
            'Executive Onboarding & Conference Notebooks',
            'Client Holiday Gifts & Branded Stationery Sets',
            'Real Estate, Legal & Advisory Welcome Folders',
            'Custom Monogrammed Journals & Wedding Planners',
        ],
        'reference_note' => 'For reference only. Hardcover and flexible bindings stocked; customer-supplied notebooks can also be engraved.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Crisp tonal laser contrast without inks or transfers that wear off.',
        'production_time' => '2–5 business days',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal5',
    ],
    [
        'id' => '6001',
        'category' => 'engraving-gifts',
        'title' => 'Custom Acrylic Keychains',
        'tagline' => 'Compact, precision-cut brand keepsakes built for scale.',
        'image' => '/images/general/catalog/6001.jpeg',
        'gallery' => [
            '/images/general/catalog/6001.jpeg',
            '/images/general/catalog/6002.jpeg',
            '/images/general/index/customIndex.png',
            '/images/general/index/skuP.JPG',
        ],
        'alt' => 'Custom Acrylic Keychains',
        'description' => 'Tourist souvenirs, brand promotions, school and sports club keychains, metal & engraved business cards, and personalized gifts.',
        'long_description' => 'Custom-shaped keychains, hotel room tags, bag tags, and engraved metal business cards cut and etched with crisp line detail. Lightweight, durable, and ideal for bulk tourist merch, club fundraisers, and hospitality branding.',
        'applications' => [
            'Boutique Hotels, Inns & Cottage Key Tags',
            'Local Tourism Souvenirs & Gift Shop Merch',
            'School Clubs, Team Fundraisers & Event Favors',
            'Metal & Acrylic Branded Giveaways',
        ],
        'reference_note' => 'For reference only. Custom die-cut contours, frosted/clear/mirror/wood materials, and split-ring or clasp hardware.',
        'quality_note' => 'Crafted in Charlottetown, PEI — High-detail laser cutting with smooth flame-clean edges.',
        'production_time' => '2–5 business days',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
        'modal' => '#productModal6',
    ],
    [
        'id' => '7001',
        'category' => 'engraving-gifts',
        'title' => 'Custom NFC Keychains',
        'tagline' => 'Tap-to-connect smart hardware with tailored branding.',
        'image' => '/images/general/catalog/7001.jpeg',
        'gallery' => [
            '/images/general/catalog/7001.jpeg',
            '/images/general/index/nfc.png',
            '/images/general/index/qr.JPG',
            '/images/general/index/corporate.png',
        ],
        'alt' => 'Custom NFC Keychains',
        'description' => 'Smart NFC keychains and cards for digital business profiles, restaurant menus, brand promotions, and instant contact sharing.',
        'long_description' => 'Laser-engraved NFC smart keychains, Google review tap stands, and metal/acrylic digital business cards that launch your website, vCard, menu, or review page with a single phone tap—no app required on iOS or Android.',
        'applications' => [
            'Tap-to-Save Digital Business Cards & Networking',
            'Restaurant Table Menus & Wi-Fi Tap Stands',
            'Instant Google Review Counter Plaques',
            'Smart Event Badges & Portfolio Sharing Tags',
        ],
        'reference_note' => 'For reference only. Pre-programmed with your chosen URL or vCard before shipping, or delivered ready to encode.',
        'quality_note' => 'Crafted in Charlottetown, PEI — Genuine NTAG chips sealed inside durable acrylic, wood, or anodized metal.',
        'production_time' => '2–4 business days',
        'shipping_time' => 'Local Charlottetown pickup or Canada-wide shipping',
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

    <div class="catalog-showcase-section">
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
                            <?php foreach ($galleryImages as $thumbIndex => $thumbPath): ?>
                                <?php $thumbUrl = BASE_URL . $thumbPath; ?>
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
                            <img src="<?php echo htmlspecialchars(BASE_URL . $galleryImages[0], ENT_QUOTES, 'UTF-8'); ?>"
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

                    <p class="product-showcase-tagline">
                        <?php echo htmlspecialchars($item['tagline'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <p class="product-showcase-desc">
                        <?php echo htmlspecialchars($item['long_description'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <h3 class="product-showcase-subheading">Commonly Used In These Applications</h3>
                    <ul class="product-showcase-apps">
                        <?php foreach ($item['applications'] as $appItem): ?>
                            <li><?php echo htmlspecialchars($appItem, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="product-showcase-ref-note">
                        <?php echo htmlspecialchars($item['reference_note'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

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

                    <div class="product-quality-line">
                        <i class="bi bi-patch-check" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($item['quality_note'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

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

                        <div class="product-logistics-meta">
                            <div>Production Time: <?php echo htmlspecialchars($item['production_time'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div>Pickup &amp; Shipping: <?php echo htmlspecialchars($item['shipping_time'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="product-logistics-subnote">Note: Digital proof provided for your approval before production.</div>
                        </div>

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
