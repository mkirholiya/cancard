@extends('layouts.landing')

@php
    $captchaRequired = !in_array(request()->getHost(), ['localhost', '127.0.0.1'], true);
@endphp

@section('title', 'CareBooth Telehealth Booth - Request a Quote | Cancard Inc.')
@section('description', 'CareBooth is a fully enclosed, sound-insulated telemedicine booth that lets patients see a provider by HD video and check their own vital signs, all in one private space.')
@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection
@push('gtag_config')
    gtag('config', 'AW-17116067338');
@endpush
@push('styles')
<style>
    .spec { width: 100%; border-collapse: separate; border-spacing: 0; overflow: clip; border: 1px solid #D5E0E8; border-radius: 12px; }
    .spec th, .spec td { border-bottom: 1px solid #D5E0E8; padding: clamp(10px, 2vw, 14px) clamp(12px, 2.5vw, 18px); text-align: left; font-size: 15px; vertical-align: top; }
    .spec tbody tr:last-child th, .spec tbody tr:last-child td { border-bottom: 0; }
</style>
@endpush

@section('content')
    <section style="background:#F2F7F9">
        <div style="max-width:1200px;margin:0 auto;padding:clamp(32px, 6vw, 64px) 20px;display:flex;flex-wrap:wrap;gap:clamp(28px, 4vw, 48px);align-items:flex-start">
            <div style="flex:1 1 440px;min-width:0;display:flex;flex-direction:column;gap:clamp(18px, 3vw, 24px)">
                <div style="align-self:flex-start;background:#DDF0EF;color:#0A5E5D;font-weight:600;font-size:13px;letter-spacing:0.6px;text-transform:uppercase;padding:6px 12px;border-radius:999px">CareBooth Telemedicine Booth</div>
                <h1 style="margin:0;font-size:clamp(32px, 6.2vw, 52px);line-height:1.08;letter-spacing:-1px;color:#0B2545">Private Telehealth Booth for Clinics, Workplaces &amp; Rural Care</h1>
                <p style="margin:0;font-size:clamp(17px, 2.4vw, 19px);line-height:1.55;color:#3A5068">CareBooth is a fully enclosed, sound-insulated telemedicine booth that lets patients see a provider by HD video and check their own vital signs, all in one private space.</p>
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div style="display:flex;gap:12px;align-items:flex-start;font-size:16px;line-height:1.5">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg>
                        <span>Fully enclosed for complete patient privacy</span>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;font-size:16px;line-height:1.5">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg>
                        <span>Built-in blood pressure, pulse, SpO2, temperature and weight checks</span>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;font-size:16px;line-height:1.5">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none;margin-top:1px"><path d="M20 6 9 17l-5-5"></path></svg>
                        <span>Works with your existing telemedicine and EMR/EHR systems</span>
                    </div>
                </div>
                <img src="{{ asset('frontend/img/lp/carebooth/carebooth-lobby.jpg') }}" alt="Two CareBooth telehealth booths installed in a bright building lobby" style="width:100%;aspect-ratio:4 / 3;object-fit:cover;border-radius:16px;display:block">
            </div>

            <div id="quote" style="flex:1 1 360px;min-width:0;background:#FFFFFF;border-radius:16px;border:1px solid #D5E0E8;box-shadow:0 12px 32px rgba(11,37,69,0.08);padding:clamp(20px, 4vw, 32px);box-sizing:border-box;display:flex;flex-direction:column;gap:16px">
                <h2 style="margin:0;font-size:26px;line-height:1.2;color:#0B2545">Request Your CareBooth Quote</h2>
                <p style="margin:0;font-size:15px;line-height:1.5;color:#3A5068">Tell us about your project and our team will get back to you with configuration options and pricing.</p>

                @if ($errors->any())
                    <div class="lp-alert-error" role="alert">
                        <strong>Please fix the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('lp.carebooth') }}" id="careboothQuoteForm" novalidate style="display:flex;flex-direction:column;gap:14px">
                    @csrf
                    <div style="display:flex;flex-wrap:wrap;gap:14px">
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            Full Name*
                            <input type="text" name="fullname" class="form-control" value="{{ old('fullname') }}" required style="height:44px;padding:0 12px;border:1px solid #B9C8D4;border-radius:8px;box-sizing:border-box">
                        </label>
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            Work Email*
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required style="height:44px;padding:0 12px;border:1px solid #B9C8D4;border-radius:8px;box-sizing:border-box">
                        </label>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:14px">
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            Phone Number*
                            <input type="tel" name="phoneno" class="form-control" value="{{ old('phoneno') }}" required style="height:44px;padding:0 12px;border:1px solid #B9C8D4;border-radius:8px;box-sizing:border-box">
                        </label>
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            Organization Name*
                            <input type="text" name="organization_name" class="form-control" value="{{ old('organization_name') }}" required style="height:44px;padding:0 12px;border:1px solid #B9C8D4;border-radius:8px;box-sizing:border-box">
                        </label>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:14px">
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            Organization Type*
                            <select name="organization_type" class="form-control" required style="height:44px;padding:0 10px;border:1px solid #B9C8D4;border-radius:8px;background:#FFFFFF">
                                <option value="">Select one</option>
                                @foreach (['Hospital', 'Clinic', 'Pharmacy', 'Employer', 'School or University', 'Government', 'Rural Health Program', 'Other'] as $orgType)
                                    <option value="{{ $orgType }}" {{ old('organization_type') === $orgType ? 'selected' : '' }}>{{ $orgType }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label style="flex:1 1 180px;display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                            State*
                            <select name="state" class="form-control" required style="height:44px;padding:0 10px;border:1px solid #B9C8D4;border-radius:8px;background:#FFFFFF">
                                <option value="">Select state</option>
                                @foreach ($usProvinces as $province)
                                    <option value="{{ $province->title }}" {{ old('state') === $province->title ? 'selected' : '' }}>{{ $province->title }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label style="display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                        Number of Booths
                        <select name="booth_count" class="form-control" style="height:44px;padding:0 10px;border:1px solid #B9C8D4;border-radius:8px;background:#FFFFFF">
                            @foreach (['1', '2-5', '6-10', '10+'] as $countOption)
                                <option value="{{ $countOption }}" {{ old('booth_count', '1') === $countOption ? 'selected' : '' }}>{{ $countOption }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label style="display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500">
                        Tell us about your project (optional)
                        <textarea name="project_details" class="form-control" rows="3" style="padding:10px 12px;border:1px solid #B9C8D4;border-radius:8px;resize:vertical">{{ old('project_details') }}</textarea>
                    </label>
                    @if ($captchaRequired)
                        <div>
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            @error('g-recaptcha-response')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif
                    <button type="submit" id="careboothSubmitBtn" style="height:52px;border:0;border-radius:8px;background:#0E7C7B;color:#FFFFFF;font-size:17px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer">Request My Quote</button>
                </form>
                <p style="margin:0;font-size:13px;line-height:1.5;color:#4A6078">Your information is kept private. We never share it with third parties. <a href="{{ route('privacypolicy') }}">Privacy Policy</a></p>
            </div>
        </div>
    </section>

    <section style="border-bottom:1px solid #E3EAF0">
        <div style="max-width:1200px;margin:0 auto;padding:24px;display:flex;flex-wrap:wrap;gap:12px 32px;justify-content:center;font-size:14px;font-weight:600;color:#3A5068;text-transform:uppercase;letter-spacing:0.6px">
            <span>Hospitals</span>
            <span>Clinics</span>
            <span>Pharmacies</span>
            <span>Employers</span>
            <span>Universities</span>
            <span>Airports</span>
            <span>Government</span>
            <span>Rural Health Networks</span>
        </div>
    </section>

    <section>
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px;display:flex;flex-direction:column;gap:40px">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px;text-align:center">Why Organizations Choose CareBooth</h2>
            <div style="display:flex;flex-wrap:wrap;gap:24px">
                <div style="flex:1 1 240px;min-width:0;background:#F7FAFB;border:1px solid #E3EAF0;border-radius:14px;padding:28px;display:flex;flex-direction:column;gap:12px">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
                    <h3 style="margin:0;font-size:21px">Complete Privacy, Anywhere</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">The fully enclosed acoustic booth keeps conversations private, even in busy places like workplaces, airports, campuses and pharmacies.</p>
                </div>
                <div style="flex:1 1 240px;min-width:0;background:#F7FAFB;border:1px solid #E3EAF0;border-radius:14px;padding:28px;display:flex;flex-direction:column;gap:12px">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"></path></svg>
                    <h3 style="margin:0;font-size:21px">Real Vital Signs, Not Just Video</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Patients take their own blood pressure, pulse, SpO2, temperature and weight during the visit. Results are shared with the clinician in real time.</p>
                </div>
                <div style="flex:1 1 240px;min-width:0;background:#F7FAFB;border:1px solid #E3EAF0;border-radius:14px;padding:28px;display:flex;flex-direction:column;gap:12px">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7H6a3 3 0 0 0 0 6h3M15 7h3a3 3 0 0 1 0 6h-3M8 10h8"></path></svg>
                    <h3 style="margin:0;font-size:21px">Ready for Your Systems</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Integrated telemedicine software, secure patient authentication and EMR/EHR integration help CareBooth fit into your existing workflow.</p>
                </div>
                <div style="flex:1 1 240px;min-width:0;background:#F7FAFB;border:1px solid #E3EAF0;border-radius:14px;padding:28px;display:flex;flex-direction:column;gap:12px">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0E7C7B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8M12 16v4"></path></svg>
                    <h3 style="margin:0;font-size:21px">Easy to Manage Remotely</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Remote device monitoring and management let your IT team keep every booth running without visiting each location.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background:#F2F7F9">
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px;display:flex;flex-direction:column;gap:40px">
            <div style="display:flex;flex-wrap:wrap;gap:clamp(28px, 5vw, 56px);align-items:center">
                <img src="{{ asset('frontend/img/lp/carebooth/carebooth-exterior.jpg') }}" alt="CareBooth telehealth booth with exterior display screen and glass door" style="flex:1 1 320px;min-width:0;max-width:460px;width:100%;aspect-ratio:4 / 5;object-fit:cover;border-radius:16px;display:block">
                <div style="flex:1 1 300px;min-width:0;display:flex;flex-direction:column;gap:28px">
                    <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px">How CareBooth Works</h2>
                    <div style="display:flex;gap:20px;align-items:flex-start">
                        <div style="flex:none;width:48px;height:48px;border-radius:999px;background:#0B2545;color:#FFFFFF;font-family:'Poppins',sans-serif;font-weight:700;font-size:20px;display:flex;align-items:center;justify-content:center">1</div>
                        <div style="display:flex;flex-direction:column;gap:6px">
                            <h3 style="margin:0;font-size:22px">Step In</h3>
                            <p style="margin:0;font-size:16px;line-height:1.6;color:#3A5068">The patient enters the booth and signs in securely on the medical-grade touchscreen.</p>
                        </div>
                    </div>
                    <div style="display:flex;gap:20px;align-items:flex-start">
                        <div style="flex:none;width:48px;height:48px;border-radius:999px;background:#0B2545;color:#FFFFFF;font-family:'Poppins',sans-serif;font-weight:700;font-size:20px;display:flex;align-items:center;justify-content:center">2</div>
                        <div style="display:flex;flex-direction:column;gap:6px">
                            <h3 style="margin:0;font-size:22px">Check Vitals</h3>
                            <p style="margin:0;font-size:16px;line-height:1.6;color:#3A5068">Built-in devices guide the patient through blood pressure, pulse, SpO2, temperature and weight.</p>
                        </div>
                    </div>
                    <div style="display:flex;gap:20px;align-items:flex-start">
                        <div style="flex:none;width:48px;height:48px;border-radius:999px;background:#0B2545;color:#FFFFFF;font-family:'Poppins',sans-serif;font-weight:700;font-size:20px;display:flex;align-items:center;justify-content:center">3</div>
                        <div style="display:flex;flex-direction:column;gap:6px">
                            <h3 style="margin:0;font-size:22px">See a Provider</h3>
                            <p style="margin:0;font-size:16px;line-height:1.6;color:#3A5068">An HD video visit connects the patient with a clinician, who sees the readings live.</p>
                        </div>
                    </div>
                    <a href="#quote" style="align-self:flex-start;text-decoration:none;background:#0E7C7B;color:#FFFFFF;font-weight:600;font-size:16px;padding:14px 24px;border-radius:8px">Get My CareBooth Quote</a>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px 0;display:flex;flex-direction:column;gap:40px">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px;text-align:center">See CareBooth in Action</h2>
            <div style="display:flex;flex-wrap:wrap;gap:24px">
                <figure style="flex:1 1 260px;min-width:0;margin:0;display:flex;flex-direction:column;gap:12px">
                    <img src="{{ asset('frontend/img/lp/carebooth/carebooth-display.jpg') }}" alt="CareBooth exterior with frosted glass door and digital display" style="width:100%;aspect-ratio:1 / 1;object-fit:cover;border-radius:14px;display:block">
                    <figcaption style="font-size:15px;font-weight:600">Fully enclosed booth with exterior display</figcaption>
                </figure>
                <figure style="flex:1 1 260px;min-width:0;margin:0;display:flex;flex-direction:column;gap:12px">
                    <img src="{{ asset('frontend/img/lp/carebooth/carebooth-exam.jpg') }}" alt="Clinician examining a patient during a telehealth session" style="width:100%;aspect-ratio:1 / 1;object-fit:cover;border-radius:14px;display:block">
                    <figcaption style="font-size:15px;font-weight:600">Guided telehealth examinations</figcaption>
                </figure>
                <figure style="flex:1 1 260px;min-width:0;margin:0;display:flex;flex-direction:column;gap:12px">
                    <img src="{{ asset('frontend/img/lp/carebooth/carebooth-video.jpg') }}" alt="HD video consultation screens with camera and diagnostic views" style="width:100%;aspect-ratio:1 / 1;object-fit:cover;border-radius:14px;display:block">
                    <figcaption style="font-size:15px;font-weight:600">HD video with live diagnostic views</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section>
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px;display:flex;flex-direction:column;gap:40px">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px;text-align:center">Built for Every Care Setting</h2>
            <div style="display:flex;flex-wrap:wrap;gap:20px">
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Hospitals &amp; Clinics</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Extend capacity without adding exam rooms.</p>
                </div>
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Pharmacies</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Offer private virtual visits on-site.</p>
                </div>
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Employers</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Bring on-site healthcare to your workforce.</p>
                </div>
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Schools &amp; Universities</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Give students quick access to care on campus.</p>
                </div>
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Government Facilities</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Provide private health access for staff and the public.</p>
                </div>
                <div style="flex:1 1 280px;min-width:0;border:1px solid #E3EAF0;border-radius:12px;padding:22px 24px">
                    <h3 style="margin:0 0 6px;font-size:19px">Rural Health Networks</h3>
                    <p style="margin:0;font-size:15px;line-height:1.55;color:#3A5068">Reach communities far from the nearest doctor.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background:#0B2545">
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 7vw, 72px) 20px;display:flex;flex-wrap:wrap;gap:32px;align-items:center;justify-content:space-between">
            <div style="flex:1 1 300px;min-width:0;display:flex;flex-direction:column;gap:14px">
                <h2 style="margin:0;font-size:clamp(26px, 4.4vw, 34px);line-height:1.2;color:#FFFFFF">Planning a Rural Health Transformation Program (RHTP) Project?</h2>
                <p style="margin:0;font-size:17px;line-height:1.6;color:#C9D6E2">CareBooth helps states, health systems and rural providers expand access to care where clinics and doctors are hard to reach. Talk to our team about how CareBooth fits your Rural Health Transformation Program plans.</p>
            </div>
            <a href="#quote" style="flex:none;text-decoration:none;background:#FFFFFF;color:#0B2545;font-weight:600;font-size:16px;padding:16px 26px;border-radius:8px">Talk to our Expert</a>
        </div>
    </section>

    <section>
        <div style="max-width:960px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px;display:flex;flex-direction:column;gap:32px">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px;text-align:center">CareBooth Specifications</h2>
            <div style="overflow-x:auto">
                <table class="spec">
                    <thead>
                        <tr>
                            <th scope="col" style="width:32%;background:#F2F7F9;font-size:14px;text-transform:uppercase;letter-spacing:0.5px;color:#3A5068">Feature</th>
                            <th scope="col" style="width:68%;background:#F2F7F9;font-size:14px;text-transform:uppercase;letter-spacing:0.5px;color:#3A5068">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row" style="font-weight:600">Enclosure</th><td style="color:#3A5068">Fully enclosed, sound-insulated acoustic booth</td></tr>
                        <tr><th scope="row" style="font-weight:600">Video</th><td style="color:#3A5068">HD video consultation</td></tr>
                        <tr><th scope="row" style="font-weight:600">Display</th><td style="color:#3A5068">Medical-grade touchscreen</td></tr>
                        <tr><th scope="row" style="font-weight:600">Audio/Video Hardware</th><td style="color:#3A5068">Built-in camera, microphone and speakers</td></tr>
                        <tr><th scope="row" style="font-weight:600">Standard Measurements</th><td style="color:#3A5068">Blood pressure, pulse rate, SpO2, body temperature, weight</td></tr>
                        <tr><th scope="row" style="font-weight:600">Optional Devices</th><td style="color:#3A5068">Blood glucose, ECG, digital stethoscope</td></tr>
                        <tr><th scope="row" style="font-weight:600">Software</th><td style="color:#3A5068">Integrated telemedicine software</td></tr>
                        <tr><th scope="row" style="font-weight:600">Security</th><td style="color:#3A5068">Secure patient authentication; HIPAA-compliant architecture</td></tr>
                        <tr><th scope="row" style="font-weight:600">Integration</th><td style="color:#3A5068">EMR/EHR integration, real-time data sharing with clinicians</td></tr>
                        <tr><th scope="row" style="font-weight:600">Management</th><td style="color:#3A5068">Remote device monitoring and management</td></tr>
                        <tr><th scope="row" style="font-weight:600">Dimensions &amp; Power</th><td style="color:#3A5068">Shared with your quote. <a href="#quote">Request full specifications</a></td></tr>
                        <tr><th scope="row" style="font-weight:600">Availability</th><td style="color:#3A5068">Available across the United States</td></tr>
                        <tr><th scope="row" style="font-weight:600">Pricing</th><td style="color:#3A5068">Based on configuration. <a href="#quote">Request a quote</a></td></tr>
                    </tbody>
                </table>
            </div>
            <p style="margin:0;font-size:16px;line-height:1.6;color:#3A5068;text-align:center">Need something smaller and more open for tight spaces like pharmacy counters? See our <a href="{{ route('categorydetail', 'telepods') }}">TelePODs telehealth solutions</a>. For mobile care inside a facility, see our <a href="{{ route('categorydetail', 'telemedicine-cart') }}">telemedicine carts</a>.</p>
        </div>
    </section>

    <section style="background:#F2F7F9">
        <div style="max-width:1200px;margin:0 auto;padding:clamp(48px, 8vw, 80px) 20px;display:flex;flex-direction:column;gap:40px">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px;text-align:center">Frequently Asked Questions</h2>
            <div style="display:flex;flex-wrap:wrap;gap:20px">
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">What is CareBooth?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">A fully enclosed, private telemedicine booth where patients can have a video visit with a provider and check their own vital signs.</p>
                </div>
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">What health measurements can it take?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Blood pressure, pulse rate, SpO2, body temperature and weight come standard. Blood glucose, ECG and a digital stethoscope are optional.</p>
                </div>
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">Is CareBooth HIPAA compliant?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">CareBooth is built on a HIPAA-compliant architecture with secure patient authentication.</p>
                </div>
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">Where can CareBooth be installed?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Hospitals, clinics, pharmacies, workplaces, universities, airports, government facilities and rural health locations across the United States.</p>
                </div>
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">How much does CareBooth cost?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Pricing depends on your configuration and optional devices. <a href="#quote">Request a quote</a> and our team will prepare options for you.</p>
                </div>
                <div style="flex:1 1 300px;min-width:0;background:#FFFFFF;border-radius:12px;padding:22px">
                    <h3 style="margin:0 0 8px;font-size:19px">Do you provide service and support?</h3>
                    <p style="margin:0;font-size:15px;line-height:1.6;color:#3A5068">Yes. Our team offers <a href="{{ route('servicesupport') }}">service, support and maintenance</a> after installation.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div style="max-width:880px;margin:0 auto;padding:clamp(56px, 8vw, 88px) 20px;display:flex;flex-direction:column;align-items:center;gap:20px;text-align:center">
            <h2 style="margin:0;font-size:clamp(28px, 5vw, 40px);line-height:1.15;letter-spacing:-0.5px">Ready to Bring Private Telehealth to Your Location?</h2>
            <p style="margin:0;font-size:18px;line-height:1.55;color:#3A5068">Get pricing and configuration options for your organization.</p>
            <a href="#quote" style="text-decoration:none;background:#0E7C7B;color:#FFFFFF;font-weight:600;font-size:17px;padding:16px 30px;border-radius:8px">Get My CareBooth Quote</a>
            <p style="margin:0;font-size:16px;color:#3A5068">Call <a href="tel:8559491110">855-949-1110</a> · Email <a href="mailto:sales@cancard.com">sales@cancard.com</a></p>
        </div>
    </section>
@endsection

@push('scripts')
    @if ($captchaRequired)
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    {!! JsValidator::formRequest('App\Http\Requests\Frontend\CareboothQuoteRequest', '#careboothQuoteForm') !!}
    <script>
        $(document).ready(function () {
            const $form = $('#careboothQuoteForm');
            const $btn = $('#careboothSubmitBtn');
            const thankYouUrl = @json(route('lp.thankyou'));
            const captchaRequired = @json($captchaRequired);

            function submitQuote() {
                if (captchaRequired && (!window.grecaptcha || !grecaptcha.getResponse())) {
                    toastr.error('Please complete the reCAPTCHA verification.');
                    return;
                }

                $btn.prop('disabled', true).css('opacity', '0.75').text('Submitting...');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('lp.carebooth') }}",
                    data: $form.serialize(),
                    dataType: 'json',
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        toastr.success(res.success || 'Quote request submitted!');
                        setTimeout(function () {
                            window.location.href = thankYouUrl;
                        }, 1000);
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).css('opacity', '1').text('Request My Quote');
                        if (captchaRequired && window.grecaptcha) {
                            grecaptcha.reset();
                        }
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const msgs = Object.values(xhr.responseJSON.errors).map(function (e) { return e[0]; });
                            toastr.error(msgs.join('<br>'));
                        } else {
                            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.');
                        }
                    }
                });
            }

            const validator = $form.data('validator');
            if (validator) {
                validator.settings.submitHandler = function () {
                    submitQuote();
                    return false;
                };
                validator.settings.invalidHandler = function (event, val) {
                    if (val.errorList.length) {
                        toastr.error(val.errorList.map(function (e) { return e.message; }).join('<br>'));
                    }
                };
            } else {
                $form.on('submit', function (e) {
                    e.preventDefault();
                    submitQuote();
                });
            }
        });
    </script>
@endpush
