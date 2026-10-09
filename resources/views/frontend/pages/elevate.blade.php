@extends('layouts.frontend')

@section('title', 'Elevate - Cancard AI')

@section('content')
    <style>
        /* =============================================================
                                                                       ELEVATE MODERN SYSTEM - 100% EXACT ORIGINAL COPY PRESERVED
                                                                       Colors: Cancard Blue #0b5cab, Deep Navy #0b2240 / #061324, Accent Gold #f3c84d, Teal #0a7372
                                                                       ============================================================= */
        :root {
            --el-blue: #0b5cab;
            --el-blue-dark: #084887;
            --el-navy: #0b2240;
            --el-navy-dark: #061324;
            --el-teal: #0a7372;
            --el-gold: #f3c84d;
            --el-gold-hover: #e0b332;
            --el-slate-900: #0f172a;
            --el-slate-700: #334155;
            --el-slate-600: #475569;
            --el-slate-500: #64748b;
            --el-slate-200: #e2e8f0;
            --el-slate-100: #f1f5f9;
            --el-slate-50: #f8fafd;
            --el-white: #ffffff;
            --el-radius-sm: 8px;
            --el-radius-md: 14px;
            --el-radius-lg: 20px;
            --el-radius-pill: 9999px;
            --el-shadow-sm: 0 4px 14px rgba(0, 0, 0, 0.03);
            --el-shadow-md: 0 8px 24px rgba(11, 92, 171, 0.08);
            --el-shadow-lg: 0 16px 36px rgba(6, 19, 36, 0.12);
            --el-transition: all 0.25s ease;
        }

        .elevate-page-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            background-color: var(--el-white);
            color: var(--el-slate-700);
            font-family: inherit;
            line-height: 1.6;
        }

        .elevate-page-wrapper * {
            box-sizing: border-box;
        }

        .elevate-container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding-left: 20px;
            padding-right: 20px;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 1: HERO SECTION
                                                                       ------------------------------------------------------------- */
        .elevate-hero-bg {
            background-image: url("{{ asset('assets/img/elevate/banner-1-7.jpg') }}");
            background-repeat: no-repeat;
            background-position: center right;
            background-size: cover;
            min-height: 440px;
            padding: 56px 0;
            display: flex;
            align-items: center;
            color: var(--el-white);
        }

        .cancard-hero-text-block {
            max-width: 580px;
        }

        .hero-main-title {
            font-size: clamp(2rem, 3.4vw, 2.75rem);
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.02em;
            margin: 0 0 14px 0;
        }

        .hero-title-yellow {
            color: var(--el-gold);
            display: block;
        }

        .hero-title-white {
            color: var(--el-white);
            display: block;
        }

        .hero-description {
            font-size: 1.05rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.92);
            margin: 0 0 24px 0;
            max-width: 540px;
        }

        .btn-orange-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--el-gold) 0%, var(--el-gold-hover) 100%);
            color: var(--el-navy);
            font-size: 0.98rem;
            font-weight: 700;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: var(--el-radius-pill);
            box-shadow: 0 4px 14px rgba(243, 200, 77, 0.35);
            transition: var(--el-transition);
            border: none;
            cursor: pointer;
        }

        .btn-orange-pill:hover {
            background: var(--el-blue);
            color: var(--el-white);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 92, 171, 0.35);
            text-decoration: none;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 2: REFERRAL INTRO & 3 TRAPS
                                                                       ------------------------------------------------------------- */
        .referral-section {
            text-align: center;
            max-width: 820px;
            margin: 0 auto;
            padding: 60px 20px 24px;
        }

        .referral-heading {
            font-size: clamp(1.8rem, 2.8vw, 2.3rem);
            font-weight: 800;
            color: var(--el-navy);
            line-height: 1.25;
            letter-spacing: -0.02em;
            margin: 0 0 12px 0;
        }

        .text-teal {
            color: var(--el-blue);
        }

        .referral-subheading {
            font-size: 1.05rem;
            color: var(--el-slate-600);
            margin: 0 0 18px 0;
        }

        .accent-line {
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--el-blue), var(--el-gold));
            margin: 0 auto;
            border-radius: 2px;
        }

        .traps-list-wrapper {
            max-width: 1140px;
            margin: 0 auto;
            padding: 20px 20px 36px;
        }

        .trap-row {
            display: grid;
            grid-template-columns: 60px 2px 56px 1.4fr 40px 260px;
            align-items: center;
            padding: 20px 24px;
            margin-bottom: 14px;
            background: var(--el-slate-50);
            border: 1px solid var(--el-slate-200);
            border-radius: var(--el-radius-md);
            gap: 20px;
            transition: var(--el-transition);
        }

        .trap-row:hover {
            background: var(--el-white);
            border-color: rgba(11, 92, 171, 0.3);
            box-shadow: var(--el-shadow-md);
            transform: translateY(-2px);
        }

        .trap-col-number {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--el-blue);
            letter-spacing: -0.02em;
        }

        .trap-col-divider {
            width: 2px;
            height: 48px;
            background-color: var(--el-slate-200);
        }

        .trap-col-icon-main {
            width: 48px;
            height: 48px;
            background: var(--el-white);
            border: 1px solid var(--el-slate-200);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            flex-shrink: 0;
        }

        .trap-col-icon-main img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .trap-title-text {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--el-navy);
            margin: 0 0 4px 0;
        }

        .trap-desc-text {
            font-size: 0.92rem;
            color: var(--el-slate-600);
            line-height: 1.5;
            margin: 0;
        }

        .trap-col-arrow svg {
            width: 20px;
            height: 20px;
            stroke: var(--el-slate-500);
            stroke-width: 2.2;
        }

        .trap-col-graphic-zone {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 16px;
            background: var(--el-white);
            border: 1px dashed var(--el-slate-200);
            border-radius: var(--el-radius-sm);
        }

        .graphic-icon-box {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .graphic-icon-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .graphic-meta-label {
            font-size: 0.88rem;
            font-weight: 700;
            color: #dc2626;
            display: block;
        }

        .graphic-meta-output {
            font-size: 0.85rem;
            color: var(--el-slate-600);
        }

        /* Quote Banner */
        .banner-card-box {
            max-width: 1140px;
            margin: 0 auto 50px;
            background: linear-gradient(135deg, rgba(11, 92, 171, 0.05) 0%, rgba(243, 200, 77, 0.08) 100%);
            border: 1px solid rgba(11, 92, 171, 0.15);
            border-radius: var(--el-radius-md);
            padding: 20px 28px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .banner-avatar-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--el-white);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            flex-shrink: 0;
        }

        .banner-avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-statement-text {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--el-navy);
            line-height: 1.5;
            margin: 0;
        }

        .banner-highlight-teal {
            color: var(--el-blue);
            font-weight: 700;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 3: BUILT BY SPECIALTY / MARKETING BUILT AROUND YOUR INDUSTRY
                                                                       ------------------------------------------------------------- */
        .specialty-section-header {
            background-color: var(--el-slate-50);
            padding: 60px 20px 24px;
            border-top: 1px solid var(--el-slate-200);
            text-align: center;
        }

        .specialty-label-wrapper {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .specialty-label-line {
            width: 18px;
            height: 2px;
            background-color: var(--el-blue);
        }

        .specialty-label-text {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--el-blue);
        }

        .specialty-main-title {
            font-size: clamp(1.85rem, 2.8vw, 2.4rem);
            font-weight: 800;
            color: var(--el-navy);
            line-height: 1.25;
            margin: 0 0 14px 0;
        }

        .specialty-description {
            font-size: 1.02rem;
            color: var(--el-slate-600);
            max-width: 760px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .industry-grid-section {
            background-color: var(--el-slate-50);
            padding: 20px 20px 60px;
            border-bottom: 1px solid var(--el-slate-200);
        }

        .industry-grid-container {
            max-width: 1140px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .industry-grid-card {
            background: var(--el-white);
            border: 1px solid var(--el-slate-200);
            border-radius: var(--el-radius-md);
            overflow: hidden;
            box-shadow: var(--el-shadow-sm);
            transition: var(--el-transition);
            display: flex;
            flex-direction: column;
        }

        .industry-grid-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--el-shadow-lg);
            border-color: rgba(11, 92, 171, 0.25);
        }

        .industry-card-img-wrap {
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #e2e8f0;
        }

        .industry-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .industry-grid-card:hover .industry-card-img-wrap img {
            transform: scale(1.05);
        }

        .industry-card-content {
            padding: 24px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .industry-card-title {
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--el-navy);
            margin: 0 0 10px 0;
        }

        .industry-card-desc {
            font-size: 0.92rem;
            color: var(--el-slate-600);
            line-height: 1.55;
            margin: 0;
        }

        .specialty-cta-zone {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 36px;
        }

        .btn-book-call {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--el-blue);
            color: var(--el-white);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 700;
            padding: 13px 32px;
            border-radius: var(--el-radius-pill);
            box-shadow: 0 4px 14px rgba(11, 92, 171, 0.25);
            transition: var(--el-transition);
        }

        .btn-book-call:hover {
            background-color: var(--el-navy);
            color: var(--el-white);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 34, 64, 0.3);
            text-decoration: none;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 4: THE FULL STACK BEHIND YOUR GROWTH (REDESIGNED & DISTORTION-FREE)
                                                                       ------------------------------------------------------------- */
        .fullstack-section {
            width: 100%;
            padding: 80px 20px;
            background: linear-gradient(135deg, #0b2240 0%, #061324 100%);
            color: var(--el-white);
            position: relative;
            overflow: hidden;
        }

        .fullstack-section::after {
            content: "";
            position: absolute;
            top: -120px;
            right: -80px;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(243, 200, 77, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .fullstack-container {
            max-width: 1140px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 44px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .fullstack-title-box {
            text-align: left;
        }

        .fullstack-main-title {
            font-size: clamp(2rem, 3.2vw, 2.85rem);
            font-weight: 800;
            line-height: 1.16;
            letter-spacing: -0.02em;
            margin: 0;
            color: var(--el-white);
        }

        .fullstack-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .fullstack-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: var(--el-radius-md);
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
            min-height: 200px;
            transition: var(--el-transition);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .fullstack-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(243, 200, 77, 0.4);
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.3);
        }

        /* Fixed Image Container: Prevents Any Distortion */
        .card-icon-container {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            padding: 8px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-icon-container img {
            width: 32px;
            height: 32px;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .card-title-text {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--el-white);
            margin: 0 0 10px 0;
            line-height: 1.3;
        }

        .card-desc-text {
            font-size: 0.86rem;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.5;
            margin: 0;
        }

        .card-hover-badge {
            display: none;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 5: GROWTH STRATEGY CALLOUT
                                                                       ------------------------------------------------------------- */
        .cancard-cta-section {
            padding: 60px 20px;
            background-color: var(--el-white);
        }

        .cancard-cta-container {
            max-width: 1140px;
            margin: 0 auto;
            background: linear-gradient(135deg, #0b2240 0%, #061324 100%);
            border-radius: var(--el-radius-lg);
            padding: 48px;
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 40px;
            align-items: center;
            color: var(--el-white);
            box-shadow: var(--el-shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .cta-top-label {
            font-size: clamp(1.6rem, 2.4vw, 2.1rem);
            font-weight: 800;
            color: var(--el-white);
            line-height: 1.25;
            margin: 0 0 14px 0;
        }

        .cta-top-label span {
            color: var(--el-gold);
            display: block;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 6px;
        }

        .cta-main-statement {
            font-size: 1.02rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            margin: 0 0 24px 0;
        }

        .btn-strategy-call {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: var(--el-gold);
            color: var(--el-navy);
            text-decoration: none;
            padding: 13px 28px;
            border-radius: var(--el-radius-pill);
            font-weight: 700;
            font-size: 0.98rem;
            box-shadow: 0 4px 14px rgba(243, 200, 77, 0.3);
            transition: var(--el-transition);
            border: none;
            cursor: pointer;
        }

        .btn-strategy-call:hover {
            background-color: var(--el-blue);
            color: var(--el-white);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(11, 92, 171, 0.35);
            text-decoration: none;
        }

        .btn-strategy-call svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
        }

        .cta-image-wrapper {
            border-radius: var(--el-radius-md);
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .cta-image-wrapper img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 6: WHAT MAKES US DIFFERENT
                                                                       ------------------------------------------------------------- */
        .why-us-section {
            padding: 70px 20px;
            background-color: var(--el-slate-50);
            border-top: 1px solid var(--el-slate-200);
        }

        .why-us-container {
            max-width: 1140px;
            margin: 0 auto;
        }

        .why-us-tagline {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .why-us-tagline-line {
            width: 18px;
            height: 2px;
            background-color: var(--el-blue);
        }

        .why-us-tagline-text {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--el-blue);
        }

        .why-us-heading {
            font-size: clamp(1.85rem, 2.8vw, 2.3rem);
            font-weight: 800;
            color: var(--el-navy);
            line-height: 1.25;
            margin: 0 0 36px 0;
        }

        .why-us-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .why-us-card {
            background: var(--el-white);
            border: 1px solid var(--el-slate-200);
            border-radius: var(--el-radius-md);
            padding: 28px 24px;
            display: flex;
            gap: 18px;
            align-items: flex-start;
            box-shadow: var(--el-shadow-sm);
            transition: var(--el-transition);
        }

        .why-us-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--el-shadow-md);
            border-color: rgba(11, 92, 171, 0.25);
        }

        .why-us-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(11, 92, 171, 0.08);
            border: 1px solid rgba(11, 92, 171, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .why-us-icon-circle svg {
            width: 24px;
            height: 24px;
            stroke: var(--el-blue);
            stroke-width: 2;
            fill: none;
        }

        .why-us-card-title {
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--el-navy);
            margin: 0 0 6px 0;
        }

        .why-us-card-description {
            font-size: 0.92rem;
            color: var(--el-slate-600);
            line-height: 1.55;
            margin: 0;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 7: HOW WE WORK (4 STEPS)
                                                                       ------------------------------------------------------------- */
        .how-we-work-section {
            background-color: var(--el-white);
            padding: 30px 20px;
        }

        .how-we-work-container {
            max-width: 1140px;
            margin: 0 auto;
        }

        .how-we-work-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .how-we-work-header h2 {
            font-size: clamp(2rem, 3vw, 2.6rem);
            font-weight: 800;
            color: var(--el-navy);
            margin: 0 0 12px 0;
            letter-spacing: -0.02em;
        }

        .how-we-work-header p {
            font-size: 1.05rem;
            color: var(--el-slate-600);
            margin: 0 auto;
            max-width: 620px;
        }

        .how-we-work-flow {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .how-we-work-step {
            background: var(--el-slate-50);
            border: 1px solid var(--el-slate-200);
            border-radius: var(--el-radius-md);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: var(--el-transition);
        }

        .how-we-work-step:hover {
            background: var(--el-white);
            transform: translateY(-4px);
            border-color: rgba(11, 92, 171, 0.3);
            box-shadow: var(--el-shadow-md);
        }

        .how-we-work-icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            border: 1px solid var(--el-slate-200);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .how-we-work-icon-circle img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .how-we-work-num-label {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--el-blue);
            letter-spacing: 0.08em;
            margin-bottom: 8px;
        }

        .how-we-work-step-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--el-navy);
            margin: 0 0 8px 0;
        }

        .how-we-work-underline {
            width: 24px;
            height: 2px;
            background-color: var(--el-blue);
            margin-bottom: 12px;
            border-radius: 1px;
        }

        .how-we-work-description {
            font-size: 0.88rem;
            color: var(--el-slate-600);
            line-height: 1.55;
            margin: 0;
        }

        /* -------------------------------------------------------------
                                                                       SECTION 8: FINAL CTA BANNER
                                                                       ------------------------------------------------------------- */
        .cta-banner-wrapper {
            padding: 40px 20px 80px;
            background-color: var(--el-white);
        }

        .cta-banner-card {
            max-width: 1140px;
            margin: 0 auto;
            background: var(--el-slate-50);
            border: 1px solid var(--el-slate-200);
            border-radius: var(--el-radius-lg);
            padding: 36px 44px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            box-shadow: var(--el-shadow-sm);
        }

        .cta-left-zone {
            display: flex;
            align-items: center;
            gap: 24px;
            flex: 1;
        }

        .cta-badge-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background-color: rgba(11, 92, 171, 0.08);
            border: 1.5px solid rgba(11, 92, 171, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cta-badge-circle svg {
            width: 32px;
            height: 32px;
            fill: none;
            stroke: var(--el-blue);
            stroke-width: 2;
        }

        .cta-vertical-line {
            width: 1px;
            height: 64px;
            background-color: var(--el-slate-200);
            flex-shrink: 0;
        }

        .cta-heading {
            font-size: clamp(1.4rem, 2.2vw, 1.85rem);
            font-weight: 800;
            color: var(--el-navy);
            line-height: 1.25;
            margin: 0 0 8px 0;
        }

        .cta-heading span {
            color: var(--el-blue);
        }

        .cta-description {
            font-size: 0.95rem;
            color: var(--el-slate-600);
            line-height: 1.5;
            margin: 0;
        }

        .cta-right-zone {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .cta-primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background-color: var(--el-blue);
            color: var(--el-white);
            text-decoration: none;
            padding: 13px 26px;
            border-radius: var(--el-radius-pill);
            font-weight: 700;
            font-size: 0.96rem;
            transition: var(--el-transition);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(11, 92, 171, 0.25);
        }

        .cta-primary-btn:hover {
            background-color: var(--el-navy);
            color: var(--el-white);
            transform: translateY(-2px);
            text-decoration: none;
        }

        .cta-primary-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.2;
        }

        .cta-trust-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--el-slate-500);
            font-size: 0.85rem;
        }

        .cta-trust-badge svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: var(--el-blue);
            stroke-width: 2;
        }

        /* -------------------------------------------------------------
                                                                       RESPONSIVE BREAKPOINTS
                                                                       ------------------------------------------------------------- */
        @media (max-width: 992px) {
            .fullstack-container {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .fullstack-title-box {
                text-align: center;
            }

            .fullstack-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .industry-grid-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .how-we-work-flow {
                grid-template-columns: repeat(2, 1fr);
            }

            .cancard-cta-container {
                grid-template-columns: 1fr;
                padding: 36px 28px;
            }

            .cta-visual-column {
                display: none;
            }

            .cta-banner-card {
                flex-direction: column;
                text-align: center;
                padding: 32px 24px;
                gap: 24px;
            }

            .cta-left-zone {
                flex-direction: column;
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

        @media (max-width: 768px) {
            .trap-row {
                grid-template-columns: 50px 48px 1fr;
                gap: 12px;
            }

            .trap-col-divider {
                display: none;
            }

            .trap-col-arrow,
            .trap-col-graphic-zone {
                grid-column: 1 / -1;
            }

            .why-us-grid {
                grid-template-columns: 1fr;
            }

            .banner-card-box {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 600px) {
            .fullstack-grid {
                grid-template-columns: 1fr;
            }

            .industry-grid-container {
                grid-template-columns: 1fr;
            }

            .how-we-work-flow {
                grid-template-columns: 1fr;
            }

            .btn-orange-pill,
            .btn-book-call,
            .btn-strategy-call {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="elevate-page-wrapper">

        <!-- ==========================================
                                                                         SECTION 1: HERO
                                                                         ========================================== -->
        <div class="elevate-hero-bg">
            <div class="elevate-container">
                <div class="cancard-hero-text-block">
                    <h1 class="hero-main-title">
                        <span class="hero-title-yellow">Better Conversions.</span>
                        <span class="hero-title-white">Websites Built for Business Growth.</span>
                    </h1>
                    <p class="hero-description">
                        Websites and digital marketing built for your industry - not adapted from generic retail templates.
                        Turn traffic into predictable revenue.
                    </p>
                    <div>
                        <a href="{{ route('contactus') }}" class="btn-orange-pill">
                            <span>Get a Free Audit</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
                                                                         SECTION 2: REFERRAL & THREE TRAPS
                                                                         ========================================== -->
        <section class="referral-section">
            <h2 class="referral-heading">
                Your Website Should Be Your <br>Best Referral Source. <span class="text-teal">Is It?</span>
            </h2>
            <p class="referral-subheading">
                Most websites fall into one of three traps:
            </p>
            <div class="accent-line"></div>
        </section>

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

                </div>
                <div class="trap-col-graphic-zone">
                    <div class="graphic-icon-box">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-13-1.png') }}"
                            alt="Analytics Icon" />
                    </div>
                    <div>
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

                </div>
                <div class="trap-col-graphic-zone">
                    <div class="graphic-icon-box">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-15-1.png') }}"
                            alt="Outdated Graphic Icon" />
                    </div>
                    <div>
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

                </div>
                <div class="trap-col-graphic-zone">
                    <div class="graphic-icon-box">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons2-11-1.png') }}"
                            alt="Experience Graphic Icon" />
                    </div>
                    <div>
                        <span class="graphic-meta-label">Unclear experience</span>
                        <span class="graphic-meta-output">= Lost patients</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statement Banner -->
        <div class="elevate-container">
            <div class="banner-card-box">
                <div class="banner-avatar-circle">
                    <img decoding="async" src="{{ asset('assets/img/elevate/Untitled-1.png') }}" alt="Avatar">
                </div>
                <p class="banner-statement-text">
                    If any of this sounds familiar, you’re not losing patients to worse providers-you’re losing them to
                    practices with <span class="banner-highlight-teal">stronger digital experiences.</span>
                </p>
            </div>
        </div>

        <!-- ==========================================
                                                                         SECTION 3: BUILT BY SPECIALTY
                                                                         ========================================== -->
        <div class="specialty-section-header">
            <div class="elevate-container">
                <div class="specialty-label-wrapper">
                    <div class="specialty-label-line"></div>
                    <span class="specialty-label-text">Built by specialty</span>
                </div>
                <h2 class="specialty-main-title">Marketing Built Around Your Industry</h2>
                <p class="specialty-description">
                    Every industry has unique marketing challenges. That's why we tailor our websites and digital marketing
                    strategies to your specialty and growth goals.
                </p>
            </div>
        </div>

        <div class="industry-grid-section">
            <div class="industry-grid-container">
                <!-- Healthcare -->
                <div class="industry-grid-card">
                    <div class="industry-card-img-wrap">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons_Healthcare-1.webp') }}"
                            alt="Healthcare" />
                    </div>
                    <div class="industry-card-content">
                        <h3 class="industry-card-title">Healthcare</h3>
                        <p class="industry-card-desc">Patient-acquisition funnels, appointment-request flows, and local SEO
                            that gets you found by patients searching for "doctor near me."</p>
                    </div>
                </div>

                <!-- Aesthetic -->
                <div class="industry-grid-card">
                    <div class="industry-card-img-wrap">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons_Medspa-1.webp') }}"
                            alt="Aesthetic" />
                    </div>
                    <div class="industry-card-content">
                        <h3 class="industry-card-title">Aesthetic</h3>
                        <p class="industry-card-desc">Conversion-focused design for high-ticket aesthetic services,
                            before/after galleries, and booking systems that reduce front-desk workload.</p>
                    </div>
                </div>

                <!-- Education -->
                <div class="industry-grid-card">
                    <div class="industry-card-img-wrap">
                        <img decoding="async" src="{{ asset('assets/img/elevate/icons_Education-1.webp') }}"
                            alt="Education" />
                    </div>
                    <div class="industry-card-content">
                        <h3 class="industry-card-title">Education</h3>
                        <p class="industry-card-desc">Enrollment-focused websites and local SEO that help prospective
                            students and parents find, compare, and choose your institution with confidence.</p>
                    </div>
                </div>

                <!-- Government -->
                <div class="industry-grid-card">
                    <div class="industry-card-img-wrap">
                        <img decoding="async" src="{{ asset('assets/img/elevate/Government.jpg') }}" alt="Government" />
                    </div>
                    <div class="industry-card-content">
                        <h3 class="industry-card-title">Government</h3>
                        <p class="industry-card-desc">Accessible, compliant websites (WCAG/508) and citizen-first design
                            that make it easy for residents to find services, submit requests, and get answers - without
                            wading through outdated portals.</p>
                    </div>
                </div>

                <!-- Retail & Ecommerce -->
                <div class="industry-grid-card">
                    <div class="industry-card-img-wrap">
                        <img decoding="async" src="{{ asset('assets/img/elevate/Retail.jpg') }}"
                            alt="Retail & Ecommerce" />
                    </div>
                    <div class="industry-card-content">
                        <h3 class="industry-card-title">Retail & Ecommerce</h3>
                        <p class="industry-card-desc">Conversion-optimized storefronts, seamless checkout experiences, and
                            local SEO that turn browsers into buyers - whether you're driving foot traffic to a physical
                            location, building an online store, or managing both.</p>
                    </div>
                </div>
            </div>

            <div class="specialty-cta-zone">
                <a href="{{ route('contactus') }}" class="btn-book-call">Book a call</a>
            </div>
        </div>

        <!-- ==========================================
                                                                         SECTION 4: THE FULL STACK BEHIND YOUR GROWTH
                                                                         (COMPLETELY REDESIGNED & PROPERLY SIZED)
                                                                         ========================================== -->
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
                        <div class="card-icon-container">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons2_Website-developmeny.png') }}"
                                alt="Website Design & Development" />
                        </div>
                        <h3 class="card-title-text">Website Design & Development</h3>
                        <p class="card-desc-text">Fast, mobile-first websites designed to load quickly, build trust
                            instantly, and guide visitors toward booking.</p>
                    </div>

                    <!-- Box 2 -->
                    <div class="fullstack-card">
                        <div class="card-icon-container">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons2_UI-UX.png') }}"
                                alt="UI/UX Design" />
                        </div>
                        <h3 class="card-title-text">UI/UX Design</h3>
                        <p class="card-desc-text">Customer-journey mapping and interface design that removes the friction
                            costing you customers before they ever convert.</p>
                    </div>

                    <!-- Box 3 -->
                    <div class="fullstack-card">
                        <div class="card-icon-container">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons2_SEO.png') }}"
                                alt="SEO" />
                        </div>
                        <h3 class="card-title-text">SEO</h3>
                        <p class="card-desc-text">Local and organic search strategies that get your business found by
                            high-intent customers ready to book.</p>
                    </div>

                    <!-- Box 4 -->
                    <div class="fullstack-card">
                        <div class="card-icon-container">
                            <img decoding="async"
                                src="{{ asset('assets/img/elevate/icons2_Perfromance-Marketing.png') }}"
                                alt="Performance Marketing" />
                        </div>
                        <h3 class="card-title-text">Performance Marketing</h3>
                        <p class="card-desc-text">Paid search and social campaigns built around cost-per-acquisition, tying
                            every dollar back to bookings.</p>
                    </div>

                    <!-- Box 5 -->
                    <div class="fullstack-card">
                        <div class="card-icon-container">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons2_Social-Media.png') }}"
                                alt="Social Media" />
                        </div>
                        <h3 class="card-title-text">Social Media</h3>
                        <p class="card-desc-text">Platform-specific content and ad management that builds trust and stays
                            top-of-mind with customers.</p>
                    </div>

                    <!-- Box 6 -->
                    <div class="fullstack-card">
                        <div class="card-icon-container">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons2_Content.png') }}"
                                alt="Content Marketing" />
                        </div>
                        <h3 class="card-title-text">Content Marketing</h3>
                        <p class="card-desc-text">Blog and resource content that answers your customers' questions before
                            they ask - building authority and feeding your SEO at the same time.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
                                                                         SECTION 5: GROWTH STRATEGY CTA
                                                                         ========================================== -->
        <section class="cancard-cta-section">
            <div class="cancard-cta-container">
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

                <div class="cta-visual-column">
                    <div class="cta-image-wrapper">
                        <img decoding="async"
                            src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80"
                            alt="Strategy Growth Engine Asset" />
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
                                                                         SECTION 6: WHAT MAKES US DIFFERENT
                                                                         ========================================== -->
        <div class="why-us-section">
            <div class="why-us-container">
                <div class="why-us-tagline">
                    <div class="why-us-tagline-line"></div>
                    <span class="why-us-tagline-text">Why Us</span>
                </div>
                <h2 class="why-us-heading">What Makes Us Different</h2>

                <div class="why-us-grid">
                    <!-- Card 1 -->
                    <div class="why-us-card">
                        <div class="why-us-icon-circle">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg>
                        </div>
                        <div>
                            <h3 class="why-us-card-title">Industry-specialized, not one-size-fits-all</h3>
                            <p class="why-us-card-description">We don't reuse the same website for dental practices and law
                                firms. Every strategy starts with your industry's actual customer journey.</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="why-us-card">
                        <div class="why-us-icon-circle">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="why-us-card-title">Compliance-aware from day one</h3>
                            <p class="why-us-card-description">HIPAA-conscious forms for healthcare, WCAG/508 accessibility
                                for government and public-facing sites, privacy-conscious data handling for every intake
                                form we build.</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="why-us-card">
                        <div class="why-us-icon-circle">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="why-us-card-title">Decisions backed by mechanics, not opinion</h3>
                            <p class="why-us-card-description">We test button placement, form length, page load speed, and
                                booking-flow friction against real user behavior - not personal taste or trends.</p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="why-us-card">
                        <div class="why-us-icon-circle">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="why-us-card-title">One team, full accountability</h3>
                            <p class="why-us-card-description">Your SEO strategist, your web developer, and your designer
                                sit in the same room. No handoffs between three vendors blaming each other when something
                                underperforms.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
                                                                         SECTION 7: HOW WE WORK
                                                                         ========================================== -->
        <section class="how-we-work-section">
            <div class="how-we-work-container">
                <div class="how-we-work-header">
                    <h2>How We Work</h2>
                    <p>A clear, proven process to turn your digital ecosystem into your top source of sustainable growth.
                    </p>
                </div>

                <div class="how-we-work-flow">
                    <!-- Step 1 -->
                    <div class="how-we-work-step">
                        <div class="how-we-work-icon-circle">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons-07-2-scaled.png') }}"
                                alt="Free Audit Icon" />
                        </div>
                        <h3 class="how-we-work-step-title">01. Free Audit</h3>
                        <p class="how-we-work-description">Review your current site speed, mobile experience, search
                            visibility, and booking flow.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="how-we-work-step">
                        <div class="how-we-work-icon-circle">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons-04-2-scaled.png') }}"
                                alt="Strategy Roadmap Icon" />
                        </div>
                        <h3 class="how-we-work-step-title">02. Strategy</h3>
                        <p class="how-we-work-description">Map your specific customer journey - how people in your
                            industry
                            actually search, compare, and decide - and build a roadmap.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="how-we-work-step">
                        <div class="how-we-work-icon-circle">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons-05-2-scaled.png') }}"
                                alt="Design and Build Icon" />
                        </div>
                        <h3 class="how-we-work-step-title">03. Design & Build</h3>
                        <p class="how-we-work-description">We design around your customer's decision points, develop on a
                            fast, mobile-first foundation, and launch.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="how-we-work-step">
                        <div class="how-we-work-icon-circle">
                            <img decoding="async" src="{{ asset('assets/img/elevate/icons-06-2-scaled.png') }}"
                                alt="Optimize and Grow Icon" />
                        </div>
                        <h3 class="how-we-work-step-title">04. Optimize & Grow</h3>
                        <p class="how-we-work-description">Track what's working post-launch - search rankings, booking
                            rates, ad performance - and adjust monthly. Growth doesn't stop at launch.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
                                                                         SECTION 8: BOTTOM CTA BANNER
                                                                         ========================================== -->
        <div class="cta-banner-wrapper">
            <div class="cta-banner-card">
                <div class="cta-left-zone">
                    <div class="cta-badge-circle">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            <line x1="12" y1="6.5" x2="12" y2="10.5" />
                            <line x1="10" y1="8.5" x2="14" y2="8.5" />
                        </svg>
                    </div>
                    <div class="cta-vertical-line"></div>
                    <div>
                        <h2 class="cta-heading">Let's Turn Your Website Into <br><span>Your Top Referral Source</span></h2>
                        <p class="cta-description">
                            Get a free, no-obligation audit of your current site and marketing performance - see exactly
                            what's costing you patients.
                        </p>
                    </div>
                </div>

                <div class="cta-right-zone">
                    <a href="{{ route('contactus') }}" class="cta-primary-btn">
                        <span>Get Free Website Audit</span>
                        <svg viewBox="0 0 24 24">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <div class="cta-trust-badge">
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
@endsection
