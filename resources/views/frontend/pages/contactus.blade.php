@extends('layouts.frontend')
@section('title', 'Contact Cancard for Sales, Service & Support')
@section('description', 'Contact Cancard for sales, service, and support. Reach our team by phone, email, or contact form for product inquiries and assistance.')
@push('styles')
@if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
@endpush
@section('content')


<!-- <title>Contact CANCARD INC. for expert consultation and superior solutions  in Healthcare and Industrial</title>
    <meta name="description" content="Contact CANCARD INC. for expert consultation and superior solutions in Metal tag and plate embossers, Plastic card embossers, Label printers, ID printers, card solutions, Tags, Patient ID wristbands, medication carts, procedure carts, computer workstations, multi-factor authentication, and more"> -->

<div class="contact-us-wrap">

    <div class="container">
        <section class="my-5">
            <div class="row">
                <div class="col-md-5 col-sm-12 ps-contact__info">
                    <div>
                        <h1 class="mb-0 lh-1">Get In Touch.</h1>
                        <div>
                            <img class="mb-2" width="800" height="1" src="{{ asset('assets/images/line.png') }}" alt="Explore Categories" style="width: 80px; height: 4px;">
                        </div>
                        <p>
                            Innovative, dependable, and adaptable technology solutions that empower organizations to operate with confidence and efficiency.
                        </p>
                        <p>
                            Please <a href="#contact-form-fields" class="text-primary font-weight-medium">contact us</a> directly at the phone numbers below if you prefer to speak with the team directly or need immediate help.
                        </p>

                        <h2>Call Us</h2>
                        <div class="row">
                            <div class="col-md-4">
                                <p class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="width: 24px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                    Toll free
                                </p>
                                <p><a href="tel:+18559491110">1-855-949-1110</a></p>
                            </div>
                            <div class="col-md-4">
                                <p class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="width: 24px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                    Phone
                                </p>
                                <p><a href="tel:+16479101110">1-647-910-1110</a></p>
                            </div>
                            <div class="col-md-4">
                                <p class="contact-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="width: 24px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                    </svg>
                                    Fax
                                </p>
                                <p><a href="tel:+18779661110">1-877-966-1110</a></p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-5 col-sm-12 offset-md-2">
                    <div class="contact-map card p-4">
                        <div class="text contact-form-block">
                            <div class="contactform">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form method="post" action="{{route('contactrequest')}}" id="contact-form">
                                    @csrf
                                    <div id="contact-form-fields">
                                        <div class="form-group">
                                            <input class="form-control" type="text" name="fullname" placeholder="Your name*" value="{{old('fullname')}}" required>
                                            @error('fullname')
                                            <span class="text-danger small">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                       placeholder="Your email*" id="email" name="email"
                                                       value="{{ old('email') }}" required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-info" type="button" id="send-otp-btn">
                                                        <span id="otp-btn-text">Send OTP</span>
                                                        <span id="otp-timer" class="d-none"></span>
                                                    </button>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-2">OTP will be sent to your email.</p>
                                            @error('email')
                                            <span class="text-danger small">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <div class="input-group">
                                                <input id="otp" class="form-control @error('otp') is-invalid @enderror"
                                                       type="text" name="otp" placeholder="Enter 4-digit OTP"
                                                       maxlength="4" pattern="\d{4}" required>
                                            </div>
                                            <span id="otp-error" class="text-danger small">
                                                @error('otp')
                                                    <strong>{{ $message }}</strong>
                                                @enderror
                                            </span>
                                        </div>
                                    <div class="form-group">
                                        <input class="form-control @error('phoneno') is-invalid @enderror"
                                               type="tel" name="phoneno" placeholder="Your Phone*"
                                               value="{{ old('phoneno') }}" required>
                                        @error('phoneno')
                                        <span class="text-danger small">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <textarea class="form-control textarea @error('message') is-invalid @enderror"
                                                  name="message" placeholder="Your message*"
                                                  required>{{ old('message') }}</textarea>
                                        @error('message')
                                        <span class="text-danger small">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true))
                                    <div class="g-recaptcha mb-3" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                                    @error('g-recaptcha-response')
                                    <span class="text-danger small">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                    @endif

                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block rounded-pill" id="submit-btn">Submit</button>
                                        <p class="text-center">By submitting this form, you agree to {{ config('app.name') }} <a href="{{ route('privacypolicy') }}">Privacy Policy</a></p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mb-5 mt-4">
                    <h2>Our Location</h2>
                    <p>90 Nolan Ct, Unit 14, Markham, ON L3R 4L9.</p>

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2884.6623422294094!2d-79.345228!3d43.843701!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89d4d360c38e36c5%3A0x394d088942c02ee7!2s90%20Nolan%20Ct%2C%20Markham%2C%20ON%20L3R%204L9%2C%20Canada!5e0!3m2!1sen!2sus!4v1624691118500!5m2!1sen!2sus&zoom=8"
                        width="100%"
                        height="320"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </section>
    </div>
