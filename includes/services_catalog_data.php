<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PortalApiClient.php';

if (!function_exists('plpResolveMediaUrl')) {
    function plpResolveMediaUrl($path) {
        $basePrefix = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
        $path = trim((string) $path);
        if ($path === '') {
            return $basePrefix . '/images/general/index/laserP.JPG';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return $basePrefix . '/' . ltrim($path, '/');
    }
}

if (!function_exists('plpResolveSiteUrl')) {
    function plpResolveSiteUrl($url, $fallback = '') {
        $url = trim((string) $url);
        if ($url === '' || preg_match('/^\s*(?:javascript|data|vbscript):/i', $url)) {
            return $fallback;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        $basePrefix = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
        if (strpos($url, '/') === 0) {
            if ($basePrefix !== '' && strpos($url, $basePrefix . '/') !== 0) {
                return $basePrefix . $url;
            }
            return $url;
        }
        return ($basePrefix !== '' ? $basePrefix . '/' : '/') . ltrim($url, '/');
    }
}

if (!function_exists('plpGetDefaultServicesCatalog')) {
    function plpGetDefaultServicesCatalog() {
        $services = [
            [
                'id' => 1,
                'slug' => 'business-signs',
                'index' => '01',
                'tag' => 'Commercial Branding',
                'short_label' => 'Business Signs',
                'title' => 'Business Signs & Displays',
                'dropdown_subtitle' => 'Storefront, interior, 3D & LED signage',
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
                'primary_label' => 'View Signs & Displays',
                'primary_url' => '',
                'secondary_label' => 'Request a Quote',
                'secondary_url' => '',
            ],
            [
                'id' => 2,
                'slug' => 'house-numbers',
                'index' => '02',
                'tag' => 'Exterior Architecture',
                'short_label' => 'House Numbers',
                'title' => 'House Numbers & Property Signs',
                'dropdown_subtitle' => '4 standard sizes & custom 3D plaques',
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
                'primary_label' => 'Design Your Own',
                'primary_url' => '/custom-plaques',
                'secondary_label' => 'View Examples',
                'secondary_url' => '/views/catalog.php?category=house-numbers',
            ],
            [
                'id' => 3,
                'slug' => 'awards-team',
                'index' => '03',
                'tag' => 'Recognition & Groups',
                'short_label' => 'Awards & Team',
                'title' => 'Awards, Name Tags & Team Orders',
                'dropdown_subtitle' => 'Plaques, trophies, medals & batch orders',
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
                'primary_label' => 'View Awards & Name Tags',
                'primary_url' => '',
                'secondary_label' => 'Request Batch Quote',
                'secondary_url' => '',
            ],
            [
                'id' => 4,
                'slug' => 'engraving-gifts',
                'index' => '04',
                'tag' => 'Custom Laser Engraving',
                'short_label' => 'Engraving & Gifts',
                'title' => 'Engraving & Personalized Gifts',
                'dropdown_subtitle' => 'Tumblers, notebooks, NFC & keepsakes',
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
                'primary_label' => 'Explore Engraved Gifts',
                'primary_url' => '',
                'secondary_label' => 'Custom Engraving Quote',
                'secondary_url' => '',
            ],
        ];

        $products = [
            [
                'id' => 4001,
                'service_slug' => 'business-signs',
                'reference_code' => '4001',
                'title' => 'LED Illuminated Acrylic Sign',
                'tagline' => 'Designed to stand out, day or night.',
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
                'gallery' => [
                    '/images/general/catalog/4001.JPG',
                    '/images/general/index/restaurants.png',
                    '/images/general/index/singage.png',
                    '/images/general/index/laserP.JPG',
                ],
                'modal_description' => 'Premium acrylic sign with integrated LED lighting. Designed to highlight your brand identity with a modern, elegant, and highly visible effect.',
                'specs' => [
                    ['label' => 'Materials', 'value' => 'High-quality acrylic (3 mm – 6 mm)'],
                    ['label' => 'Dimensions', 'value' => 'Up to 25” x 20” (customizable)'],
                    ['label' => 'Lighting', 'value' => 'Integrated LED strip (color of your choice)'],
                    ['label' => 'Installation', 'value' => 'Includes wall mount and mounting kit'],
                    ['label' => 'Available Colors', 'value' => 'Black, White, Gold Mirror, Silver Mirror, Rose Gold Mirror, Blue, Red, Green'],
                    ['label' => 'Power Consumption', 'value' => 'Low voltage, efficient, and safe for indoor use'],
                    ['label' => 'Finishes', 'value' => 'Engraving, cutting, and raised letters with mirror options'],
                    ['label' => 'Customization Options', 'value' => 'Full brand logo, corporate fonts and colors, raised effects, engraving and mixed cutting'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 4002,
                'service_slug' => 'business-signs',
                'reference_code' => '4002',
                'title' => 'Storefront, Counter & Interior Signage',
                'tagline' => 'Clear brand presence at every customer touchpoint.',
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
                'gallery' => [
                    '/images/general/index/singage.png',
                    '/images/general/catalog/Sen%20ales%20ban%20os.jpeg',
                    '/images/general/index/localIndex.png',
                    '/images/general/index/modernDesigns.jpg',
                ],
                'modal_description' => 'Custom visual branding for storefronts and interiors, including section, checkout, pickup, and counter signage, vinyl store hours, wall logos, 3D lettering, vehicle graphics, and vertical display rentals.',
                'specs' => [
                    ['label' => 'Materials', 'value' => 'ACM panels, architectural acrylic, PVC, and high-durability outdoor vinyl.'],
                    ['label' => 'Packages', 'value' => 'Complete indoor signage packages and custom installation quotes.'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => 'Request Quote',
                'modal_cta_url' => '/views/contact.php',
            ],
            [
                'id' => 8001,
                'service_slug' => 'business-signs',
                'reference_code' => '8001',
                'title' => 'Maple Leaf Wooden Structure',
                'tagline' => 'Architectural centerpiece crafted for memorable spaces.',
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
                'gallery' => [
                    '/images/general/catalog/8001.jpeg',
                    '/images/general/index/restaurantsIndex.png',
                    '/images/general/index/decor.png',
                    '/images/general/index/laserP.JPG',
                ],
                'modal_description' => 'Decorative maple leaf structure standing 8 feet tall, crafted from pine wood and designed in modular sections for easy transport and assembly. Perfect for events, exhibitions, and themed indoor or outdoor decorations.',
                'specs' => [
                    ['label' => 'Design', 'value' => 'Laser-cut Canadian maple leaf in interlocking sections'],
                    ['label' => 'Materials', 'value' => '2” treated pine wood for durability'],
                    ['label' => 'Finish', 'value' => 'Natural or varnished upon request'],
                    ['label' => 'Dimensions', 'value' => '8 ft (2.44 m), Available from 4 ft to 10 ft'],
                    ['label' => 'Assembly', 'value' => 'Modular system for easy setup and disassembly'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 9001,
                'service_slug' => 'house-numbers',
                'reference_code' => '9001',
                'title' => '3D Architectural House Number Plaques',
                'tagline' => 'Precision-cut for lasting curb appeal.',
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
                'gallery' => [
                    '/images/general/index/homeDecor.png',
                    '/images/general/index/homeIndex.png',
                    '/images/general/index/modernDesigns.jpg',
                    '/images/general/index/customIndex.png',
                ],
                'modal_description' => 'Exterior house numbers in four standard sizes (10"×13", 10"×15", 10"×17", 10"×23.5" plus vertical column) built with exterior-grade ACM, 3D laser-cut acrylic digits, and machined standoffs.',
                'specs' => [
                    ['label' => 'Finishes', 'value' => 'Matte Black, Brushed Silver, or White ACM paired with Mirror Gold, Mirror Silver, Matte White, or Matte Black numerals.'],
                ],
                'primary_cta_label' => 'Design Your Own',
                'primary_cta_url' => '/custom-plaques',
                'modal_cta_label' => 'Design Your Own',
                'modal_cta_url' => '/custom-plaques',
            ],
            [
                'id' => 9002,
                'service_slug' => 'house-numbers',
                'reference_code' => '9002',
                'title' => 'High-Contrast Exterior & Property Signs',
                'tagline' => 'Readable from the street, built for PEI weather.',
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
                'gallery' => [
                    '/images/general/index/localIndex.png',
                    '/images/general/index/homeDecor.png',
                    '/images/general/index/singage.png',
                    '/images/general/index/modernDesigns.jpg',
                ],
                'modal_description' => 'High-visibility address plaques, replacement numbers, cottage & commercial property signs crafted with UV-stable and reflective options suited to PEI weather.',
                'specs' => [
                    ['label' => 'Mounting', 'value' => 'Architectural standoffs, flush mount, or pre-drilled hardware options.'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => 'Request Quote',
                'modal_cta_url' => '/views/contact.php',
            ],
            [
                'id' => 1001,
                'service_slug' => 'awards-team',
                'reference_code' => '1001',
                'title' => 'Acrylic Commemorative Trophy',
                'tagline' => 'Layered depth crafted for standout milestones.',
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
                'gallery' => [
                    '/images/general/catalog/1001.png',
                    '/images/general/index/corporate.png',
                    '/images/general/index/corporateIndex.png',
                    '/images/general/index/laserP.JPG',
                ],
                'modal_description' => 'Commemorative acrylic trophy with a modern and elegant design. It combines layers of acrylic with 2D details and engravings, ideal for anniversaries, corporate recognitions, and special events.',
                'specs' => [
                    ['label' => 'Material', 'value' => 'High quality acrylic (3mm and 6mm).'],
                    ['label' => 'Dimensions', 'value' => 'Available in 6”w x 8”h'],
                    ['label' => 'Colours', 'value' => 'Black, White, Gold mirror, Silver mirror, Rose Gold mirror'],
                    ['label' => 'Customization options', 'value' => 'Corporate logo, Commemorative text, Years or numbers embossed with mirror acrylic'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 2001,
                'service_slug' => 'awards-team',
                'reference_code' => '2001',
                'title' => 'Acrylic Recognition Plaque',
                'tagline' => 'Clean architectural framing for lasting honors.',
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
                'gallery' => [
                    '/images/general/catalog/2001.jpeg',
                    '/images/general/index/corporateIndex.png',
                    '/images/general/index/corporate.png',
                    '/images/general/catalog/1001.png',
                ],
                'modal_description' => 'Commemorative acrylic recognition plaque with a modern and elegant design. It combines layers of acrylic with 2D details and engravings, ideal for anniversaries, corporate recognitions, and special events.',
                'specs' => [
                    ['label' => 'Materials', 'value' => '3mm thick clear acrylic.'],
                    ['label' => 'Dimensions', 'value' => '7.5”w x 10”h.'],
                    ['label' => 'Engraving', 'value' => 'Text, logo, and design with permanent laser engraving.'],
                    ['label' => 'Finish and mounting options', 'value' => 'straight or beveled corners with stainless steel standoffs.'],
                    ['label' => 'Colours', 'value' => 'Clear, Black, White, Gold Mirror, Silver Mirror, and Rose Gold Mirror.'],
                    ['label' => 'Customize it with', 'value' => 'The honoree’s name, your company logo, years of service, anniversaries, or a special message.'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 2002,
                'service_slug' => 'awards-team',
                'reference_code' => '2002',
                'title' => 'Custom Name Tags, Medals & Team Orders',
                'tagline' => 'Consistent batch quality delivered on schedule.',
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
                'gallery' => [
                    '/images/general/index/sports.png',
                    '/images/general/catalog/2001.jpeg',
                    '/images/general/index/corporate.png',
                    '/images/general/index/skuP.JPG',
                ],
                'modal_description' => 'Custom engraved name tags, recognition plaques, trophies, and tournament medals crafted in consistent batches for companies, schools, associations, and sports leagues.',
                'specs' => [
                    ['label' => 'Batch Pricing', 'value' => 'Tailored quotes based on quantity, individual name list, and event delivery date.'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => 'Request Batch Quote',
                'modal_cta_url' => '/views/contact.php',
            ],
            [
                'id' => 3001,
                'service_slug' => 'engraving-gifts',
                'reference_code' => '3001',
                'title' => 'Personalized Tumblers with Laser Engraving',
                'tagline' => 'Permanent branding wrapped around everyday essentials.',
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
                'gallery' => [
                    '/images/general/catalog/3001.jpeg',
                    '/images/general/index/customIndex.png',
                    '/images/general/index/corporate.png',
                    '/images/general/index/laserP.JPG',
                ],
                'modal_description' => 'High-quality stainless steel tumblers with permanent laser engraving. Keeps your drinks hot or cold for hours. Machine wash safe, break-resistant, insulated, and BPA-free.',
                'specs' => [
                    ['label' => 'Materials', 'value' => 'Food-grade stainless steel (double-wall, vacuum insulated)'],
                    ['label' => 'Dimensions', 'value' => '20 oz – Other sizes available upon request'],
                    ['label' => 'Lid', 'value' => 'Leak-proof screw top'],
                    ['label' => 'Finish', 'value' => 'Matte or glossy depending on color'],
                    ['label' => 'Available Colors', 'value' => 'Matte Black, White, Blue, Pink, Mint'],
                    ['label' => 'Personalization Options', 'value' => 'Individual engraving with name, corporate logos, and designs'],
                    ['label' => 'Wholesale Orders', 'value' => 'Available from 3 pieces with special pricing'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 5001,
                'service_slug' => 'engraving-gifts',
                'reference_code' => '5001',
                'title' => 'Personalized Agendas',
                'tagline' => 'Executive stationery tailored to every recipient.',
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
                'gallery' => [
                    '/images/general/catalog/5001.jpeg',
                    '/images/general/index/corporateIndex.png',
                    '/images/general/index/customIndex.png',
                    '/images/general/index/weddingIndex.png',
                ],
                'modal_description' => 'Professional agendas with a synthetic leather cover and permanent laser engraving. The perfect gift for employees, clients, or corporate events — elegant, durable, and designed to impress.',
                'specs' => [
                    ['label' => 'Materials', 'value' => 'PU synthetic leather cover'],
                    ['label' => 'Dimensions', 'value' => '5 3/4"W x 8 1/4"H x 5/8"D – other sizes available'],
                    ['label' => 'Engraving', 'value' => 'Personalization with name, logo, years of service, or special message'],
                    ['label' => 'Available Colors', 'value' => 'Upon request'],
                    ['label' => 'Customization Options', 'value' => 'Logo and text engraving on the cover, individual name engraving for each collaborator, and gold-painted engraving'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 6001,
                'service_slug' => 'engraving-gifts',
                'reference_code' => '6001',
                'title' => 'Custom Acrylic Keychains',
                'tagline' => 'Compact, precision-cut brand keepsakes built for scale.',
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
                'gallery' => [
                    '/images/general/catalog/6001.jpeg',
                    '/images/general/catalog/6002.jpeg',
                    '/images/general/index/customIndex.png',
                    '/images/general/index/skuP.JPG',
                ],
                'modal_description' => 'Precision laser-cut and engraved keychains tailored for tourist souvenirs, brand promotions, school clubs, corporate giveaways, and personalized gifts.',
                'specs' => [
                    ['label' => 'Materials', 'value' => '3 mm cast & mirror acrylic (metal and wood options also available)'],
                    ['label' => 'Finishes', 'value' => 'Clear, frosted, matte black, gold mirror, silver mirror, and custom colour fill'],
                    ['label' => 'Hardware', 'value' => 'Durable metal split ring and clasp'],
                    ['label' => 'Customization Options', 'value' => 'Custom shapes, logos, names, QR codes, and bulk batch orders'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
            [
                'id' => 7001,
                'service_slug' => 'engraving-gifts',
                'reference_code' => '7001',
                'title' => 'Custom NFC Keychains',
                'tagline' => 'Tap-to-connect smart hardware with tailored branding.',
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
                'gallery' => [
                    '/images/general/catalog/7001.jpeg',
                    '/images/general/index/nfc.png',
                    '/images/general/index/qr.JPG',
                    '/images/general/index/corporate.png',
                ],
                'modal_description' => 'Smart keychains with an integrated NFC chip, allowing you to instantly share information by simply tapping the keychain on a smartphone — perfect for websites, digital menus, promotions, contacts, or social media links.',
                'specs' => [
                    ['label' => 'Materials', 'value' => '3 mm premium acrylic'],
                    ['label' => 'Dimensions', 'value' => '2 x 5 in (customizable in size and shape)'],
                    ['label' => 'Technology', 'value' => 'Integrated NFC chip compatible with most smartphones'],
                    ['label' => 'Available Colors', 'value' => 'Black, White, Gold Mirror, Silver Mirror, Rose Gold Mirror, Blue, Red, Green'],
                    ['label' => 'Design', 'value' => 'Laser-cut and engraved with raised details'],
                    ['label' => 'Assembly', 'value' => 'Metal chain and clasp in gold or silver finish'],
                    ['label' => 'NFC Chip Programming', 'value' => 'Link to website or social media, digital menu or promotions, direct contact or reservations'],
                ],
                'primary_cta_label' => '',
                'primary_cta_url' => '',
                'modal_cta_label' => '',
                'modal_cta_url' => '',
            ],
        ];

        return [
            'services' => $services,
            'products' => $products,
            'source' => 'default',
        ];
    }
}

if (!function_exists('plpGetServicesCatalog')) {
    function plpGetServicesCatalog($forceRefresh = false) {
        $forceRefresh = $forceRefresh || isset($_GET['refresh']);
        if (!$forceRefresh && isset($GLOBALS['plpServicesCatalogData']) && is_array($GLOBALS['plpServicesCatalogData'])) {
            return $GLOBALS['plpServicesCatalogData'];
        }

        $ttl = $forceRefresh ? 0 : 60;
        $res = PortalApiClient::getServicesCatalog($ttl);

        if (
            !empty($res['success'])
            && isset($res['data']['data']['services'])
            && is_array($res['data']['data']['services'])
        ) {
            $payload = $res['data']['data'];
            $result = [
                'services' => $payload['services'],
                'products' => is_array($payload['products'] ?? null) ? $payload['products'] : [],
                'source' => 'portal',
            ];
            $GLOBALS['plpServicesCatalogData'] = $result;
            return $result;
        }

        $fallback = plpGetDefaultServicesCatalog();
        $GLOBALS['plpServicesCatalogData'] = $fallback;
        return $fallback;
    }
}
