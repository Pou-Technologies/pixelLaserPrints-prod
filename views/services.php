<!-- Header -->
<?php
$pageTitle = "Pixel Laser Prints - Services"; // Define el título de la página
include '../includes/header.php';
?>


<!-- Hero -->
<section class="heroServices d-flex align-items-center" style="min-height: 100vh;">
  <div class="container text-white">
    <div class="row">
      <div class="col-md-10 col-lg-8 mx-auto text-center">
        <!-- Centramos el texto y el contenedor,mx-auto para centrar o no-->
        <!-- <h3 class="hero-subtitle text-black">Need it now?</h3> -->
        <h1 class="hero-title text-white">Services</h1>
        <p class="hero-subtitle text-white">Products Designed for Impact</p>
        <!-- Centramos los botones -->
        <!-- <div class="d-flex justify-content-center gap-3 flex-wrap"> 
                    <a href="/views/contact.php" class="btn btn-primary btn-lg text-white">Request a Delivery</a>

                </div> -->
      </div>
    </div>
  </div>
</section>



<!-- Section 1: Minimalist Service Categories -->
<section class="py-5 bg-white">
  <div class="container py-4" style="max-width: 1140px;">
    <div class="text-center mx-auto mb-5" style="max-width: 640px;">
      <span class="text-uppercase text-muted fw-semibold d-block mb-2" style="font-size: 0.72rem; letter-spacing: 0.16em;">What We Offer</span>
      <h2 class="fw-bold text-black mb-2">Tailored Solutions for Businesses, Homes &amp; Events</h2>
      <p class="text-secondary small mb-0">Select a category below to explore ready-to-order options or request a custom quote.</p>
    </div>

    <div class="row g-4">
      <!-- 1. Business Signs & Displays -->
      <div class="col-12 col-md-6">
        <div class="service-min-card">
          <div class="service-min-top">
            <span class="service-min-icon"><i class="bi bi-shop-window" aria-hidden="true"></i></span>
            <span class="service-min-index">01</span>
          </div>
          <h3 class="service-min-title">Business Signs &amp; Displays</h3>
          <p class="service-min-subtitle">Section, checkout, pickup, and counter signage.</p>
          <p class="service-min-desc">
            Custom visual branding for your storefront and interior, including vinyl store hours, wall logos, 3D lettering, LED signs, vehicle graphics, and vertical display rentals.
          </p>
          <div class="service-min-footer mt-auto">
            <p class="service-min-note">Indoor signage packages available, plus custom quotes for storefronts and installations.</p>
            <div class="service-min-actions">
              <a href="<?php echo BASE_URL; ?>/views/catalog.php?category=business-signs" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold btn-sm">
                View Signs &amp; Displays <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. House Numbers & Property Signs -->
      <div class="col-12 col-md-6">
        <div class="service-min-card">
          <div class="service-min-top">
            <span class="service-min-icon"><i class="bi bi-house-door" aria-hidden="true"></i></span>
            <span class="service-min-index">02</span>
          </div>
          <h3 class="service-min-title">House Numbers &amp; Property Signs</h3>
          <p class="service-min-subtitle">Exterior house numbers in four standard sizes, high-contrast plaques, and replacements.</p>
          <p class="service-min-desc">
            Clean, durable address signage built for curb appeal and visibility, with custom finishes and reflective options suited to your location.
          </p>
          <div class="service-min-footer mt-auto">
            <p class="service-min-note">Browse finished examples or choose your own size, finish, and mounting style.</p>
            <div class="service-min-actions">
              <a href="<?php echo (BASE_URL ?: ''); ?>/custom-plaques" class="btn btn-gold rounded-pill px-4 py-2 fw-semibold btn-sm">
                Design Your Own
              </a>
              <a href="<?php echo BASE_URL; ?>/views/catalog.php?category=house-numbers" class="btn btn-link text-dark text-decoration-none fw-semibold px-2 py-2 btn-sm">
                View Examples <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Awards, Name Tags & Team Orders -->
      <div class="col-12 col-md-6">
        <div class="service-min-card">
          <div class="service-min-top">
            <span class="service-min-icon"><i class="bi bi-trophy" aria-hidden="true"></i></span>
            <span class="service-min-index">03</span>
          </div>
          <h3 class="service-min-title">Awards, Name Tags &amp; Team Orders</h3>
          <p class="service-min-subtitle">Recognition plaques, trophies, medals, and custom name tags.</p>
          <p class="service-min-desc">
            Streamlined group orders for corporate events, schools, associations, and sports teams&mdash;crafted with consistent quality and delivered on schedule.
          </p>
          <div class="service-min-footer mt-auto">
            <p class="service-min-note">Batch pricing available based on quantity, name list, and delivery date.</p>
            <div class="service-min-actions">
              <a href="<?php echo BASE_URL; ?>/views/catalog.php?category=awards-team" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold btn-sm">
                View Awards &amp; Name Tags <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Engraving & Personalized Gifts -->
      <div class="col-12 col-md-6">
        <div class="service-min-card">
          <div class="service-min-top">
            <span class="service-min-icon"><i class="bi bi-gift" aria-hidden="true"></i></span>
            <span class="service-min-index">04</span>
          </div>
          <h3 class="service-min-title">Engraving &amp; Personalized Gifts</h3>
          <p class="service-min-subtitle">Precision engraving on tumblers, notebooks, keychains, and customer-supplied items.</p>
          <p class="service-min-desc">
            Thoughtful customization for every occasion, including metal and NFC business cards, corporate gifts, wedding pieces, and personal keepsakes.
          </p>
          <div class="service-min-footer mt-auto">
            <p class="service-min-note">Browse ready-to-engrave items or bring your own for custom engraving.</p>
            <div class="service-min-actions">
              <a href="<?php echo BASE_URL; ?>/views/catalog.php?category=engraving-gifts" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold btn-sm">
                Explore Engraved Gifts <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Section 2 -->

