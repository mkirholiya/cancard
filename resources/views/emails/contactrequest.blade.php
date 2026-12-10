@php
    $email = $data['email'] ?? '';
    $fullname = trim($data['fullname'] ?? ($data['name'] ?? 'Website Visitor'));
    if (empty($fullname)) {
        $fullname = 'Website Visitor';
    }
    $comment = nl2br(e($data['comment'] ?? ($data['message'] ?? '')));
    $company = trim((string) ($data['company'] ?? ''));
    $companyRow = '<tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">' . e($company) . '</td>
        </tr>';
    $phoneno = $data['phoneno'] ?? ($data['phone'] ?? 'N/A');
    $appName = config('app.name', 'Cancard');
    $subject = 'New lead from ' . $fullname;
    $submittedAt = now()->toDayDateTimeString();
@endphp

@include('emails.layouts.master', [
    'subject' => $subject,
    'preheader' => 'New lead from ' . $fullname . ' - ' . $appName,
    'content' =>
        '
<div style="margin-bottom: 20px;">
    <span style="display: inline-block; background-color: #f0fdf4; color: #166534; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        New Lead &bull; Website Inquiry
    </span>
    <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        New Lead from ' .
        e($fullname) .
        '
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        A new message has been submitted via the Contact Us form on ' .
        e($appName) .
        '.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Contact Details
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 130px; font-weight: 500;">Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">' .
        e($fullname) .
        '</td>
        </tr>' .
        $companyRow .
        '
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 600;"><a href="mailto:' .
        e($email) .
        '" style="color: #005dab; text-decoration: none;">' .
        e($email) .
        '</a></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;"><a href="tel:' .
        e($phoneno) .
        '" style="color: #0f172a; text-decoration: none;">' .
        e($phoneno) .
        '</a></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Submitted:</td>
            <td style="padding: 8px 0; color: #64748b;">' .
        $submittedAt .
        '</td>
        </tr>
    </table>
</div>

<div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
        Customer Message
    </div>
    <div style="color: #334155; font-size: 14px; line-height: 1.6; font-style: italic;">
        ' .
        $comment .
        '
    </div>
</div>

<p style="text-align: center; margin: 28px 0 16px 0;">
    <a href="mailto:' .
        e($email) .
        '?subject=' .
        rawurlencode('Re: Inquiry to ' . $appName) .
        '" class="btn-primary" style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
        Reply to ' .
        e($fullname) .
        ' &rarr;
    </a>
</p>',
])
