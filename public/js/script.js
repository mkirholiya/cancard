/******/ (() => { // webpackBootstrap
/*!***************************************!*\
  !*** ./resources/assets/js/script.js ***!
  \***************************************/
$(document).ready(function () {
  $('.best-selling > div').click(function () {
    $('#featured-product img').attr('src', $(this).find('img').attr('src'));
    $('#featured-product h5').text($(this).find('h6').text());
    $('#featured-product p').text($(this).find('p').text());
  }); // Smooth scrolling for navigation links
  // $('a[href^="#"]').on('click', function(event) {
  //   var target = $(this.getAttribute('href'));
  //   if (target.length) {
  //     event.preventDefault();
  //     $('html, body').stop().animate({
  //       scrollTop: target.offset().top - 80
  //     }, 1000);
  //   }
  // });
  // Navbar background change on scroll

  $(window).scroll(function () {
    if ($(this).scrollTop() > 50) {
      $('.navbar').addClass('navbar-scrolled');
    } else {
      $('.navbar').removeClass('navbar-scrolled');
    }
  }); // Add scrolled class styles

  $('<style>').prop('type', 'text/css').html("\n      .navbar-scrolled {\n        background-color: rgba(255, 255, 255, 0.95) !important;\n        backdrop-filter: blur(10px);\n        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);\n      }\n    ").appendTo('head'); // Intersection Observer for animations

  var observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, observerOptions); // Add animation classes to elements

  $('.about-section .row > div:first-child').addClass('slide-in-left');
  $('.about-section .row > div:last-child').addClass('slide-in-right');
  $('.stats-section .stat-item').addClass('fade-in');
  $('.product-card').addClass('fade-in');
  $('.solution-item').addClass('fade-in');
  $('.testimonial-card').addClass('fade-in');
  $('.industry-card').addClass('fade-in'); // Observe elements for animation

  document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right').forEach(function (el) {
    observer.observe(el);
  }); // Form submission

  $('.contact-form').on('submit', function (e) {
    var _this = this;

    e.preventDefault(); // Get form data

    var formData = {
      name: $(this).find('input[placeholder="Your Name"]').val(),
      email: $(this).find('input[placeholder="Your Email"]').val(),
      subject: $(this).find('input[placeholder="Subject"]').val(),
      message: $(this).find('textarea').val()
    }; // Simple validation

    if (!formData.name || !formData.email || !formData.subject || !formData.message) {
      alert('Please fill in all fields.');
      return;
    } // Email validation


    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(formData.email)) {
      alert('Please enter a valid email address.');
      return;
    } // Simulate form submission


    var submitBtn = $(this).find('button[type="submit"]');
    var originalText = submitBtn.text();
    submitBtn.text('Sending...').prop('disabled', true);
    setTimeout(function () {
      alert('Thank you for your message! We will get back to you soon.');

      _this.reset();

      submitBtn.text(originalText).prop('disabled', false);
    }, 2000);
  }); // Product card hover effects

  $('.product-card').hover(function () {
    $(this).find('img').css('transform', 'scale(1.05)');
  }, function () {
    $(this).find('img').css('transform', 'scale(1)');
  }); // Industry card hover effects

  $('.industry-card').hover(function () {
    $(this).find('img').css('transform', 'scale(1.1)');
    $(this).find('.industry-overlay').css('background', 'linear-gradient(transparent, rgba(0, 0, 0, 0.9))');
  }, function () {
    $(this).find('img').css('transform', 'scale(1)');
    $(this).find('.industry-overlay').css('background', 'linear-gradient(transparent, rgba(0, 0, 0, 0.8))');
  }); // Add CSS transitions for hover effects

  $('<style>').prop('type', 'text/css').html("\n      .product-card img,\n      .industry-card img {\n        transition: transform 0.3s ease;\n      }\n\n      .industry-overlay {\n        transition: background 0.3s ease;\n      }\n    ").appendTo('head'); // Mobile menu improvements

  $('.navbar-toggler').click(function () {
    setTimeout(function () {
      if ($('.navbar-collapse').hasClass('show')) {
        $('body').addClass('menu-open');
      } else {
        $('body').removeClass('menu-open');
      }
    }, 100);
  }); // Close mobile menu when clicking on a link

  $('.navbar-nav .nav-link').click(function () {
    if ($(window).width() < 992) {
      $('.navbar-collapse').collapse('hide');
      $('body').removeClass('menu-open');
    }
  }); // Add mobile menu styles

  $('<style>').prop('type', 'text/css').html("\n      @media (max-width: 991px) {\n        .menu-open {\n          overflow: hidden;\n        }\n\n        .navbar-collapse {\n          background: rgba(255, 255, 255, 0.98);\n          backdrop-filter: blur(10px);\n          margin-top: 1rem;\n          border-radius: 10px;\n          padding: 1rem;\n          box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);\n        }\n\n        .navbar-nav .nav-item {\n          margin: 0.5rem 0;\n        }\n\n        .navbar-nav .nav-link {\n          padding: 0.75rem 1rem;\n          border-radius: 5px;\n          transition: all 0.3s ease;\n        }\n\n        .navbar-nav .nav-link:hover {\n          background-color: rgba(0, 102, 204, 0.1);\n        }\n      }\n    ").appendTo('head'); // Lazy loading for images

  if ('IntersectionObserver' in window) {
    var imageObserver = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var img = entry.target;
          img.src = img.dataset.src || img.src;
          img.classList.remove('lazy');
          imageObserver.unobserve(img);
        }
      });
    });
    document.querySelectorAll('img[data-src]').forEach(function (img) {
      imageObserver.observe(img);
    });
  } // Back to top button


  var backToTop = $('<button class="back-to-top bg-primary" title="Back to Top"><i class="icon-chevron-up"></i></button>');
  $('body').append(backToTop);
  $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
      backToTop.addClass('show');
    } else {
      backToTop.removeClass('show');
    }
  });
  backToTop.click(function () {
    $('html, body').animate({
      scrollTop: 0
    }, 600);
  }); // Add back to top styles

  $('<style>').prop('type', 'text/css').html("\n      .back-to-top {\n        position: fixed;\n        bottom: 30px;\n        right: 30px;\n        width: 50px;\n        height: 50px;\n        background: var(--primary-color);\n        color: white;\n        border: none;\n        border-radius: 50%;\n        cursor: pointer;\n        opacity: 0;\n        visibility: hidden;\n        transition: all 0.3s ease;\n        z-index: 1000;\n        box-shadow: 0 4px 12px rgba(0, 102, 204, 0.3);\n      }\n\n      .back-to-top.show {\n        opacity: 1;\n        visibility: visible;\n      }\n\n      .back-to-top:hover {\n        background: var(--secondary-color);\n        transform: translateY(-2px);\n        box-shadow: 0 6px 16px rgba(0, 102, 204, 0.4);\n      }\n\n      @media (max-width: 768px) {\n        .back-to-top {\n          bottom: 20px;\n          right: 20px;\n          width: 45px;\n          height: 45px;\n        }\n      }\n    ").appendTo('head'); // Initialize Swiper for Testimonials

  if (typeof Swiper !== 'undefined') {
    var testimonialsContainer = document.querySelector('.testimonials-swiper');
    if (testimonialsContainer) {
      var testimonialsSlidesCount = testimonialsContainer.querySelectorAll('.swiper-slide').length;
      if (testimonialsSlidesCount > 1) {
        var testimonialsSwiper = new Swiper('.testimonials-swiper', {
          slidesPerView: 1,
          spaceBetween: 30,
          loop: testimonialsSlidesCount > 4,
          watchOverflow: true,
          autoplay: testimonialsSlidesCount > 4 ? {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
          } : false,
          pagination: {
            el: '.swiper-paginationx',
            clickable: true,
            dynamicBullets: true
          },
          navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
          },
          breakpoints: {
            640: {
              slidesPerView: 2,
              spaceBetween: 20
            },
            768: {
              slidesPerView: 3,
              spaceBetween: 30
            },
            1024: {
              slidesPerView: 4,
              spaceBetween: 30
            }
          }
        });
      } else {
        var nextEl = testimonialsContainer.querySelector('.swiper-button-next') || document.querySelector('.swiper-button-next');
        var prevEl = testimonialsContainer.querySelector('.swiper-button-prev') || document.querySelector('.swiper-button-prev');
        var pagEl = testimonialsContainer.querySelector('.swiper-paginationx') || document.querySelector('.swiper-paginationx') || testimonialsContainer.querySelector('.swiper-pagination') || document.querySelector('.swiper-pagination');
        if (nextEl) nextEl.style.display = 'none';
        if (prevEl) prevEl.style.display = 'none';
        if (pagEl) pagEl.style.display = 'none';
      }
    }
  }

  function openDrawer() {
    $('#mobileDrawer').addClass('open');
    $('#drawerOverlay').addClass('show');
    $('body').addClass('drawer-open');
  }

  function closeDrawer() {
    $('#mobileDrawer').removeClass('open');
    $('#drawerOverlay').removeClass('show');
    $('body').removeClass('drawer-open');
  }

  $('#mobileMenuToggle').on('click', function (e) {
    e.preventDefault();

    if ($('#mobileDrawer').hasClass('open')) {
      closeDrawer();
    } else {
      openDrawer();
    }
  });
  $('#drawerClose, #drawerOverlay').on('click', function () {
    closeDrawer();
  });
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
      closeDrawer();
    }
  });
  $('#mobileSearchToggle').on('click', function (e) {
    e.preventDefault();
    $('#mobileSearch').collapse('toggle');
    var expanded = $('#mobileSearch').hasClass('show');
    $(this).attr('aria-expanded', expanded);
  }); // Mobile drawer: submenu accordion

  $('.mobile-drawer').on('click', '.has-submenu > a', function (e) {
    e.preventDefault();
    var $li = $(this).closest('.has-submenu');
    var $submenu = $li.find('> .submenu'); // Close siblings

    $li.siblings('.has-submenu.open').removeClass('open').find('> .submenu').slideUp(150); // Toggle current

    $li.toggleClass('open');
    $submenu.stop(true, true).slideToggle(150);
  }); // Desktop hover menu - simplified

  $('.navbar-nav .nav-item.dropdown').hover(function () {
    $(this).find('> .dropdown-menu').stop(true, true).fadeIn(200);
  }, function () {
    $(this).find('> .dropdown-menu').stop(true, true).fadeOut(200);
  }); // Desktop submenu hover

  $('.dropdown-submenu').hover(function () {
    $(this).find('> .dropdown-menu').stop(true, true).fadeIn(200);
  }, function () {
    $(this).find('> .dropdown-menu').stop(true, true).fadeOut(200);
  });
  window.Swaltoastr = Swal.mixin({
    toast: true,
    position: 'bottom-start',
    showConfirmButton: false,
    timer: 3000,
    padding: '12px 16px',
    customClass: {
      container: 'no-margin-toast'
    },
    background: 'rgba(255,255,255,0.98)',
    didOpen: function didOpen(toast) {
      toast.addEventListener('mouseenter', Swal.stopTimer);
      toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
  });
  window.toastr = {
    show: function show(type, text) {
      return Swaltoastr.fire({
        icon: type,
        html: "<h6 style=\"margin:0px\">".concat(text, "</h6>")
      });
    },
    success: function success(text) {
      this.show('success', text);
    },
    error: function error(text) {
      this.show('error', text);
    },
    warning: function warning(text) {
      this.show('warning', text);
    },
    info: function info(text) {
      this.show('info', text);
    }
  };
});
/******/ })()
;