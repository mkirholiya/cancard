@extends('layouts.frontend')
@section('title', 'Cancard | AI-Driven Healthcare, Industrial & IoT Solutions')

@section('metakeywords', '')

@section('description', 'We are the CANCARD INC. We have been providing customers with superior quality Metal tag and plate embossers, Plastic card embossers, Label printers, ID printers, card solutions, Tags, Patient id wristbands, medication carts, procedure carts, computer workstation, multi-factor authentication, and expert consulting since 1989. If you need consultation on a project, wonderfully printed ID cards, printer, embossers, carts, tags,  you have come to the right place.')

@push('styles')
<style>
/* ==========================================================================
   1024x768 Specific Overrides for Homepage
   Strictly scoped to 1024 resolution (992px to 1024px).
   Other resolutions (>1024px and <992px) are completely unaffected.
   ========================================================================== */
@media (min-width: 992px) and (max-width: 1024px) {
  /* Global Container adjustment on 1024x768 for balanced spacing */
  .container {
    max-width: 980px !important;
  }

  /* Hero Section */
  .hero-margin {
    margin-top: 80px !important;
  }
  .hero-title {
    font-size: 38px !important;
    line-height: 1.25 !important;
  }
  .hero-subtitle {
    font-size: 15px !important;
    line-height: 1.5 !important;
  }
  .hero-buttons .hero-btn {
    min-width: 170px !important;
    font-size: 13.5px !important;
    padding: 9px 16px !important;
  }

  /* About Section */
  .about-section .md-pl-5 {
    padding-left: 1.5rem !important;
  }
  .about-section .section-title {
    font-size: 26px !important;
  }
  .about-section p {
    font-size: 14px !important;
    line-height: 1.6 !important;
  }

  /* Stats Section & Flags */
  .flags .col-2 {
    padding-left: 4px !important;
    padding-right: 4px !important;
  }
  .flags span {
    font-size: 12px !important;
  }
  .flags img {
    width: 20px !important;
    height: 15px !important;
  }

  /* Advaa Health / Strategic Alliances */
  .styled-tab-content {
    padding: 28px 20px !important;
    margin-top: 24px !important;
  }
  .styled-tab-content .brand-logo {
    max-width: 220px !important;
    height: auto !important;
  }
  .styled-tab-content .main-paragraph {
    font-size: 14px !important;
    line-height: 1.6 !important;
  }
  .our-businesses-section .card {
    border-radius: 12px !important;
  }
  .our-businesses-section .card .px-4 {
    padding-left: 0.85rem !important;
    padding-right: 0.85rem !important;
  }
  .our-businesses-section .card .py-3 {
    padding-top: 1.25rem !important;
    padding-bottom: 1.25rem !important;
  }
  .our-businesses-section .card-icon {
    margin-bottom: 10px !important;
  }
  .our-businesses-section .card-icon img {
    width: 44px !important;
    height: 44px !important;
  }
  .our-businesses-section .card-icon span {
    width: 40px !important;
    height: 40px !important;
    font-size: 18px !important;
    padding: 7px !important;
  }
  .our-businesses-section .card-title {
    font-size: 0.95rem !important;
    line-height: 1.35 !important;
    min-height: 42px;
  }
  .our-businesses-section .card-text {
    font-size: 12.5px !important;
    line-height: 1.45 !important;
  }
  .our-businesses-section .read-more {
    font-size: 13px !important;
  }
  .advaa-health-swiper .swiper-button-next,
  .zuna-qms-swiper .swiper-button-next {
    right: -8px !important;
  }
  .advaa-health-swiper .swiper-button-prev,
  .zuna-qms-swiper .swiper-button-prev {
    left: -8px !important;
  }

  /* Healthcare & Industrial Products Sections */
  .healthcare-section .section-title {
    font-size: 26px !important;
  }
  .healthcare-section p {
    font-size: 14px !important;
  }
  .product-features.grid-2 {
    gap: 0.25rem !important;
  }
  .product-features li {
    font-size: 12.5px !important;
    line-height: 1.35 !important;
    padding: 0.35rem 0 0.35rem 1.6rem !important;
  }
  .product-features li i {
    font-size: 14px !important;
  }

  /* Best Selling Products */
  .products-section .section-title {
    font-size: 26px !important;
  }
  .products-section .col-md-5 {
    padding-right: 10px !important;
  }
  .products-section .col-md-7 {
    padding-left: 10px !important;
  }
  .products-list {
    padding: 12px !important;
    max-height: 400px !important;
  }
  .product-list-item {
    padding: 10px 12px !important;
    margin-bottom: 8px !important;
  }
  .product-thumbnail {
    width: 52px !important;
    height: 52px !important;
    padding: 4px !important;
  }
  .product-name {
    font-size: 12.5px !important;
    line-height: 1.3 !important;
  }
  .product-category {
    font-size: 10px !important;
    margin-bottom: 2px !important;
  }
  .featured-product-container {
    padding: 20px !important;
    gap: 16px !important;
    min-height: 400px !important;
  }
  .featured-product-image {
    padding: 16px !important;
  }
  .featured-badge {
    font-size: 9px !important;
    padding: 3px 10px !important;
    margin-bottom: 8px !important;
  }
  .featured-category {
    font-size: 11px !important;
    margin-bottom: 4px !important;
  }
  .featured-name {
    font-size: 17px !important;
    line-height: 1.3 !important;
  }
  #featured-link {
    padding: 6px 16px !important;
    font-size: 13px !important;
    margin-top: 10px !important;
  }

  /* Recent Blogs Section - Fixed Squeezed Layout */
  .blogs-section .section-title {
    font-size: 26px !important;
  }
  .blog-card.featured-blog .blog-content {
    padding: 14px !important;
  }
  .blog-card.featured-blog .blog-title {
    font-size: 16px !important;
    line-height: 1.35 !important;
    margin-bottom: 8px !important;
  }
  .blog-card.featured-blog .blog-excerpt {
    font-size: 13px !important;
    line-height: 1.45 !important;
  }

  .blog-list {
    gap: 0.75rem !important;
  }
  .blog-card-small {
    margin-bottom: 0.65rem !important;
  }
  .blog-link-small {
    display: flex !important;
    align-items: center !important;
    height: 100% !important;
  }
  .blog-image-small {
    flex-shrink: 0 !important;
    padding-left: 10px !important;
  }
  .blog-image-small img {
    width: 130px !important;
    height: 98px !important;
    border-radius: 8px !important;
    object-fit: cover !important;
    display: block !important;
  }
  .blog-content-small {
    padding: 10px 14px !important;
    flex: 1 !important;
    max-width: calc(100% - 140px) !important;
  }
  .blog-date {
    font-size: 11.5px !important;
    margin-bottom: 3px !important;
  }
  .blog-title-small {
    font-size: 13px !important;
    line-height: 1.35 !important;
    margin-bottom: 4px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
  }
  .blog-excerpt-small {
    font-size: 12px !important;
    line-height: 1.4 !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
  }

  /* Customer Reviews / Testimonials */
  .reviews-clean-card {
    padding: 20px !important;
  }
  .review-text-clean {
    font-size: 13px !important;
    line-height: 1.5 !important;
  }

  /* Customer Logos */
  .customer-logo-container {
    height: 90px !important;
    padding: 12px !important;
  }
  .customer-logo {
    max-height: 55px !important;
  }
}
</style>
@endpush

