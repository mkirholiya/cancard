@component('mail::message')
    @php
        $customer_id = $data['customer_id'] ?? 'N/A';
        $email = $data['email'] ?? '';
        $fullname = $data['name'] ?? 'Customer';
        $phoneno = $data['phoneno'] ?? 'N/A';
        $company = $data['company'] ?? 'N/A';
        $posttitle = $data['posttitle'] ?? 'N/A';
        $corporateaddress = $data['corporateaddress'] ?? 'N/A';
    @endphp

    <div style="margin-bottom: 20px;">
        <span
            style="display: inline-block; background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
            Action Required &bull; Account Pending Review
        </span>
        <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
            New Registration Request: {{ $fullname }}
        </h1>
        <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
            A new prospective customer has completed the online registration form and is waiting for account verification.
        </p>
    </div>

    <div
        style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
        <div
            style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
            Customer Information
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
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email Address:</td>
                <td style="padding: 8px 0; color: #005dab; font-weight: 600;"><a href="mailto:{{ $email }}"
                        style="color: #005dab; text-decoration: none;">{{ $email }}</a></td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone Number:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $phoneno }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company / Org:</td>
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

    <p style="text-align: center; margin: 28px 0 16px 0;">
        <a href="{{ url('/admin/customer/lists') }}"
            style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
            Review in Admin Portal &rarr;
        </a>
    </p>
@endcomponent
