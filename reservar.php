<?php
$conexion = new mysqli("localhost", "root", "", "restaurante");
if ($conexion->connect_error) {
  die("Error en la conexión: " . $conexion->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Platia Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Roboto+Slab:wght@100;200;300;400;500;600;700;800;900&family=Source+Serif+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Platia
  * Template URL: https://bootstrapmade.com/platia-bootstrap-restaurant-template/
  * Updated: Aug 11 2025 with Bootstrap v5.3.7
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">
<div class="r" role="main">
   <header>  
   
       <div>
         <a href="index.php">
         <img  src="imagenes/logo.png" alt="logotipo del restaurante"  width="200" height="80" ></a>
         </div>
         </div>
         
 </header>
<br><br><br><br>
     <section id="book-a-table" class="book-a-table section light-background">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row">
      <div class="col-12">
        <div class="reservation-container">
          <div class="row g-0">

            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
              <div class="reservation-form-section">
                <div class="form-header text-center">
                  <h3>Reservar Mesa</h3>
                  <p>Completa tus datos y confirma tu reservación.</p>
                </div>

                <!-- FORMULARIO REAL -->
               <form action="guardar_reserva.php" method="POST">

                  <div class="row gy-3">

                    <div class="col-12">
                      <input type="text" name="nombre_cliente" class="form-control"
                      placeholder="Nombre Completo" required>
                    </div>

                    <div class="col-12">
                      <input type="email" name="email" class="form-control"
                      placeholder="Correo electrónico" required>
                    </div>

                    <div class="col-12">
                      <input type="tel" name="telefono" class="form-control"
                      placeholder="Teléfono" required>
                    </div>

                    <div class="col-6">
                      <input type="date" name="fecha_reserva" class="form-control" required>
                    </div>

                    <div class="col-6">
                      <input type="time" name="hora_reserva" class="form-control" required>
                    </div>

                    <div class="col-6">
                      <select name="numero_personas" class="form-select" required>
                        <option value="">Personas</option>
                        <option value="1">1 Persona</option>
                        <option value="2">2 Personas</option>
                        <option value="3">3 Personas</option>
                        <option value="4">4 Personas</option>
                        <option value="5">5 Personas</option>
                        <option value="6">6+ Personas</option>
                      </select>
                    </div>

                    <div class="col-6">
                      <select name="ocasion_especial" class="form-select">
                        <option value="">Ocasión</option>
                        <option value="Cumpleaños">Cumpleaños</option>
                        <option value="Aniversario">Aniversario</option>
                        <option value="Cena de negocios">Cena de negocios</option>
                        <option value="Cita romántica">Cita romántica</option>
                        <option value="Celebración">Celebración</option>
                      </select>
                    </div>

                    <div class="col-12">
                      <textarea class="form-control" name="solicitudes_especiales"
                      rows="3" placeholder="Alergias o solicitudes especiales"></textarea>
                    </div>

                  </div>

                  <button type="submit" class="btn-reserve w-100 mt-3">
                    <i class="bi bi-calendar-check me-2"></i>
                    Reservar Mesa
                  </button>
                </form>
              </div>
            </div>

                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
                  <div class="reservation-info-section">
                    <div class="hero-image">
                      <img src="assets/img/restaurant/showcase-2.webp" alt="Área del restaurante" class="img-fluid">
<div class="overlay-content">
  <h4>Una Experiencia Gastronómica Única</h4>
  <p>Disfruta de un ambiente acogedor y la mejor cocina, preparada con ingredientes frescos y de la más alta calidad.</p>
</div>
</div>

<div class="info-cards">
  <div class="row g-3">

    <!-- Horarios -->
    <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
      <div class="info-card">
        <div class="card-icon">
          <i class="bi bi-clock"></i>
        </div>
        <div class="card-content">
          <h5>Horarios</h5>
          <p>Martes - Jueves: 1:00 PM - 10:00 PM<br>
            Viernes - Sábado: 1:00 PM - 11:00 PM<br>
            Domingo: 1:00 PM - 9:00 PM<br>
            <em>Lunes cerrado</em>
          </p>
        </div>
      </div>
    </div>

    <!-- Ubicación -->
    <div class="col-md-6" data-aos="zoom-in" data-aos-delay="450">
      <div class="info-card">
        <div class="card-icon">
          <i class="bi bi-geo-alt-fill"></i>
        </div>
        <div class="card-content">
          <h5>Ubicación</h5>
          <p>Av. Principal #123, Centro<br>
            Tu Ciudad, México</p>
        </div>
      </div>
    </div>

    <!-- Teléfono -->
    <div class="col-md-6" data-aos="zoom-in" data-aos-delay="500">
      <div class="info-card">
        <div class="card-icon">
          <i class="bi bi-telephone-fill"></i>
        </div>
        <div class="card-content">
          <h5>Reservaciones</h5>
          <p>+52 (000) 123 4567<br>
            <small>Atención de 12:00 PM - 10:00 PM</small>
          </p>
        </div>
      </div>
    </div>

    <!-- Correo -->
    <div class="col-md-6" data-aos="zoom-in" data-aos-delay="550">
      <div class="info-card">
        <div class="card-icon">
          <i class="bi bi-envelope-fill"></i>
        </div>
        <div class="card-content">
          <h5>Correo</h5>
          <p>reservas@restaurante.com<br>
            <small>Responderemos en menos de 24 horas</small>
          </p>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="additional-info" data-aos="fade-up" data-aos-delay="600">
  <div class="info-highlight">
    <span>Te recomendamos reservar con 2 días de anticipación para fines de semana.</span>
  </div>
</div>


              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Book A Table Section -->


  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!--<script src="assets/vendor/php-email-form/validate.js"></script>-->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script >
    /**
* Template Name: Platia
* Template URL: https://bootstrapmade.com/platia-bootstrap-restaurant-template/
* Updated: Aug 11 2025 with Bootstrap v5.3.7
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/

(function() {
  "use strict";

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Preloader
   */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove();
    });
  }

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  scrollTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Init isotope layout and filters
   */
  document.querySelectorAll('.isotope-layout').forEach(function(isotopeItem) {
    let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
    let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
    let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

    let initIsotope;
    imagesLoaded(isotopeItem.querySelector('.isotope-container'), function() {
      initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
        itemSelector: '.isotope-item',
        layoutMode: layout,
        filter: filter,
        sortBy: sort
      });
    });

    isotopeItem.querySelectorAll('.isotope-filters li').forEach(function(filters) {
      filters.addEventListener('click', function() {
        isotopeItem.querySelector('.isotope-filters .filter-active').classList.remove('filter-active');
        this.classList.add('filter-active');
        initIsotope.arrange({
          filter: this.getAttribute('data-filter')
        });
        if (typeof aosInit === 'function') {
          aosInit();
        }
      }, false);
    });

  });

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });

  /**
   * Correct scrolling position upon page load for URLs containing hash links.
   */
  window.addEventListener('load', function(e) {
    if (window.location.hash) {
      if (document.querySelector(window.location.hash)) {
        setTimeout(() => {
          let section = document.querySelector(window.location.hash);
          let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
          window.scrollTo({
            top: section.offsetTop - parseInt(scrollMarginTop),
            behavior: 'smooth'
          });
        }, 100);
      }
    }
  });

  /**
   * Navmenu Scrollspy
   */
  let navmenulinks = document.querySelectorAll('.navmenu a');

  function navmenuScrollspy() {
    navmenulinks.forEach(navmenulink => {
      if (!navmenulink.hash) return;
      let section = document.querySelector(navmenulink.hash);
      if (!section) return;
      let position = window.scrollY + 200;
      if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
        document.querySelectorAll('.navmenu a.active').forEach(link => link.classList.remove('active'));
        navmenulink.classList.add('active');
      } else {
        navmenulink.classList.remove('active');
      }
    })
  }
  window.addEventListener('load', navmenuScrollspy);
  document.addEventListener('scroll', navmenuScrollspy);

})();
  </script>

</body>

</html>