@section('content')
<main role="main">
<!-- Hero Section -->
<section class="hero-section position-relative" role="banner">
  @if(isset($sliders) && $sliders->count() > 0)
    <div class="swiper home-hero-swiper">
      <div class="swiper-wrapper">
        @foreach($sliders as $sliderIndex => $slider)
          <div class="swiper-slide home-hero-slide">
            <div class="home-hero-slide__media" aria-hidden="true">
              <picture>
                <source media="(min-width: 768px)" srcset="{{ Storage::disk()->url($slider->desktop_image) }}">
                @if(!empty($slider->mobile_image))
                  <source media="(max-width: 767px)" srcset="{{ Storage::disk()->url($slider->mobile_image) }}">
                @endif
                <img src="{{ Storage::disk()->url($slider->desktop_image) }}"
                  alt="{{ $slider->image_alt_text ?: $slider->title }}"
                  class="home-hero-slide__img"
                  fetchpriority="{{ $sliderIndex === 0 ? 'high' : 'auto' }}"
                  decoding="async"
                  width="1920"
                  height="1080">
              </picture>
            </div>
            <div class="container home-hero-slide__content">
              <div class="row">
                <div class="col-md-8 offset-md-2 text-center hero-margin px-3">
                  <h1 class="hero-title mb-0">{{ $slider->title }}</h1>
                  @if(!empty($slider->subtitle))
                    <p class="hero-subtitle px-md-4">{{ $slider->subtitle }}</p>
                  @endif
                  @if(!empty($slider->button_text) || !empty($slider->secondary_button_text))
                    <div class="hero-buttons pt-3">
                      @if(!empty($slider->button_text) && !empty($slider->button_link))
                        <a href="{{ $slider->button_link }}" class="hero-btn btn pr-5 mx-2 mb-3 shadow-sm border-white hero-btn--white text-white">{{ $slider->button_text }}</a>
                      @endif
                      @if(!empty($slider->secondary_button_text) && !empty($slider->secondary_button_link))
                        <a href="{{ $slider->secondary_button_link }}" class="hero-btn btn pr-5 mx-2 mb-3 shadow-sm btn-outline-light hero-btn--blue bg-white text-blue-600">{{ $slider->secondary_button_text }}</a>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if($sliders->count() > 1)
        <div class="home-hero-pagination position-absolute px-5" style="z-index: 10;"></div>
      @endif
    </div>
  @endif
</section>

<!-- About Section -->
<section id="about" class="about-section py-4" role="region" aria-labelledby="about-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <picture>
          <source media="(min-width: 768px)" srcset="assets/images/team.webp" width="540" height="402">
          <source media="(max-width: 767px)" srcset="assets/images/team-sm.webp" width="400" height="298">
          <img src="assets/images/team.webp" alt="Team Meeting" class="img-fluid shadow" width="540" height="402">
        </picture>
      </div>
      <div class="col-lg-6 md-pl-5">
        <h2 id="about-heading" class="section-title">About Cancard Inc.</h2>
        <p class="text-primary poppins-font bold py-3">
          Every story starts with a spark — and ours began in 1989, when we launched as Canadian Card Systems Inc., a small start-up dedicated to making identification simple, secure, and reliable.
        </p>
        <p>
          Over the years, our expertise has expanded to include medication management, procedure carts, secure identification, mobile ID solutions, access management software, and metal and plastic embossing systems.
        </p>
        <a href="{{ route('aboutus') }}" class="btn btn-primary mt-4 rounded-pill">Know more Cancard <i class="icon-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-3" role="region" aria-labelledby="stats-heading">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-10 offset-md-1 px-4">
        <h2 id="stats-heading" class="sr-only">Company Statistics</h2>
        <div class="row">
          <div class="col-4">
            <div class="stat-item">
              <h3 class="text-danger poppins-font bold h1 mb-0"><span class="stat-number">37</span><span>+</span></h3>
              <p class="stat-label">Years of Experience</p>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-item">
              <h3 class="text-danger poppins-font bold h1 mb-0"><span class="stat-number">500</span><span>+</span></h3>
              <p class="stat-label">B2B Customers</p>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-item">
              <h3 class="text-danger poppins-font bold h1 mb-0"><span class="stat-number">5</span><span>+</span></h3>
              <p class="stat-label">Countries</p>
            </div>
          </div>
          <div class="col-md-12">
            <!-- country chips -->
            <div class="row flags pt-3 justify-content-center">
              <div class="col-2 px-1">
                <img src="assets/images/flags/canada.webp" alt="Canada flag" width="24" height="18" />
                <span>Canada</span>
              </div>
              <div class="col-2 px-1">
                <img src="assets/images/flags/usa.webp" alt="USA flag" width="24" height="18" />
                <span>USA</span>
              </div>
              <div class="col-2 px-1">
                <img src="assets/images/flags/mexico.webp" alt="Mexico flag" width="24" height="18" />
                <span>Mexico</span>
              </div>
              <div class="col-2 px-1">
                <img src="assets/images/flags/india.webp" alt="India flag" width="24" height="18" />
                <span>India</span>
              </div>
              <div class="col-2 px-1">
                <img src="assets/images/flags/uae.webp" alt="UAE flag" width="24" height="18" />
                <span>UAE</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="our-businesses-section py-4" role="region" aria-labelledby="businesses-heading">
  <div class="container">
    <div class="text-center">
      <h2 id="businesses-heading" class="font-weight-bold sr-only">Our Strategic Alliances & Businesses</h2>

      <!-- Tabs -->
      <ul class="nav nav-tabs justify-content-center" id="businessTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="advaa-tab" data-toggle="tab" data-target="#advaa" type="button" role="tab" aria-controls="advaa" aria-selected="true">
                Advaa Health
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" id="cancard-tab" data-toggle="tab" data-target="#cancard" type="button" role="tab" aria-controls="cancard" aria-selected="false">
                Zuna QMS
            </button>
        </li>
      </ul>
    </div>

    <!-- Tab Content -->
    <div class="tab-content styled-tab-content mt-4" id="businessTabsContent">
      <!-- Advaa Health Tab -->
      <div class="tab-pane fade show active" id="advaa" role="tabpanel" aria-labelledby="advaa-tab">
        <!-- Advaa Health Content - Top Section -->
        <div class="row mb-4">
          <div class="col-md-12">
            <img src="assets/images/advaa-health.webp" alt="Advaa Health Logo" class="brand-logo" width="270" height="69">
            <p class="main-paragraph">
              Advaa Health is founded with a mission to help small, independent physician practices overcome technology hurdles, so clinicians can do what they are passionate about, patient care. Patients expect clinics to offer latest communication and digital health tools that makes visits more efficient while providing them more control over the care decisions.
            </p>
            <p class="expandable-paragraph d-none d-md-block">
              Advaa Health has developed a single, integrated solution that offer (almost all) the technologies that physicians needs in single, cost effective and integrated software. Our goal is to level the playing field for physicians in terms of their access to clinical and marketing technologies and improve quality of care irrespective of practice type, location and financial strength.
            </p>
            <div class="d-md-none">
                <a href="#" class="read-more-toggle" data-target="advaa">Read More</a>
            </div>
            <a target="_blank" href="https://advaahealth.com/" class="btn btn-primary rounded-pill my-4">Know more Advaa Health <img
                src="assets/images/icons/icon-link-out.svg" alt="icon-link-out" width="16" height="16"></a>
          </div>
        </div>

        <!-- Service Cards - Bottom Section -->
        <div class="swiper advaa-health-swiper mt-4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3"><img src="assets/images/icons/icon-users.png" alt="icon-users" width="56" height="56"></div>
                  <h3 class="card-title">Direct Primary <br />Care EHR</h3>
                  <p class="card-text">Provide high quality, and efficient care with virtual care tools specially designed for Concierge practice...</p>
                  <a target="_blank" href="https://advaahealth.com/direct-primary-care-software/" class="read-more">DPC Care</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3"><img src="assets/images/icons/icon-patient.png" alt="icon-patient" width="56" height="56">
                  </div>
                  <h3 class="card-title">Remote Patient <br />Monitoring</h3>
                  <p class="card-text">Advaa Health's RPM solution empowers providers to track patients' vital signs in real-time, enabling...</p>
                  <a target="_blank" href="https://advaahealth.com/remote-patient-monitoring/" class="read-more">Patient Monitoring</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3"><img src="assets/images/icons/icon-heart.png" alt="icon-heart" width="56" height="56"></div>
                  <h3 class="card-title">Chronic Care <br />Management</h3>
                  <p class="card-text">Proactive, personalized care for patients with multiple chronic conditions—designed to improve...</p>
                  <a target="_blank" href="https://advaahealth.com/chronic-care-management/" class="read-more">Care Management</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3"><img src="assets/images/icons/icon-doc.png" alt="icon-brain" width="56" height="56"></div>
                  <h3 class="card-title">Behavioral Health - Collaborative Care</h3>
                  <p class="card-text">Empowering Primary Care with Seamless Behavioral Health Support for Whole-Person Care...</p>
                  <a target="_blank" href="https://advaahealth.com/behavioral-health-integration/" class="read-more">Behavioral Health</a>
                </div>
              </div>
            </div>
          </div>
          <!-- Navigation buttons -->
          <div class="swiper-button-next advaa-next"></div>
          <div class="swiper-button-prev advaa-prev"></div>
        </div>
      </div>

      <div class="tab-pane fade" id="cancard" role="tabpanel" aria-labelledby="cancard-tab">
        <!-- Zuna QMS Content - Top Section -->
        <div class="row mb-4">
          <div class="col-md-12">
            <img src="assets/images/Zuna-Logo.webp" alt="Advaa Health Logo" class="brand-logo" width="140" height="45">
            <p class="main-paragraph">Transform how your business manages queues with AI-powered solutions that enhance productivity, shorten wait times, and delight customers across industries.</p>
            <p class="expandable-paragraph d-none d-md-block">
              Our smart queue management solutions help businesses streamline operations and enhance customer experiences across every industry. By intelligently managing wait times and resources, we enable smoother, more efficient service. The result: happier customers, optimized workflows, and measurable operational improvements.
            </p>
            <div class="d-md-none">
                <a href="#" class="read-more-toggle" data-target="zuna">Read More</a>
            </div>
            <a target="_blank" href="https://zunaqms.com/" class="btn btn-primary rounded-pill my-4">
                Know more Zuna
                <img src="assets/images/icons/icon-link-out.svg" alt="icon-link-out" width="16" height="16">
            </a>
          </div>
        </div>

        <!-- Service Cards - Bottom Section -->
        <div class="swiper zuna-qms-swiper mt-4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3">
                      <span>
                          <i class="fa-solid icon-users-gear"></i>
                      </span>
                  </div>
                  <h3 class="card-title">Queue System</h3>
                  <p class="card-text">Powered by smart digital tokens and real-time analytics, our system transforms efficiency, delivers insights, and ensures exceptional customer experiences.</p>
                  <a target="_blank" href="https://zunaqms.com/queue-management-system/" class="read-more">Queue System</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3">
                      <span>
                          <i class="fa-solid icon-mobile-screen"></i>
                      </span>
                  </div>
                  <h3 class="card-title">Virtual Queuing</h3>
                  <p class="card-text">Enable mobile check-ins and instant notifications to revolutionize waiting, offering your customers smarter, faster, and fully connected journeys.</p>
                  <a target="_blank" href="https://zunaqms.com/virtual-queuing-solution/" class="read-more">Virtual Queue</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3">
                      <span>
                          <i class="fa-solid icon-bell"></i>
                      </span>
                  </div>
                  <h3 class="card-title">Mobile App</h3>
                  <p class="card-text">Transform waiting into an effortless experience with digital tokens, real-time alerts, and smart queue tracking directly on user devices.</p>
                  <a target="_blank" href="https://zunaqms.com/mobile-queuing-app/" class="read-more">Mobile App</a>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="card d-flex justify-content-center align-items-center text-center h-100">
                <div class="px-4 py-3">
                  <div class="card-icon mb-3">
                      <span>
                          <i class="fa-solid icon-chart-line"></i>
                      </span>
                  </div>
                  <h3 class="card-title">Reports & Analytics</h3>
                  <p class="card-text">Data-driven analytics support informed decisions and continuous improvement, ensuring customer flow is not just managed, but consistently optimized.</p>
                  <a target="_blank" href="https://zunaqms.com/self-service-kiosk/" class="read-more">Analytics</a>
                </div>
              </div>
            </div>
          </div>
          <!-- Navigation buttons -->
          <div class="swiper-button-next zuna-next"></div>
          <div class="swiper-button-prev zuna-prev"></div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Healthcare Section -->
