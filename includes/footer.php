<footer class="bg-black text-light pt-5 pb-3">
  <div class="container">
    <div class="row">

      <!-- Columna 1 -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="fw-bold"></h5>
        <img src="<?php echo BASE_URL; ?>/images/logo/logo.png" alt="Company Logo" class="mb-3"
          style="max-width: 150px;">
        <p class="small">
          Creative engraving and design studio in Prince Edward Island, Canada.
          We create unique personalized products with premium finishes.
        </p>
      </div>

      <!-- Columna 2 -->
      <div class="col-lg-2 col-md-3 mb-4">
        <h6 class="fw-bold">Company</h6>
        <ul class="list-unstyled">
          <li><a href="<?php echo BASE_URL; ?>/index.php" class="text-light text-decoration-none">Home</a></li>
          <li><a href="<?php echo (BASE_URL ?: ''); ?>/store" class="text-light text-decoration-none">Store</a></li>
          <li><a href="<?php echo BASE_URL; ?>/views/about.php" class="text-light text-decoration-none">About Us</a>
          </li>
          <li><a href="<?php echo BASE_URL; ?>/views/contact.php" class="text-light text-decoration-none">Contact</a>
          </li>
          <li><a href="<?php echo BASE_URL; ?>/views/services.php" class="text-light text-decoration-none">Services</a>
          </li>
          <li><a href="<?php echo (BASE_URL ?: ''); ?>/custom-plaques" class="text-light text-decoration-none">Custom House Numbers</a>
          </li>
          <li><a href="<?php echo BASE_URL; ?>/views/blog.php" class="text-light text-decoration-none">Blog</a>
          </li>
          <li><a href="<?php echo BASE_URL; ?>/views/faqs.php" class="text-light text-decoration-none">FAQ</a></li>
          <li><a href="<?php echo BASE_URL; ?>/views/copyright.php"
              class="text-light text-decoration-none">Copyright</a></li>
        </ul>
      </div>

      <!-- Columna 3 -->
      <div class="col-lg-2 col-md-3 mb-4">
        <h6 class="fw-bold">Services</h6>
        <ul class="list-unstyled">
          <li><a href="<?php echo BASE_URL; ?>/views/catalog.php?category=business-signs" class="text-light text-decoration-none">Business Signs &amp; Displays</a></li>
          <li><a href="<?php echo BASE_URL; ?>/views/catalog.php?category=house-numbers" class="text-light text-decoration-none">House Numbers &amp; Property Signs</a></li>
          <li><a href="<?php echo BASE_URL; ?>/views/catalog.php?category=awards-team" class="text-light text-decoration-none">Awards, Name Tags &amp; Team Orders</a></li>
          <li><a href="<?php echo BASE_URL; ?>/views/catalog.php?category=engraving-gifts" class="text-light text-decoration-none">Engraving &amp; Personalized Gifts</a></li>
        </ul>
      </div>

      <!-- Columna 4 -->
      <div class="col-lg-2 col-md-6 mb-4">
        <h6 class="fw-bold">Contact</h6>
        <p class="small mb-1">📍
          <?php echo COMPANY_FULL_ADDRESS; ?>
        </p>
        <p class="small mb-1">📞
          <?php echo COMPANY_PHONE; ?>
        </p>
        <p class="small mb-1">✉️
          <?php echo COMPANY_EMAIL; ?>
        </p>
        <p class="small mb-1">⏰ Mon - Fri: 7am - 6pm</p>
        <p class="small ">Sat: 7am - 2pm, Sun: Closed.</p>
        <div>
          <a href="<?php echo SOCIAL_FACEBOOK; ?>" class="text-light me-2"><i class="bi bi-facebook"></i></a>
          <a href="<?php echo SOCIAL_INSTAGRAM; ?>" class="text-light me-2"><i class="bi bi-instagram"></i></a>
          <a href="<?php echo SOCIAL_TIKTOK; ?>" class="text-light"><i class="bi bi-tiktok"></i></a>
        </div>
      </div>

      <!-- Columna 5: Subscription -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h6 class="fw-bold">Newsletter</h6>
        <p class="small ">Subscribe to receive updates, access to exclusive deals, and more.</p>
        <form id="subscribe-form" class="mt-3">
          <div class="input-group">
            <input type="email" name="email" class="form-control bg-dark text-light border-secondary" placeholder="Your email address" required style="font-size: 0.85rem;">
            <button class="btn btn-outline-light" type="submit" style="font-size: 0.85rem;">Subscribe</button>
          </div>
        </form>
      </div>

    </div>

    <!-- Payment Methods by Helcim -->
    <div class="footer-payment-bar mt-3 pt-4 pb-3 border-top border-secondary border-opacity-25">
      <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2 text-center text-lg-start">
          <span class="payment-shield-icon d-inline-flex align-items-center justify-content-center rounded-circle">
            <i class="bi bi-shield-lock-fill"></i>
          </span>
          <div>
            <span class="small fw-semibold text-white d-block">We Accept All Payment Methods</span>
            <span class="text-white-50" style="font-size: 0.78rem;">
              Securely processed by <strong class="text-gold">Helcim</strong> — Credit, Debit, Interac &amp; Digital Wallets
            </span>
          </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
          <span class="payment-badge" title="Visa"><i class="fab fa-cc-visa me-1"></i>Visa</span>
          <span class="payment-badge" title="Mastercard"><i class="fab fa-cc-mastercard me-1"></i>Mastercard</span>
          <span class="payment-badge" title="American Express"><i class="fab fa-cc-amex me-1"></i>Amex</span>
          <span class="payment-badge" title="Discover"><i class="fab fa-cc-discover me-1"></i>Discover</span>
          <span class="payment-badge" title="Apple Pay"><i class="fab fa-apple-pay me-1"></i>Apple Pay</span>
          <span class="payment-badge" title="Google Pay"><i class="fab fa-google-pay me-1"></i>Google Pay</span>
          <span class="payment-badge" title="Interac &amp; Debit"><i class="bi bi-credit-card-2-front me-1"></i>Interac / Debit</span>
          <span class="payment-badge payment-badge-helcim" title="Powered by Helcim">
            <i class="bi bi-patch-check-fill me-1"></i>Helcim
          </span>
        </div>
      </div>
    </div>

    <!-- Barra inferior -->
    <div class="text-center mt-2 border-top border-secondary border-opacity-25 pt-3">
      <p class="small mb-0">
        © <?php echo date("Y"); ?>
        <?php echo COMPANY_NAME; ?> | All rights reserved
      </p>
      <a href="<?php echo BASE_URL; ?>/views/privacy.php" class="text-light text-decoration-none small me-2">Privacy
        Policy</a> |
      <a href="<?php echo BASE_URL; ?>/views/termsAndConditions.php"
        class="text-light text-decoration-none small ms-2">Terms and
        Conditions</a>
    </div>
    <!--POU TECH LOGO -->
    <div class="text-end">
      <p class="mb-0 py-0" style="font-size: 0.75rem; color: #6c757d;">
        Made with
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-heart-fill"
          viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
        </svg>
        by <a class="text-secondary fw-bold" href="https://poutechnologies.com" target="_blank">Pou Technologies</a>.
        Version 1.0.3
      </p>
    </div>
  </div>
