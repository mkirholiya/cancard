@extends('layouts.frontend')
@section('content')

@push('styles')
<style>
    .error-404-wrapper {
        min-height: calc(100vh - 400px);
        display: flex;
        align-items: center;
        padding: 42px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        position: relative;
        overflow: hidden;
    }

    .error-404-wrapper::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(47, 92, 190, 0.08) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .error-404-wrapper::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(0, 174, 239, 0.06) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .error-404-container {
        position: relative;
        z-index: 1;
        max-width: 680px;
        margin: 0 auto;
        text-align: center;
    }

    .error-404-code {
        font-family: 'Poppins', sans-serif;
        font-size: 140px;
        font-weight: 800;
        line-height: 1;
        color: #2f5cbe;
        letter-spacing: -0.05em;
        background: linear-gradient(135deg, #2f5cbe 0%, #00aeef 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
    }

    .error-404-title {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(28px, 4vw, 36px);
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin-bottom: 10px;
    }

    .error-404-description {
        font-size: 18px;
        line-height: 1.7;
        color: #64748b;
        margin: 0 0 32px;
        max-width: 520px;
        margin-left: auto;
        margin-right: auto;
    }

    .error-404-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
        margin-bottom: 40px;
    }

    .error-404-actions .btn {
        padding: 14px 32px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        min-width: 160px;
    }

    .error-404-actions .btn-primary {
        background: linear-gradient(135deg, #2f5cbe 0%, #00aeef 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(47, 92, 190, 0.25);
    }

    .error-404-actions .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(47, 92, 190, 0.35);
    }

    .error-404-actions .btn-outline-primary {
        border: 2px solid #2f5cbe;
        color: #2f5cbe;
        background: transparent;
    }

    .error-404-actions .btn-outline-primary:hover {
        background: #2f5cbe;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .error-404-links {
        padding-top: 32px;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
    }

    .error-404-links p {
        font-size: 15px;
        color: #64748b;
        margin: 0 0 8px;
    }

    .error-404-links a {
        display: inline-block;
        color: #2f5cbe;
        text-decoration: none;
        font-weight: 600;
        margin: 0 12px;
        transition: color 0.2s ease;
        position: relative;
    }

    .error-404-links a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #2f5cbe;
        transition: width 0.3s ease;
    }

    .error-404-links a:hover {
        color: #00aeef;
    }

    .error-404-links a:hover::after {
        width: 100%;
    }

    @media (max-width: 768px) {
        .error-404-wrapper {
            padding: 30px 0;
            min-height: calc(100vh - 300px);
        }

        .error-404-description {
            font-size: 16px;
            margin-bottom: 36px;
        }

        .error-404-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .error-404-actions .btn {
            width: 100%;
            min-width: auto;
        }

        .error-404-links a {
            display: block;
            margin: 8px 0;
        }
    }
</style>
@endpush

<div class="error-404-wrapper">
    <div class="container">
        <div class="error-404-container">


            <div class="error-404-code" aria-label="404">404</div>

            <h1 class="error-404-title">Page Not Found</h1>

            <p class="error-404-description">
                The page you're looking for doesn’t exist, may have been moved, or is temporarily unavailable.
            </p>

            <div class="error-404-actions">
                <a href="{{ route('homepage') }}" class="btn btn-primary">
                    <i class="fas fa-home mr-2"></i>Go to Homepage
                </a>
                <a href="{{ route('store') }}" class="btn btn-outline-primary">
                    <i class="fas fa-shopping-cart mr-2"></i>Browse Products
                </a>
            </div>

            <div class="error-404-links">
                <p>Need help? Try these links:</p>
                <a href="{{ route('servicesupport') }}">
                    <i class="fas fa-life-ring mr-2"></i>Service & Support
                </a>
                <a href="{{ route('contactus') }}">
                    <i class="fas fa-envelope mr-2"></i>Contact Us
                </a>
                <button type="button" class="btn btn-link text-decoration-none p-0" onclick="history.back()" style="color: #2f5cbe; font-weight: 600; margin: 0 12px;">
                    <i class="fas fa-arrow-left mr-2"></i>Go Back
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