<section class="healthcare-section py-5 position-relative" role="region" aria-labelledby="healthcare-heading">

  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <h2 id="healthcare-heading" class="section-title font-weight-bold">Healthcare Products</h2>
        <p>Cancard is a market-leading provider of a broad portfolio of innovative products, including medication and procedure carts, patient wrist bands, patient ID systems, healthcare label printers, and many more.</p>
        <!-- two columns grid -->
        <ul class="product-features grid-2 mb-4">
          <li> <i class="icon-check-circle"></i> Digital Health - Telemedicine</li>
          <li> <i class="icon-check-circle"></i> Medication Management</li>
          <li> <i class="icon-check-circle"></i> Patient IDs</li>
          <li> <i class="icon-check-circle"></i> Wrist Bands</li>
          <li> <i class="icon-check-circle"></i> Procedure Carts</li>
          <li> <i class="icon-check-circle"></i> Computer Workstations</li>
        </ul>
        <a href="{{ route('applicationdetail', 'healthcare') }}" class="btn btn-primary rounded-pill mb-4">See all healthcare products <i class="icon-arrow-right"></i></a>
      </div>
      <div class="col-lg-6">
        <picture>
          <source media="(min-width: 768px)" srcset="assets/images/products-healthcare.webp" width="561" height="375">
          <source media="(max-width: 767px)" srcset="assets/images/products-healthcare-sm.webp" width="400" height="267">
          <img src="assets/images/products-healthcare.webp" alt="Healthcare Equipment" class="img-fluid rounded-md shadow" width="561" height="375">
        </picture>
      </div>
    </div>
  </div>

  <!-- Added spacing here -->
  <div class="container mt-5">
    <div class="row">
      <div class="col-lg-6">
        <picture>
          <source media="(min-width: 768px)" srcset="assets/images/products-industrial.webp" width="561" height="375">
          <source media="(max-width: 767px)" srcset="assets/images/products-industrial-sm.webp" width="400" height="267">
          <img src="assets/images/products-industrial.webp" alt="Industrial Equipment" class="img-fluid rounded-md shadow mb-4" width="561" height="375">
        </picture>
      </div>
      <div class="col-lg-6">
        <h2 id="industrial-heading" class="section-title font-weight-bold">Industrial Products</h2>
        <p>Cancard is a leading provider of metal marking, identification, and traceability systems used in heavy industrial, steel construction, and manufacturing applications. We offer a complete portfolio of metal tag embossers, laser marking printers, and metal tags to meet every unique need of our customers. </p>
        <ul class="product-features grid-2 mb-4">
          <li> <i class="icon-check-circle"></i> Metal Tag Embossers</li>
          <li> <i class="icon-check-circle"></i> Laser Marking</li>
          <li> <i class="icon-check-circle"></i> Label Printers</li>
          <li> <i class="icon-check-circle"></i> Metal Tags</li>
          <li> <i class="icon-check-circle"></i> Access Management</li>
          <li> <i class="icon-check-circle"></i> Photo ID Cards</li>
        </ul>
        <a href="{{ route('applicationdetail', 'industrial') }}" class="btn btn-primary rounded-pill">See all industrial products <i class="icon-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <img src="assets/images/ornament.png" alt="ornament" class="ornament position-absolute top-0 start-0 mt-2 ml-2">
  <img src="assets/images/ornament.png" alt="ornament"
    class="ornament position-absolute bottom-0 end-0 rotate-90 mb-n4 mr-5">
