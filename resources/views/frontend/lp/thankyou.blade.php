@extends('layouts.frontend')
@section('title', 'Thank You – CareBooth Quote Request | Cancard')
@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection
@push('gtag_config')
    gtag('config', 'AW-17116067338');
@endpush
@push('gtag_events')
    <!-- Event snippet for CareBooth Quote Request conversion page -->
    <script>
        gtag('event', 'conversion', {
            'send_to': 'AW-17116067338/X2KqCIXCksodEIrsyeE_',
            'value': 1.0,
            'currency': 'INR'
        });
    </script>
@endpush
@section('content')
<div class="maininnerpage">
    <!-- Hero Section -->
    <section class="hero-banner py-5 text-center position-relative" style="background: linear-gradient(135deg, rgba(9, 88, 163, 0.9), rgba(35, 69, 123, 0.9)), url('{{ asset('frontend/img/contact-us.jpg') }}'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="thank-you-icon mb-4">
                        <div class="success-circle mx-auto" style="width: 100px; height: 100px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.6s ease-out;">
                            <i class="icon-check text-white" style="font-size: 48px;"></i>
                        </div>
                    </div>
                    <h1 class="text-white mb-3" style="font-size: 3rem; font-weight: 700; animation: fadeInUp 0.8s ease-out;">Thank You!</h1>
                    <p class="lead text-white mb-4" style="font-size: 1.25rem; animation: fadeInUp 1s ease-out;">Your submission has been received successfully</p>
                    <p class="text-white mb-0" style="animation: fadeInUp 1.2s ease-out;">We appreciate your interest and will get back to you shortly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; transition: transform 0.3s ease;">
                                <div class="card-body p-4 text-center">
                                    <i class="icon-shopping-cart mb-3" style="font-size: 48px; color: var(--blue-600);"></i>
                                    <h4 class="mb-3" style="color: var(--blue-900);">Continue Shopping</h4>
                                    <p class="text-muted mb-4">Explore wide range healthcare & industrial solutions</p>
                                    <a href="{{ route('store') }}" class="btn btn-primary px-4" style="border-radius: 25px; background: var(--blue-600); border: none;">
                                        Visit E-Store <i class="icon-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; transition: transform 0.3s ease;">
                                <div class="card-body p-4 text-center">
                                    <i class="icon-headset mb-3" style="font-size: 48px; color: var(--blue-600);"></i>
                                    <h4 class="mb-3" style="color: var(--blue-900);">Need Immediate Help?</h4>
                                    <p class="text-muted mb-4">Our support team is ready to assist right away.</p>
                                    <a href="{{ route('contactus') }}" class="btn btn-outline-primary px-4" style="border-radius: 25px; border: 2px solid var(--blue-600); color: var(--blue-600);">
                                        Contact Support <i class="icon-phone ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes fadeInUp {
    0% {
        transform: translateY(30px);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}

.step-icon {
    transition: transform 0.3s ease;
}

.step-icon:hover {
    transform: translateY(-5px);
}

.icon-box {
    transition: all 0.3s ease;
}

.icon-box:hover {
    background: var(--blue-100) !important;
    transform: scale(1.05);
}

.btn-primary:hover {
    background: var(--blue-700) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-outline-primary:hover {
    background: var(--blue-600) !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.contact-item:hover {
    transform: scale(1.05);
}
</style>
@endsection
