@component('mail::message')
    @php
        $customer_id = $data['customer_id'] ?? 'N/A';
        $email = $data['email'] ?? '';
        $fullname = $data['name'] ?? 'Valued Customer';
        $phoneno = $data['phoneno'] ?? 'N/A';
        $company = $data['company'] ?? 'N/A';
        $posttitle = $data['posttitle'] ?? 'N/A';
        $corporateaddress = $data['corporateaddress'] ?? 'N/A';
    @endphp

    <div style="margin-bottom: 24px;">
        <span
            style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
            Registration Received
        </span>
        <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
            Welcome to {{ config('app.name', 'Cancard') }}, {{ $fullname }}!
        </h1>
        <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.6;">
            Thank you for submitting your account registration request. Your application has been received and is currently
            being reviewed by our administrative team.
        </p>
    </div>

    <div
        style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 16px 20px; margin: 20px 0;">
        <div style="color: #166534; font-size: 14px; font-weight: 700; margin-bottom: 4px;">
            ✓ Next Steps
        </div>
        <p style="color: #166534; font-size: 13px; margin: 0; line-height: 1.5;">
            Our team reviews registrations within 1 business day. Once approved, you will receive an activation email
            granting full access to account pricing, ordering, and credit terms.
        </p>
    </div>

    <div
        style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 24px 0;">
        <div
            style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
            Summary of Submitted Details
        </div>
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; width: 140px; font-weight: 500;">Customer ID:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;"><code
                        style="background-color: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 13px;">{{ $customer_id }}</code>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Full Name:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{ $fullname }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $email }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $phoneno }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{ $company }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Job Title:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $posttitle }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 500; vertical-align: top;">Corporate Address:</td>
                <td style="padding: 8px 0; color: #0f172a; line-height: 1.4;">{{ $corporateaddress }}</td>
            </tr>
        </table>
    </div>

    <p style="color: #64748b; font-size: 13px; line-height: 1.5;">
        If you have any questions in the meantime, feel free to reply to this email or contact our support team.
    </p>

    <p style="margin-top: 24px; color: #334155; font-size: 14px;">
        Best regards,<br>
        <strong>{{ config('app.name', 'Cancard') }}</strong>
    </p>
@endcomponent