</section>

<section class="products-section py-5" role="region" aria-labelledby="products-heading">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h2 id="products-heading" class="section-title">Best Selling Products</h2>
      </div>
      <div class="col-md-6 text-right">
        <a href="{{ route('allproductscategory') }}" class="btn btn-outline-primary btn-sm mt-4">View All <i class="icon-arrow-right"></i></a href="{{ route('allproductscategory') }}">
      </div>
    </div>
    <div class="row">
      <!-- Left: Product List -->
      <div class="col-md-5 products-list best-selling">
        @foreach($topproducts as $index => $product)
          @php
            $imgtitle = $product->productimagealttext ?: ($product->metatitle ?: $product->productname);
            $imagePath = Storage::disk()->exists("uploads/product-thumbnail/{$product->productimage}") && $product->productimage
              ? Storage::disk()->url("uploads/product-thumbnail/{$product->productimage}")
              : Storage::disk()->url("uploads/product/{$product->productimage}");

            $category = $headersubcategories->firstWhere('id', $product->catids)
                      ?: $headercategories->firstWhere('id', $product->catids);
            $categoryName = $category ? ucfirst(strtolower($category->name)) : '';
          @endphp

          <div class="product-list-item {{ $index === 0 ? 'active' : '' }}"
               data-product-index="{{ $index }}"
               data-product-name="{{ $product->productname }}"
               data-product-category="{{ $categoryName ?: 'Featured' }}"
               data-product-image="{{ Storage::disk()->url('uploads/product-thumbnail/'.$product->productimage) }}"
               data-product-alt="{{ $imgtitle }}"
               data-product-url="{{ route('productdetail', $product->slug) }}">
            <div class="product-info">
              <span class="product-category">{{ $categoryName }}</span>
              <p class="product-name">{{ Str::limit($product->productname, 38, '...') }}</p>
            </div>
            <div class="product-thumbnail">
              <img src="{{ $imagePath }}" alt="{{ $imgtitle }}" width="300" height="300">
            </div>
            <div class="hover-indicator">
              <i class="icon-chevron-right"></i>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Right: Featured Product -->
      <div class="col-md-7">
        @php
          $featured = $topproducts[0] ?? null;
          $featuredCategory = $featured
            ? ($headersubcategories->firstWhere('id', $featured->catids)
              ?? $headercategories->firstWhere('id', $featured->catids))
            : null;
        @endphp

        @if($featured)
          <div class="featured-product-container" id="featured-product">
            <div class="featured-product-image">
              <img id="featured-img" src="{{ Storage::disk()->url('uploads/product-thumbnail/'.$featured->productimage) }}" class="img-fluid" alt="{{ $featured->productimagealttext ?: 'Featured Product' }}" width="300" height="300">
            </div>
            <div class="featured-product-details">
              <span class="featured-badge">Featured Product</span>
              <h3 id="featured-category" class="featured-category mb-0">{{ $featuredCategory->name ?? 'Featured' }}</h3>
              <p id="featured-name" class="featured-name">{{ $featured->productname }}</p>
              <a id="featured-link" href="{{ route('productdetail', $featured->slug) }}" class="btn btn-primary px-4 py-2 mt-3 rounded-pill">
                View Product <i class="icon-arrow-right ml-2"></i>
              </a>
            </div>
          </div>
        @endif
      </div>
    </div>

  </div>
</section>

@if($reviews && $reviews->count() > 0)
<!-- Customer Reviews Section -->
<section class="reviews-section py-5 bg-light" role="region" aria-labelledby="reviews-heading">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <h2 id="reviews-heading" class="section-title">Customer Reviews</h2>
        <p class="text-muted">What our customers say about our products and services</p>
      </div>
    </div>

    <div class="reviews-clean-slider mt-4">
      <div class="swiper reviews-clean-swiper">
        <div class="swiper-wrapper">
          @foreach($reviews as $key => $review)
            <div class="swiper-slide">
              <div class="review-clean-card">
                <div class="review-clean-content">
                  <div class="review-stars">
                    @for($i = 1; $i <= 5; $i++)
                      <i class="icon-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                  </div>
                  <p class="review-text-clean">{!! $review->review_text !!}</p>
                </div>

                <div class="review-clean-author">
                  <div class="author-info-clean">
                    <h6 class="author-name-clean">{{ $review->customer_name }}</h6>
                    <span class="review-badge">Verified Customer</span>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Navigation -->
      <div class="reviews-clean-nav">
        <div class="nav-arrow-clean nav-prev-clean">
          <i class="icon-chevron-left"></i>
        </div>
        <div class="nav-arrow-clean nav-next-clean">
          <i class="icon-chevron-right"></i>
        </div>
      </div>

      <!-- Dots -->
      <div class="reviews-clean-dots"></div>
    </div>
  </div>
</section>
@endif



<!-- Industries We Serve -->
{{-- <section class="industries-section py-5">
  <div class="container">
    <h2 class="section-title text-center text-white mb-5">Industries We Serve</h2>
    <div class="row">
      <!-- Healthcare -->
      <div class="col-md-6 mb-4">
        <div class="industry-card-new p-3">
          <img src="assets/images/industries-1.png" alt="Healthcare 3" class="img-fluid">
          <div class="industry-content">
            <h5 class="industry-title">Healthcare</h5>
            <p class="industry-description">Healthcare organizations rely on Decontamination, Tracking, and Identity
              solutions offered by Cancard Inc.</p>
          </div>
        </div>
      </div>

      <!-- Education -->
      <div class="col-md-6 mb-4">
        <div class="industry-card-new p-3">
          <img src="assets/images/industries-2.png" alt="Education 3" class="img-fluid">
          <div class="industry-content">
            <h5 class="industry-title">Education</h5>
            <p class="industry-description">Colleges or universities can easily implement identity systems that perform
              basic identity management.</p>
          </div>
        </div>
      </div>

      <!-- Government -->
      <div class="col-md-6 mb-4">
        <div class="industry-card-new p-3">
          <img src="assets/images/industries-3.png" alt="Government 3" class="img-fluid">
          <div class="industry-content">
            <h5 class="industry-title">Government</h5>
            <p class="industry-description">Government agencies and departments value the quality and security Cancard's
              identification solutions provide.</p>
          </div>
        </div>
      </div>

      <!-- Industrial Goods -->
      <div class="col-md-6 mb-4">
        <div class="industry-card-new p-3">
          <img src="assets/images/industries-4.png" alt="Industrial 3" class="img-fluid">
          <div class="industry-content">
            <h5 class="industry-title">Industrial Goods</h5>
            <p class="industry-description">Solving challenging metal marking, tracking and identifying needs for
              manufacturing and industrial customers.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> --}}

