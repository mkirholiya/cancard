<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? config('app.name', 'Cancard') }}</title>
    <!--[if mso]>
    <style type="text/css">
        table {border-collapse:collapse;border-spacing:0;margin:0;}
        div, td {padding:0;}
        div {margin:0 !important;}
    </style>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
            <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style type="text/css">
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #334155;
        }

        /* Typography */
        h1,
        h2,
        h3,
        h4 {
            color: #0f172a;
            margin-top: 0;
            font-weight: 700;
            line-height: 1.3;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 16px;
        }

        h2 {
            font-size: 19px;
            margin-bottom: 14px;
        }

        h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        p {
            font-size: 15px;
            line-height: 1.6;
            margin: 0 0 16px 0;
            color: #334155;
        }

        ul,
        ol {
            margin: 0 0 16px 0;
            padding-left: 24px;
            font-size: 15px;
            line-height: 1.6;
            color: #334155;
        }

        li {
            margin-bottom: 6px;
        }

        a {
            color: #005dab;
            text-decoration: underline;
            font-weight: 500;
        }

        /* Callouts / Panels */
        .panel {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #005dab;
            border-radius: 6px;
            padding: 16px 18px;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .panel p {
            margin: 0 0 8px 0;
            font-size: 14px;
        }

        .panel p:last-child {
            margin-bottom: 0;
        }

        /* Code blocks */
        code {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: Consolas, 'Courier New', monospace;
            font-size: 13px;
        }

        /* Buttons */
        .btn-primary,
        .button-primary {
            background-color: #005dab !important;
            color: #ffffff !important;
            display: inline-block;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.2;
            padding: 12px 28px;
            text-align: center;
            text-decoration: none !important;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);
            margin: 8px 0;
        }

        .btn-primary:hover,
        .button-primary:hover {
            background-color: #004b8a !important;
        }

        /* Tables inside content */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
        }

        table.data-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            color: #1e293b;
        }

        table.data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 12px;
            color: #475569;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                margin: 0 !important;
            }

            .content-cell {
                padding: 24px 18px !important;
            }

            .header-cell {
                padding: 18px !important;
            }

            .footer-cell {
                padding: 20px 18px !important;
            }

            .btn-primary {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #f1f5f9; -webkit-font-smoothing: antialiased;">
    <!-- Preheader preview text (hidden from view) -->
    <div
        style="display: none; font-size: 1px; color: #f1f5f9; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        {{ $preheader ?? Str::limit(strip_tags($content ?? ''), 120) }}
    </div>

    <!-- Main Wrapper Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
        style="background-color: #f1f5f9; margin: 0; padding: 24px 0;">
        <tr>
            <td align="center" style="padding: 0 12px;">
                <!-- Email Container Card -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600"
                    class="email-container"
                    style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); border: 1px solid #e2e8f0;">

                    <!-- Header -->
                    <tr>
                        <td align="center" class="header-cell"
                            style="padding: 24px 32px; background-color: #ffffff; border-bottom: 3px solid #005dab;">
                            <a href="{{ config('app.url', 'https://cancard.com') }}" target="_blank"
                                style="text-decoration: none; display: inline-block;">
                                @if (file_exists(public_path('frontend/img/cancard-logo.png')))
                                    <img src="{{ asset('frontend/img/cancard-logo.png') }}"
                                        alt="{{ config('app.name', 'Cancard') }}" height="38"
                                        style="height: 38px; max-height: 44px; display: block; border: 0;">
                                @else
                                    <span
                                        style="font-size: 22px; font-weight: 700; color: #005dab; letter-spacing: -0.5px;">{{ config('app.name', 'Cancard') }}</span>
                                @endif
                            </a>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td class="content-cell" style="padding: 36px 36px 28px 36px; background-color: #ffffff;">
                            {!! $content !!}
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="footer-cell"
                            style="padding: 24px 36px; background-color: #f8fafc; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                                &copy; {{ date('Y') }} {{ config('app.name', 'Can-Card Inc.') }}. All rights
                                reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