</footer>



<!-- Bundle JS (Bootstrap y Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

<!-- Otras librerías (como three.js) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<!-- Cookies -->
<script src="../style/js/cookies.js"> </script>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);

    // Verifica el estado del formulario
    const formStatus = urlParams.get('form_status');

    switch (formStatus) {
      case 'success':
        Swal.fire({
          title: "Message Sent!",
          text: "Thank you for reaching out. We will get back to you soon.",
          icon: "success"
        });
        break;

      case 'error':
        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: "Something went wrong!",
          footer: '<a href="pages/faqs.html">Why do I have this issue?</a>'
        });
        break;

      case 'missing':
        Swal.fire({
          title: "Are there any fields left unfilled?",
          text: "Please fill in all required fields before submitting.",
          icon: "warning",
          confirmButtonText: "OK"
        });
        break;

      case 'captcha_error':
        Swal.fire({
          title: "Captcha Not Verified",
          text: "Please complete the captcha verification before submitting.",
          icon: "warning",
          confirmButtonText: "OK"
        });
        break;

      default:
        // Maneja estados desconocidos o faltantes (opcional)
        console.warn("No valid form_status provided.");
        break;
    }

    // Handle newsletter subscription
    const subscribeForm = document.getElementById('subscribe-form');
    if (subscribeForm) {
      subscribeForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const emailInput = subscribeForm.querySelector('input[name="email"]');
        const submitBtn = subscribeForm.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.textContent;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';

        const formData = new FormData(subscribeForm);

        fetch('<?php echo BASE_URL; ?>/includes/subscribe.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            Swal.fire({
              title: "Subscribed!",
              text: data.message,
              icon: "success",
              confirmButtonColor: "#3085d6"
            });
            subscribeForm.reset();
          } else {
            Swal.fire({
              title: "Error",
              text: data.message,
              icon: "error",
              confirmButtonColor: "#d33"
            });
          }
        })
        .catch(error => {
          console.error('Error:', error);
          Swal.fire({
            title: "Oops...",
            text: "Something went wrong. Please try again later.",
            icon: "error"
          });
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        });
      });
    }
  });





  // Verifica si el usuario ya cerró el aviso
  function checkTestBanner() {
    return localStorage.getItem('testBannerClosed') === 'true';
  }

  // Muestra el banner si no se ha cerrado
  function showTestBanner() {
    const banner = document.getElementById('test-banner');
    if (banner && !checkTestBanner()) {
      banner.style.display = 'block';
    }
  }

  // Cierra el banner y guarda la preferencia
  const closeTestBannerBtn = document.getElementById('close-test-banner');
  if (closeTestBannerBtn) {
    closeTestBannerBtn.addEventListener('click', function () {
      const banner = document.getElementById('test-banner');
      if (banner) banner.style.display = 'none';
      localStorage.setItem('testBannerClosed', 'true');
    });
  }

  // Sincronizar contador del carrito de compras
  function initCartCount() {
    const savedCount = localStorage.getItem('cart_count') || '0';
    const badge = document.getElementById('cart-count');
    if (badge) {
      badge.textContent = savedCount;
    }
  }

  window.updateCartCount = function(count) {
    localStorage.setItem('cart_count', count);
    const badge = document.getElementById('cart-count');
    if (badge) {
      badge.textContent = count;
    }
  };

  // Focus en input al abrir modal de búsqueda
  const searchModal = document.getElementById('searchModal');
  if (searchModal) {
    searchModal.addEventListener('shown.bs.modal', function () {
      const searchInput = searchModal.querySelector('input[name="q"]');
      if (searchInput) searchInput.focus();
    });
  }

  // Permitir clic en el enlace principal About en Desktop
  const aboutDropdown = document.getElementById('aboutDropdown');
  if (aboutDropdown) {
    aboutDropdown.addEventListener('click', function (e) {
      if (window.innerWidth >= 992) {
        window.location.href = this.getAttribute('href');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    showTestBanner();
    initCartCount();
  });


</script>

<?php
require_once __DIR__ . '/PortalApiClient.php';
PortalApiClient::loadEnv();
$trackerApiKey = getenv('CLIENT_PORTAL_API_KEY') ?: ($_ENV['CLIENT_PORTAL_API_KEY'] ?? 'pt_a5c5a9b8b5e5b8ab6938d4d7205b42531cc66ab79c18654ddf2c60854a7515af');
if (!empty($trackerApiKey)):
?>
<!-- Pou Analytics Tracker -->
<script src="https://poutechnologies.com/js/pou-tracker.js" data-key="<?php echo htmlspecialchars($trackerApiKey); ?>"></script>
<?php endif; ?>

</body>

</html>