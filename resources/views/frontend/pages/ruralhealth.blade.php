@extends('layouts.frontend')

@section('title', 'Remote Patient Monitoring & Care Management for Rural Health')

@section('content')
<!-- Google Fonts Link for Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .h4, h4 {
        font-family: 'Inter', sans-serif;
        font-size: 24px !important;
        font-weight: 600;
        letter-spacing: -0.01em;
    }
    /* Styling System for Rural Health Landing Page */
    .rhtp-page {
        font-family: 'Inter', sans-serif;
        color: #0a2540;
        background-color: #fff;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    .rhtp-page h1, .rhtp-page h2, .rhtp-page h3, .rhtp-page h4, .rhtp-page h5, .rhtp-page h6,
    .rhtp-page .hero-title, .rhtp-page .rhtp-heading-2 {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    
    /* Layout Helpers & Common styles */
    .rhtp-section {
        padding: 35px 0;
        position: relative;
    }
    .rhtp-section-bg {
        background-color: #fff;
    }
    .text-blue {
        color: #005dab;
    }
    .rhtp-tag, .rhtp-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #005dab;
        letter-spacing: 0.08em;
        display: block;
        margin-bottom: 12px;
    }
    .bg-blue-50 {
        background-color: #eff6fe;
    }
    .rhtp-heading-2 {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 36px;
        line-height: 1.2;
        color: #0a2540;
        letter-spacing: -0.02em;
    }
    .rhtp-text {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        line-height: 1.75;
        color: #334155;
    }
    .divider-blue {
        width: 60px;
        height: 3px;
        background-color: #005dab;
        margin: 15px auto 0 auto;
    }

    /* Buttons */
    .btn-rhtp-primary {
        background-color: #005dab;
        color: #fff !important;
        font-weight: 600;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 93, 171, 0.25);
    }
    .btn-rhtp-primary:hover {
        background-color: #0a2540;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(10, 37, 64, 0.3);
    }
    .btn-rhtp-primary i {
        transition: transform 0.3s ease;
    }
    .btn-rhtp-primary:hover i {
        transform: translateX(4px);
    }

    .btn-rhtp-outline {
        background-color: transparent;
        color: #005dab !important;
        font-weight: 600;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        border: 2px solid #005dab;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    .btn-rhtp-outline:hover {
        background-color: #005dab;
        color: #fff !important;
        transform: translateY(-2px);
    }
    .btn-rhtp-outline i {
        transition: transform 0.3s ease;
    }
    .btn-rhtp-outline:hover i {
        transform: translateX(4px);
    }

    /* HERO SECTION */
    .main-section {
        background: #fff;
        padding: 30px 0;
        position: relative;
    }
    .hero-title {
        font-family: 'Inter', sans-serif;
        font-size: 44px;
        font-weight: 700;
        line-height: 1.15;
        color: #0a2540;
        letter-spacing: -0.03em;
    }
    .hero-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 17.5px;
        line-height: 1.65;
        color: #334155;
    }
    
    .hero-badge-tag {
        font-size: 13px;
        font-weight: 700;
        color: #005dab;
        letter-spacing: 1.5px;
        margin-bottom: 5px;
        display: inline-block;
    }
    .hero-badge-line {
        height: 1px;
        margin-bottom: 14px;
        opacity: 0.8;
    }
    .hero-badge-line:before {
        height: 1px;
        content:"";
        width:100px;
        float: left;
        border-top:2px solid #005dab;
    }

    /* Dark Blue Demo Form Card */
    .demo-card-navy {
        background-color: #0a2540;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 15px 35px rgba(10, 37, 64, 0.2);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .demo-card-navy h3 {
        font-weight: 700;
        font-size: 22px;
        color: #fff;
        margin-bottom: 12px;
        text-align: center;
    }
    .demo-card-navy label {
        font-weight: 500;
        font-size: 12px;
        margin-bottom: 4px;
        display: block;
    }
    .demo-card-navy .form-group {
        margin-bottom: 10px;
    }
    .demo-card-navy .form-control {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        height: auto;
    }
    .demo-card-navy .form-control::placeholder {
        color: #94a3b8;
    }
    .demo-card-navy .form-control:focus {
        background-color: #1e3a67;
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25);
        color: #fff;
    }

    /* Section 2: Features Cards */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 20px;
    }
    .feature-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .feature-card.col-span-2 {
        grid-column: span 2;
    }
    .feature-card.col-span-3 {
        grid-column: span 3;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 93, 171, 0.08);
        border-color: rgba(0, 93, 171, 0.2);
    }
    .rhtp-svg-icon {
        stroke: #005dab;
        stroke-width: 1.75;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
        display: inline-block;
        vertical-align: middle;
        transition: stroke 0.3s ease, transform 0.3s ease;
    }
    .feature-card img, .feature-card .rhtp-svg-icon {
        width: 55px;
        height: 55px;
        margin-bottom: 20px;
    }
    .feature-card:hover .rhtp-svg-icon {
        transform: scale(1.08);
        stroke: #0a2540;
    }
    .feature-card h5 {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #0a2540;
        line-height: 1.45;
        margin: 0;
        letter-spacing: -0.01em;
    }
    @media (max-width: 991px) {
        .feature-grid {
            grid-template-columns: 1fr;
        }
        .feature-card.col-span-2, .feature-card.col-span-3 {
            grid-column: span 1;
        }
    }

    /* Section 3: Comparative Table */
    .comp-table-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .comp-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        font-weight: 600;
        font-size: 18px;
        text-align: center;
    }
    .comp-header-left {
        color: #ef4444;
        padding: 22px;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .comp-header-right {
        border-bottom: 1px solid #e2e8f0;
        color: #005dab;
        padding: 22px;
    }
    .comp-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: 1px solid #f1f5f9;
        font-size: 15px;
        color: #334155;
    }
    .comp-row:last-child {
        border-bottom: none;
    }
    .comp-cell-left {
        padding: 20px 25px;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
    }
    .comp-cell-right {
        padding: 20px 25px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
    }
    .icon-circle-x {
        width: 28px;
        height: 28px;
        border:solid 2px;
        border-radius: 50%;
        color: #ef4444;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }
    .icon-circle-check {
        width: 28px;
        height: 28px;
        border:solid 2px;
        border-radius: 50%;
        color: #22c55e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }

    /* Section 4 & 8: Large Banner CTA Boxes */
    .bar-cta-box {
        background-color: #f4f8fb;
        border-radius: 16px;
        padding: 35px 40px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }
    .bar-cta-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .bar-cta-icon-wrapper {
        width: 120px;
        height: 120px;
        background-color: #e0f2fe;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #005dab;
        font-size: 24px;
        margin-right: 25px;
        flex-shrink: 0;
    }
    .bar-cta-text h3 {
        font-weight: 600;
        font-size: 22px;
        margin-bottom: 6px;
        color: #0a2540;
    }
    .bar-cta-text p {
        font-size: 15px;
        color: #4a607a;
        margin: 0;
    }
    @media (max-width: 991px) {
        .bar-cta-content {
            flex-direction: column;
            text-align: center;
        }
        .bar-cta-icon-wrapper {
            margin-right: 0;
            margin-bottom: 15px;
        }
        .bar-cta-btn-wrapper {
            margin-top: 20px;
        }
    }

    /* Section 5: RPM Populations Condition list */
    .condition-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .condition-item {
        display: flex;
        align-items: center;
        padding: 14px 20px;
        background: #fff;
        border-bottom: 1px solid #cbd5e1;
        font-weight: 600;
        color: #0a2540;
        font-size: 15px;
    }
    .condition-item:last-child {
        border-bottom: none;
    }
    .condition-icon-wrapper {
        width: 32px;
        height: 32px;
        background-color: #f0f7ff;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #005dab;
        margin-right: 15px;
        font-size: 14px;
    }
    .alert-box-heart {
        display: flex;
        align-items: flex-start;
        background-color: #f0f7ff;
        padding: 20px;
        border-radius: 0 8px 8px 0;
        margin-bottom: 25px;
    }
    .alert-box-heart i {
        color: #005dab;
        font-size: 22px;
        margin-right: 15px;
        margin-top: 3px;
    }
    .alert-box-heart p {
        font-size: 15px;
        line-height: 1.6;
        color: #1e293b;
        font-weight: 500;
        margin: 0;
    }

    /* Section 5 New Action Box styled horizontally */
    .action-box-light-new {
        background-color: #f0f7ff;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 25px;
    }
    .action-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .action-circle-icon {
        width: 60px;
        height: 60px;
        background-color: #0a2540;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .action-title {
        font-weight: 700;
        font-size: 16px;
        color: #0a2540;
    }
    .action-right {
        display: flex;
        gap: 10px;
    }
    .btn-action-primary {
        background-color: #005dab;
        color: #fff !important;
        font-weight: 600;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    .btn-action-primary:hover {
        background-color: #0a2540;
    }
    .btn-action-outline {
        background-color: transparent;
        color: #005dab !important;
        border: 2px solid #005dab;
        font-weight: 600;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    .btn-action-outline:hover {
        background-color: #005dab;
        color: #fff !important;
    }
    @media (max-width: 576px) {
        .action-box-light-new {
            flex-direction: column;
            text-align: center;
            align-items: stretch;
        }
        .action-left {
            flex-direction: column;
        }
        .action-right {
            flex-direction: column;
        }
    }

    /* Section 6: Programs 5-column grid with borders */
    .prog-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        border:none;
    }
    @media (max-width: 991px) {
        .prog-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 576px) {
        .prog-grid {
            grid-template-columns: repeat(1, 1fr);
        }
    }
    .prog-card {
        padding: 30px 15px;
        text-align: center;
        border-right: 1px solid #cbd5e1;
        background: #fff;
        transition: background-color 0.3s ease;
    }
    .prog-card:last-child {
        border-right: none;
    }
    .prog-card:hover {
        background-color: #f8fafc;
    }
    .prog-icon-circle {
        width: 60px;
        height: 60px;
        background-color: #f0f7ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
    }
    .prog-icon-circle img, .prog-icon-circle .rhtp-svg-icon {
        width: 30px;
        height: 30px;
    }
    .prog-card:hover .rhtp-svg-icon {
        transform: scale(1.08);
        stroke: #0a2540;
    }
    .prog-card-code {
        font-family: 'Inter', sans-serif;
        font-size: 19px;
        font-weight: 700;
        color: #0a2540;
        margin-top: 10px;
        margin-bottom: 4px;
        letter-spacing: -0.01em;
    }
    .prog-card-name {
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        line-height: 1.35;
    }

    /* Section 7: Outcomes Columns */
    .outcome-column-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #cbd5e1;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }
    .outcome-column-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.07);
    }
    .outcome-header-flex {
        display: flex;
        align-items: center;
        padding: 22px 25px;
    }
    .outcome-circle-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 20px;
        border: solid 1px;
    }
    .green-border .outcome-circle-icon { background-color: #dcfce7 !important; color: #16a34a; border-color: #bbf7d0; }
    .blue-border .outcome-circle-icon { background-color: #dbeafe; color: #005dab; border-color: #bfdbfe; }
    .purple-border .outcome-circle-icon { background-color: #f3e8ff; color: #7c3aed; border-color: #e9d5ff; }

    .outcome-header-flex h4 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }
    .outcome-column-card.green-border .outcome-header-flex { background-color: #f0fdf4 !important; color: #16a34a; }
    .outcome-column-card.blue-border .outcome-header-flex { background-color: #f0f7ff; color: #005dab; }
    .outcome-column-card.purple-border .outcome-header-flex { background-color: #faf5ff; color: #7c3aed; }

    .outcome-column-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .outcome-column-card ul li {
        padding: 20px 25px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14.5px;
        color: #4a607a;
        line-height: 1.5;
        display: flex;
        align-items: center;
    }
    .outcome-column-card ul li:last-child {
        border-bottom: none;
    }
    .outcome-column-card ul li > i {
        font-size: 16px;
        margin-right: 12px;
        flex-shrink: 0;
    }
    .outcome-column-card ul li .outcome-list-icon {
        font-size: 10px;
        margin-right: 12px;
        width: 2em;
        height: 2em;
        line-height: 2em;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .outcome-column-card ul li .outcome-list-icon .fa-stack-2x {
        font-size: 2em !important;
    }
    .outcome-column-card ul li .outcome-list-icon .fa-stack-1x {
        font-size: 1em !important;
    }
    .outcome-column-card.green-border ul li > i,
    .outcome-column-card.green-border ul li .outcome-list-icon { color: #22c55e; }
    .outcome-column-card.blue-border ul li > i,
    .outcome-column-card.blue-border ul li .outcome-list-icon { color: #005dab; }
    .outcome-column-card.purple-border ul li > i,
    .outcome-column-card.purple-border ul li .outcome-list-icon { color: #a855f7; }

    /* Section 8: Stacked button list */
    .btn-card-stacked {
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 20px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        text-decoration: none !important;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
    }
    .btn-card-stacked:last-child {
        margin-bottom: 0;
    }
    .btn-card-stacked:hover {
        transform: translateX(5px);
        border-color: #005dab;
        box-shadow: 0 10px 20px rgba(0, 93, 171, 0.05);
    }
    .btn-card-left {
        display: flex;
        align-items: center;
    }
    .btn-card-circle-icon {
        width: 44px;
        height: 44px;
        background-color: #005dab;
        color: #fffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        margin-right: 15px;
    }
    .btn-card-text {
        font-weight: 700;
        font-size: 16px;
        color: #0a2540;
    }
    .btn-card-stacked i.arrow-right {
        color: #005dab;
        font-size: 18px;
        transition: transform 0.3s ease;
    }
    .btn-card-stacked:hover i.arrow-right {
        transform: translateX(4px);
    }

    /* Section 9: EHR Integration Pill-style checklist */
    .ehr-checklist {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        padding: 0;
        margin: 0;
    }
    @media (max-width: 576px) {
        .ehr-checklist {
            grid-template-columns: 1fr;
        }
    }
    .ehr-checklist li {
        display: flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13.5px;
        font-weight: 600;
        color: #0a2540;
        margin-bottom: 0 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .ehr-checklist li i {
        color: #005dab;
        font-size: 16px;
        margin-right: 10px;
        flex-shrink: 0;
        position: static !important;
    }
    .ehr-img {
        max-height: 550px;
        object-fit: contain;
    }

    /* Section 10: Support Value-Based Care 5 Cards */
    .vbc-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
    }
    @media (max-width: 991px) {
        .vbc-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 576px) {
        .vbc-grid {
            grid-template-columns: repeat(1, 1fr);
        }
    }
    .vbc-card {
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 25px 15px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
        transition: all 0.3s ease;
    }
    .vbc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.04);
        border-color: #cbd5e1;
    }
    .vbc-icon-wrapper {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        font-size: 20px;
    }
    .vbc-icon-wrapper .rhtp-svg-icon {
        width: 32px;
        height: 32px;
        stroke: currentColor;
    }
    .vbc-card:hover .rhtp-svg-icon {
        transform: scale(1.1);
    }
    .vbc-card.blue-card .vbc-icon-wrapper { background-color: #eff6ff; color: #3b82f6; }
    .vbc-card.green-card .vbc-icon-wrapper { background-color: #f0fdf4 !important; color: #22c55e; }
    .vbc-card.purple-card .vbc-icon-wrapper { background-color: #faf5ff; color: #a855f7; }
    .vbc-card.orange-card .vbc-icon-wrapper { background-color: #fff7ed; color: #f97316; }
    .vbc-card.teal-card .vbc-icon-wrapper { background-color: #f0fdfa; color: #14b8a6; }
    .vbc-card h5 {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: #0a2540;
        margin: 0;
        line-height: 1.45;
        letter-spacing: -0.01em;
    }

    /* Section 11: Improve Financial Stability Dashboard container */
    .dashboard-bg-section {
        background-color: #0a2540;
        color: #fff;
    }
    .dashboard-bg-section .rhtp-heading-2 {
        color: #fff;
    }
    .dashboard-checklist {
        list-style: none;
        padding: 0;
        margin: 30px 0 0 0;
    }
    .dashboard-checklist li {
        position: relative;
        padding-left: 32px;
        margin-bottom: 16px;
        font-size: 16px;
        color: #cbd5e1;
        font-weight: 500;
    }
    .dashboard-checklist li i {
        position: absolute;
        left: 0;
        top: 2px;
        color: #38bdf8;
        font-size: 18px;
    }
    .dashboard-mockup-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        color: #334155;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .dashboard-mockup-header {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 576px) {
        .dashboard-mockup-header {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    .dashboard-metric-box {
        text-align: center;
    }
    .dashboard-metric-value {
        font-size: 20px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .dashboard-metric-value.green-val {
        color: #10b981;
    }
    .dashboard-metric-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .dashboard-metric-sublabel {
        font-size: 10px;
        color: #10b981;
        display: block;
        margin-top: 2px;
        font-weight: 600;
    }
    .dashboard-chart-row {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
    }
    @media (max-width: 768px) {
        .dashboard-chart-row {
            grid-template-columns: 1fr;
        }
    }
    .chart-box {
        background-color: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 8px;
        padding: 15px;
    }
    .chart-box-title {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 15px;
    }
    .donut-visual-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }
    .donut-chart-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: conic-gradient(#005dab 0% 45%, #10b981 45% 75%, #a855f7 75% 90%, #f59e0b 90% 100%);
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .donut-chart-circle::after {
        content: '';
        width: 44px;
        height: 44px;
        background-color: #f8fafc;
        border-radius: 50%;
        position: absolute;
    }
    .donut-legend {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .donut-legend li {
        font-size: 10px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
    }
    .legend-color {
        width: 10px;
        height: 10px;
        border-radius: 2px;
        margin-right: 6px;
        display: inline-block;
    }

    /* Section 12: Common Use Cases grid */
    .uc-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 15px;
    }
    @media (max-width: 1199px) {
        .uc-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 576px) {
        .uc-grid {
            grid-template-columns: repeat(1, 1fr);
        }
    }
    .uc-card {
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 25px 15px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
        transition: all 0.3s ease;
    }
    .uc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 93, 171, 0.05);
        border-color: #005dab;
    }
    .uc-circle-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        font-size: 20px;
    }
    .uc-circle-icon .rhtp-svg-icon {
        width: 32px;
        height: 32px;
        stroke: currentColor;
    }
    .uc-card:hover .rhtp-svg-icon {
        transform: scale(1.1);
    }
    .uc-card:nth-child(1) .uc-circle-icon { background-color: #fef2f2; color: #ef4444; }
    .uc-card:nth-child(2) .uc-circle-icon { background-color: #faf5ff; color: #a855f7; }
    .uc-card:nth-child(3) .uc-circle-icon { background-color: #eff6ff; color: #3b82f6; }
    .uc-card:nth-child(4) .uc-circle-icon { background-color: #f0fdf4 !important; color: #22c55e; }
    .uc-card:nth-child(5) .uc-circle-icon { background-color: #fff7ed; color: #f97316; }
    .uc-card:nth-child(6) .uc-circle-icon { background-color: #f0fdfa; color: #14b8a6; }
    .uc-card h6 {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        color: #0a2540;
        margin: 0;
        line-height: 1.45;
        letter-spacing: -0.01em;
    }

    /* Section 13: Who We Work With Two-Row Grid */
    .www-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .www-row {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .www-card {
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 25px 15px;
        text-align: center;
        flex: 1;
        min-width: 180px;
        max-width: 240px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
    }
    .www-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.04);
        border-color: #cbd5e1;
    }
    .www-icon-box {
        width: 50px;
        height: 50px;
        margin: 0 auto 15px auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .www-icon-box img, .www-icon-box .rhtp-svg-icon {
        width: 44px;
        height: 44px;
    }
    .www-icon-box .rhtp-svg-icon {
        stroke: #2563eb;
    }
    .www-card:hover .rhtp-svg-icon {
        transform: scale(1.08);
        stroke: #005dab;
    }
    .www-card h5, .www-card h6 {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: #0a2540;
        margin: 0;
        line-height: 1.4;
        letter-spacing: -0.01em;
    }

    /* Section 14: Ready to Improve Blue Banner */
    .ready-banner {
        background: linear-gradient(135deg, #005dab 0%, #0a2540 100%);
        border-radius: 8px;
        padding: 60px 50px;
        color: #fff;
    }
    .ready-banner h2 {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 38px;
        color: #fff;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }
    .ready-banner p {
        font-size: 16px;
        color: #cbd5e1;
        margin-top: 15px;
        line-height: 1.6;
    }
    .ready-action-card-stacked {
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 15px;
        align-items: center;
        justify-content: center;
        height: 100%;
    }
    .btn-ready-white {
        background-color: #fff;
        color: #005dab !important;
        font-weight: 700;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        max-width: 360px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-decoration: none !important;
    }
    .btn-ready-white:hover {
        background-color: #f1f5f9;
        transform: translateY(-2px);
    }
    .btn-ready-outline {
        background-color: transparent;
        color: #fff !important;
        font-weight: 700;
        font-size: 15px;
        padding: 13px 30px;
        border-radius: 8px;
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        max-width: 360px;
        transition: all 0.3s ease;
        text-decoration: none !important;
    }
    .btn-ready-outline:hover {
        background-color: #fff;
        color: #005dab !important;
        transform: translateY(-2px);
    }
    .ready-circle-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-right: 12px;
    }
    .btn-ready-white .ready-circle-icon {
        background-color: #f0f7ff;
        color: #005dab;
    }
    .btn-ready-outline .ready-circle-icon {
        background-color: rgba(255, 255, 255, 0.15);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.3);
    }

    /* New Metrics Section Styling */
    .metrics-section {
        background: linear-gradient(180deg, #ffffff 0%, #f1f7fc 100%);
        color: #0a2540;
        position: relative;
        padding: 30px 0;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .metrics-tag {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #005dab;
        display: inline-block;
        margin-bottom: 6px;
    }
    .metrics-heading {
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: #0a2540;
        margin-bottom: 25px;
    }
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }
    .metric-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 15px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }
    .metric-card:hover {
        transform: translateY(-4px);
        border-color: #005dab;
        box-shadow: 0 10px 15px -3px rgba(0, 93, 171, 0.1), 0 4px 6px -2px rgba(0, 93, 171, 0.05);
    }
    .metric-icon-box {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    .metric-card:hover .metric-icon-box {
        transform: scale(1.08);
    }
    
    /* Variant icon box backgrounds */
    .metric-ib-sky {
        background: #eff6ff;
        color: #005dab;
    }
    .metric-ib-emerald {
        background: #f0fdf4;
        color: #16a34a;
    }
    .metric-ib-indigo {
        background: #eef2ff;
        color: #4f46e5;
    }
    .metric-ib-amber {
        background: #fffbeb;
        color: #d97706;
    }

    .metric-number-wrapper {
        margin-bottom: 6px;
    }
    .metric-number {
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
        color: #0a2540;
    }
    .metric-number-sky {
        color: #005dab;
    }
    .metric-number-emerald {
        color: #16a34a;
    }
    .metric-number-indigo {
        color: #4f46e5;
    }
    .metric-number-amber {
        color: #d97706;
    }
    .metric-link {
        font-size: 13px;
        font-weight: 600;
        color: #005dab;
        display: inline-block;
        margin-top: 12px;
        transition: color 0.2s ease;
        text-decoration: none;
    }
    .metric-link:hover {
        color: #0a2540;
        text-decoration: underline;
    }

    .metric-title {
        font-weight: 700;
        margin-bottom: 6px;
    }

    .metric-card img {
        width: 80px;
    }

    @media (max-width: 991px) {
        .metrics-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .metrics-heading {
            font-size: 22px;
            margin-bottom: 20px;
        }
    }
    @media (max-width: 575px) {
        .metrics-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }
    .metric-svg-g {
        stroke-width: 1px;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .metrics-grid .metric-card:nth-child(1) .metric-svg-g {
        stroke: #005dab;
    }
    .metrics-grid .metric-card:nth-child(2) .metric-svg-g {
        stroke: #16a34a;
    }
    /* Telemedicine Solutions Section Styling */
    .telemed-solutions-section {
        background-color: #f8fafc;
        padding: 60px 0;
        position: relative;
    }
    .telemed-tagline {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #16a34a;
        margin-bottom: 8px;
    }
    .telemed-line {
        display: inline-block;
        width: 30px;
        height: 1.5px;
        background-color: #16a34a;
        opacity: 0.6;
    }
    .telemed-heading {
        font-size: 36px;
        font-weight: 800;
        color: #0f2942;
        letter-spacing: -0.02em;
        margin-bottom: 12px;
    }
    .telemed-subtext {
        font-size: 16px;
        color: #475569;
        max-width: 720px;
        margin: 0 auto 30px auto;
        line-height: 1.6;
    }

    /* Cards */
    .telemed-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .telemed-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    }
    .telemed-header-flex {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }
    .telemed-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .telemed-icon-badge.badge-blue {
        background-color: #e0f2fe;
        color: #0284c7;
    }
    .telemed-icon-badge.badge-green {
        background-color: #dcfce7;
        color: #16a34a;
    }
    .telemed-icon-badge.badge-purple {
        background-color: #f3e8ff;
        color: #7c3aed;
    }
    .telemed-svg-icon {
        width: 26px;
        height: 26px;
    }
    .telemed-title {
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
        line-height: 1.15;
    }
    .telemed-card-small .telemed-title {
        font-size: 26px;
    }
    .telemed-subtitle {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1.2;
    }
    .text-green {
        color: #16a34a;
    }
    .telemed-desc {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    /* CareDesktop features horizontal layout */
    .telemed-features-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .telemed-feature-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* CarePODs & CareBooth vertical features list */
    .telemed-features-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }
    .telemed-feature-item-list {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .feature-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .feature-icon svg {
        width: 16px;
        height: 16px;
    }
    .feature-icon.icon-blue {
        background-color: #e0f2fe;
        color: #0284c7;
    }
    .feature-icon.icon-green {
        background-color: #dcfce7;
        color: #16a34a;
    }
    .feature-icon.icon-purple {
        background-color: #f3e8ff;
        color: #7c3aed;
    }
    .feature-text {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    /* Buttons */
    .btn-telemed {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        color: #ffffff !important;
        text-decoration: none !important;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .btn-telemed:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }
    .btn-telemed-blue {
        background-color: #1e5bb8;
    }
    .btn-telemed-blue:hover {
        background-color: #164692;
    }
    .btn-telemed-green {
        background-color: #3b8216;
    }
    .btn-telemed-green:hover {
        background-color: #2c6310;
    }
    .btn-telemed-purple {
        background-color: #6343a4;
    }
    .btn-telemed-purple:hover {
        background-color: #4b317f;
    }

    .telemed-img-wrapper img {
        max-height: 380px;
        object-fit: contain;
        width: 100%;
    }

    @media (max-width: 991px) {
        .telemed-heading {
            font-size: 28px;
        }
        .telemed-card {
            margin-bottom: 20px;
        }
    }
</style>

<div class="rhtp-page">

    <!-- HERO SECTION -->
    <section class="main-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12 mb-5 mt-5 pt-2 mb-lg-0 text-left">
                    <!-- <span class="hero-badge-tag">RURAL HEALTH TRANSFORMATION PROGRAM</span>
                    <div class="hero-badge-line"></div> -->
                    <h1 class="hero-title">Remote Patient Monitoring & Care Management Platform for <span class="text-blue">Rural Health Transformation Program</span></h1>
                    <p class="hero-subtitle mt-4">Unify RPM, CCM, and care coordination workflows to improve rural healthcare delivery, increase Medicare care management revenue, and strengthen patient outcomes across underserved communities.</p>
                    <hr>
                    <p class="font-weight-bold mt-4" style="font-size: 16px; color: #0a2540;">Built for RHCs, CAHs, FQHCs, ACOs, and primary care networks.</p>
                    <a href="#request-demo-anchor" class="btn-rhtp-primary mt-3">
                        Request a Demo
                        <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="size-6 ml-2" style="display: inline-block; vertical-align: middle;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
                <div class="col-lg-5 col-md-12" id="request-demo-anchor">
                    <div class="demo-card-navy">
                        <h3 class="mb-2">Request a Demo</h3>
                        <div class="hero-badge-line" style="justify-self: anchor-center;"></div>
                        <div id="demo-form-alert" class="alert d-none"></div>
                        <form id="rhtp-demo-form" method="POST" action="{{ route('ruralhealth.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="full_name">Full Name:</label>
                                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your full name">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="company_org">Practice name:</label>
                                        <input type="text" id="company_org" name="company_org" class="form-control" placeholder="Enter your practice name">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="work_email">Business Email:</label>
                                        <input type="email" id="work_email" name="work_email" class="form-control" placeholder="Enter your business email">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="phone_no">Phone Number:</label>
                                        <input type="tel" id="phone_no" name="phone_no" class="form-control" placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                 <label for="org_needs">Msg:</label>
                                 <textarea id="org_needs" name="org_needs" class="form-control" rows="3" placeholder="Tell us how we can help you..."></textarea>
                             </div>
                             @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true))
                             <div class="form-group mb-3 d-flex justify-content-center">
                                 <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                             </div>
                             @endif
                             <button type="submit" class="btn-rhtp-primary w-100 mt-2 justify-content-center" id="btn-submit-demo" style="border-radius: 8px;">Request a Demo</button>
                            <p class="text-center mt-2 mb-0" style="font-size: 12px; color: #cbd5e1;">
                                <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="size-6" style="display: inline-block; vertical-align: middle;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>

                                Your information is secure and will never be shared.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: IMPROVE CARE DELIVERY -->
    <section class="rhtp-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-left">
                    <span class="rhtp-tag">IMPROVE OUTCOMES. STRENGTHEN COMMUNITIES.</span>
                    <h2 class="rhtp-heading-2 mt-2">Improve Care Delivery in <span class="text-blue">Rural Communities</span></h2>
                    <p class="rhtp-text mt-4">
                        Rural providers often work with limited staff, growing chronic care needs, and gaps in follow-up care between visits.
                    </p>
                    <p class="rhtp-text font-weight-bold" style="color: #0a2540;">
                        Advaa Health helps teams stay connected with patients and manage care more consistently through:
                    </p>
                    <a href="#request-demo-anchor" class="btn-rhtp-primary mt-3">Request a Demo <i class="icon-arrow-right ml-2"></i></a>
                </div>
                <div class="col-lg-6">
                    <div class="feature-grid">
                        <div class="feature-card col-span-2 bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <rect width="20" height="14" x="2" y="3" rx="2"/>
                                <line x1="8" x2="16" y1="21" y2="21"/>
                                <line x1="12" x2="12" y1="17" y2="21"/>
                                <path d="M17 9h-2l-2 4-2-6-2 4H7"/>
                            </svg>
                            <h5>Remote Patient Monitoring (RPM)</h5>
                        </div>
                        <div class="feature-card col-span-2 bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                <path d="M12 11h4"/>
                                <path d="M12 16h4"/>
                                <path d="M8 11h.01"/>
                                <path d="M8 16h.01"/>
                            </svg>
                            <h5>Chronic Care Management (CCM)</h5>
                        </div>
                        <div class="feature-card col-span-2 bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <circle cx="18" cy="5" r="3"/>
                                <circle cx="6" cy="12" r="3"/>
                                <circle cx="18" cy="19" r="3"/>
                                <path d="M9 13.5l6.5 3.5"/>
                                <path d="M9 10.5l6.5-3.5"/>
                            </svg>
                            <h5>Care coordination workflows</h5>
                        </div>
                        <div class="feature-card col-span-3 bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                <path d="M12 7c-1.3-1.2-3.3-1.2-4.5 0-1.2 1.2-1.2 3.3 0 4.5L12 16l4.5-4.5c1.2-1.2 1.2-3.3 0-4.5-1.2-1.2-3.2-1.2-4.5 0z"/>
                            </svg>
                            <h5>Patient engagement between visits</h5>
                        </div>
                        <div class="feature-card col-span-3 bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <h5>Population health tracking</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW SECTION: PROGRAM IMPACT METRICS -->
    <section class="metrics-section">
        <div class="container">
            <div class="text-center">
                <h2 class="metrics-heading mb-1">Our Solutions for Rural Healthcare Transformation</h2>
                <span class="metrics-tag mb-4">Empowering rural communities with technology-enabled care, better access, and improved health outcomes.</span>
            </div>
            
            <div class="metrics-grid">
                <!-- Card 1 -->
                <div class="metric-card py-4">
                    <svg id="Glyph" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 240 240" width="100" height="100" fill="#005dab">
                    <!-- Generator: Adobe Illustrator 30.1.0, SVG Export Plug-In . SVG Version: 2.1.1 Build 136)  -->
                    <circle class="st1" cx="120.3" cy="120" r="116" fill="#e1effb"/>
                    <g class="metric-svg-g">
                        <g>
                        <path class="st0" d="M198,176.8v1.9c-.3,0-.3.6-.3,1,.1,1.5,0,2.8-.2,4.3l-.2,2.4c-.1,1.1-.5,2.1-1.4,2.6h-1.9c-.6-.5-1.5-1.4-1.3-2.3.4-1.9.4-3.7.6-5.5s0-3.8,0-6c-.7-12.1-5.6-23.5-13.7-32.5-8-8.8-21.6-16.3-33.1-17l-3.1-.2c-2.1-.1-4-.3-6.1,0s-2.8,0-4.2.4-3-.2-3.2-1.6.5-2.6,2.2-2.7l4-.5c2.9-.3,5.9-.2,8.7,0,29.9,2.4,51.7,26.4,53.3,55.7Z"/>
                        <path class="st0" d="M178.6,189h-1.9c-1.1-.7-1.6-1.7-1.2-3s.5-3.6.8-5.4,0-3.3,0-5.2c-1.8-21.9-22.5-37.2-44.1-32.1-1,.2-2.2-.7-2.3-1.5s0-2.2.9-2.6c3.5-1.3,9.6-1.4,13.4-1.1,10.3.9,19.9,5.8,26.7,13.6,8.6,9.8,12,23.2,8.9,35.9l-1.1,1.3Z"/>
                        </g>
                        <path class="st0" d="M160.9,189h-1.9c-.2-.3-.8-.4-1-.9-.2-1.1,0-2.4.3-3.4.9-2.3,1.3-5.7,1-8.2-.9-8.9-7.8-16-16.8-17s-6.8.1-10,1.5-2.3-.3-2.6-1.2-.2-2.2.9-2.7c3.5-1.7,7.2-2.3,11.2-2,11.8.7,21.2,10.5,21.7,22.3s-.6,9.3-2.9,11.7Z"/>
                        <path class="st0" d="M140.2,189h-3.7c-4.7-1.4-7.7-5.8-6.4-10.6s5.9-7.4,10.6-6.1,7.4,6.2,5.7,10.8-.8,1.5-1.1,2.3c-1,2.1-3.2,2.8-5.1,3.7ZM137.8,176.4c-2.6.3-3.9,2.6-3.6,4.9s2.4,3.7,4.6,3.4,3.9-2.4,3.6-4.7-2.2-3.9-4.7-3.6Z"/>
                        <g>
                        <path class="st0" d="M137.6,53c.3.5.8.3,1.4.6,1.6.8,3.6,2.6,3.6,4.8v56.7c0,1.1-1.3,1.6-1.9,1.7-1,0-2-.5-2.2-1.7v-49.3s-72.1,0-72.1,0v102s57.7,0,57.7,0c1.3.3,1.8,1.4,1.6,2.5s-1.1,1.8-2.4,1.8h-57s0,10.8,0,10.8c0,1,1.2,1.7,2.1,1.9h55.6c1.1,0,1.6,1.2,1.7,2,.1,1-.6,1.7-1.3,2.3h-57.5c-3.3-1.7-3.1-1.5-4.8-4.8V57.8c.9-2.4,2.5-4.1,5-4.8h70.5ZM138.2,61.5c.3-1,0-1.6.1-2.4-.3-.9-.9-1.6-1.9-1.9h-68.3c-1,.3-1.6,1-1.9,1.9,0,.8-.1,1.6.1,2.4h71.9Z"/>
                        <path class="st0" d="M109,142.3h-13.3c-1-.2-1.9-.8-1.9-1.9v-10.9s-10.8,0-10.8,0c-1.2,0-2-1.2-1.9-2.4v-12.8c.1-1,.8-1.8,1.9-1.8h10.9s0-10.9,0-10.9c0-.9.7-1.6,1.6-1.9h13c1.3-.2,2.4.8,2.4,2.1v10.6s10.9,0,10.9,0c1,0,1.7.9,1.9,1.8v12.8c.1,1.2-.7,2.4-1.9,2.4h-10.8s0,10.9,0,10.9c0,1-.8,1.6-1.8,1.9ZM106.5,138v-10.9c.1-1,.8-1.8,1.8-1.9h10.9s0-8.5,0-8.5h-10.8c-1-.1-1.8-.8-1.9-1.9v-10.9s-8.5,0-8.5,0v10.4c.2,1.2-.7,2.2-1.9,2.4h-10.8s0,8.5,0,8.5h11.1c1,.2,1.6,1.1,1.6,2.1v10.6s8.5,0,8.5,0Z"/>
                        <path class="st0" d="M104.5,180.5h-4.4c-1.1,0-2-.8-2.1-1.8s.4-2.3,1.6-2.4c1.8-.1,3.5-.1,5.3,0s1.7,1.3,1.6,2.2-.8,2-2,2Z"/>
                        </g>
                    </g>
                    </svg>
                    <div class="metric-number-wrapper mt-4">
                        <span class="metric-number metric-number-sky">RPM</span>
                    </div>
                    <div class="metric-title">Remote Patient Monitoring</div>
                    <p class="metric-description">Remote Patient Monitoring to track vital signs and chronic conditions in real time, enabling proactive interventions.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 2 -->
                <div class="metric-card py-4">
                    <svg id="Glyph" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 240 240" width="100" height="100" fill="#16a34a">
                    <!-- Generator: Adobe Illustrator 30.1.0, SVG Export Plug-In . SVG Version: 2.1.1 Build 136)  -->
                    <circle class="st1" cx="120.3" cy="120" r="116" fill="#dff1e9"/>
                    <g class="metric-svg-g">
                        <path class="st0" d="M127.9,49c1.2.5,2.5.4,3.8.6,9.2,1.8,16.4,8.7,19.3,16.8,4.3,11.9-.2,24.9-11.3,31.7,2.8.5,5.2,1,7.2,2.4-1.5.6-2.7,1.9-4.1,2.5-1.6-.2-3.3-1.1-5.1-1.1-7.7.1-15.3-.4-23.1.2-11.1.8-20.6,10-20.7,20.9l-.2,15.3c3.5-1.3,6.5-1.2,9.7,0l26.3,8.7c4.9,1.6,8.9,2,11,7.3l17.8-11.4c0-1.3,0-2.4,0-3.5.4,0,.6.4,1,.6.8.5,2.1.1,2.8-.6.3.4.2,1,.3,1.7,4.2-.3,7.8,1.9,9.3,5.6s.7,8.2-2.7,10.4l-31.5,20.3c-2.3,1.5-5.1,2.1-7.8,2.1s-4.7-.8-7-1.5l-23.2-7.7-6.1,3.6c1,1.2,1.5,2.4,2.4,3.6s.4,2.1-.5,2.7l-16.4,10.4c-.7.5-1.9-.5-2.3-1.1l-19.7-30.9c-.5-.8-.8-2.1.2-2.7l15.9-10.2c.7-.4,1.4-.5,2.1-.2,1.1.5,1,1.9,2,2.3l12.1-7.4.2-17.1c.1-12.7,10.4-23.2,22.9-25.2-14.1-8.6-17.2-27.4-6.5-39.9s1.6-2.1,2.9-2.8c4.3-4,9.8-5.7,15.4-6.4h3.3ZM148.5,75.4c0-12.3-10-22.3-22.3-22.3s-22.3,10-22.3,22.3,10,22.3,22.3,22.3,22.3-10,22.3-22.3ZM141.1,159.1c-1.4,5.7-6.5,8.4-11.9,6.6l-14.1-4.7c-1.2-.4-1.5-1.4-1.4-2.4s1-1.9,2.2-1.5l16.1,5.1c2.4.8,4.6-2,5-4.2s-1.2-4.7-3.6-5.5l-16.2-5.3-16-5.3c-3.1-.8-6,0-8.6,1.6l-13.1,8,12.2,19.1,7.6-4.6,7.3,2.4,20.2,6.6c3.5,1.1,6.8.5,9.9-1.5l29.5-18.9c2.5-1.6,3.3-4.5,1.8-7s-4.5-3-6.9-1.5l-20,12.9ZM74,150.1l-12.4,7.9,17.8,28,12.4-7.9-17.8-28Z"/>
                        <g>
                        <path class="st0" d="M162.5,139.5c-.7.7-1.9,1.1-2.8.6s-.6-.6-1-.6l-17-17.3c-3.9-4-4.4-12.2-.5-16.9l1.7-2.1c1.4-.7,2.6-2,4.1-2.5,4.5-1.8,9.4-1.3,13.7,1.7,5.9-4.2,13.5-3.7,18.5,1.7,2.2,2.4,3.5,5.2,3.6,8.6s-.7,7.1-3.2,9.5l-17.2,17.4ZM176,120.3c4-4.1,3.7-10.3-.2-14s-9.9-3.5-13.8.4-1.9.7-2.5,0c-3.9-3.9-10-4-13.9-.2s-4,10,0,14l15.3,15.3,15.3-15.4Z"/>
                        <path class="st0" d="M162.7,123.8c0,1.2-1.1,1.9-2,1.9-3,0-1.9-4.2-2.1-6.1-1.6-.2-3.1.2-4.6-.1s-1.5-1.5-1.4-2.2c.4-2.5,4.3-1.7,6.1-1.9v-4.1c0-1.1,1.1-1.9,2.1-1.9s2,.7,2,1.9v4.1c2.2.2,5.5-.7,6.1,1.9s-.5,2.2-1.6,2.2h-4.4s0,4.3,0,4.3Z"/>
                        </g>
                    </g>
                    </svg>
                    <div class="metric-number-wrapper mt-4">
                        <span class="metric-number metric-number-emerald">CCM</span>
                    </div>
                    <div class="metric-title">Chronic Care Management</div>
                    <p class="metric-description">Chronic Care Management to improve outcomes, reduce hospital visits, and support long-term care.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 3 -->
                <div class="metric-card py-4">
                    <svg id="Glyph" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 240 240" width="100" height="100" fill="#4f46e5">
                    <!-- Generator: Adobe Illustrator 30.1.0, SVG Export Plug-In . SVG Version: 2.1.1 Build 136)  -->
                    <circle class="st0" cx="120" cy="120" r="116" fill="#ebe0f8"/>
                    <g class="metric-svg-g">
                        <path class="st1" d="M151,159.9c-3.3,1.7-8.4,5.4-8.1,9.5s1.6,4.2,3.3,5.6c6.2,5.4,17.3,8,25.6,9v-7.1c.1-1.1,1.2-1.7,2.1-1.9s2.2.6,2.2,1.6v10.1c0,1.1-.9,2-2.1,1.9-7.6-.6-15-2.1-22-5.1s-11.7-6.1-13.2-12.1l-45-.3c-11.5,0-20.6-10.3-21.6-21.4-5.1-1.4-8.5-5.8-8.1-10.9s4.7-9.2,9.8-9.4,9.8,3.6,10.5,8.6-2.4,10.2-7.8,11.6c.4,8.5,9,17.3,17.6,17.3l44.7.2c.6-3,2.2-5,4.3-6.9,7.3-6.7,20.5-9.5,30.2-10.4s2.7.3,2.7,1.7c0,3.5.2,7.1,0,10.5s-1.5,1.5-2.2,1.4-1.9-.9-2-1.9v-7.2c-7.5,1-14.5,2.5-20.9,5.8ZM80.2,139.5c0-3.3-2.6-5.9-5.9-5.9s-5.9,2.6-5.9,5.9,2.6,5.9,5.9,5.9,5.9-2.6,5.9-5.9Z"/>
                        <g>
                        <path class="st1" d="M137.7,139.6v16.3c-.1,1.4-1.7,2.8-3.2,2.8h-35.4c-1.6,0-2.9-1.7-2.9-3v-7.3c-.4-11.7-4.4-19.5-11-28.6-4.6-6.3-6.7-13.5-7.1-21.2-.9-16,4.1-34.1,19-42.4s13.9-5.3,21.6-4.9c17.3.8,31.9,13.3,35.7,30.2s-.4,5.9.6,7.5l11.3,17.6c.6,1,1,1.8.8,3s-.7,1.7-1.7,2.2l-7.4,3.8v20.4c-.2,1.5-1.9,2.6-2.8,3.4-1-.1-1.6.3-2.5.3h-14.7ZM139.7,135.2h12.4c.3,0,1.2-.1,1.2-.6v-19.7c0-.9.2-1.7.9-2.2,1.9-1.6,5.7-3.5,8-4.3l-11.2-17.6c-1.6-2.6-.7-7.4-1.1-9.1-2.5-10.6-9.7-18.8-19.5-23.4s-11.4-3.4-17.5-2.8-15.2,3.8-20.6,9.5-9,16.6-9.8,26.1-.1,5,0,7.7c.7,15.2,8.4,19,13.5,30s4.7,17.1,4.5,25.5h32.9s0-17.8,0-17.8c0-2.5,6.1-1.3,6.2-1.3Z"/>
                        <g>
                            <path class="st1" d="M123.3,117.7h-11.8c-.9,0-1.7-.7-1.9-1.5l-2-6c-1.1-.4-2.1-1.5-3.2-1.7-3.9.1-7,2.9-8.9-.4l-5.5-9.9c-.7-1.2.9-2,1.5-2.9,1-1.3,2.1-2.4,3.2-3.6.4-1,0-2.4.2-3.6l-2.9-3.3c-.7-.8-2.4-2.1-2-3.3.8-2.3,2.2-4.3,3.4-6.4l2.2-3.7c.6-1,1.4-1.7,2.6-1.5l6.2,1.3c.9-.7,2.4-1.1,3.1-2,.9-1.2,1.8-7.2,3.3-7.2h12.9c1.8,0,2,5.3,3.3,7.2s2.3,1.2,3.1,2.1c2.5-.3,7.3-2.6,8.6-.3l5.9,10.4c-.9,4.6-6.2,4.4-4.7,10.3s1.2,1.1,1.6,1.8c1.6,2.5,4.1,3.1,2.8,5.4l-6,10.3c-.3.6-1.3.6-1.9.5l-6.2-1.2-3.3,1.6-2.1,6.3c-.2.6-.7,1.3-1.6,1.3ZM121.5,113.4c1.4-3.4.8-6.3,4.1-7.3s2.4-2,3.9-2.1c2.1-.2,4.2,1,6.3,1.1l4-6.9-1.7-2.1c-.7-.9-2.3-1.7-2.4-3-.3-2.2-.2-4.4,0-6.6s3.5-4.2,4.2-4.8l-4.1-7c-2.2,0-4.2,1.2-6.3,1.1s-2.7-1.9-4.3-2.3-1.6-.5-1.8-1.3l-2-5.7h-8.2c-.6,1.5-1.4,5.8-2.4,6.3-1.9.9-3.6,2.5-5.5,3-2,.4-4.2-1.1-6.3-1l-4.1,6.8c5.1,6.2,4.5,2.7,4.2,11.8-1.5,2.1-2.8,2.9-4.2,4.8l4,7c2.1,0,4.3-1.5,6.4-1s3.2,2.1,5,2.6,1.2,1.1,1.4,1.7l1.7,5.1h8.1Z"/>
                            <path class="st1" d="M119.9,104.7h-4.7c-1.7,0-3.1-.9-3.7-2.5v-6.4s-5.9,0-5.9,0c-1.7,0-3.3-1.6-3.3-3.3-.1-2.8-.8-8.6,3.1-8.6h6.1c0,0,0-6.5,0-6.5.4-1.6,1.8-2.5,3.4-2.5h5.8c1.2.5,2.1,1.4,2.5,2.5v6.4s6.4,0,6.4,0c1.2.4,2,1.3,2.5,2.5v7c-1.3,3.6-5.8,2.2-8.9,2.5v6.4c-.5,1.4-1.9,2.5-3.4,2.5ZM118.9,100.4v-7c0-.6.5-1.8,1.2-1.8h7.4c0-1.1.2-2,.4-2.9-2.4-.6-4.7-.5-7.1-.5s-1.9-1.4-1.8-2.4c0-2.2,0-4.1-.2-6.3-1-.4-1.9-.3-2.9-.2v6.6c0,1.4-1.1,2.2-2.5,2.2h-6.8c0,1.1-.1,2.1.1,3.3l7.6.2c.5,0,1.5,1,1.5,1.5v5.8c.1.5.3,1.3.9,1.4s1.5.2,2.3,0Z"/>
                        </g>
                        </g>
                    </g>
                    </svg>
                    <div class="metric-number-wrapper mt-4">
                        <span class="metric-number metric-number-indigo">BHI</span>
                    </div>
                    <div class="metric-title">Behavioral Health Integration</div>
                    <p class="metric-description">Behavioral Health Integration for mental wellness and substance use support in rural communities.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 4 -->
                <div class="metric-card py-4">
                    <svg id="Glyph" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 240 240" width="100" height="100" fill="#d97706">
                    <!-- Generator: Adobe Illustrator 30.1.0, SVG Export Plug-In . SVG Version: 2.1.1 Build 136)  -->
                    <circle class="st0" cx="120" cy="120" r="116" fill="#fee9de"/>
                    <g class="metric-svg-g">
                        <path class="st1" d="M138.9,183h-37.6c-1.4,0-2.4-1-2.4-2.3v-11.7c0-1.2.8-2.2,2.1-2.3h12s0-9.4,0-9.4h-48c-1.8-.6-3-1.8-3.6-3.6V60.3c.6-1.8,1.8-3,3.6-3.6h110c1.8.6,3,1.8,3.6,3.6v93.4c-.6,1.8-1.8,3-3.6,3.6h-48s0,9.4,0,9.4h11.7c1.3,0,2.4,1,2.3,2.3v11.7c0,1.2-.8,2.3-2.2,2.3ZM173.9,61.4h-107.8v91.2h107.8V61.4ZM122.3,157.3h-4.7v9.4h4.7v-9.4ZM136.4,171.3h-32.8v7h32.8v-7Z"/>
                        <g>
                        <path class="st1" d="M99,147.9h-21.2c-1.4,0-2.4-1-2.4-2.3v-7c0-1.4,1-2.3,2.4-2.3h21.1c1.4,0,2.4,1,2.4,2.3v7c0,1.2-.8,2.3-2.2,2.3ZM96.6,140.9h-16.4v2.3h16.4v-2.3Z"/>
                        <path class="st1" d="M160.5,143.3h-38.6c-1.2,0-1.8-1.4-1.9-2.2s.6-2.4,1.9-2.4h38.5c1.2,0,1.8,1.4,1.8,2.1,0,1.1-.4,2-1.7,2.5Z"/>
                        </g>
                        <g>
                        <path class="st1" d="M169.2,66.1v67.8h-98.4v-67.8h98.4ZM164.5,70.7h-89.1v58.5h89.1v-58.5Z"/>
                        <g>
                            <path class="st1" d="M142.6,102.2l-20.7,20.9c-1.1,1.1-2.7,1.1-3.8,0l-20.6-20.9c-4.6-4.6-5-11.8-2.3-17.7s13.7-11.5,20.9-8,2.7.9,3.8,2.1c6.8-5.1,16.2-4.3,21.9,1.7s6.8,15.7.7,21.8ZM138.4,99.8c4.6-4.6,4.1-11.8-.1-16.1s-11.4-4.7-16.1-.6-1.3,1.1-2.3,1.1-1.3-.5-2-1.1c-3.5-2.9-8.1-3.9-12.4-2s-6.6,5.2-6.9,9.5c-.2,3.6.5,6.7,3.1,9.3l18.3,18.4,18.4-18.5Z"/>
                            <path class="st1" d="M120.6,102.7c-1.6-2.9-2.4-5.9-3.7-8.9l-2.1,2.1c-1.3,1.2-6.3,1-7.5.4s-1.5-1.6-1.3-2.5c.7-2.9,3.9-1.7,6-2l4-3.9c1.1-1.1,3.1-1.1,3.8.4l2.5,5.4c.7-1.2,1.5-1.9,2.7-1.9h7c1.5,0,2.2,1.3,2.1,2.5s-.9,2.4-2.5,2.4h-5.1c0,0-2,5.8-2,5.8-.4,1.2-3.1,1.6-3.9.3Z"/>
                        </g>
                        </g>
                    </g>
                    </svg>
                    <div class="metric-number-wrapper mt-4">
                        <span class="metric-number metric-number-amber">Telepods</span>
                    </div>
                    <div class="metric-title">Telepods</div>
                    <p class="metric-description">Telehealth-enabled pods that bring specialty care closer to rural communities, bridging the access gap.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: TELEMEDICINE SOLUTIONS FOR EVERY CARE SETTING -->
    <section class="telemed-solutions-section">
        <div class="container">
            <!-- Header -->
            <div class="text-center mb-5">
                <span class="telemed-tagline">
                    <span class="telemed-line"></span>
                    TELEMEDICINE SOLUTIONS
                    <span class="telemed-line"></span>
                </span>
                <h2 class="telemed-heading">Solutions for Every Care Setting</h2>
                <p class="telemed-subtext">
                    Deliver quality healthcare wherever it's needed. Our integrated telemedicine solutions are built for flexibility, security, and seamless patient care.
                </p>
            </div>

            <!-- Cards Container -->
            <div class="telemed-grid">
                <!-- Card 1: CareDesktop (Full Width Top Card) -->
                <div class="telemed-card telemed-card-large mb-4">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-12 p-4 p-lg-5">
                            <div class="telemed-header-flex d-flex align-items-center mb-3">
                                <div class="telemed-icon-badge badge-blue mr-3 flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="telemed-svg-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="telemed-title mb-0">CareDesktop</h3>
                                    <p class="telemed-subtitle text-green mb-0">Compact. Connected. Clinical.</p>
                                </div>
                            </div>
                            <p class="telemed-desc">
                                A complete telemedicine workstation for clinics and pharmacies to conduct virtual consultations and remote diagnostics with ease.
                            </p>
                            
                            <div class="telemed-features-row">
                                <div class="telemed-feature-item">
                                    <span class="feature-icon icon-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>
                                    </span>
                                    <span class="feature-text">Virtual Consultations</span>
                                </div>
                                <div class="telemed-feature-item">
                                    <span class="feature-icon icon-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                        </svg>
                                    </span>
                                    <span class="feature-text">RPM Integration</span>
                                </div>
                                <div class="telemed-feature-item">
                                    <span class="feature-icon icon-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25" />
                                        </svg>
                                    </span>
                                    <span class="feature-text">Compact Setup</span>
                                </div>
                            </div>

                            <a href="#request-demo-anchor" class="btn-telemed btn-telemed-blue mt-2">
                                View CareDesktop
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 text-center p-3 p-lg-4">
                            <div class="telemed-img-wrapper">
                                <img src="{{ asset('frontend/img/caredesktop_solution.png') }}" alt="CareDesktop Telemedicine Workstation" class="img-fluid rounded-lg shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Two-Column Grid for CarePODs & CareBooth -->
                <div class="row">
                    <!-- Card 2: CarePODs -->
                    <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 d-flex">
                        <div class="telemed-card telemed-card-small w-100 p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-md-7 col-12">
                                    <div class="telemed-header-flex d-flex align-items-center mb-3">
                                        <div class="telemed-icon-badge badge-green mr-3 flex-shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="telemed-svg-icon">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0c-.565.058-.987.538-.987 1.106v.958m12 0A2.25 2.25 0 0 1 16.5 9.75v3.75a2.25 2.25 0 0 1-2.25 2.25H4.5A2.25 2.25 0 0 1 2.25 13.5V9.75a2.25 2.25 0 0 1 2.25-2.25m12 0v-.958" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="telemed-title mb-0">CarePODs</h3>
                                            <p class="telemed-subtitle text-green mb-0">Healthcare on Wheels.</p>
                                        </div>
                                    </div>
                                    <p class="telemed-desc">
                                        A portable telemedicine pod that brings healthcare to underserved and remote communities.
                                    </p>

                                    <div class="telemed-features-list">
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-green">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Mobile Deployment</span>
                                        </div>
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-green">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Community Screening</span>
                                        </div>
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-green">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Easy Installation</span>
                                        </div>
                                    </div>

                                    <a href="#request-demo-anchor" class="btn-telemed btn-telemed-green mt-2">
                                        View CarePODs
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                                <div class="col-md-5 col-12 text-center mt-3 mt-md-0">
                                    <img src="{{ asset('frontend/img/carepods_solution.png') }}" alt="CarePODs Portable Telemedicine" class="img-fluid rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: CareBooth -->
                    <div class="col-lg-6 col-md-12 d-flex">
                        <div class="telemed-card telemed-card-small w-100 p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-md-7 col-12">
                                    <div class="telemed-header-flex d-flex align-items-center mb-3">
                                        <div class="telemed-icon-badge badge-purple mr-3 flex-shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="telemed-svg-icon">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.25c-.621 0-1.125-.504-1.125-1.125V3.75c0-.621.504-1.125 1.125-1.125h19.5c.621 0 1.125.504 1.125 1.125v16.125c0 .621-.504 1.125-1.125 1.125h-6.75" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="telemed-title mb-0">CareBooth</h3>
                                            <p class="telemed-subtitle text-green mb-0">Private. Secure. Effective.</p>
                                        </div>
                                    </div>
                                    <p class="telemed-desc">
                                        A fully enclosed telehealth booth providing a private and secure space for virtual consultations.
                                    </p>

                                    <div class="telemed-features-list">
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-purple">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Private Consultations</span>
                                        </div>
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-purple">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.287a6 6 0 0 1 0 7.427M9.25 4.5l-3.375 3.375H3a.75.75 0 0 0-.75.75v6c0 .414.336.75.75.75h2.875L9.25 19.5V4.5z" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Soundproof Environment</span>
                                        </div>
                                        <div class="telemed-feature-item-list">
                                            <span class="feature-icon icon-purple">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5s1.5.004 1.5 1.5a1.5 1.5 0 0 1-1.5 1.5H9v-3zm0 3.75h1.5s1.5.004 1.5 1.5a1.5 1.5 0 0 1-1.5 1.5H9v-3z" />
                                                </svg>
                                            </span>
                                            <span class="feature-text">Enterprise Ready</span>
                                        </div>
                                    </div>

                                    <a href="#request-demo-anchor" class="btn-telemed btn-telemed-purple mt-2">
                                        View CareBooth
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                                <div class="col-md-5 col-12 text-center mt-3 mt-md-0">
                                    <img src="{{ asset('frontend/img/carebooth_solution.png') }}" alt="CareBooth Enclosed Telehealth Booth" class="img-fluid rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: KEY CHALLENGES COMPARISON TABLE -->
    <section class="rhtp-section rhtp-section-bg pb-4">
        <div class="container">
            <div class="text-center mb-5">
                <h3>Key Challenges in Rural Healthcare vs What Advaa Health Enables</h3>
            </div>
            
            <div class="comp-table-card">
                <div class="comp-header">
                    <div class="comp-header-left">Challenges in Rural Healthcare</div>
                    <div class="comp-header-right">What You Can Do With Advaa Health</div>
                </div>
                
                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Not enough staff to manage growing patient load
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Extend care capacity with RPM and virtual support
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Patients with chronic conditions need constant follow-up
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Run structured RPM, CCM, and care programs
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Care teams use disconnected systems
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Bring care coordination into one platform
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Long travel distance for patients
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Support care beyond clinic visits
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Missed reimbursement opportunities
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Improve RPM and CCM billing capture
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Low patient follow-up between visits
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Automate reminders and engagement
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="icon-times"></i></span>
                        Manual work slows down care teams
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="icon-check"></i></span>
                        Automate workflows and care tracking
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: ORGANIZATIONAL WORKFLOW CTA BANNER -->
    <section>
        <div class="container">
            <div class="bar-cta-box">
                <div class="bar-cta-content">
                    <div class="d-flex align-items-center text-left">
                        <div class="bar-cta-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="width: 52px; height: 52px;">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                                <path d="M8 14h.01"/>
                                <path d="M12 14h.01"/>
                                <path d="M16 14h.01"/>
                                <path d="M8 18h.01"/>
                                <path d="M12 18h.01"/>
                                <path d="M16 18h.01"/>
                            </svg>
                        </div>
                        <div>
                            <h3>See how this fits your organization</h3>
                            <p class="hero-subtitle">Advaa Health helps rural care teams simplify workflows, <br>engage patients, and improve outcomes.</p>
                        </div>
                    </div>
                    <div class="bar-cta-btn-wrapper">
                        <a href="#request-demo-anchor" class="btn-rhtp-primary">
                            Request Demo
                            <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="size-6 ml-2" style="display: inline-block; vertical-align: middle;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5: RPM FOR POPULATIONS -->
    <section class="rhtp-section rhtp-section-bg pt-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 text-left">
                    <h2 class="rhtp-heading-2">Remote Patient Monitoring (RPM) for <span class="text-blue">Rural Populations</span></h2>
                    <p class="rhtp-text mt-3 mb-4">Stay connected with patients even after they leave the clinic. Track patient health at home and act early when something changes.</p>
                    
                    <div class="alert-box-heart">
                        <i class="icon-heartbeat" style="color: #005dab; font-size: 22px; margin-right: 15px; margin-top: 3px;"></i>
                        <p>RPM helps care teams spot risks early and keep patients more stable over time.</p>
                    </div>

                    <div class="action-box-light-new">
                        <div class="action-left">
                            <span class="action-circle-icon"><i class="icon-desktop lead"></i></span>
                            <div class="action-right">
                                <div>
                                    <div class="action-title pb-2">Want to see RPM in action?</div>
                                    <a href="#request-demo-anchor" class="btn-action-primary">See RPM Demo <i class="icon-arrow-right ml-1"></i></a>
                                    <a href="{{ route('contactus') }}" class="btn-action-outline">Talk to Expert <i class="icon-arrow-right ml-1"></i></a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-6">
                    <img class="w-100" src="{{ asset('assets/images/rural-health/common-use-cases.jpg') }}" alt="Common Use Cases" >
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 6: MEDICARE CARE MANAGEMENT PROGRAMS -->
    <section class="rhtp-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 text-left">
                    <h2 class="rhtp-heading-3">Medicare Care Management Programs Supported</h2>
                    <p class="rhtp-text mt-3">Run and manage reimbursable care programs in one place:</p>
                    <p class="rhtp-text">These programs help care teams stay connected with patients and create steady reimbursement opportunities.</p>
                </div>
                <div class="col-lg-7">
                    <div class="prog-grid">
                        <div class="prog-card">
                            <div class="prog-icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                                    <line x1="8" x2="16" y1="21" y2="21"/>
                                    <line x1="12" x2="12" y1="17" y2="21"/>
                                    <path d="M17 9h-2l-2 4-2-6-2 4H7"/>
                                </svg>
                            </div>
                            <div class="prog-card-code">RPM</div>
                            <div class="prog-card-name">Remote Patient Monitoring</div>
                        </div>
                        <div class="prog-card">
                            <div class="prog-icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                    <path d="M12 11h4"/>
                                    <path d="M12 16h4"/>
                                    <path d="M8 11h.01"/>
                                    <path d="M8 16h.01"/>
                                </svg>
                            </div>
                            <div class="prog-card-code">CCM</div>
                            <div class="prog-card-name">Chronic Care Management</div>
                        </div>
                        <div class="prog-card">
                            <div class="prog-icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                    <path d="M7 11h2.5l1.5-3 2 6 1.5-3h2.5"/>
                                </svg>
                            </div>
                            <div class="prog-card-code">PCM</div>
                            <div class="prog-card-name">Principal Care Management</div>
                        </div>
                        <div class="prog-card">
                            <div class="prog-icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                    <polyline points="9 22 9 12 15 12 15 22"/>
                                    <path d="M12 5v14"/>
                                    <path d="M5 12h14"/>
                                </svg>
                            </div>
                            <div class="prog-card-code">TCM</div>
                            <div class="prog-card-name">Transitional Care Management</div>
                        </div>
                        <div class="prog-card">
                            <div class="prog-icon-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                    <path d="m9 11 2 2 4-4"/>
                                </svg>
                            </div>
                            <div class="prog-card-code">AWV</div>
                            <div class="prog-card-name">Annual Wellness Visits</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 7: BETTER OUTCOMES 3-COLUMN LAYOUT -->
    <section class="rhtp-section rhtp-section-bg">
        <div class="container">
            <div class="text-center mb-5">
                <span class="rhtp-tag mb-0">OUTCOMES YOU CAN EXPECT</span>
                <h2 class="rhtp-heading-2">Better Outcomes. Stronger Operations. <br><span class="text-blue">Improved Financial Results.</span></h2>
                <div class="divider-blue"></div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0 text-left">
                    <div class="outcome-column-card green-border">
                        <div class="outcome-header-flex">
                            <span class="outcome-circle-icon">
                                <i class="icon-heartbeat fa-2x"></i>
                            </span>
                            <h4>Better <br>patient care</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> More consistent monitoring of chronic patients</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Earlier detection of health risks</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Better follow-up after visits</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> More preventive care participation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 text-left">
                    <div class="outcome-column-card blue-border">
                        <div class="outcome-header-flex">
                            <span class="outcome-circle-icon">
                                <i class="icon-users fa-2x"></i>
                            </span>
                            <h4>Easier <br>operations</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Less manual work for care teams</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Better coordination across staff</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Simple enrollment into care programs</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Clear visibility into patient activity</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 text-left">
                    <div class="outcome-column-card purple-border">
                        <div class="outcome-header-flex">
                            <span class="outcome-circle-icon">
                                <i class="icon-line-chart fa-2x"></i>
                            </span>
                            <h4>Financial <br>improvement</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Higher RPM and CCM reimbursement capture</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> Fewer avoidable hospital visits</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> More patients enrolled in care programs</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="icon-circle fa-stack-2x"></i><i class="icon-check fa-stack-1x text-light"></i></span> More stable long-term revenue</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 8: REVENUE POTENTIAL CTA -->
    <section class="rhtp-section">
        <div class="container">
            <div class="bar-cta-box bg-white">
                <div class="row align-items-center">
                    <div class="col-lg-7 d-flex text-left mb-4 mb-lg-0">
                        <div class="bar-cta-icon-wrapper" style="width: 115px; height: 115px; font-size: 28px;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="width: 50px; height: 50px;">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"/>
                                <line x1="8" x2="16" y1="6" y2="6"/>
                                <line x1="16" x2="16" y1="14" y2="18"/>
                                <path d="M16 10h.01"/>
                                <path d="M12 10h.01"/>
                                <path d="M8 10h.01"/>
                                <path d="M12 14h.01"/>
                                <path d="M8 14h.01"/>
                                <path d="M12 18h.01"/>
                                <path d="M8 18h.01"/>
                            </svg>
                        </div>
                        <div style="border-right: solid 1px #cbd5e1;">
                            <h3 style="font-weight: 600; font-size: 26px;">Estimate your RPM / CCM <br>revenue potential</h3>
                            <p style="font-size: 15px;">See how much your organization could earn with better patient monitoring and care management.</p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <a href="#request-demo-anchor" class="btn-card-stacked">
                            <span class="btn-card-left">
                                <span class="btn-card-circle-icon">
                                    <i class="icon-dollar text-white"></i>
                                </span>
                                <span class="btn-card-text">Request Revenue Assessment</span>
                            </span>
                            <i class="icon-angle-right arrow-right"></i>
                        </a>
                        <a href="#request-demo-anchor" class="btn-card-stacked mb-0">
                            <span class="btn-card-left">
                                <span class="btn-card-circle-icon">
                                    <i class="icon-calendar-alt text-white"></i>
                                </span>
                                <span class="btn-card-text">Schedule Consultation</span>
                            </span>
                            <i class="icon-angle-right arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 9: WORKS WITH YOUR EXISTING EHR -->
    <section class="rhtp-section rhtp-section-bg py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0 text-left">
                    <span class="rhtp-tag">INTEGRATION THAT FITS YOUR WORKFLOW</span>
                    <h2 class="rhtp-heading-2">Works With Your Existing EHR</h2>
                    <p class="rhtp-text mt-2 mb-3">Advaa Health fits into your current system without replacing it.</p>
                    
                    <ul class="ehr-checklist mb-3">
                        <li><i class="icon-check-circle"></i> Works alongside your EHR</li>
                        <li><i class="icon-check-circle"></i> No duplicate data entry</li>
                        <li><i class="icon-check-circle"></i> One place to manage care programs</li>
                        <li><i class="icon-check-circle"></i> Easy for care teams to adopt</li>
                        <li><i class="icon-check-circle"></i> Minimal workflow changes</li>
                    </ul>
                    
                    <div class="d-flex flex-column gap-2 mt-3 ehr-btn-container" style="max-width: 420px;">
                        <a href="#request-demo-anchor" class="btn-rhtp-primary w-100 mb-1" style="padding: 10px 20px; font-size: 14px;">See Integration in Your Workflow <i class="icon-angle-right ml-auto"></i></a>
                        <a href="#request-demo-anchor" class="text-left btn-rhtp-outline w-100" style="text-align:left; border-width: 2px; padding: 10px 20px; font-size: 14px;"><i class="icon-calendar-check-o mr-2"></i> Integration Demo / Technical Overview Call</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img class="w-100 ehr-img" src="{{ asset('assets/images/rural-health/RHTP Website Images and Icons-01.jpg') }}" alt="EHR">
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 10: SUPPORT VALUE-BASED CARE -->
    <section class="rhtp-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="rhtp-tag">IMPROVE QUALITY. CLOSE GAPS. BETTER OUTCOMES</span>
                <h2 class="rhtp-heading-2 pt-0 text-center">Support Value-Based Care</h2>
                <p class="rhtp-text text-center mt-3">Help your organization improve quality scores and close care gaps</p>
            </div>
            
            <div class="vbc-grid">
                <div class="vbc-card blue-card">
                    <div class="vbc-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="10" r="3"/>
                            <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                        </svg>
                    </div>
                    <h5>Identify high-risk patients early</h5>
                </div>
                <div class="vbc-card green-card">
                    <div class="vbc-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h5>Improve preventive care visits</h5>
                </div>
                <div class="vbc-card purple-card">
                    <div class="vbc-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="12" r="6"/>
                            <circle cx="12" cy="12" r="2"/>
                        </svg>
                    </div>
                    <h5>Close gaps in care</h5>
                </div>
                <div class="vbc-card orange-card">
                    <div class="vbc-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                    </div>
                    <h5>Track quality metrics</h5>
                </div>
                <div class="vbc-card teal-card">
                    <div class="vbc-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h5>Improve care coordination</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 11: IMPROVE FINANCIAL STABILITY (DASHBOARD) -->
    <section class="rhtp-section dashboard-bg-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 text-left">
                    <span class="rhtp-tag" style="color: #38bdf8;">BUILD A STRONGER FINANCIAL FUTURE</span>
                    <h2 class="rhtp-heading-2">Improve Financial Stability</h2>
                    <p class="mt-3" style="color: #cbd5e1; font-size:16px;">Rural healthcare organizations need predictable and efficient care models.</p>
                    <p style="color: #cbd5e1; font-size:15px; line-height: 1.6;">Advaa Health helps you:</p>
                    <ul class="dashboard-checklist">
                        <li><i class="icon-check-circle"></i> Run Medicare care management programs</li>
                        <li><i class="icon-check-circle"></i> Reduce administrative burden</li>
                        <li><i class="icon-check-circle"></i> Improve staff efficiency</li>
                        <li><i class="icon-check-circle"></i> Scale care programs across patients</li>
                        <li><i class="icon-check-circle"></i> Build steady revenue from care programs</li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="dashboard-mockup-card">
                        <div class="dashboard-mockup-header">
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">RPM Revenue</div>
                                <div class="dashboard-metric-value green-val">$246,540</div>
                                <span class="dashboard-metric-sublabel"><i class="icon-caret-up"></i> 18% vs prior year</span>
                            </div>
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">CCM Revenue</div>
                                <div class="dashboard-metric-value green-val">$184,320</div>
                                <span class="dashboard-metric-sublabel"><i class="icon-caret-up"></i> 14% vs prior year</span>
                            </div>
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">Total Patients</div>
                                <div class="dashboard-metric-value green-val">1,248</div>
                                <span class="dashboard-metric-sublabel"><i class="icon-caret-up"></i> 23% vs prior year</span>
                            </div>
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">Care Programs</div>
                                <div class="dashboard-metric-value">6</div>
                                <span class="text-muted" style="font-size: 10px; font-weight:600; display:block; margin-top:2px;">Active Programs</span>
                            </div>
                        </div>
                        <div class="dashboard-chart-row">
                            <div class="chart-box">
                                <div class="chart-box-title">Revenue Over Time</div>
                                <!-- CSS SVG Line Chart Mock -->
                                <svg viewBox="0 0 200 60" width="100%" height="180px">
                                    <defs>
                                        <linearGradient id="gradient-chart" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" stop-color="#005dab" stop-opacity="0.3"></stop>
                                            <stop offset="100%" stop-color="#005dab" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                    <path d="M 0 50 Q 20 40 40 45 T 80 20 T 120 30 T 160 10 T 200 5 L 200 60 L 0 60 Z" fill="url(#gradient-chart)"></path>
                                    <path d="M 0 50 Q 20 40 40 45 T 80 20 T 120 30 T 160 10 T 200 5" fill="none" stroke="#005dab" stroke-width="2.5"></path>
                                    <circle cx="80" cy="20" r="3" fill="#005dab"></circle>
                                    <circle cx="160" cy="10" r="3" fill="#005dab"></circle>
                                </svg>
                                <div class="d-flex justify-content-between text-muted mt-2" style="font-size: 8px;">
                                    <span>Jan</span><span>Mar</span><span>Jun</span><span>Sep</span><span>Dec</span>
                                </div>
                            </div>
                            <div class="chart-box">
                                <div class="chart-box-title">Revenue by Program</div>
                                <div class="donut-visual-container">
                                    <div class="donut-chart-circle"></div>
                                    <ul class="donut-legend">
                                        <li><span class="legend-color" style="background-color: #005dab;"></span> RPM (45%)</li>
                                        <li><span class="legend-color" style="background-color: #10b981;"></span> CCM (30%)</li>
                                        <li><span class="legend-color" style="background-color: #a855f7;"></span> PCM (15%)</li>
                                        <li><span class="legend-color" style="background-color: #f59e0b;"></span> TCM (10%)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 12: COMMON USE CASES -->
    <section class="rhtp-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="rhtp-tag">BUILT FOR THE CARE YOU DELIVER</span>
                <h2 class="rhtp-heading-2 pt-0">Common Use Cases</h2>
            </div>
            
            <div class="uc-grid">
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                        </svg>
                    </div>
                    <h6>Chronic Care Management</h6>
                </div>
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            <path d="M7 11h2.5l1.5-3 2 6 1.5-3h2.5"/>
                        </svg>
                    </div>
                    <h6>Hypertension monitoring</h6>
                </div>
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M12 22a7 7 0 0 0 7-7c0-4.3-7-13-7-13s-7 8.7-7 13a7 7 0 0 0 7 7z"/>
                        </svg>
                    </div>
                    <h6>Diabetes care programs</h6>
                </div>
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <h6>Post-discharge follow-up</h6>
                </div>
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <line x1="19" y1="8" x2="19" y2="12"/>
                            <line x1="19" y1="16" x2="19.01" y2="16"/>
                        </svg>
                    </div>
                    <h6>High-risk patient tracking</h6>
                </div>
                <div class="uc-card">
                    <div class="uc-circle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 11 2 2 4-4"/>
                        </svg>
                    </div>
                    <h6>Preventive care (AWV, screenings)</h6>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 13: WHO WE WORK WITH -->
    <section class="rhtp-section rhtp-section-bg">
        <div class="container">
            <div class="text-center mb-5">
                <span class="rhtp-tag">TRUSTED BY RURAL HEALTHCARE ORGANIZATIONS</span>
                <h2 class="rhtp-heading-2 pt-0">Who We Work With</h2>
            </div>
            
            <div class="www-container">
                <div class="www-row www-row-4">
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <line x1="12" y1="9" x2="12" y2="15"/>
                                <line x1="9" y1="12" x2="15" y2="12"/>
                            </svg>
                        </div>
                        <h5>Rural Health Clinics (RHCs)</h5>
                    </div>
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"/>
                                <path d="M3 21h18"/>
                                <line x1="12" y1="9" x2="12" y2="15"/>
                                <line x1="10" y1="12" x2="14" y2="12"/>
                            </svg>
                        </div>
                        <h5>Critical Access Hospitals (CAHs)</h5>
                    </div>
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <h5>FQHCs</h5>
                    </div>
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <rect width="20" height="12" x="2" y="10" rx="2"/>
                                <path d="M6 10V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v6"/>
                                <path d="M10 6h4"/>
                                <path d="M12 4v4"/>
                            </svg>
                        </div>
                        <h5>Community Health Centers</h5>
                    </div>
                </div>
                <div class="www-row www-row-3 mt-4">
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <h5>Independent Primary Care Practices</h5>
                    </div>
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <circle cx="12" cy="12" r="3"/>
                                <circle cx="19" cy="5" r="3"/>
                                <circle cx="5" cy="5" r="3"/>
                                <circle cx="5" cy="19" r="3"/>
                                <circle cx="19" cy="19" r="3"/>
                                <line x1="7.12" y1="7.12" x2="9.88" y2="9.88"/>
                                <line x1="14.12" y1="9.88" x2="16.88" y2="7.12"/>
                                <line x1="7.12" y1="16.88" x2="9.88" y2="14.12"/>
                                <line x1="14.12" y1="14.12" x2="16.88" y2="16.88"/>
                            </svg>
                        </div>
                        <h5>ACOs</h5>
                    </div>
                    <div class="www-card">
                        <div class="www-icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="rhtp-svg-icon">
                                <circle cx="12" cy="8" r="7"/>
                                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                            </svg>
                        </div>
                        <h5>Value-Based Care Organizations</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 14: READY TO IMPROVE RURAL CARE DELIVERY? BANNER -->
    <section class="rhtp-section pt-0">
        <div class="container">
            <div class="ready-banner">
                <div class="row align-items-center">
                    <div class="col-lg-7 text-left mb-4 mb-lg-0">
                        <h2>Ready to Improve <br>Rural Care Delivery?</h2>
                        <p>See how Advaa Health helps your team stay connected with patients, manage chronic care programs, and improve outcomes across rural communities.</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="ready-action-card-stacked">
                            <a href="#request-demo-anchor" class="btn-ready-white">
                                <span class="d-flex align-items-center">
                                    <span class="ready-circle-icon"><i class="icon-calendar"></i></span>
                                    <span>Request Demo</span>
                                </span>
                                <i class="icon-angle-right" style="font-size: 18px;"></i>
                            </a>
                            <a href="{{ route('contactus') }}" class="btn-ready-outline">
                                <span class="d-flex align-items-center">
                                    <span class="ready-circle-icon"><i class="icon-user"></i></span>
                                    <span>Speak with Expert</span>
                                </span>
                                <i class="icon-angle-right" style="font-size: 18px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    // AJAX Form Handling for Demo Request
    $(document).ready(function() {
        // Toast config for errors
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        function showToastError(message) {
            Toast.fire({
                icon: 'error',
                title: message
            });
        }

        $('#rhtp-demo-form').on('submit', function(e) {
            e.preventDefault();
            
            // Check jsvalidation client-side validity
            if (!$(this).valid()) {
                return false;
            }
            
            const submitBtn = $('#btn-submit-demo');
            submitBtn.prop('disabled', true).text('Submitting...');
            
            $.ajax({
                type: 'POST',
                url: "{{ route('ruralhealth.store') }}",
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    submitBtn.prop('disabled', false).text('Request a Demo');
                    if (response.errors) {
                        showToastError(response.errors);
                    } else if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.success,
                            confirmButtonColor: '#005dab',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            window.location.href = response.redirecturl || "{{ route('thankyou') }}";
                        });
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).text('Request a Demo');
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        let errMsgs = [];
                        $.each(errors, function(key, value) {
                            errMsgs.push(value[0]);
                        });
                        showToastError(errMsgs.join('<br>'));
                    } else {
                        let errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'An error occurred. Please try again later.';
                        showToastError(errorMsg);
                    }
                }
            });
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\RuralHealthDemoRequest', '#rhtp-demo-form') !!}
@endsection

@push('scripts')
@if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
@endpush
