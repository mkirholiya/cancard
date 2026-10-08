@component('mail::message')
    @php
        $email = $data['email'] ?? '';
        $phone = $data['phone'] ?? ($data['phoneno'] ?? 'N/A');
        $company_name = $data['company_name'] ?? 'N/A';
        $quoteno = $data['quoteno'] ?? '';
        $fullname = trim(($data['firstname'] ?? '') . ' ' . ($data['lastname'] ?? ''));
        if (empty($fullname)) {
            $fullname = 'Customer';
        }
        $comment = nl2br(e($data['comment'] ?? ($data['message'] ?? '')));
        $quoteitems = $data['quoteitems'] ?? [];
        $quoteId = $data['id'] ?? null;
    @endphp

    <div style="margin-bottom: 20px;">
        <span
            style="display: inline-block; background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
            New Quote Request &bull; {{ $quoteno }}
        </span>
        <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
            New Quote Request from {{ $fullname }}
        </h1>
        <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
            A customer has submitted a request for quotation on {{ config('app.name', 'Cancard') }}.
        </p>
    </div>

    <div
        style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
        <div
            style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
            Quote Details & Customer Information
        </div>
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; width: 130px; font-weight: 500;">Quote Number:</td>
                <td style="padding: 8px 0; color: #005dab; font-weight: 700;"><code
                        style="background-color: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 13px;">{{ $quoteno }}</code>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Customer Name:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{ $fullname }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{ $company_name }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email Address:</td>
                <td style="padding: 8px 0; color: #005dab;"><a href="mailto:{{ $email }}"
                        style="color: #005dab; text-decoration: none;">{{ $email }}</a></td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone Number:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $phone }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Date Submitted:</td>
                <td style="padding: 8px 0; color: #64748b;">{{ now()->toFormattedDateString() }}</td>
            </tr>
        </table>
    </div>

    @if (!empty($data['comment']) || !empty($data['message']))
        <div
            style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin: 20px 0;">
            <div
                style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                Customer Message / Special Requirements
            </div>
            <div style="color: #334155; font-size: 14px; line-height: 1.6;">
                {!! $comment !!}
            </div>
        </div>
    @endif

    <div style="margin: 24px 0;">
        <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
            Requested Products & Items
        </h3>
        <table
            style="width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 14px; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Product Name</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Accessories / Config
                    </th>
                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; color: #1e293b; width: 60px;">Qty
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quoteitems as $quoteitem)
                    @php
                        $pName = is_array($quoteitem) ? $quoteitem['productname'] ?? '' : $quoteitem->productname ?? '';
                        $slug = is_array($quoteitem) ? $quoteitem['slug'] ?? '' : $quoteitem->slug ?? '';
                        $acc = is_array($quoteitem)
                            ? $quoteitem['accessories_label'] ?? null
                            : $quoteitem->accessories_label ?? null;
                        $qty = is_array($quoteitem) ? $quoteitem['qty'] ?? 1 : $quoteitem->qty ?? 1;
                        $link = $slug ? route('productdetail', $slug) : '#';
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px; vertical-align: top;">
                            <a href="{{ $link }}" style="color: #005dab; font-weight: 600; text-decoration: none;">
                                {{ Str::limit($pName, 60) }}
                            </a>
                        </td>
                        <td style="padding: 10px 12px; vertical-align: top; color: #64748b; font-size: 13px;">
                            {{ !empty($acc) ? Str::limit($acc, 120) : '—' }}
                        </td>
                        <td
                            style="padding: 10px 12px; vertical-align: top; text-align: center; font-weight: 600; color: #0f172a;">
                            {{ $qty }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding: 16px; text-align: center; color: #94a3b8;">No items attached</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p style="text-align: center; margin: 28px 0 16px 0;">
        <a href="{{ $quoteId ? url('/admin/quotedetail/' . $quoteId) : url('/admin/myquotes') }}"
            style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
            Prepare Official Quotation &rarr;
        </a>
    </p>
@endcomponent