<!-- our solutions section -->
{{-- <section class="solutions-section py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center mb-5">Our Solutions</h2>

    <!-- Tabs Navigation -->
    <div class="d-flex justify-content-center mb-5">
      <ul class="nav nav-pills nav-fill nav-tabs rounded-pill" id="solutionsTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="industrial-tab" data-toggle="pill" data-target="#industrial" type="button" role="tab" aria-controls="industrial" aria-selected="false">Industrial</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="healthcare-tab" data-toggle="pill" data-target="#healthcare" type="button" role="tab" aria-controls="healthcare" aria-selected="false">Healthcare</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="iot-tab" data-toggle="pill" data-target="#iot" type="button" role="tab" aria-controls="iot" aria-selected="true">IoT</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="carepod-tab" data-toggle="pill" data-target="#carepod" type="button" role="tab" aria-controls="carepod" aria-selected="false">CarePod</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="saas-tab" data-toggle="pill" data-target="#saas" type="button" role="tab" aria-controls="saas" aria-selected="false">SAAS</button>
        </li>

      </ul>
    </div>

    <!-- Tabs Content -->
    <div class="tab-content" id="solutionsTabsContent">
      <!-- Industrial Tab -->
      <div class="tab-pane fade" id="industrial" role="tabpanel" aria-labelledby="industrial-tab">
        <ul class="solution-list">
          <li><i class="icon-check-circle"></i>Metal Tag and Plate Embossing</li>
          <li><i class="icon-check-circle"></i>Plastic Card Embossers</li>
          <li><i class="icon-check-circle"></i>Label Printer</li>
          <li><i class="icon-check-circle"></i>Identification Card Printers</li>
          <li><i class="icon-check-circle"></i>Id Card Consumables</li>
          <li><i class="icon-check-circle"></i>Prox Cards and Credentials</li>
        </ul>
      </div>

      <!-- Healthcare Tab -->
      <div class="tab-pane fade" id="healthcare" role="tabpanel" aria-labelledby="healthcare-tab">
        <ul class="solution-list">
          <li><i class="icon-check-circle"></i> AI Powered Population Health Management Solution</li>
          <li><i class="icon-check-circle"></i> Medication Carts</li>
          <li><i class="icon-check-circle"></i> Procedure Carts</li>
          <li><i class="icon-check-circle"></i> Computer Workstation</li>
          <li><i class="icon-check-circle"></i> Identification Card Printers</li>
          <li><i class="icon-check-circle"></i> ID Card Consumables</li>
          <li><i class="icon-check-circle"></i> Prox Cards and Credentials</li>
          <li><i class="icon-check-circle"></i> Patient ID Wristbands</li>
          <li><i class="icon-check-circle"></i> RTLS Technology</li>
        </ul>
      </div>

      <!-- IoT Tab (Active) -->
      <div class="tab-pane fade show active" id="iot" role="tabpanel" aria-labelledby="iot-tab">
        <div class="row">
          <div class="col-md-3 mb-4">
            <div class="solution-card">
              <h6 class="solution-card-title">Remote Patient Monitoring (RPM)</h6>
              <ul class="solution-list">
                <li><i class="icon-check-circle"></i> Smart Wearables</li>
                <li><i class="icon-check-circle"></i> Smart Glucose Monitors</li>
                <li><i class="icon-check-circle"></i> Smart Blood Pressure Monitors</li>
                <li><i class="icon-check-circle"></i> Smart Thermometers</li>
                <li><i class="icon-check-circle"></i> Pulse Oximeters</li>
                <li><i class="icon-check-circle"></i> ECG/EKG Monitors</li>
                <li><i class="icon-check-circle"></i> Smart Inhalers</li>
                <li><i class="icon-check-circle"></i> Continuous Temperature Monitors</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="solution-card">
              <h6 class="solution-card-title">Hospital & Clinical IoT Solutions</h6>
              <ul class="solution-list">
                <li><i class="icon-check-circle"></i> Smart Beds</li>
                <li><i class="icon-check-circle"></i> Asset Tracking Systems</li>
                <li><i class="icon-check-circle"></i> IoT-Connected Ventilators</li>
                <li><i class="icon-check-circle"></i> Infusion Pumps with IoT</li>
                <li><i class="icon-check-circle"></i> Smart Ambulances</li>
                <li><i class="icon-check-circle"></i> IoT Nurse Call Systems</li>
                <li><i class="icon-check-circle"></i> Environmental Monitoring</li>
                <li><i class="icon-check-circle"></i> Medication Dispensing Systems</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="solution-card">
              <h6 class="solution-card-title">Elderly & Chronic Care IoT</h6>
              <ul class="solution-list">
                <li><i class="icon-check-circle"></i> Fall Detection Wearables</li>
                <li><i class="icon-check-circle"></i> Smart Hearing Aids</li>
                <li><i class="icon-check-circle"></i> Remote Medication Alerts</li>
                <li><i class="icon-check-circle"></i> IoT Toilets</li>
              </ul>
              <h6 class="solution-card-title mt-4">Behavioral & Mental Health</h6>
              <ul class="solution-list">
                <li><i class="icon-check-circle"></i> Smart Sleep Monitors</li>
                <li><i class="icon-check-circle"></i> Mood & Stress Monitors</li>
                <li><i class="icon-check-circle"></i> VR Meditation Devices</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3 mb-4">
            <div class="solution-card">
              <h6 class="solution-card-title">Medication Management</h6>
              <ul class="solution-list">
                <li><i class="icon-check-circle"></i> Smart Pill Bottles</li>
                <li><i class="icon-check-circle"></i> Automated Pill Dispensers</li>
                <li><i class="icon-check-circle"></i> IoT-Enabled Inhalers</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- SAAS Tab -->
      <div class="tab-pane fade" id="carepod" role="tabpanel" aria-labelledby="carepod-tab">
          <p>carepod tab</p>
      </div>
      <!-- SAAS Tab -->
      <div class="tab-pane fade" id="saas" role="tabpanel" aria-labelledby="saas-tab">
          <ul class="solution-list">
            <li><i class="icon-check-circle"></i> Advaa Health</li>
            <li><i class="icon-check-circle"></i> Queue Management System</li>
          </ul>
      </div>
    </div>
  </div>
</section> --}}
{{--
<!-- Customer Testimonials -->
<section class="testimonials-section py-5">
  <div class="container">
    <h2 class="section-title mb-5">Customer Testimonials</h2>

    <div class="swiper testimonials-swiper">
      <div class="swiper-wrapper">
        <!-- Testimonial 1 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-quote-icon">
              <i class="icon-quote-left"></i>
            </div>
            <p class="testimonial-text">Cancard's medication tracking systems have streamlined our workflow and improved
              patient safety. Their solutions are reliable, easy to use, and perfectly tailored for healthcare
              environments.</p>
            <div class="testimonial-author">
              <img src="assets/images/testimonials/image.jpg" alt="Dr. Lisa Morgan" class="author-avatar">
              <div class="author-info">
                <h6 class="author-name">Dr. Lisa Morgan</h6>
                <p class="author-position">Hospital Administrator</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-quote-icon">
              <i class="icon-quote-left"></i>
            </div>
            <p class="testimonial-text">We needed a secure, high-quality ID system for our department. Cancard delivered
              beyond expectations, offering both performance and peace of mind.</p>
            <div class="testimonial-author">
              <img src="assets/images/testimonials/image-1.jpg" alt="David Chen" class="author-avatar">
              <div class="author-info">
                <h6 class="author-name">David Chen</h6>
                <p class="author-position">Director of Public Safety Operations</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-quote-icon">
              <i class="icon-quote-left"></i>
            </div>
            <p class="testimonial-text">Cancard's metal marking and traceability systems have been a game-changer for
              our production line. Their technology is durable, precise, and built for industrial demands.</p>
            <div class="testimonial-author">
              <img src="assets/images/testimonials/image-2.jpg" alt="Priya Desai" class="author-avatar">
              <div class="author-info">
                <h6 class="author-name">Priya Desai</h6>
                <p class="author-position">Plant Manager, Apex Manufacturing</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-quote-icon">
              <i class="icon-quote-left"></i>
            </div>
            <p class="testimonial-text">Implementing Cancard's ID solutions across our campus has been seamless. It
              enhanced security while improving our student and staff identification process.</p>
            <div class="testimonial-author">
              <img src="assets/images/testimonials/image-3.jpg" alt="Mark Thompson" class="author-avatar">
              <div class="author-info">
                <h6 class="author-name">Mark Thompson</h6>
                <p class="author-position">IT Director, Northgate University</p>
              </div>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="testimonial-quote-icon">
              <i class="icon-quote-left"></i>
            </div>
            <p class="testimonial-text">Cancard's medication tracking systems have streamlined our workflow and improved
              patient safety. Their solutions are reliable, easy to use, and perfectly tailored for healthcare
              environments.</p>
            <div class="testimonial-author">
              <img src="assets/images/testimonials/image.jpg" alt="Dr. Lisa Morgan" class="author-avatar">
              <div class="author-info">
                <h6 class="author-name">Dr. Lisa Morgan</h6>
                <p class="author-position">Hospital Administrator</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation buttons -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>

      <!-- Pagination -->
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section> --}}

