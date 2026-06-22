@extends('layouts.service')

@section('title', 'Request Received')
@section('page_title', 'Service Request Received')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 text-center py-5">
        <div class="portal-card py-5 px-4">
            <div class="mb-4">
                <i class="fas fa-check-circle fa-5x text-success"></i>
            </div>
            
            <h2 class="font-weight-bold text-dark mb-3">Thank You!</h2>
            <p class="text-muted mb-4 px-3">
                Your support request has been registered successfully. Our service technicians will review the details and get back to you shortly.
            </p>
            
            <div class="bg-light p-4 rounded-lg mb-4 border d-inline-block" style="min-width: 280px;">
                <span class="text-muted uppercase small font-weight-bold d-block mb-1">Ticket Reference Number</span>
                <span class="h4 font-weight-bold text-primary font-mono" style="letter-spacing: 1px;">{{ $ticket_number }}</span>
            </div>
            
            <div class="px-4 mb-4 text-left small text-muted">
                <h6 class="font-weight-bold text-dark text-center mb-2"><i class="fas fa-info-circle mr-1"></i> How to track this ticket:</h6>
                <ul>
                    <li>An email confirmation was sent containing the details of your request.</li>
                    <li>To add comments, upload more files, or track progress, you can sign in to the portal at any time using your email address via OTP.</li>
                    <li>No account setup is required. The OTP verification automatically links all tickets created with your email address.</li>
                </ul>
            </div>
            
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('service.login') }}" class="btn-portal">
                    <i class="fas fa-sign-in-alt mr-2"></i> Log In to Track Ticket
                </a>
                <a href="{{ url('/') }}" class="btn-portal-secondary">
                    Return to Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
