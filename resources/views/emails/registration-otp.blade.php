@component('mail::message')
    <div style="text-align: center; margin-bottom: 24px;">
        <span
            style="display: inline-block; background-color: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
            Account Verification
        </span>
        <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
            Verify Your Email Address
        </h1>
        <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
            Thank you for starting your registration with {{ config('app.name', 'Cancard') }}. Please use the one-time
            verification code below to verify your email address.
        </p>
    </div>

    <div
        style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px 20px; text-align: center; margin: 24px 0;">
        <div
            style="color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
            One-Time Verification Code
        </div>
        <div
            style="font-family: 'SF Mono', Consolas, Monaco, monospace; font-size: 36px; font-weight: 800; letter-spacing: 10px; color: #005dab; padding: 6px 0;">
            {{ $otp }}
        </div>
        <div style="color: #64748b; font-size: 13px; margin-top: 10px;">
            ⏱ This code expires in <strong>10 minutes</strong>
        </div>
    </div>

    <div
        style="background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 12px 16px; border-radius: 4px; margin: 20px 0; font-size: 13px; color: #78350f; line-height: 1.5;">
        <strong>Security Notice:</strong> Never share this verification code with anyone.
        {{ config('app.name', 'Cancard') }} representatives will never ask for your code.
    </div>

    <p style="color: #64748b; font-size: 13px; line-height: 1.5; margin-top: 24px;">
        If you did not request this verification code, you can safely disregard this email.
    </p>

    <p style="margin-top: 24px; color: #334155; font-size: 14px;">
        Best regards,<br>
        <strong>{{ config('app.name', 'Cancard') }}</strong>
    </p>
@endcomponent