<section class="blogs-section py-5 bg-light" aria-labelledby="blogs-heading">
  <div class="container">
    <div class="row align-items-center mb-4">
      <div class="col-md-6">
        <h2 id="blogs-heading" class="section-title mb-0">Recent Blogs</h2>
      </div>
      <div class="col-md-6 text-md-right">
        <a href="{{ route('blog') }}" class="btn btn-outline-primary btn-sm px-4 mt-3 mt-md-0" aria-label="View all news and events">
          View all
          <i class="icon-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <div class="row">
      @foreach($news as $index => $newsdetail)
        <?php $exists = Storage::disk()->exists('/uploads/news/'.$newsdetail->bannerimage); ?>

        @if($index == 0)
          <!-- Featured News -->
          <div class="col-lg-6 mb-4 mb-lg-0">
            <article class="blog-card featured-blog h-100">
              <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="blog-link" aria-label="Read more about {{ $newsdetail->title }}">
                <div class="blog-image">
                    <img src="{{ Storage::disk()->url('uploads/news/'.$newsdetail->bannerimage) }}" alt="{{ $newsdetail->bannerimagealttext ?: $newsdetail->title }}" class="img-fluid" loading="lazy">
                </div>
                <div class="blog-content p-3">
                  <time datetime="{{ $newsdetail->created_at->format('Y-m-d') }}" class="blog-date text-muted small d-block mb-2">
                    {{ formatDate($newsdetail->created_at) }}
                  </time>
                  <h3 class="blog-title font-weight-bold mb-3">{{ $newsdetail->title }}</h3>
                  <p class="blog-excerpt">{{ Str::words(strip_tags($newsdetail->description), 40, '...') }}</p>
                </div>
              </a>
            </article>
          </div>

          <!-- News List -->
          <div class="col-lg-6">
            <div class="blog-list">
        @elseif($index > 0 && $index < 4)
              <!-- News Item -->
              <article class="blog-card-small mb-3">
                <a href="{{ route('blogdetail', $newsdetail->slug) }}" class="blog-link-small" aria-label="Read more about {{ $newsdetail->title }}">
                  <div class="blog-image-small flex-shrink-0 pl-3">
                    <img src="{{ Storage::disk()->url('uploads/news/'.$newsdetail->bannerimage) }}" alt="{{ $newsdetail->bannerimagealttext ?: $newsdetail->title }}" loading="lazy">
                  </div>
                  <div class="blog-content-small p-3">
                    <time datetime="{{ $newsdetail->created_at->format('Y-m-d') }}" class="blog-date text-muted small d-block mb-2">
                      {{ formatDate($newsdetail->created_at) }}
                    </time>
                    <h4 class="blog-title-small font-weight-bold mb-2">{{ $newsdetail->title }}</h4>
                    <p class="blog-excerpt-small mb-0">{{ Str::words(strip_tags($newsdetail->description), 20, '...') }}</p>
                  </div>
                </a>
              </article>
        @endif
      @endforeach

      @if(count($news) > 1)
            </div>
          </div>
      @endif
    </div>
  </div>
</section>

