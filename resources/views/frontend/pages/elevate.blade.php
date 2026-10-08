@extends('layouts.frontend')

@section('title', 'Elevate - Cancard AI')

@section('content')
    <style>
        .elevate-page-wrapper {
            background-color: #0b5cab;
            color: #1e293b;
            font-family: inherit;
            width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        .elevate-page-wrapper * {
            box-sizing: border-box;
        }

        .elevate-hero-bg {
            background-image: url("{{ asset('assets/img/elevate/banner-1-7.jpg') }}") !important;
            background-repeat: no-repeat !important;
            background-position: center center !important;
            background-size: cover !important;
            width: 100%;
            min-height: 560px;
            position: relative;
        }

        @media (max-width: 768px) {
            .elevate-hero-bg {
                padding: 50px 0;
                min-height: 480px;
                background-position: left center !important;
            }
        }
        }

        ");
     background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        width: 100%;
        min-height: 560px;
        padding: 80px 0;
        position: relative;
        }

        @media (max-width: 768px) {
            .elevate-hero-bg {
                background-image: url("{{ asset('assets/img/elevate/banner-1-7.jpg') }}") !important;
                background-repeat: no-repeat !important;
                background-position: center center !important;
                background-size: cover !important;
                width: 100%;
                min-height: 560px;
                padding: 80px 0;
                position: relative;
            }

            @media (max-width: 768px) {
                .elevate-hero-bg {
                    padding: 50px 0;
                    min-height: 480px;
                    background-position: left center !important;
                }
            }
        }


        /* https://cancard.ai/wp-content/uploads/elementor/css/post-7.css?ver=1785761105 */
        .elementor-kit-7 {
            --e-global-color-primary: #6EC1E4;
            --e-global-color-secondary: #54595F;
            --e-global-color-text: #7A7A7A;
            --e-global-color-accent: #61CE70;
            --e-global-typography-primary-font-family: inherit;
            --e-global-typography-primary-font-weight: 600;
            --e-global-typography-secondary-font-family: inherit;
            --e-global-typography-secondary-font-weight: 400;
            --e-global-typography-text-font-family: inherit;
            --e-global-typography-text-font-weight: 400;
            --e-global-typography-accent-font-family: inherit;
            --e-global-typography-accent-font-weight: 500;
        }

        .elementor-kit-7 e-page-transition {
            background-color: #FFBC7D;
        }

        .elementor-section.elementor-section-boxed>.elementor-container {
            max-width: 1140px;
        }

        .e-con {
            --container-max-width: 1140px;
        }

        .elementor-widget:not(:last-child) {
            --kit-widget-spacing: 20px;
        }

        .elementor-element {
            --widgets-spacing: 20px 20px;
            --widgets-spacing-row: 20px;
            --widgets-spacing-column: 20px;
        }

            {}

        h1.entry-title {
            display: var(--page-title-display);
        }

        .site-header .site-branding {
            flex-direction: column;
            align-items: stretch;
        }

        .site-header {
            padding-inline-end: 0px;
            padding-inline-start: 0px;
        }

        .site-footer .site-branding {
            flex-direction: column;
            align-items: stretch;
        }

        @media(max-width:1024px) {
            .elementor-section.elementor-section-boxed>.elementor-container {
                max-width: 1024px;
            }

            .e-con {
                --container-max-width: 1024px;
            }
        }

        @media(max-width:767px) {
            .elementor-section.elementor-section-boxed>.elementor-container {
                max-width: 767px;
            }

            .e-con {
                --container-max-width: 767px;
            }
        }

        /* https://cancard.ai/wp-content/uploads/elementor/css/post-728.css?ver=1785806305 */
        .elementor-728 .elementor-element.elementor-element-a5ccff0 {
            width: var(--container-widget-width, 75%);
            max-width: 75%;
            margin: 0px 0px calc(var(--kit-widget-spacing, 0px) + 0px) 0px;
            padding: 0px 0px 0px 0px;
            --container-widget-width: 75%;
            --container-widget-flex-grow: 0;
        }

        .elementor-728 .elementor-element.elementor-element-a5ccff0.elementor-element {
            --flex-grow: 0;
            --flex-shrink: 0;
        }

        .elementor-728 .elementor-element.elementor-element-1048d55 {
            padding: 0px 0px 10px 0px;
        }

        .elementor-728 .elementor-element.elementor-element-c1bf424 {
            margin: 0px 0px calc(var(--kit-widget-spacing, 0px) + 0px) 0px;
            padding: 0px 0px 0px 0px;
        }

        .elementor-728 .elementor-element.elementor-element-ebd9df4 {
            --display: flex;
        }

        /* https://cancard.ai/wp-content/uploads/elementor/css/base-desktop.css?ver=6a708d519a6ba */
        .elementor .e-div-block-base {
            min-width: 30px;
            padding: 10px;
            display: block;
        }

        .elementor .e-flexbox-base {
            padding: 10px;
            display: flex;
            flex-direction: row;
        }

        .elementor .e-grid-base {
            column-gap: 20px;
            padding: 10px;
            display: grid;
            row-gap: 20px;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(2, 1fr);
        }

        .elementor .e-tabs-base {
            padding-block-start: 0px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .elementor .e-tabs-menu-base {
            display: flex;
            justify-content: center;
        }

        .elementor .e-tab-base {
            width: 160px;
            color: #0C0D0E;
            cursor: pointer;
            padding: 8px;
            border-width: 2px;
            border-color: #E0E0E0;
            border-style: solid;
            background-color: #FFFFFF;
            display: block;
        }

        .elementor .e-tab-base.e--selected {
            border-color: #0C0D0E;
            outline-width: 0px;
        }

        .elementor .e-tab-base:focus {
            border-color: #0C0D0E;
            outline-width: 0px;
        }

        .elementor .e-tab-base:hover,
        .elementor .e-tab-base:focus-visible {
            background-color: #E0E0E0;
        }

        .elementor .e-tabs-content-area-base {
            display: block;
        }

        .elementor .e-tab-content-base {
            min-width: 30px;
            padding: 10px;
            display: block;
        }

        .elementor .e-form-base {
            padding: 20px;
            display: flex;
            flex-direction: row;
            gap: 10px;
            flex-wrap: wrap;
            align-content: start;
            align-items: flex-start;
        }

        .elementor .e-form-base .e-form-checkbox-row {
            padding: 0px;
            gap: 8px;
            align-items: center;
        }

        .elementor .e-form-success-message-base {
            font-size: 12px;
            color: #2F532E;
            text-align: center;
            padding: 12px;
            background-color: #D4E9D6;
            display: none;
        }

        .elementor .e-form-error-message-base {
            font-size: 12px;
            color: #870000;
            text-align: center;
            padding: 12px;
            background-color: #ffdede;
            display: none;
        }

        .elementor .e-collection-loop-base {
            display: block;
        }

        .elementor .e-collection-loop-layout-base {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: 1fr;
        }

        .elementor .e-pagination-base {
            padding-block-start: 8px;
            padding-block-end: 8px;
            padding-inline-start: 8px;
            padding-inline-end: 8px;
            margin-block-start: 8px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-start;
            align-items: center;
        }

        .elementor .e-pagination-prev-base {
            font-size: 14px;
            color: #1F2937;
            text-align: center;
            text-decoration: none;
            padding-block-start: 8px;
            padding-block-end: 8px;
            padding-inline-start: 12px;
            padding-inline-end: 12px;
            border-radius: 4px;
            border-width: 1px;
            border-color: #E5E7EB;
            border-style: solid;
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }

        .elementor .e-pagination-next-base {
            font-size: 14px;
            color: #1F2937;
            text-align: center;
            text-decoration: none;
            padding-block-start: 8px;
            padding-block-end: 8px;
            padding-inline-start: 12px;
            padding-inline-end: 12px;
            border-radius: 4px;
            border-width: 1px;
            border-color: #E5E7EB;
            border-style: solid;
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }

        .elementor .e-heading-base {
            margin: 0px;
        }

        .elementor .e-heading-link-base {
            all: unset;
            cursor: pointer;
        }

        .elementor .e-image-link-base {
            width: fit-content;
            all: unset;
            cursor: pointer;
            display: inherit;
        }

        .elementor .e-image-base {
            display: block;
        }

        .elementor .e-paragraph-base {
            margin: 0px;
        }

        .elementor .e-paragraph-link-base {
            all: unset;
            cursor: pointer;
        }

        .elementor .e-svg-base {
            width: 65px;
            height: 65px;
            display: inline-block;
        }

        .elementor .e-button-base {
            text-align: center;
            padding-block-start: 12px;
            padding-block-end: 12px;
            padding-inline-start: 24px;
            padding-inline-end: 24px;
            border-radius: 2px;
            border-width: 0px;
            background-color: #375EFB;
            display: inline-block;
        }

        .elementor .e-youtube-base {
            overflow: hidden;
            aspect-ratio: 16/9;
        }

        .elementor .e-divider-base {
            height: 1px;
            border-width: 0px;
            border-color: transparent;
            border-style: none;
            background-color: #000;
        }

        .elementor .e-self-hosted-video-base {
            max-width: 100vw;
            aspect-ratio: 16/9;
            display: inline-block;
        }

        .elementor .e-form-input-base {
            height: 36px;
            font-size: 12px;
            color: #0c0d0e;
            border-radius: 0px;
            border-color: #D6D5D5;
        }

        .elementor .e-form-input-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-input-base::placeholder {
            color: #9DA5AE;
        }

        .elementor .e-form-label-base {
            font-size: 14px;
            color: #0c0d0e;
        }

        .elementor .e-form-textarea-base {
            font-size: 12px;
            border-radius: 0px;
            border-color: #D6D5D5;
        }

        .elementor .e-form-textarea-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-textarea-base::placeholder {
            color: #9DA5AE;
        }

        .elementor .e-form-submit-button-base {
            color: #fff;
            padding-block-start: 10px;
            padding-block-end: 10px;
            padding-inline-start: 28px;
            padding-inline-end: 30px;
            border-radius: 0px;
            border-width: 0px;
            background-color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .elementor .e-form-submit-button-base:hover,
        .elementor .e-form-submit-button-base:focus-visible {
            background-color: #323232;
        }

        .elementor .e-form-checkbox-base {
            width: 1.15em;
            height: 1.15em;
            color: #ffffff;
            border-radius: 0px;
            border-width: 1px;
            border-color: #D6D5D5;
            border-style: solid;
            background-color: transparent;
            transition: background-color 200ms;
            display: grid;
            justify-items: center;
            align-items: center;
            appearance: none;
        }

        .elementor .e-form-checkbox-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-checkbox-base:checked {
            background-color: #69727D;
        }

        .elementor .e-form-checkbox-base::before {
            width: 65%;
            height: 65%;
            background-color: currentColor;
            opacity: 0%;
            transform-origin: 0% 100% 0px;
            transition: opacity 200ms;
            content: "";
            clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
        }

        .elementor .e-form-checkbox-base:checked::before {
            opacity: 100%;
        }

        .elementor .e-form-radio-button-base {
            width: 1.15em;
            height: 1.15em;
            color: #ffffff;
            border-radius: 50%;
            border-width: 1px;
            border-color: #D6D5D5;
            border-style: solid;
            background-color: transparent;
            display: grid;
            justify-items: center;
            align-items: center;
            appearance: none;
        }

        .elementor .e-form-radio-button-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-radio-button-base:checked {
            background-color: transparent;
        }

        .elementor .e-form-radio-button-base::before {
            width: 65%;
            height: 65%;
            border-radius: 50%;
            background-color: #706F6F;
            opacity: 0%;
            transition: opacity 200ms;
            content: "";
        }

        .elementor .e-form-radio-button-base:checked::before {
            opacity: 100%;
        }

        .elementor .e-form-date-picker-base {
            width: 100%;
            height: 36px;
            font-size: 12px;
            color: #0c0d0e;
            border-radius: 0px;
            border-width: 1px;
            border-color: #D6D5D5;
            border-style: solid;
        }

        .elementor .e-form-date-picker-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-time-picker-base {
            width: 100%;
            height: 36px;
            font-size: 12px;
            color: #0c0d0e;
            border-radius: 0px;
            border-width: 1px;
            border-color: #D6D5D5;
            border-style: solid;
        }

        .elementor .e-form-time-picker-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-select-base {
            font-size: 12px;
            border-width: 1px;
            border-color: #D6D5D5;
            border-style: solid;
            background-color: transparent;
        }

        .elementor .e-form-select-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        .elementor .e-form-file-upload-base {
            height: 36px;
            font-size: 12px;
            color: #0c0d0e;
            border-radius: 0px;
            border-color: #D6D5D5;
        }

        .elementor .e-form-file-upload-base:focus {
            border-color: #706F6F;
            outline-style: none;
        }

        /* https://cancard.ai/wp-content/uploads/elementor/css/local-728-frontend-desktop.css?ver=6a713de1904f5 */
        .elementor .e-8c8c239 {
            padding: 0px;
            flex-direction: column;
        }

        .elementor .e-3e2f158-9f974ea {
            width: 66.6666%;
            flex-direction: column;
        }

        .elementor .e-a1dbd47-83262b8 {
            width: 500px;
            flex-direction: column;
        }

        .elementor .e-7674ff3-d4152cb {
            background-image: url("https://cancard.ai/wp-content/uploads/2026/07/banner-1-7.jpg");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
            background-position: center center;
            display: flex;
        }

        .elementor .e-e7512bd-b59717d {
            padding-block-start: 50px;
            margin-block-start: -30px;
            background-color: #F8FAFC;
            flex-direction: column;
        }

        .elementor .e-a360468-3719249 {
            background-color: #EAF1ED;
            display: block;
            flex-direction: column;
        }

        .elementor .e-5ef9e00-b0f5f42 {
            padding: 0px;
            flex-direction: column;
        }

        .elementor .e-e8beed2 {
            background-image: url("https://cancard.ai/wp-content/uploads/2026/07/bg-2-01.jpg");
            background-repeat: no-repeat;
            background-attachment: scroll;
            background-size: cover;
            background-position: center center;
            flex-direction: column;
        }

        .elementor .e-39cf092 {
            flex-direction: column;
        }

        /* https://cancard.ai/wp-content/uploads/elementor/css/base-mobile.css?ver=6a708d519a6ba */
        @media(max-width:767px) {
            .elementor .e-grid-base {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        /* https://cancard.ai/wp-content/uploads/elementor/css/local-728-frontend-mobile.css?ver=6a713de1904f5 */
        @media(max-width:767px) {
            .elementor .e-3e2f158-9f974ea {
                width: 100%;
            }
        }

        @media(max-width:767px) {
            .elementor .e-a1dbd47-83262b8 {
                width: 100%;
            }
        }
    </style>

    <div class="elevate-page-wrapper">


        <div class="elevate-hero-bg">
            <style>
                /* Hero Section Wrapper - Fully Transparent Background */

                .cancard-hero-wrapper {

                    width: 100%;

                    max-width: 100%;

                    min-height: 520px;

                    padding: 60px 30px;

                    background: transparent !important;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                    display: flex;

                    align-items: center;

                    justify-content: flex-start;

                    position: relative;

                    overflow-x: hidden !important;

                }



                /* Container keeping content locked to width */

                .cancard-hero-container {

                    width: 100%;

                    max-width: 1100px;

                    margin: 0 auto;

                    display: flex;

                    justify-content: flex-start;

                }



                .cancard-hero-text-block {

                    max-width: 600px;

                    width: 100%;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                    padding: 0;

                    background: transparent;

                    display: flex;

                    flex-direction: column;

                    align-items: flex-start;

                    text-align: left;

                    position: relative;

                    z-index: 2;

                }



                /* Main Headline */

                .hero-main-title {

                    font-size: 3.5rem;

                    font-weight: 700;

                    line-height: 1.12;

                    margin: 0 0 24px 0;

                    letter-spacing: -0.025em;

                }



                /* First Line: Golden Yellow Highlight */

                .hero-title-yellow {

                    color: #f3c84d;

                    display: block;

                }



                /* Second Line: Solid Pure White */

                .hero-title-white {

                    color: #ffffff;

                    display: block;

                }



                /* Subheadline Content Block */

                .hero-description {

                    font-size: 1.18rem;

                    color: rgba(255, 255, 255, 0.9);

                    line-height: 1.65;

                    margin: 0 0 36px 0;

                    font-weight: 400;

                    max-width: 720px;

                }



                /* Action Buttons Row */

                .hero-buttons-row {

                    display: flex;

                    align-items: center;

                    justify-content: flex-start;

                    gap: 20px;

                    flex-wrap: wrap;

                    width: 100%;

                }



                /* Primary CTA Button - Orange Pill with Purple Text */

                .btn-orange-pill {

                    display: inline-flex;

                    align-items: center;

                    justify-content: center;

                    gap: 12px;

                    background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);

                    color: #2a185a;

                    font-weight: 800;

                    font-size: 0.98rem;

                    letter-spacing: 0.08em;

                    text-transform: uppercase;

                    padding: 16px 38px;

                    border-radius: 35px;

                    text-decoration: none;

                    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);

                    box-shadow: 0 8px 28px rgba(245, 124, 0, 0.4);

                    border: none;

                    cursor: pointer;

                }



                .btn-orange-pill:hover {

                    background: linear-gradient(135deg, #e65100 0%, #f57c00 100%);

                    transform: translateY(-2px);

                    box-shadow: 0 12px 32px rgba(245, 124, 0, 0.55);

                    color: #1a0f3d;

                }



                /* Responsive Breakdown */

                @media (max-width: 768px) {

                    .cancard-hero-wrapper {

                        padding: 40px 20px;

                    }

                    .hero-main-title {

                        font-size: 2.4rem;

                    }

                    .hero-description {

                        font-size: 1.05rem;

                    }

                    .btn-orange-pill {

                        width: 100%;

                        padding: 16px 20px;

                    }

                }
            </style>



            <section class="cancard-hero-wrapper">

                <div class="cancard-hero-container">

                    <div class="cancard-hero-text-block">



                        <!-- Main Headline -->

                        <h1 class="hero-main-title">

                            <span class="hero-title-yellow">Better Conversions.</span>

                            <span class="hero-title-white">Websites Built for Business Growth.</span>

                        </h1>



                        <!-- Core Subheadline Context -->

                        <p class="hero-description">

                            Websites and digital marketing built for your industry — not adapted from generic retail
                            templates. Turn traffic into predictable revenue.

                        </p>



                        <!-- Action Button -->

                        <div class="hero-buttons-row">

                            <a href="{{ route('contactus') }}" class="btn-orange-pill">

                                <span>Get a Free Audit </span>

                            </a>

                        </div>



                    </div>

                </div>

            </section>
        </div>

    </div>
    <div class="elementor-element elementor-element-a1dbd47 e-con e-atomic-element e-flexbox-base e-a1dbd47-83262b8 "
        data-id="a1dbd47" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="a1dbd47"
        data-e-type="e-flexbox" data-id="a1dbd47">

    </div>

    </div>
    <div class="elementor-element elementor-element-e7512bd e-con e-atomic-element e-flexbox-base e-e7512bd-b59717d "
        data-id="e7512bd" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="e7512bd"
        data-e-type="e-flexbox" data-id="e7512bd">
        <div class="elementor-element elementor-element-1048d55 elementor-widget elementor-widget-html" data-id="1048d55"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                .referral-section {



                    text-align: center;

                    max-width: 800px;

                    margin: 0 auto;

                    font-family: 'Helvetica Neue', Arial, sans-serif;

                }



                .referral-heading {

                    font-size: 2.5rem;

                    font-weight: 700;

                    color: #0b2240;

                    line-height: 1.2;

                    margin-bottom: 16px;

                }



                .text-teal {

                    color: #0d9488;

                }



                .referral-subheading {

                    font-size: 1.15rem;

                    color: #4a5568;

                    margin-bottom: 24px;

                    font-weight: 400;

                }



                .accent-line {

                    width: 40px;

                    height: 3px;

                    background-color: #0d9488;

                    margin: 0 auto;

                    border-radius: 2px;

                }



                @media (max-width: 600px) {

                    .referral-heading {

                        font-size: 1.85rem;

                    }

                    .referral-subheading {

                        font-size: 1rem;

                    }

                }
            </style>



            <!-- Component Markup -->

        </div>
        <section class="referral-section">

            <h2 class="referral-heading">

                Your Website Should Be Your <br>Best Referral Source. <span class="text-teal">Is It?</span>

            </h2>

            <p class="referral-subheading">

                Most websites fall into one of three traps:

            </p>

            <div class="accent-line"></div>

        </section>
    </div>
    <div class="elementor-element elementor-element-92050bc elementor-widget elementor-widget-html" data-id="92050bc"
        data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
        <!-- Component Styles -->

        <style>
            .traps-list-wrapper {

                max-width: 1140px;

                margin: 0 auto;

                padding: 0px 20px;

                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                box-sizing: border-box;

                background-color: #ffffff;

            }



            .trap-row {

                display: flex;

                align-items: center;

                padding: 36px 0;

                border-bottom: 1px solid #edf2f7;

            }



            /* Top border remove on first row and Bottom border remove on last row */

            .trap-row:first-child {

                border-top: none;

            }



            .trap-row:last-child {

                border-bottom: none;

            }



            /* Column 1: Number (Centered Vertically) */

            .trap-col-number {

                width: 80px;

                font-size: 2.25rem;

                font-weight: 800;

                flex-shrink: 0;

                display: flex;

                align-items: center;

                justify-content: center;

                text-align: center;

            }



            .trap-row.type-invisible .trap-col-number {
                color: #0a7372;
            }

            .trap-row.type-outdated .trap-col-number {
                color: #ff6b35;
            }

            .trap-row.type-unconvincing .trap-col-number {
                color: #0b5cff;
            }



            /* Vertical Separator Line */

            .trap-col-divider {

                width: 1px;

                height: 48px;

                background-color: #e2e8f0;

                margin: 0 32px;

                flex-shrink: 0;

            }



            /* Column 2: Main Icon Backdrop (2x Increased Size) */

            .trap-col-icon-main {

                width: 120px;
                /* Increased for 2x icon scaling */

                height: 120px;

                border-radius: 50%;

                display: flex;

                align-items: center;

                justify-content: center;

                margin-right: 32px;

                flex-shrink: 0;

                padding: 12px;

                box-sizing: border-box;

            }



            .trap-row.type-invisible .trap-col-icon-main {
                background-color: #eaf6f5;
            }

            .trap-row.type-outdated .trap-col-icon-main {
                background-color: #fff0ea;
            }

            .trap-row.type-unconvincing .trap-col-icon-main {
                background-color: #eef4ff;
            }



            /* Main Icon 2x Size */

            .trap-col-icon-main img {

                width: 88px;
                /* 2x Bigger */

                height: 88px;

                object-fit: contain;

                display: block;

            }



            /* Column 3: Text content statement */

            .trap-col-details {

                flex: 1;

                padding-right: 32px;

            }



            .trap-title-text {

                font-size: 1.55rem;

                font-weight: 700;

                margin: 0 0 6px 0;

            }



            .trap-row.type-invisible .trap-title-text {
                color: #0a7372;
            }

            .trap-row.type-outdated .trap-title-text {
                color: #ff6b35;
            }

            .trap-row.type-unconvincing .trap-title-text {
                color: #0b5cff;
            }



            .trap-desc-text {

                font-size: 1.05rem;

                color: #4b5c6d;

                line-height: 1.5;

                margin: 0;

            }



            /* Column 4: Middle Transition Arrow */

            .trap-col-arrow {

                margin-right: 48px;

                display: flex;

                align-items: center;

                justify-content: center;

                flex-shrink: 0;

                width: 36px;

                height: 36px;

            }



            .trap-col-arrow svg {

                width: 100%;

                height: 100%;

                fill: none;

                stroke-width: 2.5;

                stroke-linecap: round;

                stroke-linejoin: round;

            }



            .trap-row.type-invisible .trap-col-arrow svg {
                stroke: #0a7372;
            }

            .trap-row.type-outdated .trap-col-arrow svg {
                stroke: #ff6b35;
            }

            .trap-row.type-unconvincing .trap-col-arrow svg {
                stroke: #0b5cff;
            }



            /* Column 5: Right Visual Graphic Framework */

            .trap-col-graphic-zone {

                width: 260px;

                display: flex;

                align-items: center;

                gap: 20px;

                flex-shrink: 0;

            }



            .trap-row.type-invisible .trap-col-graphic-zone {
                border-left: 2px solid #0a7372;
                padding-left: 24px;
            }

            .trap-row.type-outdated .trap-col-graphic-zone {
                border-left: 2px solid #ff6b35;
                padding-left: 24px;
            }

            .trap-row.type-unconvincing .trap-col-graphic-zone {
                border-left: 2px solid #0b5cff;
                padding-left: 24px;
            }



            /* Right Graphic Icon 2x Size */

            .graphic-icon-box {

                width: 80px;
                /* 2x Bigger */

                height: 80px;

                display: flex;

                align-items: center;

                justify-content: center;

                flex-shrink: 0;

            }



            .graphic-icon-box img {

                width: 100%;

                height: 100%;

                object-fit: contain;

                display: block;

            }



            .graphic-meta-text {

                display: flex;

                flex-direction: column;

                gap: 2px;

            }



            .graphic-meta-label {

                font-size: 1.05rem;

                font-weight: 700;

                color: #0b2240;

            }



            .graphic-meta-output {

                font-size: 0.95rem;

                color: #4b5c6d;

            }



            /* Responsive Adjustments */

            @media (max-width: 992px) {

                .trap-row {

                    flex-wrap: wrap;

                    gap: 20px 0;

                }

                .trap-col-arrow {

                    display: none;

                }

                .trap-col-graphic-zone {

                    width: 100%;

                    border-left: none !important;

                    padding-left: 0 !important;

                    margin-left: 152px;

                    margin-top: 10px;

                }

            }



            @media (max-width: 640px) {

                .trap-col-divider {
                    display: none;
                }

                .trap-col-icon-main {

                    margin-right: 16px;

                    width: 80px;

                    height: 80px;

                }

                .trap-col-icon-main img {

                    width: 56px;

                    height: 56px;

                }

                .trap-col-graphic-zone {
                    margin-left: 0;
                }

                .trap-title-text {
                    font-size: 1.35rem;
                }

                .trap-desc-text {
                    font-size: 0.95rem;
                }

            }
        </style>



        <!-- Component Markup -->

        <div class="traps-list-wrapper">



            <!-- Row 1: Invisible -->

            <div class="trap-row type-invisible">

                <div class="trap-col-number">01</div>

                <div class="trap-col-divider"></div>

                <div class="trap-col-icon-main">

                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2-12-1.png') }}" alt="Invisible Icon" />

                </div>

                <div class="trap-col-details">

                    <h3 class="trap-title-text">Invisible</h3>

                    <p class="trap-desc-text">Buried on page 3 of Google while competitors rank above you.</p>

                </div>

                <div class="trap-col-arrow">

                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>

                </div>

                <div class="trap-col-graphic-zone">

                    <div class="graphic-icon-box">

                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-13-1.png') }}"
                            alt="Analytics Icon" />

                    </div>

                    <div class="graphic-meta-text">

                        <span class="graphic-meta-label">Low visibility</span>

                        <span class="graphic-meta-output">= Missed opportunities</span>

                    </div>

                </div>

            </div>



            <!-- Row 2: Outdated -->

            <div class="trap-row type-outdated">

                <div class="trap-col-number">02</div>

                <div class="trap-col-divider"></div>

                <div class="trap-col-icon-main">

                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2-14-1.png') }}" alt="Outdated Icon" />

                </div>

                <div class="trap-col-details">

                    <h3 class="trap-title-text">Outdated</h3>

                    <p class="trap-desc-text">Built years ago, slow, not mobile-friendly, and doesn't reflect the quality of
                        care you provide.</p>

                </div>

                <div class="trap-col-arrow">

                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>

                </div>

                <div class="trap-col-graphic-zone">

                    <div class="graphic-icon-box">

                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-15-1.png') }}"
                            alt="Outdated Graphic Icon" />

                    </div>

                    <div class="graphic-meta-text">

                        <span class="graphic-meta-label">Outdated</span>

                        <span class="graphic-meta-output">= Loss of trust</span>

                    </div>

                </div>

            </div>



            <!-- Row 3: Unconvincing -->

            <div class="trap-row type-unconvincing">

                <div class="trap-col-number">03</div>

                <div class="trap-col-divider"></div>

                <div class="trap-col-icon-main">

                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2-10-1.png') }}" alt="Unconvincing Icon" />

                </div>

                <div class="trap-col-details">

                    <h3 class="trap-title-text">Unconvincing</h3>

                    <p class="trap-desc-text">Visitors land, get confused, and leave without booking.</p>

                </div>

                <div class="trap-col-arrow">

                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>

                </div>

                <div class="trap-col-graphic-zone">

                    <div class="graphic-icon-box">

                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-11-1.png') }}"
                            alt="Experience Graphic Icon" />

                    </div>

                    <div class="graphic-meta-text">

                        <span class="graphic-meta-label">Unclear experience</span>

                        <span class="graphic-meta-output">= Lost patients</span>

                    </div>

                </div>

            </div>



        </div>
    </div>
    <div class="elementor-element elementor-element-e00251d elementor-widget elementor-widget-html" data-id="e00251d"
        data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
        <!-- Component Styles -->

        <style>
            .banner-card-container {

                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                box-sizing: border-box;

                padding: 20px;

                background-color: #f8fafc;
                /* Page backdrop color matching the surrounding context */

            }



            .banner-card-box {

                max-width: 1140px;

                margin: 0 auto;

                background: #ffffff;

                border: 1px solid #e2e8f0;

                border-radius: 20px;

                padding: 10px 36px;

                display: flex;

                align-items: center;

                gap: 32px;

            }



            .banner-left-content {

                display: flex;

                align-items: center;

                gap: 28px;

                flex: 1;

            }



            .banner-avatar-circle {

                width: 80px;

                height: 80px;

                border-radius: 50%;

                overflow: hidden;

                flex-shrink: 0;

            }



            .banner-avatar-circle img {

                width: 100%;

                height: 100%;

                object-fit: cover;

            }



            .banner-statement-text {

                font-size: 1.45rem;

                font-weight: 700;

                color: #0b2545;
                /* Dark blue */

                line-height: 1.4;

                margin: 0;

                letter-spacing: -0.01em;

            }



            .banner-highlight-teal {

                color: #0a7372;
                /* Teal text color accent */

            }



            /* Responsive Design Breakdown */

            @media (max-width: 768px) {

                .banner-card-box {

                    padding: 32px 24px;

                }



                .banner-left-content {

                    flex-direction: column;

                    text-align: center;

                    gap: 20px;

                }

            }
        </style>



        <!-- Component Markup -->

        <div class="banner-card-container">

            <div class="banner-card-box">

                <div class="banner-left-content">

                    <!-- Circular Avatar Image -->

                    <div class="banner-avatar-circle">

                        <img decoding="async" src="{{ asset('assets/img/elevate/Untitled-1.png') }}" alt="Avatar">

                    </div>



                    <!-- Message Statement -->

                    <p class="banner-statement-text">

                        If any of this sounds familiar, you’re not losing patients to worse providers—you’re losing them to
                        practices with <span class="banner-highlight-teal">stronger digital experiences.</span>

                    </p>

                </div>

            </div>

        </div>

    </div>
    <div class="elementor-element elementor-element-ad067ce elementor-hidden-desktop elementor-hidden-tablet elementor-hidden-mobile elementor-widget elementor-widget-html"
        data-id="ad067ce" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
        <!-- Component Styles -->

        <style>
            .trap-banner-container {

                max-width: 1140px;

                margin: 0 auto;

                padding: 0 20px;

                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                box-sizing: border-box;

            }



            .trap-bottom-banner {

                background-color: #f0f4f8;
                /* Soft subtle gray-blue matching image */

                border-radius: 16px;

                padding: 24px 36px;

                display: flex;

                align-items: center;

                justify-content: space-between;

                gap: 24px;

                width: 100%;

                box-sizing: border-box;

            }



            .banner-left-info {

                display: flex;

                align-items: center;

                gap: 20px;

            }



            .banner-star-circle {

                width: 48px;

                height: 48px;

                background-color: #0a7372;
                /* Cancard Teal */

                border-radius: 50%;

                display: flex;

                align-items: center;

                justify-content: center;

                color: #ffffff;

                flex-shrink: 0;

            }



            .banner-star-circle svg {

                width: 22px;

                height: 22px;

                fill: currentColor;

            }



            .banner-statement-phrase {

                font-size: 1.15rem;

                color: #0b2240;

                margin: 0;

                line-height: 1.5;

            }



            .banner-statement-phrase strong {

                font-weight: 700;

            }



            .banner-statement-sub {

                display: block;

                color: #4b5c6d;

                margin-top: 2px;

                font-size: 1rem;

            }



            .btn-fix-action {

                display: inline-flex;

                align-items: center;

                gap: 12px;

                background-color: #0a7372;

                color: #ffffff;

                text-decoration: none;

                padding: 16px 32px;

                border-radius: 10px;

                font-weight: 600;

                font-size: 1.05rem;

                white-space: nowrap;

                transition: background-color 0.2s ease;

                border: none;

                cursor: pointer;

            }



            .btn-fix-action:hover {

                background-color: #085c5b;
                color: #ffffff;

            }



            .btn-fix-action svg {

                width: 18px;

                height: 18px;

                fill: none;

                stroke: #ffffff;

                stroke-width: 2.5;

            }



            /* Responsive Adjustments */

            @media (max-width: 992px) {

                .trap-bottom-banner {

                    flex-direction: column;

                    text-align: center;

                    padding: 32px 24px;

                }

                .banner-left-info {

                    flex-direction: column;

                }

                .btn-fix-action {

                    width: 100%;

                    justify-content: center;

                }

            }
        </style>



        <!-- Component Markup -->

        <div class="trap-banner-container">

            <div class="trap-bottom-banner">

                <div class="banner-left-info">

                    <div class="banner-star-circle">

                        <svg viewBox="0 0 24 24">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                            </polygon>
                        </svg>

                    </div>

                    <p class="banner-statement-phrase">

                        <strong>Your website should attract, inform, and convert — effortlessly.</strong>

                        <span class="banner-statement-sub">Let’s make it your strongest growth engine.</span>

                    </p>

                </div>

                <a class="btn-fix-action" href="/contact-us">

                    <span>Let's Fix That</span>

                    <svg viewBox="0 0 24 24">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>

                </a>

            </div>

        </div>
    </div>

    </div>
    <div class="elementor-element elementor-element-a360468 e-con e-atomic-element e-flexbox-base e-a360468-3719249 "
        data-id="a360468" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="a360468"
        data-e-type="e-flexbox" data-id="a360468">
        <div class="elementor-element elementor-element-941bea4 elementor-widget elementor-widget-html" data-id="941bea4"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                /* Header Section Styles */

                .specialty-section-header {

                    background-color: #eaf1ed;

                    padding: 60px 40px 20px 40px;

                    box-sizing: border-box;

                }



                .specialty-header-container {

                    max-width: 1140px;

                    margin: 0 auto;

                    text-align: left;

                }



                .specialty-label-wrapper {

                    display: flex;

                    align-items: center;

                    gap: 8px;

                    margin-bottom: 16px;

                }



                .specialty-label-line {

                    width: 16px;

                    height: 2px;

                    background-color: #0a7372;
                    /* Updated to Teal Green */

                }



                .specialty-label-text {

                    font-size: 0.75rem;

                    font-weight: 700;

                    text-transform: uppercase;

                    letter-spacing: 0.15em;

                    color: #4b6b60;

                }



                .specialty-main-title {

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    font-size: 2.75rem;

                    font-weight: 700;

                    color: #0b2545;

                    line-height: 1.15;

                    margin: 0 0 24px 0;

                    max-width: 650px;

                }



                .specialty-description {

                    font-size: 1.1rem;

                    color: #556b63;

                    line-height: 1.6;

                    margin: 0;

                    max-width: 780px;

                }



                /* --- Smart Balanced Grid Architecture --- */

                .industry-grid-section {

                    background-color: #eaf1ed;

                    padding: 20px 40px 60px 40px;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                }



                .industry-grid-container {

                    max-width: 1140px;

                    margin: 0 auto;

                    display: flex;

                    flex-wrap: wrap;

                    justify-content: center;
                    /* Centers the bottom row elements */

                    gap: 30px;

                }



                /* Individual Card Styles */

                .industry-grid-card {

                    background: #ffffff;

                    border-radius: 12px;

                    overflow: hidden;

                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);

                    display: flex;

                    flex-direction: column;

                    border: 1px solid #edf2f7;

                    transition: transform 0.3s ease, box-shadow 0.3s ease;

                    width: calc(33.333% - 20px);

                    min-width: 300px;

                    box-sizing: border-box;

                }



                .industry-grid-card:hover {

                    transform: translateY(-5px);

                    box-shadow: 0 10px 30px rgba(11, 37, 69, 0.08);

                }



                .card-media-zone {

                    position: relative;

                    width: 100%;

                    height: 180px;

                    background-color: #f1f5f9;

                }



                .card-media-zone img {

                    width: 100%;

                    height: 100%;

                    object-fit: cover;

                }



                .card-content-box {

                    padding: 24px;

                    display: flex;

                    flex-direction: column;

                    flex-grow: 1;

                }



                .industry-card-title {

                    font-size: 1.25rem;

                    font-weight: 700;

                    color: #0b2545;

                    margin: 0 0 12px 0;

                    line-height: 1.3;

                }



                .industry-card-desc {

                    font-size: 0.9rem;

                    color: #4b5c6d;

                    line-height: 1.6;

                    margin: 0;

                }



                /* --- CTA Button Section Styles (WEBSITE GREEN THEME) --- */

                .specialty-cta-zone {

                    width: 100%;

                    display: flex;

                    justify-content: center;

                    margin-top: 20px;

                }



                .btn-book-call {

                    display: inline-flex;

                    align-items: center;

                    justify-content: center;

                    gap: 10px;

                    background-color: #0a7372;
                    /* Website Green / Teal */

                    color: #ffffff !important;

                    text-decoration: none;

                    font-size: 1.05rem;

                    font-weight: 700;

                    padding: 16px 36px;

                    border-radius: 8px;

                    box-shadow: 0 4px 14px rgba(10, 115, 114, 0.25);

                    transition: all 0.3s ease;

                }



                /* Hover State: Background changes to Navy, Text stays white */

                .btn-book-call:hover {

                    background-color: #0b2545;
                    /* Dark Navy Hover */

                    color: #ffffff !important;

                    box-shadow: 0 6px 20px rgba(11, 37, 69, 0.3);

                    transform: translateY(-2px);

                }



                /* --- Responsive Grid Breakdowns --- */

                @media (max-width: 992px) {

                    .industry-grid-card {

                        width: calc(50% - 15px);

                    }

                }



                @media (max-width: 768px) {

                    .specialty-section-header {

                        padding: 40px 20px 20px 20px;

                    }

                    .specialty-main-title {

                        font-size: 2.1rem;

                    }

                    .industry-grid-section {

                        padding: 20px 20px 40px 20px;

                    }

                }



                @media (max-width: 680px) {

                    .industry-grid-card {

                        width: 100%;

                    }

                    .btn-book-call {

                        width: 100%;

                        padding: 14px 24px;

                    }

                }
            </style>



            <!-- Component Markup -->



            <!-- 1. Header Area -->

            <div class="specialty-section-header">

                <div class="specialty-header-container">

                    <div class="specialty-label-wrapper">

                        <div class="specialty-label-line"></div>

                        <span class="specialty-label-text">Built by specialty</span>

                    </div>

                    <h2 class="specialty-main-title">Marketing Built Around Your Industry</h2>

                    <p class="specialty-description">

                        Every industry has unique marketing challenges. That's why we tailor our websites and digital
                        marketing strategies to your specialty and growth goals.

                    </p>

                </div>

            </div>



            <!-- 2. Clean Balanced Visible Flex-Grid Container -->

            <div class="industry-grid-section">

                <div class="industry-grid-container">



                    <!-- Card 1: Healthcare -->

                    <div class="industry-grid-card">

                        <div class="card-media-zone">

                            <img decoding="async" src="{{ asset('assets/img/elevate/icons_Healthcare-1.webp') }}"
                                alt="Healthcare" />

                        </div>

                        <div class="card-content-box">

                            <h3 class="industry-card-title">Healthcare</h3>

                            <p class="industry-card-desc">Patient-acquisition funnels, appointment-request flows, and local
                                SEO that gets you found by patients searching for "doctor near me."</p>

                        </div>

                    </div>



                    <!-- Card 2: Aesthetic -->

                    <div class="industry-grid-card">

                        <div class="card-media-zone">

                            <img decoding="async" src="{{ asset('assets/img/elevate/icons_Medspa-1.webp') }}"
                                alt="Aesthetic" />

                        </div>

                        <div class="card-content-box">

                            <h3 class="industry-card-title">Aesthetic</h3>

                            <p class="industry-card-desc">Conversion-focused design for high-ticket aesthetic services,
                                before/after galleries, and booking systems that reduce front-desk workload.</p>

                        </div>

                    </div>



                    <!-- Card 3: Education -->

                    <div class="industry-grid-card">

                        <div class="card-media-zone">

                            <img decoding="async" src="{{ asset('assets/img/elevate/icons_Education-1.webp') }}"
                                alt="Education" />

                        </div>

                        <div class="card-content-box">

                            <h3 class="industry-card-title">Education</h3>

                            <p class="industry-card-desc">Enrollment-focused websites and local SEO that help prospective
                                students and parents find, compare, and choose your institution with confidence.</p>

                        </div>

                    </div>



                    <!-- Card 4: Government -->

                    <div class="industry-grid-card">

                        <div class="card-media-zone">

                            <img decoding="async" src="{{ asset('assets/img/elevate/Government.jpg') }}"
                                alt="Government" />

                        </div>

                        <div class="card-content-box">

                            <h3 class="industry-card-title">Government</h3>

                            <p class="industry-card-desc">Accessible, compliant websites (WCAG/508) and citizen-first
                                design that make it easy for residents to find services, submit requests, and get answers —
                                without wading through outdated portals.</p>

                        </div>

                    </div>



                    <!-- Card 5: Retail & Ecommerce -->

                    <div class="industry-grid-card">

                        <div class="card-media-zone">

                            <img decoding="async" src="{{ asset('assets/img/elevate/Retail.jpg') }}"
                                alt="Retail & Ecommerce" />

                        </div>

                        <div class="card-content-box">

                            <h3 class="industry-card-title">Retail & Ecommerce</h3>

                            <p class="industry-card-desc">Conversion-optimized storefronts, seamless checkout experiences,
                                and local SEO that turn browsers into buyers — whether you're driving foot traffic to a
                                physical location, building an online store, or managing both.</p>

                        </div>

                    </div>



                    <!-- CTA Zone: Book a Call -->

                    <div class="specialty-cta-zone">

                        <a href="{{ route('contactus') }}" class="btn-book-call">Book a call</a>

                    </div>



                </div>

            </div>
        </div>

    </div>
    <div class="elementor-element elementor-element-5ef9e00 e-con e-atomic-element e-flexbox-base e-5ef9e00-b0f5f42 "
        data-id="5ef9e00" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="5ef9e00"
        data-e-type="e-flexbox" data-id="5ef9e00">
        <div class="elementor-element elementor-element-c1bf424 elementor-widget elementor-widget-html" data-id="c1bf424"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                /* 1. Body & Section Safety Lock */

                html,
                body {

                    max-width: 100% !important;

                    overflow-x: hidden !important;

                }



                .fullstack-section {

                    width: 100%;

                    max-width: 100%;

                    padding: 80px 20px;

                    background-image: url("{{ asset('assets/img/elevate/bg-2-02.jpg') }}");

                    background-size: cover;

                    background-position: center center;

                    background-repeat: no-repeat;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                    position: relative;

                    overflow-x: hidden !important;
                    /* Page Hilna Stop */

                }



                .fullstack-container {

                    width: 100%;

                    max-width: 1180px;

                    margin: 0 auto;

                    display: grid;

                    grid-template-columns: 0.75fr 1.25fr;

                    gap: 50px;

                    align-items: center;

                    box-sizing: border-box;

                }



                /* Left Side Heading */

                .fullstack-title-box {

                    text-align: left;

                    box-sizing: border-box;

                }



                .fullstack-main-title {

                    font-size: 3.2rem;

                    font-weight: 700;

                    color: #000000;

                    margin: 0;

                    letter-spacing: -0.02em;

                    line-height: 1.15;

                    word-break: break-word;

                }



                /* Right Side Grid */

                .fullstack-grid {

                    display: grid;

                    grid-template-columns: repeat(3, 1fr);

                    gap: 20px;

                    width: 100%;

                    box-sizing: border-box;

                }



                /* Fixed Dimension Card */

                .fullstack-card {

                    background-color: rgba(255, 255, 255, 0.95);

                    border: 1.5px solid #0a7372;

                    border-radius: 4px;

                    padding: 24px 16px;

                    box-sizing: border-box;

                    height: 240px;

                    cursor: pointer;

                    transition: background-color 0.3s ease, border-color 0.3s ease;

                    position: relative;

                    backdrop-filter: blur(4px);

                    overflow: hidden;

                    display: flex;

                    flex-direction: column;

                    align-items: center;

                    justify-content: center;

                    text-align: center;

                }



                .card-default-state {

                    display: flex;

                    flex-direction: column;

                    align-items: center;

                    justify-content: center;

                    width: 100%;

                    height: 100%;

                    transition: opacity 0.3s ease;

                }



                /* Bigger Icon Backdrop Circle */

                .card-icon-container {

                    width: 90px;

                    height: 90px;

                    border-radius: 50%;

                    background-color: #eaf6f5;

                    display: flex;

                    align-items: center;

                    justify-content: center;

                    margin-bottom: 14px;

                    flex-shrink: 0;

                }



                /* Bigger Icon Image Inside */

                .card-icon-container img {
                    max-width: 50px;
                    max-height: 50px;
                    width: auto;
                    height: auto;
                    object-fit: contain;
                    display: block;
                }



                .card-title-text {

                    font-size: 1.05rem;

                    font-weight: 700;

                    color: #0a7372;

                    margin: 0;

                    line-height: 1.3;

                }



                /* Hover Overlay State */

                .card-hover-state {

                    position: absolute;

                    top: 0;

                    left: 0;

                    width: 100%;

                    height: 100%;

                    padding: 24px 20px;

                    box-sizing: border-box;

                    background-color: #061324;

                    display: flex;

                    flex-direction: column;

                    justify-content: flex-start;

                    align-items: flex-start;

                    text-align: left;

                    opacity: 0;

                    visibility: hidden;

                    transition: opacity 0.3s ease, visibility 0.3s ease;

                }



                .card-desc-text {

                    font-size: 0.88rem;

                    color: #ffffff;

                    line-height: 1.5;

                    margin: 0;

                }



                /* Plus icon badge */

                .card-hover-badge {

                    position: absolute;

                    bottom: 12px;

                    right: 12px;

                    font-size: 10px;

                    width: 14px;

                    height: 14px;

                    background-color: #ff4d4d;

                    color: #ffffff;

                    display: flex;

                    align-items: center;

                    justify-content: center;

                    font-weight: bold;

                    border-radius: 2px;

                }



                /* HOVER TRIGGER */

                .fullstack-card:hover {

                    border-color: #061324;

                }



                .fullstack-card:hover .card-default-state {

                    opacity: 0;

                }



                .fullstack-card:hover .card-hover-state {

                    opacity: 1;

                    visibility: visible;

                }



                /* Responsive Breakdown */

                @media (max-width: 992px) {

                    .fullstack-section {

                        padding: 60px 20px;

                    }

                    .fullstack-container {

                        grid-template-columns: 1fr;

                        gap: 36px;

                    }

                    .fullstack-main-title {

                        font-size: 2.5rem;

                        text-align: center;

                    }

                }



                @media (max-width: 768px) {

                    .fullstack-grid {

                        grid-template-columns: repeat(2, 1fr);

                        gap: 16px;

                    }

                }



                @media (max-width: 520px) {

                    .fullstack-section {

                        padding: 40px 16px;

                    }

                    .fullstack-grid {

                        grid-template-columns: 1fr;

                        gap: 16px;

                    }

                    .fullstack-main-title {

                        font-size: 2rem;

                    }

                }
            </style>



            <!-- Component Markup -->

            <section class="fullstack-section">

                <div class="fullstack-container">



                    <!-- Left Column Title -->

                    <div class="fullstack-title-box">

                        <h2 class="fullstack-main-title">

                            The Full Stack<br>

                            Behind Your<br>

                            Growth

                        </h2>

                    </div>



                    <!-- Right Column 3-Column Grid -->

                    <div class="fullstack-grid">



                        <!-- Box 1 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async"
                                        src="{{ asset('assets/img/elevate/icons2_Website-developmeny.png') }}"
                                        alt="Website Design & Development" />

                                </div>

                                <h3 class="card-title-text">Website Design & Development</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Fast, mobile-first websites designed to load quickly, build trust
                                    instantly, and guide visitors toward booking.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                        <!-- Box 2 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2_UI-UX.png') }}"
                                        alt="UI/UX Design" />

                                </div>

                                <h3 class="card-title-text">UI/UX Design</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Customer-journey mapping and interface design that removes the
                                    friction costing you customers before they ever convert.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                        <!-- Box 3 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2_SEO.png') }}"
                                        alt="SEO" />

                                </div>

                                <h3 class="card-title-text">SEO</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Local and organic search strategies that get your business found
                                    by high-intent customers ready to book.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                        <!-- Box 4 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async"
                                        src="{{ asset('assets/img/elevate/icons2_Perfromance-Marketing.png') }}"
                                        alt="Performance Marketing" />

                                </div>

                                <h3 class="card-title-text">Performance Marketing</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Paid search and social campaigns built around
                                    cost-per-acquisition, tying every dollar back to bookings.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                        <!-- Box 5 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2_Social-Media.png') }}"
                                        alt="Social Media" />

                                </div>

                                <h3 class="card-title-text">Social Media</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Platform-specific content and ad management that builds trust and
                                    stays top-of-mind with customers.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                        <!-- Box 6 -->

                        <div class="fullstack-card">

                            <div class="card-default-state">

                                <div class="card-icon-container">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons2_Content.png') }}"
                                        alt="Content Marketing" />

                                </div>

                                <h3 class="card-title-text">Content Marketing</h3>

                            </div>

                            <div class="card-hover-state">

                                <p class="card-desc-text">Blog and resource content that answers your customers' questions
                                    before they ask — building authority and feeding your SEO at the same time.</p>

                                <span class="card-hover-badge">+</span>

                            </div>

                        </div>



                    </div>



                </div>

            </section>
        </div>
        <div class="elementor-element elementor-element-5bddb2f elementor-widget elementor-widget-html" data-id="5bddb2f"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                .cancard-cta-section {

                    padding: 20px 20px;

                    background-color: #ffffff;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                }



                .cancard-cta-container {

                    max-width: 1140px;

                    margin: 0 auto;

                    /* Cancard Navy to Dark Navy Gradient Card Background */

                    background: linear-gradient(135deg, #0b2240 0%, #061324 100%);

                    border-radius: 24px;

                    padding: 60px 80px;

                    display: flex;

                    align-items: center;

                    justify-content: space-between;

                    gap: 48px;

                    position: relative;

                    overflow: hidden;

                    box-shadow: 0 20px 40px rgba(11, 34, 64, 0.15);

                }



                /* Soft teal wash radial glow effect */

                .cancard-cta-container::after {

                    content: '';

                    position: absolute;

                    top: -30%;

                    right: -10%;

                    width: 450px;

                    height: 450px;

                    border-radius: 50%;

                    background: radial-gradient(circle, rgba(10, 115, 114, 0.2) 0%, rgba(10, 115, 114, 0) 70%);

                    pointer-events: none;

                    z-index: 1;

                }



                .cta-content-column {

                    flex: 1.2;

                    position: relative;

                    z-index: 2;

                }



                /* Small upper sub-heading label */

                .cta-top-label {

                    font-size: 2rem;

                    font-weight: 700;

                    color: #ffffff;

                    margin: 0 0 16px 0;

                    letter-spacing: -0.02em;

                    line-height: 1.2;

                }



                .cta-top-label span {

                    color: #0b9e97;

                    display: block;

                    font-size: 1.25rem;

                    text-transform: uppercase;

                    letter-spacing: 0.05em;

                    margin-bottom: 8px;

                    font-weight: 700;

                }



                /* Main Statement Text */

                .cta-main-statement {

                    font-size: 1.15rem;

                    color: #cbd5e1;

                    line-height: 1.6;

                    margin: 0 0 36px 0;

                    font-weight: 400;

                    max-width: 520px;

                }



                /* Premium Action Trigger Button Container */

                .cta-btn-wrapper {

                    display: flex;

                    align-items: center;

                }



                .btn-strategy-call {

                    display: inline-flex;

                    align-items: center;

                    gap: 12px;

                    background-color: #0a7372;
                    /* Cancard Teal */

                    color: #ffffff;
                    /* Default Text White */

                    text-decoration: none;

                    padding: 16px 36px;

                    border-radius: 12px;

                    font-weight: 600;

                    font-size: 1rem;

                    box-shadow: 0 4px 14px rgba(10, 115, 114, 0.3);

                    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);

                    border: none;

                    cursor: pointer;

                }



                .btn-strategy-call:hover {

                    background-color: #085c5b;

                    color: #ffffff;
                    /* Forces text color to stay white on hover */

                    box-shadow: 0 6px 20px rgba(10, 115, 114, 0.45);

                    transform: translateY(-2px);

                }



                .btn-strategy-call svg {

                    width: 18px;

                    height: 18px;

                    fill: none;

                    stroke: #ffffff;
                    /* Arrow default white */

                    stroke-width: 2.5;

                    transition: transform 0.2s ease, stroke 0.2s ease;

                }



                .btn-strategy-call:hover svg {

                    stroke: #ffffff;
                    /* Forces arrow color to stay white on hover */

                    transform: translateX(4px);

                }



                /* Right column structured image frame setup */

                .cta-visual-column {

                    flex: 0.8;

                    display: flex;

                    justify-content: flex-end;

                    align-items: center;

                    position: relative;

                    z-index: 2;

                }



                .cta-image-wrapper {

                    width: 100%;

                    max-width: 360px;

                    height: 240px;

                    border-radius: 16px;

                    overflow: hidden;

                    border: 1px solid rgba(255, 255, 255, 0.1);

                    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);

                }



                .cta-image-wrapper img {

                    width: 100%;

                    height: 100%;

                    object-fit: cover;

                    display: block;

                }



                /* Responsive Breakdown adjustments */

                @media (max-width: 992px) {

                    .cancard-cta-container {

                        padding: 50px;

                        gap: 32px;

                    }

                    .cta-top-label {
                        font-size: 1.75rem;
                    }

                    .cta-image-wrapper {
                        max-width: 280px;
                        height: 200px;
                    }

                }



                @media (max-width: 768px) {

                    .cancard-cta-section {
                        padding: 40px 16px;
                    }

                    .cancard-cta-container {

                        flex-direction: column;

                        text-align: center;

                        padding: 44px 24px;

                        gap: 40px;

                    }

                    .cta-main-statement {

                        margin: 0 auto 32px auto;

                    }

                    .cta-btn-wrapper {

                        justify-content: center;

                    }

                    .btn-strategy-call {

                        width: 100%;

                        justify-content: center;

                    }

                    .cta-visual-column {

                        width: 100%;

                        justify-content: center;

                    }

                    .cta-image-wrapper {

                        max-width: 100%;

                        height: 220px;

                    }

                }
            </style>



            <!-- Component Markup -->

            <section class="cancard-cta-section">

                <div class="cancard-cta-container">



                    <!-- Text Details Frame Layer -->

                    <div class="cta-content-column">

                        <h2 class="cta-top-label">

                            <span>Growth Strategy</span>

                            Need more than just a new website?

                        </h2>

                        <p class="cta-main-statement">

                            We combine web design, SEO, paid advertising, and content marketing into one growth strategy.

                        </p>

                        <div class="cta-btn-wrapper">

                            <a href="{{ route('contactus') }}" class="btn-strategy-call">

                                <span>Book a Strategy Call</span>

                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>

                            </a>

                        </div>

                    </div>



                    <!-- Right Side Structured Custom Image Frame -->

                    <div class="cta-visual-column">

                        <div class="cta-image-wrapper">

                            <img decoding="async"
                                src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80"
                                alt="Strategy Growth Engine Asset" />

                        </div>

                    </div>



                </div>

            </section>
        </div>

    </div>
    <div class="elementor-element elementor-element-fe967fb e-con e-atomic-element e-flexbox-base e-e8beed2 "
        data-id="fe967fb" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="fe967fb"
        data-e-type="e-flexbox" data-id="fe967fb">
        <div class="elementor-element elementor-element-6fb80c6 elementor-widget elementor-widget-html" data-id="6fb80c6"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                /* 1. Body & Section Safety Lock */

                html,
                body {

                    max-width: 100% !important;

                    overflow-x: hidden !important;

                }



                .why-us-section {

                    width: 100%;

                    max-width: 100%;

                    padding: 80px 20px;

                    background-position: center center;

                    background-repeat: no-repeat;

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                    position: relative;

                    overflow-x: hidden !important;

                }



                .why-us-container {

                    max-width: 1140px;

                    margin: 0 auto;

                    position: relative;

                    z-index: 2;

                }



                /* Top small accent label */

                .why-us-tagline {

                    display: flex;

                    align-items: center;

                    gap: 8px;

                    margin-bottom: 16px;

                }



                .why-us-tagline-line {

                    width: 16px;

                    height: 2px;

                    background-color: #0a7372;
                    /* Cancard Teal Accent Line */

                }



                .why-us-tagline-text {

                    font-size: 0.75rem;

                    font-weight: 700;

                    text-transform: uppercase;

                    letter-spacing: 0.15em;

                    color: #0a7372;
                    /* Cancard Teal */

                }



                /* Main Section Heading */

                .why-us-heading {

                    font-size: 2.5rem;

                    font-weight: 700;

                    color: #0b2240;
                    /* Cancard Navy */

                    line-height: 1.2;

                    margin: 0 0 54px 0;

                    max-width: 600px;

                    letter-spacing: -0.02em;

                }



                /* 2x2 Feature Grid Layout */

                .why-us-grid {

                    display: grid;

                    grid-template-columns: repeat(2, 1fr);

                    gap: 32px 28px;

                }



                /* Semi-transparent rounded feature cards */

                .why-us-card {

                    background: rgba(255, 255, 255, 0.92);

                    border: 1px solid rgba(10, 115, 114, 0.2);

                    border-radius: 16px;

                    padding: 36px 32px;

                    display: flex;

                    align-items: flex-start;

                    gap: 20px;

                    box-shadow: 0 10px 30px rgba(11, 34, 64, 0.03);

                    backdrop-filter: blur(8px);

                    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;

                }



                .why-us-card:hover {

                    transform: translateY(-4px);

                    box-shadow: 0 16px 35px rgba(11, 34, 64, 0.08);

                    border-color: #0a7372;

                }



                /* Circular icon badges using Cancard Navy */

                .why-us-icon-circle {

                    width: 52px;

                    height: 52px;

                    border-radius: 50%;

                    background-color: #0b2240;
                    /* Cancard Navy background */

                    display: flex;

                    align-items: center;

                    justify-content: center;

                    flex-shrink: 0;

                }



                .why-us-icon-circle svg {

                    width: 24px;

                    height: 24px;

                    fill: none;

                    stroke: #ffffff;
                    /* White clean line icons */

                    stroke-width: 2;

                    stroke-linecap: round;

                    stroke-linejoin: round;

                }



                /* Card texts alignment */

                .why-us-card-content {

                    display: flex;

                    flex-direction: column;

                    gap: 8px;

                }



                .why-us-card-title {

                    font-size: 1.25rem;

                    font-weight: 700;

                    color: #0b2240;
                    /* Cancard Navy */

                    margin: 0;

                    line-height: 1.3;

                }



                .why-us-card-description {

                    font-size: 0.95rem;

                    color: #4b5c6d;

                    line-height: 1.6;

                    margin: 0;

                }



                /* Responsive adjustments */

                @media (max-width: 860px) {

                    .why-us-grid {

                        grid-template-columns: 1fr;

                        gap: 24px;

                    }

                    .why-us-heading {

                        font-size: 2.1rem;

                        margin-bottom: 40px;

                    }

                    .why-us-section {

                        padding: 60px 20px;

                    }

                    .why-us-card {

                        padding: 28px;

                    }

                }
            </style>



            <!-- Component Markup -->

            <div class="why-us-section">

                <div class="why-us-container">



                    <!-- Top Hierarchy Block -->

                    <div class="why-us-tagline">

                        <div class="why-us-tagline-line"></div>

                        <span class="why-us-tagline-text">Why Us</span>

                    </div>

                    <h2 class="why-us-heading">What Makes Us Different</h2>



                    <!-- Feature Grid Box -->

                    <div class="why-us-grid">



                        <!-- Card 1: Industry-specialized -->

                        <div class="why-us-card">

                            <div class="why-us-icon-circle">

                                <!-- Target / Custom Flow Icon -->

                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <circle cx="12" cy="12" r="6"></circle>
                                    <circle cx="12" cy="12" r="2"></circle>
                                </svg>

                            </div>

                            <div class="why-us-card-content">

                                <h3 class="why-us-card-title">Industry-specialized, not one-size-fits-all</h3>

                                <p class="why-us-card-description">We don't reuse the same website for dental practices and
                                    law firms. Every strategy starts with your industry's actual customer journey.</p>

                            </div>

                        </div>



                        <!-- Card 2: Compliance-aware -->

                        <div class="why-us-card">

                            <div class="why-us-icon-circle">

                                <!-- Shield Icon -->

                                <svg viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>

                            </div>

                            <div class="why-us-card-content">

                                <h3 class="why-us-card-title">Compliance-aware from day one</h3>

                                <p class="why-us-card-description">HIPAA-conscious forms for healthcare, WCAG/508
                                    accessibility for government and public-facing sites, privacy-conscious data handling
                                    for every intake form we build.</p>

                            </div>

                        </div>



                        <!-- Card 3: Decisions backed by mechanics -->

                        <div class="why-us-card">

                            <div class="why-us-icon-circle">

                                <!-- Settings / Mechanics Icon -->

                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>

                            </div>

                            <div class="why-us-card-content">

                                <h3 class="why-us-card-title">Decisions backed by mechanics, not opinion</h3>

                                <p class="why-us-card-description">We test button placement, form length, page load speed,
                                    and booking-flow friction against real user behavior — not personal taste or trends.</p>

                            </div>

                        </div>



                        <!-- Card 4: One team, full accountability (FIXED ICON) -->

                        <div class="why-us-card">

                            <div class="why-us-icon-circle">

                                <!-- Clean Team/Users Group SVG Icon -->

                                <svg viewBox="0 0 24 24">

                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>

                                    <circle cx="9" cy="7" r="4"></circle>

                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>

                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>

                                </svg>

                            </div>

                            <div class="why-us-card-content">

                                <h3 class="why-us-card-title">One team, full accountability</h3>

                                <p class="why-us-card-description">Your SEO strategist, your web developer, and your
                                    designer sit in the same room. No handoffs between three vendors blaming each other when
                                    something underperforms.</p>

                            </div>

                        </div>



                    </div>

                </div>

            </div>
        </div>

    </div>
    <div class="elementor-element elementor-element-ebd9df4 e-flex e-con-boxed e-con e-parent" data-id="ebd9df4"
        data-element_type="container" data-e-type="container">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-46a704c elementor-widget elementor-widget-html"
                data-id="46a704c" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <!-- Component Styles -->

                <style>
                    .how-we-work-section {

                        background-color: #ffffff;

                        padding: 40px 20px;

                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                        box-sizing: border-box;

                    }



                    .how-we-work-container {

                        max-width: 1140px;

                        margin: 0 auto;

                    }



                    /* Section Top Typography styling */

                    .how-we-work-header {

                        text-align: center;

                        margin-bottom: 64px;

                    }



                    .how-we-work-header h2 {

                        font-size: 3.25rem;

                        font-weight: 700;

                        color: #0b2240;
                        /* Cancard Navy */

                        margin: 0 0 16px 0;

                        letter-spacing: -0.03em;

                    }



                    .how-we-work-header p {

                        font-size: 1.2rem;

                        color: #4b5c6d;

                        line-height: 1.5;

                        margin: 0 auto;

                        max-width: 620px;

                    }



                    /* Process Columns Lineup Flex Grid */

                    .how-we-work-flow {

                        display: flex;

                        justify-content: space-between;

                        align-items: flex-start;

                        gap: 24px;

                    }



                    .how-we-work-step {

                        flex: 1;

                        display: flex;

                        flex-direction: column;

                        align-items: center;

                        text-align: center;

                        position: relative;

                    }



                    /* Connecting Dotted Line + Arrow for Desktop Layout */

                    .how-we-work-step:not(:last-child)::after {

                        content: '';

                        position: absolute;

                        top: 60px;
                        /* Aligns perfectly with the center of the 120px circles */

                        left: calc(50% + 60px);
                        /* Starts from the right edge of the current circle */

                        width: calc(100% - 96px);
                        /* Fills the space dynamically between circles */

                        height: 2px;

                        border-bottom: 2px dotted #0a7372;
                        /* Cancard Teal Dotted Line */



                        /* Inline URL Encoded SVG Arrow Indicator */

                        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230a7372' stroke-width='4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M8.25 4.5l7.5 7.5-7.5 7.5'/%3E%3C/svg%3E");

                        background-position: right center;

                        background-repeat: no-repeat;

                        background-size: 10px;

                        padding-right: 4px;

                        z-index: 5;

                    }



                    /* Distinct massive light teal backdrop rings for imagery */

                    .how-we-work-icon-circle {

                        width: 120px;

                        height: 120px;

                        border-radius: 50%;

                        background-color: #f0f7f4;

                        display: flex;

                        align-items: center;

                        justify-content: center;

                        margin-bottom: 24px;

                        transition: transform 0.3s ease;

                    }



                    .how-we-work-step:hover .how-we-work-icon-circle {

                        transform: translateY(-4px);

                    }



                    /* Icons size increased from 64px to 85px */

                    .how-we-work-icon-circle img {
                        max-width: 120px;
                        max-height: 120px;
                        width: auto;
                        height: auto;
                        object-fit: contain;
                        display: block;
                    }



                    /* Step index circular tracking counts */

                    .how-we-work-num-label {

                        width: 32px;

                        height: 32px;

                        border-radius: 50%;

                        background-color: #0a7372;
                        /* Cancard Teal */

                        color: #ffffff;

                        font-size: 0.85rem;

                        font-weight: 700;

                        display: flex;

                        align-items: center;

                        justify-content: center;

                        margin-bottom: 18px;

                    }



                    .how-we-work-step-title {

                        font-size: 1.4rem;

                        font-weight: 700;

                        color: #0b2240;
                        /* Cancard Navy */

                        margin: 0 0 12px 0;

                    }



                    .how-we-work-underline {

                        width: 24px;

                        height: 2px;

                        background-color: #0a7372;

                        margin-bottom: 16px;

                        border-radius: 1px;

                    }



                    .how-we-work-description {

                        font-size: 0.92rem;

                        color: #4b5c6d;

                        line-height: 1.6;

                        margin: 0;

                        max-width: 260px;

                    }



                    /* Responsive Adjustments: Turning into a Vertical Downward Line + Arrow on Mobile */

                    @media (max-width: 992px) {

                        .how-we-work-flow {

                            flex-direction: column;

                            align-items: center;

                            gap: 72px;

                        }



                        .how-we-work-step:not(:last-child)::after {

                            top: auto;

                            bottom: -56px;

                            left: 50%;

                            transform: translateX(-50%);

                            width: 2px;

                            height: 40px;

                            border-bottom: none;

                            border-left: 2px dotted #0a7372;



                            /* Downward SVG Arrow */

                            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230a7372' stroke-width='4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E");

                            background-position: center bottom;

                            background-repeat: no-repeat;

                            background-size: 12px;

                            padding-right: 0;

                            padding-bottom: 4px;

                        }



                        .how-we-work-description {

                            max-width: 340px;

                        }

                    }



                    @media (max-width: 640px) {

                        .how-we-work-header h2 {

                            font-size: 2.25rem;

                        }

                        .how-we-work-section {

                            padding: 60px 20px;

                        }

                    }
                </style>



                <!-- Component Markup -->

                <section class="how-we-work-section">

                    <div class="how-we-work-container">



                        <!-- Header Content -->

                        <div class="how-we-work-header">

                            <h2>How We Work</h2>

                            <p>A clear, proven process to turn your digital ecosystem into your top source of sustainable
                                growth.</p>

                        </div>



                        <!-- 4 Steps Alignment Box -->

                        <div class="how-we-work-flow">



                            <!-- Step 1: Free Audit -->

                            <div class="how-we-work-step">

                                <div class="how-we-work-icon-circle">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons-07-2-scaled.png') }}"
                                        alt="Free Audit Icon" />

                                </div>

                                <div class="how-we-work-num-label">01</div>

                                <h3 class="how-we-work-step-title">Free Audit</h3>

                                <div class="how-we-work-underline"></div>

                                <p class="how-we-work-description">Review your current site speed, mobile experience,
                                    search visibility, and booking flow.</p>

                            </div>



                            <!-- Step 2: Strategy -->

                            <div class="how-we-work-step">

                                <div class="how-we-work-icon-circle">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons-04-2-scaled.png') }}"
                                        alt="Strategy Roadmap Icon" />

                                </div>

                                <div class="how-we-work-num-label">02</div>

                                <h3 class="how-we-work-step-title">Strategy</h3>

                                <div class="how-we-work-underline"></div>

                                <p class="how-we-work-description">Map your specific customer journey — how people in your
                                    industry actually search, compare, and decide — and build a roadmap.</p>

                            </div>



                            <!-- Step 3: Design & Build -->

                            <div class="how-we-work-step">

                                <div class="how-we-work-icon-circle">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons-05-2-scaled.png') }}"
                                        alt="Design and Build Icon" />

                                </div>

                                <div class="how-we-work-num-label">03</div>

                                <h3 class="how-we-work-step-title">Design & Build</h3>

                                <div class="how-we-work-underline"></div>

                                <p class="how-we-work-description">We design around your customer's decision points,
                                    develop on a fast, mobile-first foundation, and launch.</p>

                            </div>



                            <!-- Step 4: Optimize & Grow -->

                            <div class="how-we-work-step">

                                <div class="how-we-work-icon-circle">

                                    <img decoding="async" src="{{ asset('assets/img/elevate/icons-06-2-scaled.png') }}"
                                        alt="Optimize and Grow Icon" />

                                </div>

                                <div class="how-we-work-num-label">04</div>

                                <h3 class="how-we-work-step-title">Optimize & Grow</h3>

                                <div class="how-we-work-underline"></div>

                                <p class="how-we-work-description">Track what's working post-launch — search rankings,
                                    booking rates, ad performance — and adjust monthly. Growth doesn't stop at launch.</p>

                            </div>



                        </div>

                    </div>

                </section>
            </div>
        </div>
    </div>
    <div class="elementor-element elementor-element-cd64dcf e-con e-atomic-element e-flexbox-base e-39cf092 "
        data-id="cd64dcf" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="cd64dcf"
        data-e-type="e-flexbox" data-id="cd64dcf">
        <div class="elementor-element elementor-element-eed3067 elementor-widget elementor-widget-html" data-id="eed3067"
            data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <!-- Component Styles -->

            <style>
                .cta-banner-wrapper {

                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

                    box-sizing: border-box;

                    padding: 40px 20px;

                    background-color: #f7fafc;
                    /* Matching background light gray/blue canvas */

                }



                .cta-banner-card {

                    max-width: 1200px;

                    margin: 0 auto;

                    background: #ffffff;

                    border: 1px solid #e2e8f0;

                    border-radius: 20px;

                    padding: 40px;

                    display: flex;

                    align-items: center;

                    justify-content: space-between;

                    gap: 32px;

                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);

                }



                .cta-left-zone {

                    display: flex;

                    align-items: center;

                    gap: 32px;

                    flex: 1;

                }



                /* Left decorative circle badge */

                .cta-badge-circle {

                    width: 100px;

                    height: 100px;

                    border-radius: 50%;

                    background-color: #eaf6f5;

                    display: flex;

                    align-items: center;

                    justify-content: center;

                    flex-shrink: 0;

                }



                .cta-badge-circle svg {

                    width: 48px;

                    height: 48px;

                    fill: none;

                    stroke: #0a7372;

                    stroke-width: 1.8;

                }



                /* Vertical line divider */

                .cta-vertical-line {

                    width: 1px;

                    height: 100px;

                    background-color: #e2e8f0;

                    flex-shrink: 0;

                }



                .cta-text-content {

                    flex: 1;

                }



                /* Serif styling for top primary text */

                .cta-heading {

                    font-family: Georgia, serif;

                    font-size: 2rem;

                    font-weight: 700;

                    color: #0b2240;
                    /* Dark Navy */

                    line-height: 1.25;

                    margin: 0 0 14px 0;

                    letter-spacing: -0.01em;

                }



                .cta-heading span {

                    color: #0a7372;
                    /* Secondary green tint */

                }



                .cta-description {

                    font-size: 1rem;

                    color: #4b5c6d;

                    line-height: 1.5;

                    margin: 0;

                }



                .cta-right-zone {

                    display: flex;

                    flex-direction: column;

                    align-items: flex-start;

                    gap: 16px;

                    flex-shrink: 0;

                }



                /* Action button */

                .cta-primary-btn {

                    display: inline-flex;

                    align-items: center;

                    justify-content: space-between;

                    gap: 20px;

                    background-color: #008f87;

                    color: #ffffff;

                    text-decoration: none;

                    padding: 16px 28px;

                    border-radius: 10px;

                    font-weight: 600;

                    font-size: 1rem;

                    transition: background-color 0.2s ease;

                    border: none;

                    cursor: pointer;

                    box-shadow: 0 4px 14px rgba(0, 143, 135, 0.2);

                }



                .cta-primary-btn:hover {

                    background-color: #007770;

                }



                .cta-primary-btn svg {

                    width: 18px;

                    height: 18px;

                    fill: none;

                    stroke: currentColor;

                    stroke-width: 2.5;

                }



                /* Small trust subtext badge */

                .cta-trust-badge {

                    display: flex;

                    align-items: center;

                    gap: 8px;

                    color: #4b5c6d;

                    font-size: 0.9rem;

                }



                .cta-trust-badge svg {

                    width: 18px;

                    height: 18px;

                    fill: none;

                    stroke: #0a7372;

                    stroke-width: 2;

                }



                /* Responsive Breakdown adjustments */

                @media (max-width: 992px) {

                    .cta-banner-card {

                        flex-direction: column;

                        padding: 40px 24px;

                        gap: 40px;

                    }



                    .cta-left-zone {

                        flex-direction: column;

                        text-align: center;

                        gap: 24px;

                    }



                    .cta-vertical-line {

                        display: none;

                    }



                    .cta-right-zone {

                        align-items: center;

                        width: 100%;

                    }



                    .cta-primary-btn {

                        width: 100%;

                        justify-content: center;

                    }

                }
            </style>



            <!-- Component Markup -->

            <div class="cta-banner-wrapper">

                <div class="cta-banner-card">



                    <!-- Left Side: Badge and Headings -->

                    <div class="cta-left-zone">

                        <div class="cta-badge-circle">

                            <!-- Medical Heart Plus SVG -->

                            <svg viewBox="0 0 24 24">

                                <path
                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />

                                <line x1="12" y1="6.5" x2="12" y2="10.5" />

                                <line x1="10" y1="8.5" x2="14" y2="8.5" />

                            </svg>

                        </div>



                        <div class="cta-vertical-line"></div>



                        <div class="cta-text-content">

                            <h2 class="cta-heading">Let's Turn Your Website Into <br><span>Your Top Referral Source</span>
                            </h2>

                            <p class="cta-description">

                                Get a free, no-obligation audit of your current site and marketing performance — see exactly
                                what's costing you patients.

                            </p>

                        </div>

                    </div>



                    <!-- Right Side: Interaction trigger buttons -->

                    <div class="cta-right-zone">

                        <a href="{{ route('contactus') }}" class="cta-primary-btn">

                            <span>Get Free Website Audit</span>

                            <!-- Right directional arrow -->

                            <svg viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>

                        </a>



                        <div class="cta-trust-badge">

                            <!-- Check shield icon -->

                            <svg viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="m9 11 2 2 4-4"></path>
                            </svg>

                            <span>No pressure. No jargon. Just a clear plan.</span>

                        </div>

                    </div>



                </div>

            </div>
        </div>

    </div>
    </div>

    <script>
        (() => {
            const lazyloadRunObserver = () => {
                const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
                const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            let lazyloadBackground = entry.target;
                            if (lazyloadBackground) {
                                lazyloadBackground.classList.add('e-lazyloaded');
                            }
                            lazyloadBackgroundObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    rootMargin: '200px 0px 200px 0px'
                });
                lazyloadBackgrounds.forEach((lazyloadBackground) => {
                    lazyloadBackgroundObserver.observe(lazyloadBackground);
                });
            };
            const events = [
                'DOMContentLoaded',
                'elementor/lazyload/observe',
            ];
            events.forEach((event) => {
                document.addEventListener(event, lazyloadRunObserver);
            });
        })();
    </script>
    </body>

    </html>

    </div>
@endsection
