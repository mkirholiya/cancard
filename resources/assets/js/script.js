$(document).ready(function () {
    $('.best-selling > div').click(function () {
        $('#featured-product img').attr('src', $(this).find('img').attr('src'));
        $('#featured-product h5').text($(this).find('h6').text());
        $('#featured-product p').text($(this).find('p').text());
    });
    // Smooth scrolling for navigation links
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
    });

    // Add scrolled class styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
      .navbar-scrolled {
        background-color: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      }
    `)
        .appendTo('head');

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Add animation classes to elements
    $('.about-section .row > div:first-child').addClass('slide-in-left');
    $('.about-section .row > div:last-child').addClass('slide-in-right');
    $('.stats-section .stat-item').addClass('fade-in');
    $('.product-card').addClass('fade-in');
    $('.solution-item').addClass('fade-in');
    $('.testimonial-card').addClass('fade-in');
    $('.industry-card').addClass('fade-in');

    // Observe elements for animation
    document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right').forEach(el => {
        observer.observe(el);
    });

    // Form submission
    $('.contact-form').on('submit', function (e) {
        e.preventDefault();

        // Get form data
        const formData = {
            name: $(this).find('input[placeholder="Your Name"]').val(),
            email: $(this).find('input[placeholder="Your Email"]').val(),
            subject: $(this).find('input[placeholder="Subject"]').val(),
            message: $(this).find('textarea').val()
        };

        // Simple validation
        if (!formData.name || !formData.email || !formData.subject || !formData.message) {
            alert('Please fill in all fields.');
            return;
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(formData.email)) {
            alert('Please enter a valid email address.');
            return;
        }

        // Simulate form submission
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();

        submitBtn.text('Sending...').prop('disabled', true);

        setTimeout(() => {
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
            submitBtn.text(originalText).prop('disabled', false);
        }, 2000);
    });

    // Product card hover effects
    $('.product-card').hover(
        function () {
            $(this).find('img').css('transform', 'scale(1.05)');
        },
        function () {
            $(this).find('img').css('transform', 'scale(1)');
        }
    );

    // Industry card hover effects
    $('.industry-card').hover(
        function () {
            $(this).find('img').css('transform', 'scale(1.1)');
            $(this).find('.industry-overlay').css('background', 'linear-gradient(transparent, rgba(0, 0, 0, 0.9))');
        },
        function () {
            $(this).find('img').css('transform', 'scale(1)');
            $(this).find('.industry-overlay').css('background', 'linear-gradient(transparent, rgba(0, 0, 0, 0.8))');
        }
    );

    // Add CSS transitions for hover effects
    $('<style>')
        .prop('type', 'text/css')
        .html(`
      .product-card img,
      .industry-card img {
        transition: transform 0.3s ease;
      }

      .industry-overlay {
        transition: background 0.3s ease;
      }
    `)
        .appendTo('head');

    // Mobile menu improvements
    $('.navbar-toggler').click(function () {
        setTimeout(() => {
            if ($('.navbar-collapse').hasClass('show')) {
                $('body').addClass('menu-open');
            } else {
                $('body').removeClass('menu-open');
            }
        }, 100);
    });

    // Close mobile menu when clicking on a link
    $('.navbar-nav .nav-link').click(function () {
        if ($(window).width() < 992) {
            $('.navbar-collapse').collapse('hide');
            $('body').removeClass('menu-open');
        }
    });

    // Add mobile menu styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
      @media (max-width: 991px) {
        .menu-open {
          overflow: hidden;
        }

        .navbar-collapse {
          background: rgba(255, 255, 255, 0.98);
          backdrop-filter: blur(10px);
          margin-top: 1rem;
          border-radius: 10px;
          padding: 1rem;
          box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-nav .nav-item {
          margin: 0.5rem 0;
        }

        .navbar-nav .nav-link {
          padding: 0.75rem 1rem;
          border-radius: 5px;
          transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
          background-color: rgba(0, 102, 204, 0.1);
        }
      }
    `)
        .appendTo('head');

    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Back to top button
    const backToTop = $('<button class="back-to-top bg-primary" title="Back to Top"><i class="icon-chevron-up"></i></button>');
    $('body').append(backToTop);

    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            backToTop.addClass('show');
        } else {
            backToTop.removeClass('show');
        }
    });

    backToTop.click(function () {
        $('html, body').animate({ scrollTop: 0 }, 600);
    });

    // Add back to top styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
      .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0, 102, 204, 0.3);
      }

      .back-to-top.show {
        opacity: 1;
        visibility: visible;
      }

      .back-to-top:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 102, 204, 0.4);
      }

      @media (max-width: 768px) {
        .back-to-top {
          bottom: 20px;
          right: 20px;
          width: 45px;
          height: 45px;
        }
      }
    `)
        .appendTo('head');

    // Initialize Swiper for Testimonials
    if (typeof Swiper !== 'undefined') {
        const testimonialsContainer = document.querySelector('.testimonials-swiper');
        if (testimonialsContainer) {
            const testimonialsSlidesCount = testimonialsContainer.querySelectorAll('.swiper-slide').length;
            if (testimonialsSlidesCount > 1) {
                const testimonialsSwiper = new Swiper('.testimonials-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: testimonialsSlidesCount > 4,
                    watchOverflow: true,
                    autoplay: testimonialsSlidesCount > 4 ? {
                        delay: 5000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    } : false,
                    pagination: {
                        el: '.swiper-paginationx',
                        clickable: true,
                        dynamicBullets: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        768: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                        },
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 30,
                        },
                    },
                });
            } else {
                const nextEl = testimonialsContainer.querySelector('.swiper-button-next') || document.querySelector('.swiper-button-next');
                const prevEl = testimonialsContainer.querySelector('.swiper-button-prev') || document.querySelector('.swiper-button-prev');
                const pagEl = testimonialsContainer.querySelector('.swiper-paginationx') || document.querySelector('.swiper-paginationx') || testimonialsContainer.querySelector('.swiper-pagination') || document.querySelector('.swiper-pagination');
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
        const expanded = $('#mobileSearch').hasClass('show');
        $(this).attr('aria-expanded', expanded);
    });

    // Mobile drawer: submenu accordion
    $('.mobile-drawer').on('click', '.has-submenu > a', function (e) {
        e.preventDefault();
        const $li = $(this).closest('.has-submenu');
        const $submenu = $li.find('> .submenu');

        // Close siblings
        $li.siblings('.has-submenu.open').removeClass('open').find('> .submenu').slideUp(150);

        // Toggle current
        $li.toggleClass('open');
        $submenu.stop(true, true).slideToggle(150);
    });

    // Desktop hover menu - simplified
    $('.navbar-nav .nav-item.dropdown').hover(
        function() {
            $(this).find('> .dropdown-menu').stop(true, true).fadeIn(200);
        },
        function() {
            $(this).find('> .dropdown-menu').stop(true, true).fadeOut(200);
        }
    );

    // Desktop submenu hover
    $('.dropdown-submenu').hover(
        function() {
            $(this).find('> .dropdown-menu').stop(true, true).fadeIn(200);
        },
        function() {
            $(this).find('> .dropdown-menu').stop(true, true).fadeOut(200);
        }
    );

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
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        },
    });

    window.toastr = {
        show: (type, text) => Swaltoastr.fire({
            icon: type,
            html: `<h6 style="margin:0px">${text}</h6>`
        }),
        success: function(text) { this.show('success', text); },
        error: function(text) { this.show('error', text); },
        warning: function(text) { this.show('warning', text); },
        info: function(text) { this.show('info', text); }
    };
});