<!-- Our Happy Customers Section -->
<section class="customers-section py-5" role="region" aria-labelledby="customers-heading">
  <div class="container">
    <div class="row justify-content-center text-center ">
      <div class="col-md-12 pb-3">
        <h2 id="customers-heading" class="section-title font-weight-bold">Our Customers</h2>
        <p class="text-muted">Trusted by leading organizations across healthcare, government, and industrial sectors</p>
      </div>
    </div>

    <div class="customers-carousel-wrapper overflow-hidden py-3">
      <div class="swiper customers-swiper">
        <div class="swiper-wrapper align-items-center">
          <!-- Row 1 Logos -->
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/Canadian-Army-Logo-1855.webp" alt="Canadian Army" class="customer-logo" width="1152" height="648">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/sunnybrook-thumb.webp" alt="Sunnybrook" class="customer-logo" width="779" height="240">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/UHN_logo.webp" alt="UHN" class="customer-logo" width="560" height="186">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/quebec.webp" alt="Quebec" class="customer-logo" width="1229" height="675">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/unity-health-1200-630-1024x538.webp" alt="Unity Health" class="customer-logo" width="958" height="256">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/VitaliteNB_Logo.webp" alt="Vitalite NB" class="customer-logo" width="2560" height="1196">
            </div>
          </div>
          <!-- Row 2 Logos -->
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/Bombardier_new_logo_Foto_C_Bombardier-900x506.webp" alt="Bombardier" class="customer-logo" width="900" height="275">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/DS_01-01-BIL.webp" alt="BIL" class="customer-logo" width="1000" height="250">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/Horizon_Logo_CMYK.webp" alt="Horizon" class="customer-logo" width="900" height="300">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/NYC.webp" alt="NYC" class="customer-logo" width="225" height="112">
            </div>
          </div>
          <div class="swiper-slide">
            <div class="customer-logo-container">
              <img src="assets/images/about/client-logos/shared-canada.webp" alt="Shared Canada" class="customer-logo" width="196" height="80">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Get all product list items
  const productItems = document.querySelectorAll('.product-list-item');
  const featuredImg = document.getElementById('featured-img');
  const featuredCategory = document.getElementById('featured-category');
  const featuredName = document.getElementById('featured-name');
  const featuredLink = document.getElementById('featured-link');
  const featuredImgContainer = document.querySelector('.featured-product-image');

  // Add click event to each product item
  productItems.forEach(item => {
    item.addEventListener('click', function() {
      // Remove active class from all items
      productItems.forEach(i => i.classList.remove('active'));

      // Add active class to clicked item
      this.classList.add('active');

      // Get product data
      const productName = this.dataset.productName;
      const productCategory = this.dataset.productCategory;
      const productImage = this.dataset.productImage;
      const productAlt = this.dataset.productAlt;
      const productUrl = this.dataset.productUrl;

      // Add animation class
      featuredImgContainer.classList.add('updating');

      // Update featured product with smooth transition
      setTimeout(() => {
        featuredImg.src = productImage;
        featuredImg.alt = productAlt;
        featuredCategory.textContent = productCategory;
        featuredName.textContent = productName;
        featuredLink.href = productUrl;

        // Remove animation class after animation completes
        setTimeout(() => {
          featuredImgContainer.classList.remove('updating');
        }, 500);
      }, 100);
    });

    // Add keyboard accessibility
    item.setAttribute('tabindex', '0');
    item.addEventListener('keypress', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
    });
  });

  // Read More Toggle functionality with jQuery
  $(document).on('click', '.read-more-toggle', function(e) {
    e.preventDefault();

    const $toggle = $(this);
    const $tabPane = $toggle.closest('.tab-pane');
    const $expandableParagraph = $tabPane.find('.expandable-paragraph');

    if ($expandableParagraph.length) {
      const isExpanded = $expandableParagraph.hasClass('d-block') && !$expandableParagraph.hasClass('d-none');

      if (isExpanded) {
        // Collapse - hide on mobile only
        $expandableParagraph.removeClass('d-block').addClass('d-none');
        $toggle.text('Read More');
        $toggle.removeClass('expanded');
      } else {
        // Expand - show on mobile only
        $expandableParagraph.removeClass('d-none').addClass('d-block');
        $toggle.text('Read Less');
        $toggle.addClass('expanded');
      }
    }
  });

  // Initialize Customers Swiper Carousel
  const customersContainer = document.querySelector('.customers-swiper');
  if (customersContainer) {
    const customersSlidesCount = customersContainer.querySelectorAll('.swiper-slide').length;
    if (customersSlidesCount > 1) {
      const customersSwiper = new Swiper('.customers-swiper', {
        slidesPerView: 2,
        spaceBetween: 30,
        loop: customersSlidesCount > 5,
        watchOverflow: true,
        centeredSlides: customersSlidesCount > 5,
        autoplay: customersSlidesCount > 5 ? {
          delay: 2000,
          disableOnInteraction: false,
        } : false,
        speed: 800,
        breakpoints: {
          640: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
          768: {
            slidesPerView: 4,
            spaceBetween: 40,
          },
          1024: {
            slidesPerView: 5,
            spaceBetween: 50,
          },
        },
      });
    }
  }

  // Initialize Advaa Health Swiper
  const advaaContainer = document.querySelector('.advaa-health-swiper');
  if (advaaContainer) {
    const advaaSlidesCount = advaaContainer.querySelectorAll('.swiper-slide').length;
    if (advaaSlidesCount > 1) {
      const advaaHealthSwiper = new Swiper('.advaa-health-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: advaaSlidesCount > 4,
        watchOverflow: true,
        autoplay: advaaSlidesCount > 4 ? {
          delay: 3000,
          disableOnInteraction: false,
        } : false,
        speed: 600,
        navigation: {
          nextEl: '.advaa-next',
          prevEl: '.advaa-prev',
        },
        breakpoints: {
          576: {
            slidesPerView: 2,
            spaceBetween: 20,
          },
          768: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
          992: {
            slidesPerView: 4,
            spaceBetween: 30,
          },
        },
      });
    } else {
      const nextEl = document.querySelector('.advaa-next');
      const prevEl = document.querySelector('.advaa-prev');
      if (nextEl) nextEl.style.display = 'none';
      if (prevEl) prevEl.style.display = 'none';
    }
  }

  // Initialize Zuna QMS Swiper
  const zunaContainer = document.querySelector('.zuna-qms-swiper');
  if (zunaContainer) {
    const zunaSlidesCount = zunaContainer.querySelectorAll('.swiper-slide').length;
    if (zunaSlidesCount > 1) {
      const zunaQmsSwiper = new Swiper('.zuna-qms-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: zunaSlidesCount > 4,
        watchOverflow: true,
        autoplay: zunaSlidesCount > 4 ? {
          delay: 3500,
          disableOnInteraction: false,
        } : false,
        speed: 600,
        navigation: {
          nextEl: '.zuna-next',
          prevEl: '.zuna-prev',
        },
        breakpoints: {
          576: {
            slidesPerView: 2,
            spaceBetween: 20,
          },
          768: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
          992: {
            slidesPerView: 4,
            spaceBetween: 30,
          },
        },
      });
    } else {
      const nextEl = document.querySelector('.zuna-next');
      const prevEl = document.querySelector('.zuna-prev');
      if (nextEl) nextEl.style.display = 'none';
      if (prevEl) prevEl.style.display = 'none';
    }
  }

  // Initialize Home Hero Swiper
  const heroContainer = document.querySelector('.home-hero-swiper');
  if (heroContainer) {
    const heroSlidesCount = heroContainer.querySelectorAll('.swiper-slide').length;
    if (heroSlidesCount > 1) {
      const heroSwiper = new Swiper('.home-hero-swiper', {
        slidesPerView: 1,
        loop: true,
        speed: 700,
        autoplay: {
          delay: 5500,
          disableOnInteraction: false,
          pauseOnMouseEnter: true,
        },
        navigation: {
          nextEl: '.home-hero-next',
          prevEl: '.home-hero-prev',
        },
        pagination: {
          el: '.home-hero-pagination',
          clickable: true,
        },
      });
    } else {
      const nextEl = document.querySelector('.home-hero-next');
      const prevEl = document.querySelector('.home-hero-prev');
      const pagEl = document.querySelector('.home-hero-pagination');
      if (nextEl) nextEl.style.display = 'none';
      if (prevEl) prevEl.style.display = 'none';
      if (pagEl) pagEl.style.display = 'none';
    }
  }

  // Initialize Clean Reviews Swiper
  const reviewsCleanContainer = document.querySelector('.reviews-clean-swiper');
  if (reviewsCleanContainer) {
    const reviewsCleanSlidesCount = reviewsCleanContainer.querySelectorAll('.swiper-slide').length;
    if (reviewsCleanSlidesCount > 1) {
      const reviewsCleanSwiper = new Swiper('.reviews-clean-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: reviewsCleanSlidesCount > 3,
        watchOverflow: true,
        autoplay: reviewsCleanSlidesCount > 3 ? {
          delay: 4500,
          disableOnInteraction: false,
        } : false,
        speed: 600,
        navigation: {
          nextEl: '.nav-next-clean',
          prevEl: '.nav-prev-clean',
        },
        pagination: {
          el: '.reviews-clean-dots',
          clickable: true,
        },
        breakpoints: {
          640: {
            slidesPerView: 1,
            spaceBetween: 20,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 25,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
        },
      });
    } else {
      const nextEl = document.querySelector('.nav-next-clean');
      const prevEl = document.querySelector('.nav-prev-clean');
      const pagEl = document.querySelector('.reviews-clean-dots');
      if (nextEl) nextEl.style.display = 'none';
      if (prevEl) prevEl.style.display = 'none';
      if (pagEl) pagEl.style.display = 'none';
    }
  }
});
</script>

<style>
/* Reviews Slider Styles */
.reviews-slider-wrapper {
  position: relative;
  padding: 0 20px;
}

.review-card-slider {
  background: white;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  border: 1px solid #f0f0f0;
  transition: all 0.3s ease;
  height: 100%;
}

.review-card-slider:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.review-header {
  border-bottom: 1px solid #f8f9fa;
  padding-bottom: 15px;
}

.review-rating {
  font-size: 14px;
}

.review-rating .icon-star {
  margin-right: 2px;
}

.review-author {
  flex: 1;
}

.review-avatar-small {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #e9ecef;
}

.review-avatar-placeholder-small {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 18px;
  border: 2px solid #e9ecef;
}

.review-name {
  font-size: 16px;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 5px;
}

.review-content {
  margin-top: 15px;
}

.review-text {
  font-size: 15px;
  line-height: 1.6;
  color: #6c757d;
  margin: 0;
}

.reviews-navigation {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 100%;
  display: flex;
  justify-content: space-between;
  pointer-events: none;
  z-index: 10;
}