<section class="section-wrapper bg-black text-white text-center position-relative">
  <div class="container">
    <h2 class="display-4 fw-bold">Every Detail, Perfected</h2>
    <p class="lead text-white mt-3">
      We use advanced CO₂ and diode laser technology to craft products that combine precision, durability, and beauty.
      It’s not just design, it’s an experience.
    </p>

    <!-- Imagen con overlay -->
    <div class="position-relative d-inline-block">
      <img src="<?php echo BASE_URL; ?>/images/general/index/laserP.JPG" alt="Laser Technology"
        class="img-fluid mt-4 rounded">

      <!-- Punto rojo láser -->
      <div class="laser-dot"></div>
    </div>
  </div>
</section>

<style>
  .laser-dot {
    position: absolute;
    bottom: 30%;
    /* ajusta la posición vertical */
    left: 50%;
    /* ajusta la posición horizontal */
    width: 14px;
    height: 14px;
    background-color: red;
    border-radius: 50%;
    box-shadow: 0 0 10px 4px rgba(255, 0, 0, 0.6);
    animation: pulse 1.2s infinite;
  }

  /* Animación del láser */
  @keyframes pulse {
    0% {
      transform: scale(1);
      opacity: 1;
    }

    50% {
      transform: scale(1.5);
      opacity: 0.6;
    }

    100% {
      transform: scale(1);
      opacity: 1;
    }
  }
</style>



<!-- Section -->

<section class="section-wrapper bg-white text-center">
  <div class="container">
    <h2 class="display-4 fw-bold mb-5">How It Works</h2>
    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm rounded">
          <div class="mb-3">
            <i class="bi bi-lightbulb-fill" style="font-size: 2.5rem; color: #daa520;"></i>
          </div>
          <h3 class="fw-bold">1. Share Your Idea</h3>
          <p class="text-muted">Tell us your vision, big or small.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm rounded">
          <div class="mb-3">
            <i class="bi bi-pencil-square " style="font-size: 2.5rem; color: #daa520;"></i>
          </div>
          <h3 class="fw-bold">2. We Design</h3>
          <p class="text-muted">Our team crafts modern, premium concepts.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-4">
        <div class="p-4 h-100 shadow-sm rounded">
          <div class="mb-3">
            <i class="bi bi-gear-fill " style="font-size: 2.5rem; color: #daa520;"></i>
          </div>
          <h3 class="fw-bold">3. We Create</h3>
          <p class="text-muted">Delivered with precision and care, ready to impress.</p>
        </div>
      </div>

    </div>
  </div>
</section>



<section class="section-wrapper bg-light text-center">
  <div class="container">
    <h2 class="display-5 fw-bold">Ready to Create Something Unique?</h2>
    <p class="lead text-muted mb-4">Let’s transform your ideas into extraordinary designs.</p>
    <a href="<?php echo BASE_URL; ?>/views/contact.php" class="btn btn-gold btn-lg rounded-pill">Get Started</a>
  </div>
</section>






<!-- Modal -->

<div class="modal fade" id="customSignageModal" tabindex="-1" aria-labelledby="customSignageModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="customSignageModalLabel">Custom Signage</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Imagen dentro del modal -->
        <img src="<?php echo BASE_URL; ?>/images/general/index/corporate.png" alt="Custom Signage Detail"
          class="img-fluid rounded mb-3">
        <p>Our custom signage is designed with precision and style, using modern laser technology. Perfect for
          businesses, weddings, or personalized gifts.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Corporate Gifts Modal -->
<div class="modal fade" id="giftsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Corporate Gifts</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Our premium corporate gifts are designed to leave a lasting impression. From personalized drinkware to unique
          engraved sets, every item blends professionalism with creativity.</p>
      </div>
    </div>
  </div>
</div>

<!-- Wedding Decor Modal -->
<div class="modal fade" id="weddingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Wedding Decor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>We bring elegance and personality to your special day with custom décor designed to capture your love story.
          From engraved signs to unique centerpieces, every detail is tailored for you.</p>
      </div>
    </div>
  </div>
</div>

<!-- Trophies Modal -->
<div class="modal fade" id="trophiesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Trophies & Awards</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Celebrate milestones and achievements with personalized trophies and awards. Each design is crafted with
          precision and premium finishes to honor every success in style.</p>
      </div>
    </div>
  </div>
</div>









<!-- Footer -->
<?php
include '../includes/footer.php';
?>