</div>
{!! JsValidator::formRequest('App\Http\Requests\Frontend\ContactFormRequest', '#contact-form') !!}


<script>
$(document).ready(function() {
    let otpTimer;
    let timeLeft = 60;
    let otpSent = false;

    // Handle OTP send button click
    $('#send-otp-btn').click(function() {
        const email = $('#email').val().trim();

        // Disable button and show loading
        const $btn = $(this);
        const $btnText = $('#otp-btn-text');
        const $otpTimer = $('#otp-timer');

        $btn.prop('disabled', true);
        $btnText.html('Sending...');

        // Send AJAX request to get OTP
        $.ajax({
            url: '{{ route("send.otp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                email: email
            },
            success: function(response) {
                if (response.success) {
                    if (response.data && response.data.token) {
                        $('#otp').val(response.data.token);
                    }
                    otpSent = true;
                    startOTPTimer();

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'OTP Sent!',
                        text: 'A 4-digit OTP has been sent to your email. Please check your inbox.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                } else {
                    showError('Error', response.message || 'Failed to send OTP. Please try again.');
                    resetOTPButton();
                }
            },
            error: function(xhr) {
                const errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send OTP. Please try again.';
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btn.text('Resend OTP');
            }
        });
    });


    // Verify OTP
    function verifyOTP(otp) {
        const token = $('#otp').val();

        $.ajax({
            url: '{{ route("verify.otp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
            },
            success: function(response) {
                if (response.success) {
                    $('#otp-error').removeClass('text-danger').addClass('text-success').text('OTP verified!');
                    $('#submit-btn').prop('disabled', false);

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Your email has been verified successfully!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Continue'
                    });
                } else {
                    const errorMsg = response.message || 'Invalid OTP. Please try again.';
                    $('#otp-error').addClass('text-danger').text(errorMsg);
                    $('#submit-btn').prop('disabled', true);

                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Verification Failed',
                        text: errorMsg,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Try Again'
                    });
                }
            },
            error: function(xhr) {
                const errorMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error verifying OTP. Please try again.';
                $('#otp-error').addClass('text-danger').text(errorMsg);
                $('#submit-btn').prop('disabled', true);

                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    // OTP timer
    function startOTPTimer() {
        const $btn = $('#send-otp-btn');
        const $btnText = $('#otp-btn-text');
        const $otpTimer = $('#otp-timer');

        $btn.prop('disabled', true);
        $btnText.addClass('d-none');
        $otpTimer.removeClass('d-none');
        timeLeft = 60;

        otpTimer = setInterval(function() {
            timeLeft--;
            $otpTimer.text('Resend in ' + timeLeft + 's');

            if (timeLeft <= 0) {
                clearInterval(otpTimer);
                $btn.prop('disabled', false);
                $btnText.text('Resend OTP').removeClass('d-none');
                $otpTimer.addClass('d-none');
            }
        }, 1000);
    }

    function resetOTPButton() {
        const $btn = $('#send-otp-btn');
        const $btnText = $('#otp-btn-text');
        const $otpTimer = $('#otp-timer');

        clearInterval(otpTimer);
        $btn.prop('disabled', false);
        $btnText.text('Send OTP').removeClass('d-none');
        $otpTimer.addClass('d-none');
        timeLeft = 60;
    }

    function showError(title, message) {

    }

    // Form submission
    $('#contact-form').on('submit', function(e) {
        const email = $('#email').val().trim();
        const otp = $('input[name="otp"]').val().trim();

        // Otherwise, allow form submission
        return true;
    });
});

</script>
@endsection
