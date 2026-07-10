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
        font-size: 14px;
        font-weight: 700;
        color: #0a2540;
        margin-bottom: 6px;
    }
    .metric-description {
        font-size: 12px;
        line-height: 1.45;
        color: #475569;
        margin: 0;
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
                    <a href="#request-demo-anchor" class="btn-rhtp-primary mt-3">Request a Demo <i class="fa fa-arrow-right ml-2"></i></a>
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
                    <img class="mb-3" src="assets/images/icons/rpm.png" alt="Icon">
                    <div class="metric-number-wrapper">
                        <span class="metric-number metric-number-sky">RPM</span>
                    </div>
                    <div class="metric-title">Remote Patient Monitoring</div>
                    <p class="metric-description">Remote Patient Monitoring to track vital signs and chronic conditions in real time, enabling proactive interventions.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 2 -->
                <div class="metric-card py-4">
                    <img class="mb-3" src="assets/images/icons/ccm.png" alt="Icon">
                    <div class="metric-number-wrapper">
                        <span class="metric-number metric-number-emerald">CCM</span>
                    </div>
                    <div class="metric-title">Chronic Care Management</div>
                    <p class="metric-description">Chronic Care Management to improve outcomes, reduce hospital visits, and support long-term care.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 3 -->
                <div class="metric-card py-4">
                    <img class="mb-3" src="assets/images/icons/bhm.png" alt="Icon">
                    <div class="metric-number-wrapper">
                        <span class="metric-number metric-number-indigo">BHM</span>
                    </div>
                    <div class="metric-title">Behavioral Health Management</div>
                    <p class="metric-description">Behavioral Health Management for mental wellness and substance use support in rural communities.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
                </div>

                <!-- Card 4 -->
                <div class="metric-card py-4">
                    <img class="mb-3" src="assets/images/icons/telepods.png" alt="Icon">
                    <div class="metric-number-wrapper">
                        <span class="metric-number metric-number-amber">Telepods</span>
                    </div>
                    <div class="metric-title">Telepods</div>
                    <p class="metric-description">Telehealth-enabled pods that bring specialty care closer to rural communities, bridging the access gap.</p>
                    <a href="#request-demo-anchor" class="metric-link">Know More →</a>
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
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Not enough staff to manage growing patient load
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Extend care capacity with RPM and virtual support
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Patients with chronic conditions need constant follow-up
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Run structured RPM, CCM, and care programs
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Care teams use disconnected systems
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Bring care coordination into one platform
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Long travel distance for patients
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Support care beyond clinic visits
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Missed reimbursement opportunities
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Improve RPM and CCM billing capture
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Low patient follow-up between visits
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
                        Automate reminders and engagement
                    </p>
                </div>

                <div class="comp-row">
                    <p class="comp-cell-left hero-subtitle mb-0">
                        <span class="icon-circle-x"><i class="fa fa-times"></i></span>
                        Manual work slows down care teams
                    </p>
                    <p class="comp-cell-right hero-subtitle mb-0">
                        <span class="icon-circle-check"><i class="fa fa-check"></i></span>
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
                        <i class="fa fa-heartbeat" style="color: #005dab; font-size: 22px; margin-right: 15px; margin-top: 3px;"></i>
                        <p>RPM helps care teams spot risks early and keep patients more stable over time.</p>
                    </div>

                    <div class="action-box-light-new">
                        <div class="action-left">
                            <span class="action-circle-icon"><i class="fa fa-desktop lead"></i></span>
                            <div class="action-right">
                                <div>
                                    <div class="action-title pb-2">Want to see RPM in action?</div>
                                    <a href="#request-demo-anchor" class="btn-action-primary">See RPM Demo <i class="fa fa-arrow-right ml-1"></i></a>
                                    <a href="{{ route('contactus') }}" class="btn-action-outline">Talk to Expert <i class="fa fa-arrow-right ml-1"></i></a>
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
                                <i class="fa fa-heartbeat fa-2x"></i>
                            </span>
                            <h4>Better <br>patient care</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> More consistent monitoring of chronic patients</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Earlier detection of health risks</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Better follow-up after visits</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> More preventive care participation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 text-left">
                    <div class="outcome-column-card blue-border">
                        <div class="outcome-header-flex">
                            <span class="outcome-circle-icon">
                                <i class="fa fa-users fa-2x"></i>
                            </span>
                            <h4>Easier <br>operations</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Less manual work for care teams</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Better coordination across staff</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Simple enrollment into care programs</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Clear visibility into patient activity</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 text-left">
                    <div class="outcome-column-card purple-border">
                        <div class="outcome-header-flex">
                            <span class="outcome-circle-icon">
                                <i class="fa fa-line-chart fa-2x"></i>
                            </span>
                            <h4>Financial <br>improvement</h4>
                        </div>
                        <ul>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Higher RPM and CCM reimbursement capture</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> Fewer avoidable hospital visits</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> More patients enrolled in care programs</li>
                            <li><span class="fa-stack outcome-list-icon"><i class="far fa-circle fa-stack-2x"></i><i class="fas fa-check fa-stack-1x"></i></span> More stable long-term revenue</li>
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
                                    <i class="fa fa-dollar text-white"></i>
                                </span>
                                <span class="btn-card-text">Request Revenue Assessment</span>
                            </span>
                            <i class="fa fa-angle-right arrow-right"></i>
                        </a>
                        <a href="#request-demo-anchor" class="btn-card-stacked mb-0">
                            <span class="btn-card-left">
                                <span class="btn-card-circle-icon">
                                    <i class="fa fa-calendar-alt text-white"></i>
                                </span>
                                <span class="btn-card-text">Schedule Consultation</span>
                            </span>
                            <i class="fa fa-angle-right arrow-right"></i>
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
                        <li><i class="fa fa-check-circle"></i> Works alongside your EHR</li>
                        <li><i class="fa fa-check-circle"></i> No duplicate data entry</li>
                        <li><i class="fa fa-check-circle"></i> One place to manage care programs</li>
                        <li><i class="fa fa-check-circle"></i> Easy for care teams to adopt</li>
                        <li><i class="fa fa-check-circle"></i> Minimal workflow changes</li>
                    </ul>
                    
                    <div class="d-flex flex-column gap-2 mt-3 ehr-btn-container" style="max-width: 420px;">
                        <a href="#request-demo-anchor" class="btn-rhtp-primary w-100 mb-1" style="padding: 10px 20px; font-size: 14px;">See Integration in Your Workflow <i class="fa fa-angle-right ml-auto"></i></a>
                        <a href="#request-demo-anchor" class="text-left btn-rhtp-outline w-100" style="text-align:left; border-width: 2px; padding: 10px 20px; font-size: 14px;"><i class="fa fa-calendar-check-o mr-2"></i> Integration Demo / Technical Overview Call</a>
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
                        <li><i class="fa fa-check-circle"></i> Run Medicare care management programs</li>
                        <li><i class="fa fa-check-circle"></i> Reduce administrative burden</li>
                        <li><i class="fa fa-check-circle"></i> Improve staff efficiency</li>
                        <li><i class="fa fa-check-circle"></i> Scale care programs across patients</li>
                        <li><i class="fa fa-check-circle"></i> Build steady revenue from care programs</li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="dashboard-mockup-card">
                        <div class="dashboard-mockup-header">
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">RPM Revenue</div>
                                <div class="dashboard-metric-value green-val">$246,540</div>
                                <span class="dashboard-metric-sublabel"><i class="fa fa-caret-up"></i> 18% vs prior year</span>
                            </div>
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">CCM Revenue</div>
                                <div class="dashboard-metric-value green-val">$184,320</div>
                                <span class="dashboard-metric-sublabel"><i class="fa fa-caret-up"></i> 14% vs prior year</span>
                            </div>
                            <div class="dashboard-metric-box">
                                <div class="dashboard-metric-label">Total Patients</div>
                                <div class="dashboard-metric-value green-val">1,248</div>
                                <span class="dashboard-metric-sublabel"><i class="fa fa-caret-up"></i> 23% vs prior year</span>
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
                                    <span class="ready-circle-icon"><i class="fa fa-calendar"></i></span>
                                    <span>Request Demo</span>
                                </span>
                                <i class="fa fa-angle-right" style="font-size: 18px;"></i>
                            </a>
                            <a href="{{ route('contactus') }}" class="btn-ready-outline">
                                <span class="d-flex align-items-center">
                                    <span class="ready-circle-icon"><i class="fa fa-user"></i></span>
                                    <span>Speak with Expert</span>
                                </span>
                                <i class="fa fa-angle-right" style="font-size: 18px;"></i>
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