.reviews-next,
.reviews-prev {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: white;
  border: 2px solid #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  pointer-events: all;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.reviews-next:hover,
.reviews-prev:hover {
  background: #007bff;
  border-color: #007bff;
  color: white;
}

.reviews-next {
  right: 20px;
}

.reviews-prev {
  left: 20px;
}

.reviews-next::after {
  content: '\f054';
  font-family: 'Font Awesome 5 Free';
  font-weight: 900;
}

.reviews-prev::after {
  content: '\f053';
  font-family: 'Font Awesome 5 Free';
  font-weight: 900;
}

.reviews-pagination {
  bottom: -40px;
}

.reviews-pagination .swiper-pagination-bullet {
  background: #6c757d;
  opacity: 0.5;
}

.reviews-pagination .swiper-pagination-bullet-active {
  background: #007bff;
  opacity: 1;
}

/* Responsive adjustments */
@media (max-width: 767px) {
  .reviews-slider-wrapper {
    padding: 0 10px;
  }

  .review-card-slider {
    padding: 20px;
  }

  .reviews-next,
  .reviews-prev {
    width: 35px;
    height: 35px;
  }

  .reviews-next {
    right: 10px;
  }

  .reviews-prev {
    left: 10px;
  }
}


.reviews-unique-slider {
  position: relative;
  padding: 60px 0;
}

.review-unique-card {
  background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
  border-radius: 20px;
  padding: 0;
  box-shadow:
    0 20px 60px rgba(0, 0, 0, 0.15),
    0 10px 30px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
  position: relative;
}

.review-unique-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow:
    0 30px 80px rgba(0, 0, 0, 0.2),
    0 15px 40px rgba(0, 0, 0, 0.15);
}

.review-unique-header {
  background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.review-number {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 18px;
  backdrop-filter: blur(10px);
}

.review-rating-unique {
  display: flex;
  gap: 5px;
}

.star-active {
  color: #ffd700;
  font-size: 16px;
}

.star-inactive {
  color: rgba(255, 255, 255, 0.3);
  font-size: 16px;
}

.review-unique-content {
  padding: 30px;
  position: relative;
}

.review-quote-mark {
  position: absolute;
  top: -20px;
  left: 20px;
  font-size: 60px;
  color: rgba(102, 126, 234, 0.1);
  font-family: Georgia, serif;
}

.review-text-unique {
  font-size: 16px;
  line-height: 1.7;
  color: #2d3748;
  margin: 0;
  font-style: italic;
  position: relative;
  z-index: 1;
}

.review-unique-author {
  display: flex;
  align-items: center;
  padding: 20px 30px 30px;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
}

.author-info {
  display: flex;
  align-items: center;
  gap: 15px;
}

.author-avatar-unique {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #667eea;
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.author-avatar-placeholder-unique {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
  font-weight: bold;
  border: 3px solid #667eea;
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.avatar-initial {
  text-transform: uppercase;
}

.author-details {
  flex: 1;
}

.author-name-unique {
  font-size: 18px;
  font-weight: 600;
  color: #1a202c;
  margin-bottom: 5px;
}

.review-date {
  font-size: 14px;
  color: #6c757d;
  opacity: 0.8;
}

/* Custom Navigation */
.reviews-unique-nav {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  align-items: center;
  gap: 20px;
  z-index: 20;
}

.nav-dots {
  display: flex;
  gap: 12px;
}

.nav-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.3);
  border: 2px solid rgba(255, 255, 255, 0.5);
  cursor: pointer;
  transition: all 0.3s ease;
}

.nav-dot.active {
  background: white;
  border-color: white;
  transform: scale(1.2);
}

.nav-arrows {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 100%;
  display: flex;
  justify-content: space-between;
  pointer-events: none;
}

.nav-arrow {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  border: 2px solid rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  pointer-events: all;
}

.nav-arrow:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: white;
  transform: scale(1.1);
}

.nav-arrow svg {
  width: 20px;
  height: 20px;
  color: white;
}

/* Progress Bar */
.reviews-progress {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 4px;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
  width: 0%;
  transition: width 0.5s ease;
}

/* Responsive */
@media (max-width: 767px) {
  .reviews-unique-slider {
    padding: 40px 0;
  }

  .review-unique-card {
    padding: 0;
  }

  .review-unique-content {
    padding: 20px;
  }

  .review-unique-author {
    padding: 15px 20px 20px;
  }

  .author-avatar-unique,
  .author-avatar-placeholder-unique {
    width: 50px;
    height: 50px;
  }

  .nav-dot {
    width: 10px;
    height: 10px;
  }

  .nav-arrow {
    width: 40px;
    height: 40px;
  }
}

/* Reviews Slider */
.reviews-clean-slider {
  position: relative;
  padding: 0 60px;
}

.review-clean-card {
  background: #fff;
  border-radius: 12px;
  padding: 30px;
  border: 1px solid #e9ecef;
  transition: all 0.3s ease;
  height: 100%;
  min-height: 280px;
  display: flex;
  flex-direction: column;
}

.review-clean-card:hover {
  transform: translateY(-5px);
}

.review-clean-content {
  flex: 1;
  margin-bottom: 20px;
}

.review-stars {
  margin-bottom: 15px;
  color: #ffc107;
  font-size: 16px;
}

.review-text-clean {
  font-size: 15px;
  line-height: 1.6;
  color: #6c757d;
  margin: 0;
}

.review-clean-author {
  display: flex;
  align-items: center;
  padding-top: 15px;
  border-top: 1px solid #f8f9fa;
}

.author-avatar {
  margin-right: 12px;
}

.author-img {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #e9ecef;
}

.author-info-clean {
  flex: 1;
}

.author-name-clean {
  font-size: 15px;
  font-weight: 600;
  color: #212529;
  margin-bottom: 4px;
}

.review-badge {
  font-size: 11px;
  color: #28a745;
  background: rgba(40, 167, 69, 0.1);
  padding: 2px 6px;
  border-radius: 10px;
  font-weight: 500;
}

/* Navigation */
.reviews-clean-nav {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 100%;
  display: flex;
  justify-content: space-between;
  pointer-events: none;
  z-index: 10;
  left: 0;
}

.nav-arrow-clean {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #fff;
  border: 1px solid #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  pointer-events: all;
}

.nav-arrow-clean:hover {
  background: var(--blue-600);
  border-color: var(--blue-600);
  transform: scale(1.05);
}

.nav-arrow-clean i {
  font-size: 14px;
  color: #6c757d;
  transition: color 0.3s ease;
}

.nav-arrow-clean:hover i {
  color: #fff;
}

.nav-prev-clean {
  left: -20px;
}

.nav-next-clean {
  right: -20px;
}

/* Pagination */
.reviews-clean-dots {
  text-align: center;
  margin-top: 25px;
}

.reviews-clean-dots .swiper-pagination-bullet {
  width: 8px;
  height: 8px;
  background: #6c757d;
  opacity: 0.3;
  margin: 0 4px;
  transition: all 0.3s ease;
}

.reviews-clean-dots .swiper-pagination-bullet-active {
  background: var(--blue-600);
  opacity: 1;
  transform: scale(1.3);
}

/* Responsive */
@media (max-width: 767px) {
  .reviews-clean-slider {
    padding: 0 40px;
  }

  .review-clean-card {
    padding: 20px;
    min-height: 250px;
  }

  .nav-arrow-clean {
    width: 35px;
    height: 35px;
  }

  .nav-prev-clean {
    left: -17px;
  }

  .nav-next-clean {
    right: -17px;
  }

  .nav-arrow-clean i {
    font-size: 12px;
  }

  .author-img {
    width: 40px;
    height: 40px;
  }

  .author-placeholder {
    font-size: 14px;
  }
}

@media (max-width: 576px) {
  .reviews-clean-slider {
    padding: 0 30px;
  }

  .review-clean-card {
    padding: 15px;
    min-height: 220px;
  }

  .nav-prev-clean {
    left: -15px;
  }

  .nav-next-clean {
    right: -15px;
  }

  .review-text-clean {
    font-size: 14px;
  }

  .author-name-clean {
    font-size: 14px;
  }
}
</style>
</main>
@endsection
