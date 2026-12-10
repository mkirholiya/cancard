<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $templates = [
            // 1. Device Verification (Email OTP)
            [
                'code' => 'device_verification_otp',
                'name' => 'Device Verification (Email OTP)',
                'category' => 'auth',
                'subject' => 'Action Required: Verification Code for New Device - {{app_name}}',
                'description' => 'Sent when a user signs in from a new or unverified device/browser.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer or admin name',
    'example' => 'John Doe',
  ),
  1 =>
  array (
    'key' => 'otp',
    'description' => '6-digit verification security code',
    'example' => '482910',
  ),
  2 =>
  array (
    'key' => 'device_name',
    'description' => 'Detected device name',
    'example' => 'MacBook Pro',
  ),
  3 =>
  array (
    'key' => 'browser',
    'description' => 'Web browser',
    'example' => 'Chrome 122.0',
  ),
  4 =>
  array (
    'key' => 'platform',
    'description' => 'Operating system',
    'example' => 'macOS Sonoma',
  ),
  5 =>
  array (
    'key' => 'ip_address',
    'description' => 'Sign-in IP address',
    'example' => '192.168.1.100',
  ),
  6 =>
  array (
    'key' => 'attempt_time',
    'description' => 'Timestamp of the sign-in attempt',
    'example' => 'Oct 05, 2026 02:30 PM EDT',
  ),
  7 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{user_name}},</h2>
<p>We detected a sign-in attempt from a new or unverified device on your <strong>{{app_name}}</strong> account.</p>

<h3>Your Device Verification Code:</h3>
<div class="panel" style="text-align: center; padding: 20px;">
    <div style="font-size: 34px; font-weight: 800; letter-spacing: 6px; color: #005dab;">{{otp}}</div>
</div>
<p>This code is valid for <strong>{{valid_minutes}} minutes</strong>. Please enter it on the verification screen to confirm your identity and authorize this device.</p>

<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

<h3>Sign-in Attempt Details:</h3>
<ul style="margin: 0 0 16px 18px; padding: 0; line-height: 1.8;">
    <li><strong>Device:</strong> {{device_name}}</li>
    <li><strong>Browser:</strong> {{browser}}</li>
    <li><strong>Platform:</strong> {{platform}}</li>
    <li><strong>IP Address:</strong> {{ip_address}}</li>
    <li><strong>Time:</strong> {{attempt_time}}</li>
</ul>

<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

<p style="font-size: 13px; color: #64748b;"><em>If you did not attempt this sign-in, please change your password immediately and review your connected devices in your Security settings.</em></p>

<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 2. Customer Welcome & Temporary Credentials
            [
                'code' => 'customer_welcome',
                'name' => 'Customer Welcome & Temporary Credentials',
                'category' => 'account',
                'subject' => 'Welcome to {{app_name}} - Your Account Credentials',
                'description' => 'Sent to newly approved or created customers containing their temporary sign-in credentials.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer full name',
    'example' => 'Sarah Connor',
  ),
  1 =>
  array (
    'key' => 'customer_email',
    'description' => 'Customer login email',
    'example' => 'sarah@example.com',
  ),
  2 =>
  array (
    'key' => 'temporary_password',
    'description' => 'Generated temporary password',
    'example' => 'Sec!98#Temp',
  ),
  3 =>
  array (
    'key' => 'login_url',
    'description' => 'Direct link to customer login page',
    'example' => 'https://cancard.com/login',
  ),
  4 =>
  array (
    'key' => 'expiry_days',
    'description' => 'Days until password expires',
    'example' => '30',
  ),
  5 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{user_name}},</h2>
<p>Thanks for your registration request your account is now active.<br>
Please use the credentials below to login.</p>

<div class="panel">
    <p style="margin: 0 0 8px 0;"><strong>Email:</strong> <code>{{user_email}}</code></p>
    <p style="margin: 0;"><strong>Temporary Password:</strong> <code>{{temporary_password}}</code></p>
</div>

<p style="text-align: center; margin: 24px 0;">
    <a href="{{login_url}}" class="btn-primary">Sign In to Your Account</a>
</p>

<div style="background-color: #fff7ed; border-left: 4px solid #ea580c; padding: 12px 16px; margin: 16px 0; font-size: 13px; color: #9a3412;">
    <strong>Important Security Notice:</strong><br>
    For your security, please change your password within {{expiry_days}} days.<br>
    If you have any questions or require assistance, please feel free to contact our support team.
</div>

<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 3. Temporary Password Expiry Reminder
            [
                'code' => 'temporary_password_reminder',
                'name' => 'Temporary Password Expiry Reminder',
                'category' => 'account',
                'subject' => 'Reminder: Your Temporary Password Expires {{days_remaining_text}} - {{app_name}}',
                'description' => 'Automated warning sent to customers before their temporary password expires.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Sarah Connor',
  ),
  1 =>
  array (
    'key' => 'days_remaining_text',
    'description' => 'Expiration timeframe text',
    'example' => 'in 3 days',
  ),
  2 =>
  array (
    'key' => 'login_url',
    'description' => 'Direct login URL',
    'example' => 'https://cancard.com/login',
  ),
  3 =>
  array (
    'key' => 'contact_email',
    'description' => 'Support contact email',
    'example' => 'support@cancard.com',
  ),
  4 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{customer_name}},</h2>
<p>This is a reminder that the temporary password for your <strong>{{app_name}}</strong> account will expire <strong>{{days_remaining_text}}</strong>.</p>
<p style="text-align: center; margin: 24px 0;">
    <a href="{{login_url}}" class="btn-primary">Sign In to Change Password</a>
</p>
<p>If you have any questions, please contact <strong>{{support_email}}</strong> or our support team.</p>
<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 4. Customer Registration OTP
            [
                'code' => 'registration_otp',
                'name' => 'Customer Registration OTP',
                'category' => 'auth',
                'subject' => 'Your Account Registration Verification Code - {{app_name}}',
                'description' => 'One-time verification password sent during customer registration.',
                'variables' => array (
  0 =>
  array (
    'key' => 'otp',
    'description' => 'One-time verification code',
    'example' => '829143',
  ),
  1 =>
  array (
    'key' => 'valid_minutes',
    'description' => 'Validity duration in minutes',
    'example' => '10',
  ),
  2 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="text-align: center; margin-bottom: 24px;">
    <span style="display: inline-block; background-color: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        Account Verification
    </span>
    <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        Verify Your Email Address
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        Thank you for starting your registration with {{app_name}}. Please use the verification code below to verify your email address.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px 20px; text-align: center; margin: 24px 0;">
    <div style="color: #64748b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
        One-Time Verification Code
    </div>
    <div style="font-family: \'SF Mono\', Consolas, Monaco, monospace; font-size: 36px; font-weight: 800; letter-spacing: 10px; color: #005dab; padding: 6px 0;">
        {{otp}}
    </div>
    <div style="color: #64748b; font-size: 13px; margin-top: 10px;">
        ⏱ This code is valid for <strong>{{valid_minutes}} minutes</strong>
    </div>
</div>

<div style="background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 12px 16px; border-radius: 4px; margin: 20px 0; font-size: 13px; color: #78350f; line-height: 1.5;">
    <strong>Security Notice:</strong> Never share this verification code with anyone. {{app_name}} staff will never ask you for your code.
</div>

<p style="color: #64748b; font-size: 13px; line-height: 1.5; margin-top: 24px;">
    If you did not request this OTP, please ignore this email or contact support.
</p>

<p style="margin-top: 24px; color: #334155; font-size: 14px;">
    Best regards,<br>
    <strong>{{app_name}}</strong>
</p>',
            ],

            // 5. Order Shipped Notification
            [
                'code' => 'order_shipped',
                'name' => 'Order Shipped Notification',
                'category' => 'orders',
                'subject' => 'Your Order #{{order_number}} Has Been Shipped - {{app_name}}',
                'description' => 'Sent to customer when tracking information is added or shipment status is updated.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Robert Taylor',
  ),
  1 =>
  array (
    'key' => 'order_number',
    'description' => 'Order reference number',
    'example' => 'ORD-2026-9021',
  ),
  2 =>
  array (
    'key' => 'tracking_number',
    'description' => 'Courier tracking reference',
    'example' => '1Z9999999999999999',
  ),
  3 =>
  array (
    'key' => 'carrier_name',
    'description' => 'Courier or shipping method',
    'example' => 'UPS Standard',
  ),
  4 =>
  array (
    'key' => 'order_date',
    'description' => 'Date order was placed',
    'example' => 'Oct 02, 2026',
  ),
  5 =>
  array (
    'key' => 'order_total',
    'description' => 'Total order price',
    'example' => '$1,240.00 CAD',
  ),
  6 =>
  array (
    'key' => 'shipping_address',
    'description' => 'Formatted shipping destination',
    'example' => '123 Main St, Toronto, ON M5V 2T6, Canada',
  ),
  7 =>
  array (
    'key' => 'order_view_url',
    'description' => 'Direct link to order in customer portal',
    'example' => 'https://cancard.com/orderdetail/123',
  ),
  8 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Your Order Has Been Shipped! 🚚</h2>
<p>Dear {{customer_name}},</p>
<p>Your order #{{order_number}} has been shipped and is on its way to you.</p>

<div class="panel">
    <p style="margin: 0 0 6px 0;"><strong>Order Details:</strong></p>
    <ul style="margin: 0 0 10px 18px; padding: 0; line-height: 1.6;">
        <li><strong>Order Number:</strong> {{order_number}}</li>
        <li><strong>Shipping Address:</strong><br>{{shipping_address_html}}</li>
    </ul>
    {{tracking_info_html}}
</div>

<h3>Review Your Order</h3>
<p>We\'d love to hear about your experience! Please take a moment to review your order:</p>

<p style="text-align: center; margin: 24px 0;">
    <a href="{{order_view_url}}" class="btn-primary">Review Order</a>
</p>

<p>Thank you for choosing {{app_name}}! If you have any questions about your shipment, please don\'t hesitate to contact our customer service team.</p>

<p>Best regards,<br>{{app_name}}</p>

<p style="font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 20px;">
    If you\'re having trouble clicking the "Review Order" button, copy and paste the following URL into your web browser:<br>
    <a href="{{order_view_url}}" style="color: #005dab;">{{order_view_url}}</a>
</p>',
            ],

            // 6. Customer Order Confirmation
            [
                'code' => 'order_confirmation',
                'name' => 'Customer Order Confirmation',
                'category' => 'orders',
                'subject' => 'Your {{app_name}} order {{order_number}} has been received',
                'description' => 'Sent to customer immediately after successfully placing an order.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer full name',
    'example' => 'Robert Taylor',
  ),
  1 =>
  array (
    'key' => 'order_number',
    'description' => 'Order number',
    'example' => 'ORD-2026-9021',
  ),
  2 =>
  array (
    'key' => 'order_date',
    'description' => 'Order placement date',
    'example' => 'Oct 05, 2026',
  ),
  3 =>
  array (
    'key' => 'order_total',
    'description' => 'Grand total with currency',
    'example' => '$1,240.00 CAD',
  ),
  4 =>
  array (
    'key' => 'payment_method',
    'description' => 'Payment method used',
    'example' => 'Credit Card (Stripe)',
  ),
  5 =>
  array (
    'key' => 'order_view_url',
    'description' => 'Link to view order details',
    'example' => 'https://cancard.com/orderdetail/123',
  ),
  6 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>New Customer Order {{order_number}},</h2>
<p>You have received an order from {{customer_email}}.<br>
<strong>[Order {{order_number}}] ({{order_date}})</strong></p>

{{order_notes_html}}

<h3>Items</h3>
{{order_items_table}}

{{order_totals_table}}

{{order_addresses_table}}

<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 7. Order Payment Link (Stripe)
            [
                'code' => 'order_payment_link',
                'name' => 'Order Payment Link (Stripe)',
                'category' => 'orders',
                'subject' => 'Payment Requested for Order #{{order_number}} - {{app_name}}',
                'description' => 'Sent when an order requires payment completion via a direct secure Stripe link.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer full name',
    'example' => 'Robert Taylor',
  ),
  1 =>
  array (
    'key' => 'order_number',
    'description' => 'Order reference number',
    'example' => 'ORD-2026-9021',
  ),
  2 =>
  array (
    'key' => 'po_number',
    'description' => 'Purchase order number',
    'example' => 'PO-88210',
  ),
  3 =>
  array (
    'key' => 'amount_due',
    'description' => 'Total amount owed',
    'example' => '$1,240.00 CAD',
  ),
  4 =>
  array (
    'key' => 'order_date',
    'description' => 'Date of order',
    'example' => 'Oct 05, 2026',
  ),
  5 =>
  array (
    'key' => 'payment_link',
    'description' => 'Secure Stripe payment checkout URL',
    'example' => 'https://checkout.stripe.com/c/pay/cs_test_...',
  ),
  6 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Payment Request for Order {{order_number}}</h2>
<p>Dear {{customer_name}},</p>
<p>Thank you for your order with {{app_name}}.</p>
<p>Your order was placed using <strong>Purchase Order</strong> (PO #{{po_number}}). You can complete payment securely online using a credit or debit card via Stripe.</p>
<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
<h3>Order Details</h3>
<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
    <tbody>
        <tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 600;">Order Number</td><td style="padding: 8px 12px;">{{order_number}}</td></tr>
        <tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 600;">PO Number</td><td style="padding: 8px 12px;">{{po_number}}</td></tr>
        <tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 600;">Order Date</td><td style="padding: 8px 12px;">{{order_date}}</td></tr>
        <tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 600;">Total Amount</td><td style="padding: 8px 12px; font-weight: 700; color: #005dab;">{{amount_due}}</td></tr>
        <tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 600;">Status</td><td style="padding: 8px 12px;">Pending Payment</td></tr>
    </tbody>
</table>
<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
<p style="text-align: center; margin: 24px 0;"><a href="{{payment_link}}" class="btn-primary">Pay Now via Stripe</a></p>
<p>If the button above does not work, copy and paste this link into your web browser:<br><a href="{{payment_link}}">{{payment_link}}</a></p>
<p>This link is secure and can be forwarded to your accounts payable department if needed.</p>
<p>If you have any questions regarding this order, please don\'t hesitate to <a href="{{contact_us_url}}">contact us</a>.</p>
<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 8. Contact Inquiry (Admin Lead)
            [
                'code' => 'contact_request',
                'name' => 'Contact Inquiry (Admin Lead)',
                'category' => 'marketing',
                'subject' => 'New lead from {{customer_name}}',
                'description' => 'Alert sent to administrators when a visitor submits the Contact Us form.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Sender name',
    'example' => 'Emily Watson',
  ),
  1 =>
  array (
    'key' => 'company',
    'description' => 'Sender company name (optional)',
    'example' => 'Acme Corp',
  ),
  2 =>
  array (
    'key' => 'customer_email',
    'description' => 'Sender email address',
    'example' => 'emily@example.com',
  ),
  3 =>
  array (
    'key' => 'phone',
    'description' => 'Sender phone number',
    'example' => '+1 (555) 019-2834',
  ),
  4 =>
  array (
    'key' => 'message',
    'description' => 'Message submitted by user',
    'example' => 'We are interested in purchasing ID card printers.',
  ),
  5 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 20px;">
    <span style="display: inline-block; background-color: #f0fdf4; color: #166534; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        New Lead &bull; Website Inquiry
    </span>
    <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        New Lead from {{customer_name}}
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        A new message has been submitted via the Contact Us form on {{app_name}}.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Contact Details
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 130px; font-weight: 500;">Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{company}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 600;"><a href="mailto:{{customer_email}}" style="color: #005dab; text-decoration: none;">{{customer_email}}</a></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;"><a href="tel:{{phone}}" style="color: #0f172a; text-decoration: none;">{{phone}}</a></td>
        </tr>
    </table>
</div>

<div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
        Customer Message
    </div>
    <div style="color: #334155; font-size: 14px; line-height: 1.6; font-style: italic;">
        {{message}}
    </div>
</div>

<p style="text-align: center; margin: 28px 0 16px 0;">
    <a href="mailto:{{customer_email}}?subject=Re:%20Inquiry%20to%20{{app_name}}" class="btn-primary" style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
        Reply to {{customer_name}} &rarr;
    </a>
</p>',
            ],

            // 9. Quote Request Confirmation (Customer)
            [
                'code' => 'quote_request',
                'name' => 'Quote Request Confirmation (Customer)',
                'category' => 'quotes',
                'subject' => 'Quote Request {{quote_no}} Received - {{app_name}}',
                'description' => 'Sent to customers when they submit an online quote request.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Thomas Edison',
  ),
  1 =>
  array (
    'key' => 'quote_id',
    'description' => 'Quote reference ID',
    'example' => 'QT-2026-0042',
  ),
  2 =>
  array (
    'key' => 'company_name',
    'description' => 'Company name',
    'example' => 'Edison Labs Inc.',
  ),
  3 =>
  array (
    'key' => 'customer_email',
    'description' => 'Customer email',
    'example' => 'thomas@example.com',
  ),
  4 =>
  array (
    'key' => 'phone',
    'description' => 'Phone number',
    'example' => '+1 (555) 012-3456',
  ),
  5 =>
  array (
    'key' => 'customer_message',
    'description' => 'Quote notes/message',
    'example' => 'Need pricing for bulk ribbons and cleaning kits.',
  ),
  6 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 24px;">
    <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        Quote Request Confirmed &bull; {{quote_no}}
    </span>
    <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        We\'ve Received Your Quote Request!
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.6;">
        Hello {{customer_name}}, thank you for requesting pricing. We have received your submission (Ref: <strong>{{quote_no}}</strong>). Our sales team is preparing an official quotation for your requested configurations.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Request Details
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 130px; font-weight: 500;">Quote Ref:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 700;"><code style="background-color: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 13px;">{{quote_no}}</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{company_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{customer_email}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{phone}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Date:</td>
            <td style="padding: 8px 0; color: #64748b;">{{quote_date}}</td>
        </tr>
    </table>
</div>

<div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
        Your Notes & Comments
    </div>
    <div style="color: #334155; font-size: 14px; line-height: 1.6; font-style: italic;">
        {{customer_message}}
    </div>
</div>

<div style="margin: 24px 0;">
    <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
        Requested Products
    </h3>
    {{quote_items_table}}
</div>

<p style="color: #64748b; font-size: 13px; line-height: 1.5; margin-top: 24px;">
    Our team is preparing your custom quote. If you need any immediate updates, simply reply to this email.
</p>

<p style="margin-top: 24px; color: #334155; font-size: 14px;">
    Best regards,<br>
    <strong>{{app_name}}</strong>
</p>',
            ],

            // 10. Service Ticket Correspondence Reply
            [
                'code' => 'service_ticket_reply',
                'name' => 'Service Ticket Correspondence Reply',
                'category' => 'service',
                'subject' => 'Update on Ticket #{{ticket_number}}: {{ticket_subject}} - {{app_name}}',
                'description' => 'Sent to customers or staff when a reply is posted on a support ticket.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Recipient name',
    'example' => 'Mukesh Sharma',
  ),
  1 =>
  array (
    'key' => 'ticket_number',
    'description' => 'Support ticket ID',
    'example' => 'TK-2026-8021',
  ),
  2 =>
  array (
    'key' => 'ticket_subject',
    'description' => 'Ticket subject or equipment issue',
    'example' => 'Printer calibration error',
  ),
  3 =>
  array (
    'key' => 'responder_name',
    'description' => 'Name of responder',
    'example' => 'David (Service Team)',
  ),
  4 =>
  array (
    'key' => 'reply_message',
    'description' => 'Content of response message',
    'example' => 'We have scheduled a service visit for tomorrow morning.',
  ),
  5 =>
  array (
    'key' => 'ticket_url',
    'description' => 'Direct link to ticket conversation',
    'example' => 'https://cancard.com/service/tickets/8021',
  ),
  6 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{customer_name}},</h2>
<p>A new reply has been posted on the support ticket <strong>{{ticket_number}}</strong>: <em>{{ticket_subject}}</em>.</p>
<p><strong>Posted By:</strong> {{responder_name}} ({{responder_role}})</p>
<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 16px 0;">
<p><strong>Message:</strong><br>{{reply_message}}</p>
<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 16px 0;">
<p style="text-align: center; margin: 24px 0;">
    <a href="{{ticket_url}}" class="btn-primary">View Ticket in Service Portal</a>
</p>
<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 11. Service Ticket Assignment
            [
                'code' => 'service_ticket_assigned',
                'name' => 'Service Ticket Assignment',
                'category' => 'service',
                'subject' => 'Ticket #{{ticket_number}} Assigned to You - {{app_name}}',
                'description' => 'Sent to technicians or staff when a service ticket is assigned to them.',
                'variables' => array (
  0 =>
  array (
    'key' => 'technician_name',
    'description' => 'Technician name',
    'example' => 'David',
  ),
  1 =>
  array (
    'key' => 'ticket_number',
    'description' => 'Service ticket number',
    'example' => 'TK-2026-8021',
  ),
  2 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer contact name',
    'example' => 'Acme College',
  ),
  3 =>
  array (
    'key' => 'company_name',
    'description' => 'Customer company',
    'example' => 'Acme Inc.',
  ),
  4 =>
  array (
    'key' => 'product_name',
    'description' => 'Equipment model',
    'example' => 'Fargo DTC4500e',
  ),
  5 =>
  array (
    'key' => 'serial_number',
    'description' => 'Serial number',
    'example' => 'SN-998822',
  ),
  6 =>
  array (
    'key' => 'ticket_subject',
    'description' => 'Subject',
    'example' => 'Card feeder jam',
  ),
  7 =>
  array (
    'key' => 'description',
    'description' => 'Ticket issue description',
    'example' => 'Cards are jamming after printing 5 copies.',
  ),
  8 =>
  array (
    'key' => 'ticket_url',
    'description' => 'Direct link to service ticket in admin',
    'example' => 'https://cancard.com/admin/service-tickets/8021',
  ),
  9 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{technician_name}},</h2>
<p>You have been assigned a service ticket.</p>
<p><strong>Ticket Number:</strong> {{ticket_number}}<br>
<strong>Customer Name:</strong> {{customer_name}}<br>
<strong>Company:</strong> {{company_name}}<br>
<strong>Email:</strong> {{email}}<br>
<strong>Phone:</strong> {{phone}}<br>
<strong>Product:</strong> {{product_name}}<br>
<strong>Serial Number:</strong> {{serial_number}}<br>
<strong>Subject:</strong> {{ticket_subject}}<br>
<strong>Status:</strong> {{status}}</p>
<p><strong>Description:</strong><br>{{description}}</p>
<p style="text-align: center; margin: 24px 0;">
    <a href="{{ticket_url}}" class="btn-primary">View Ticket Details</a>
</p>
<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 12. Product Brochure Delivery (Customer)
            [
                'code' => 'product_brochure',
                'name' => 'Product Brochure Delivery (Customer)',
                'category' => 'marketing',
                'subject' => 'Your Requested Brochure: {{product_name}} - {{app_name}}',
                'description' => 'Sent to customers who request a product brochure download.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Jane Wilson',
  ),
  1 =>
  array (
    'key' => 'product_name',
    'description' => 'Product model name',
    'example' => 'Fargo HDP5000 Card Printer',
  ),
  2 =>
  array (
    'key' => 'language',
    'description' => 'Brochure language',
    'example' => 'English',
  ),
  3 =>
  array (
    'key' => 'product_url',
    'description' => 'Link to product detail page',
    'example' => 'https://cancard.com/product/fargo-hdp5000',
  ),
  4 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Brochure Request for {{product_name}}</h2>
<p>Hello {{customer_name}},</p>
<p>Thank you for your interest in <strong>{{product_name}}</strong>. We have attached the requested <strong>{{language}} brochure</strong> to this email.</p>
<p>If you have any questions or would like to request a quote, please feel free to reach out to us.</p>
<p style="text-align: center; margin: 24px 0;">
    <a href="{{product_url}}" class="btn-primary">View Product Details</a>
</p>
<p>Best regards,<br>{{app_name}}</p>',
            ],

            // 13. New Order Notification (Admin)
            [
                'code' => 'admin_order_notification',
                'name' => 'New Order Notification (Admin)',
                'category' => 'admin',
                'subject' => 'Order {{order_number}} Request From {{customer_name}}',
                'description' => 'Alert sent to store administrators when a new customer order is placed.',
                'variables' => array (
  0 =>
  array (
    'key' => 'order_number',
    'description' => 'Order reference number',
    'example' => 'ORD-2026-9021',
  ),
  1 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Robert Taylor',
  ),
  2 =>
  array (
    'key' => 'customer_email',
    'description' => 'Customer email',
    'example' => 'robert@example.com',
  ),
  3 =>
  array (
    'key' => 'order_date',
    'description' => 'Order date',
    'example' => 'Oct 05, 2026',
  ),
  4 =>
  array (
    'key' => 'order_total',
    'description' => 'Total order amount',
    'example' => '$1,240.00 CAD',
  ),
  5 =>
  array (
    'key' => 'payment_method',
    'description' => 'Payment type',
    'example' => 'Purchase Order',
  ),
  6 =>
  array (
    'key' => 'po_number',
    'description' => 'PO number (if applicable)',
    'example' => 'PO-88210',
  ),
  7 =>
  array (
    'key' => 'admin_order_url',
    'description' => 'Link to manage order in admin panel',
    'example' => 'https://cancard.com/admin/orderdetail/123',
  ),
  8 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 20px;">
    <span style="display: inline-block; background-color: #f0fdf4; color: #166534; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        New Order Placed &bull; Order {{order_number}}
    </span>
    <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        New Order Received: {{order_number}}
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        A new customer order has been placed on {{app_name}} and is ready for fulfillment.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Order & Customer Summary
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 140px; font-weight: 500;">Order Number:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 700;"><code style="background-color: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 13px;">{{order_number}}</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Order Date:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{order_date}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Customer Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Customer Email:</td>
            <td style="padding: 8px 0; color: #005dab;"><a href="mailto:{{customer_email}}" style="color: #005dab; text-decoration: none;">{{customer_email}}</a></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{customer_phone}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Payment Method:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{payment_method}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Total Amount:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 700; font-size: 16px;">{{order_total}}</td>
        </tr>
    </table>
</div>

{{company_line}}
{{order_notes_html}}

<div style="margin: 24px 0;">
    <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
        Purchased Items
    </h3>
    {{order_items_table}}
</div>

<div style="margin: 24px 0;">
    <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
        Financial Summary
    </h3>
    {{order_totals_table}}
</div>

<div style="margin: 24px 0;">
    {{order_addresses_table}}
</div>

<p style="text-align: center; margin: 28px 0 16px 0;">
    <a href="{{admin_order_url}}" class="btn-primary" style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
        Manage Order in Admin Portal &rarr;
    </a>
</p>',
            ],

            // 14. New Quote Request Notification (Admin)
            [
                'code' => 'admin_quote_notification',
                'name' => 'New Quote Request Notification (Admin)',
                'category' => 'admin',
                'subject' => 'New Quote Request {{quote_no}} from {{customer_name}}',
                'description' => 'Alert sent to administrators when a customer submits a new quote request.',
                'variables' => array (
  0 =>
  array (
    'key' => 'quote_id',
    'description' => 'Quote number',
    'example' => 'QT-2026-0042',
  ),
  1 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer full name',
    'example' => 'Thomas Edison',
  ),
  2 =>
  array (
    'key' => 'company_name',
    'description' => 'Company name',
    'example' => 'Edison Labs Inc.',
  ),
  3 =>
  array (
    'key' => 'customer_email',
    'description' => 'Customer email',
    'example' => 'thomas@example.com',
  ),
  4 =>
  array (
    'key' => 'phone',
    'description' => 'Phone number',
    'example' => '+1 (555) 012-3456',
  ),
  5 =>
  array (
    'key' => 'customer_message',
    'description' => 'Customer comments',
    'example' => 'Need pricing for bulk ribbons.',
  ),
  6 =>
  array (
    'key' => 'admin_quote_url',
    'description' => 'Link to view quote in admin',
    'example' => 'https://cancard.com/admin/quotedetail/42',
  ),
  7 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 20px;">
    <span style="display: inline-block; background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        New Quote Request &bull; {{quote_no}}
    </span>
    <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        New Quote Request from {{customer_name}}
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        A customer has submitted a request for quotation on {{app_name}}.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Quote Details & Customer Information
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 130px; font-weight: 500;">Quote Number:</td>
            <td style="padding: 8px 0; color: #005dab; font-weight: 700;"><code style="background-color: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 13px;">{{quote_no}}</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Customer Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{company_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #005dab;"><a href="mailto:{{customer_email}}" style="color: #005dab; text-decoration: none;">{{customer_email}}</a></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{phone}}</td>
        </tr>
    </table>
</div>

<div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">
        Customer Message / Notes
    </div>
    <div style="color: #334155; font-size: 14px; line-height: 1.6;">
        {{customer_message}}
    </div>
</div>

<div style="margin: 24px 0;">
    <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
        Requested Products
    </h3>
    {{quote_items_table}}
</div>

<p style="text-align: center; margin: 28px 0 16px 0;">
    <a href="{{admin_quote_url}}" class="btn-primary" style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
        Prepare Official Quotation &rarr;
    </a>
</p>',
            ],

            // 15. Customer Quote File Ready (PDF)
            [
                'code' => 'quote_file_customer',
                'name' => 'Customer Quote File Ready (PDF)',
                'category' => 'quotes',
                'subject' => 'Your Quote {{quote_no}} - {{app_name}}',
                'description' => 'Sent to customer when sales staff uploads an official PDF quotation.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Thomas Edison',
  ),
  1 =>
  array (
    'key' => 'quote_id',
    'description' => 'Quote reference number',
    'example' => 'QT-2026-0042',
  ),
  2 =>
  array (
    'key' => 'custom_message',
    'description' => 'Custom message from sales representative',
    'example' => 'Please find attached the revised quote with volume discount.',
  ),
  3 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Your Quote {{quote_no}} - Ready for Review</h2>
<p>Dear {{customer_name}},</p>
<p>Thank you for your quote request. Your quote is attached for review.</p>
<p>{{custom_message}}</p>
<p>If you have questions or want to proceed, please contact us anytime.</p>
<p>Thank you for choosing us.</p>
<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 16. Customer Registration Acknowledgment (Customer)
            [
                'code' => 'customer_registration',
                'name' => 'Customer Registration Acknowledgment (Customer)',
                'category' => 'account',
                'subject' => 'Your Registration Request Has Been Received - {{app_name}}',
                'description' => 'Sent to customer confirming submission of registration form pending admin approval.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Full name',
    'example' => 'Jane Wilson',
  ),
  1 =>
  array (
    'key' => 'customer_id',
    'description' => 'Assigned customer ID',
    'example' => 'CUST-1049',
  ),
  2 =>
  array (
    'key' => 'customer_email',
    'description' => 'Email',
    'example' => 'jane@example.com',
  ),
  3 =>
  array (
    'key' => 'phone',
    'description' => 'Phone number',
    'example' => '+1 (555) 019-2834',
  ),
  4 =>
  array (
    'key' => 'company',
    'description' => 'Company',
    'example' => 'Wilson Card Services',
  ),
  5 =>
  array (
    'key' => 'post_title',
    'description' => 'Job title',
    'example' => 'Operations Manager',
  ),
  6 =>
  array (
    'key' => 'corporate_address',
    'description' => 'Address',
    'example' => '456 Queen St, Toronto, ON',
  ),
  7 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 24px;">
    <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        Registration Received
    </span>
    <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        Welcome to {{app_name}}, {{customer_name}}!
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.6;">
        Thank you for submitting your account registration request. Your application has been received and is currently being reviewed by our administrative team.
    </p>
</div>

<div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 16px 20px; margin: 20px 0;">
    <div style="color: #166534; font-size: 14px; font-weight: 700; margin-bottom: 4px;">
        ✓ Next Steps
    </div>
    <p style="color: #166534; font-size: 13px; margin: 0; line-height: 1.5;">
        Our team reviews registrations within 1 business day. Once approved, you will receive an activation email granting full access to account pricing, ordering, and credit terms.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 24px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Summary of Submitted Details
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 140px; font-weight: 500;">Customer ID:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;"><code style="background-color: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 13px;">{{customer_id}}</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Full Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{customer_email}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{phone}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{company}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Job Title:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{post_title}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500; vertical-align: top;">Corporate Address:</td>
            <td style="padding: 8px 0; color: #0f172a; line-height: 1.4;">{{corporate_address}}</td>
        </tr>
    </table>
</div>

<p style="color: #64748b; font-size: 13px; line-height: 1.5;">
    If you have any questions in the meantime, please feel free to reach out to our team.
</p>

<p style="margin-top: 24px; color: #334155; font-size: 14px;">
    Best regards,<br>
    <strong>{{app_name}}</strong>
</p>',
            ],

            // 17. New Customer Registration Pending (Admin Alert)
            [
                'code' => 'admin_new_customer',
                'name' => 'New Customer Registration Pending (Admin Alert)',
                'category' => 'admin',
                'subject' => 'New Registration Request From {{customer_name}}',
                'description' => 'Notification to administrators when a new prospective customer registers.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Jane Wilson',
  ),
  1 =>
  array (
    'key' => 'customer_id',
    'description' => 'Customer ID',
    'example' => 'CUST-1049',
  ),
  2 =>
  array (
    'key' => 'customer_email',
    'description' => 'Email',
    'example' => 'jane@example.com',
  ),
  3 =>
  array (
    'key' => 'phone',
    'description' => 'Phone',
    'example' => '+1 (555) 019-2834',
  ),
  4 =>
  array (
    'key' => 'company',
    'description' => 'Company',
    'example' => 'Wilson Card Services',
  ),
  5 =>
  array (
    'key' => 'post_title',
    'description' => 'Title',
    'example' => 'Operations Manager',
  ),
  6 =>
  array (
    'key' => 'corporate_address',
    'description' => 'Address',
    'example' => '456 Queen St, Toronto, ON',
  ),
  7 =>
  array (
    'key' => 'admin_review_url',
    'description' => 'Link to review customer in admin',
    'example' => 'https://cancard.com/admin/customer/lists',
  ),
  8 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<div style="margin-bottom: 20px;">
    <span style="display: inline-block; background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
        Action Required &bull; Account Pending Review
    </span>
    <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
        New Registration Request: {{customer_name}}
    </h1>
    <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.5;">
        A new prospective customer has completed the online registration form and is waiting for account verification.
    </p>
</div>

<div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
    <div style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        Customer Information
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; width: 140px; font-weight: 500;">Customer ID:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;"><code style="background-color: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 13px;">{{customer_id}}</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Customer Name:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{customer_name}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Email:</td>
            <td style="padding: 8px 0; color: #005dab;"><a href="mailto:{{customer_email}}" style="color: #005dab; text-decoration: none;">{{customer_email}}</a></td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Phone:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{phone}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Company:</td>
            <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{company}}</td>
        </tr>
        <tr style="border-bottom: 1px solid #edf2f7;">
            <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Job Title:</td>
            <td style="padding: 8px 0; color: #0f172a;">{{post_title}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b; font-weight: 500; vertical-align: top;">Corporate Address:</td>
            <td style="padding: 8px 0; color: #0f172a; line-height: 1.4;">{{corporate_address}}</td>
        </tr>
    </table>
</div>

<p style="text-align: center; margin: 28px 0 16px 0;">
    <a href="{{admin_review_url}}" class="btn-primary" style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
        Review in Admin Portal &rarr;
    </a>
</p>',
            ],

            // 18. Order Refund Processed Notification
            [
                'code' => 'refund_processed',
                'name' => 'Order Refund Processed Notification',
                'category' => 'orders',
                'subject' => 'Refund Processed for Order #{{order_number}} - {{app_name}}',
                'description' => 'Sent to customer confirming that a partial or full refund has been issued.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Robert Taylor',
  ),
  1 =>
  array (
    'key' => 'order_number',
    'description' => 'Order number',
    'example' => 'ORD-2026-9021',
  ),
  2 =>
  array (
    'key' => 'order_total',
    'description' => 'Original order total',
    'example' => '$1,240.00 CAD',
  ),
  3 =>
  array (
    'key' => 'refund_amount',
    'description' => 'Refunded amount',
    'example' => '$150.00 CAD',
  ),
  4 =>
  array (
    'key' => 'refund_type',
    'description' => 'Type (Stripe / Offline)',
    'example' => 'Credit Card (Stripe)',
  ),
  5 =>
  array (
    'key' => 'refund_date',
    'description' => 'Date processed',
    'example' => 'Oct 05, 2026',
  ),
  6 =>
  array (
    'key' => 'refund_reason',
    'description' => 'Reason provided',
    'example' => 'Item returned as per return policy',
  ),
  7 =>
  array (
    'key' => 'refund_reference',
    'description' => 'Transaction ID / Reference',
    'example' => 're_1N...',
  ),
  8 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Refund Processed for Order {{order_number}}</h2>
<p>Dear {{customer_name}},</p>
<p>We are writing to confirm that a refund has been processed for your order.</p>

<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

<h3>Refund Details</h3>
<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
    <tbody>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600; width: 40%;">Order Number</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">{{order_number}}</td></tr>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Order Total</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">{{order_total}}</td></tr>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Refund Amount</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #16a34a;">{{refund_amount}}</td></tr>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Refund Type</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">{{refund_type}}</td></tr>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Status</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">{{refund_status}}</td></tr>
        <tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Date</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">{{refund_date}}</td></tr>
        {{refund_reason_row}}
        {{refund_reference_row}}
    </tbody>
</table>

<hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

<h3>What happens next?</h3>
<p>{{what_happens_next}}</p>
<p>If you have any questions, please <a href="{{contact_us_url}}" style="color: #005dab;">contact us</a> and reference your order number <strong>{{order_number}}</strong>.</p>

<p>Thanks,<br>{{app_name}}</p>',
            ],

            // 19. Credit Approval Confirmed (Customer)
            [
                'code' => 'credit_approved_customer',
                'name' => 'Credit Approval Confirmed (Customer)',
                'category' => 'account',
                'subject' => 'Credit Approval Confirmed - Purchase Order Payment Enabled ({{app_name}})',
                'description' => 'Sent to customer when their credit/Purchase Order payment application is approved.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Jane Wilson',
  ),
  1 =>
  array (
    'key' => 'company_name',
    'description' => 'Company name',
    'example' => 'Wilson Card Services',
  ),
  2 =>
  array (
    'key' => 'customer_no',
    'description' => 'Customer number',
    'example' => 'CUST-1049',
  ),
  3 =>
  array (
    'key' => 'action_url',
    'description' => 'Link to complete checkout or shop',
    'example' => 'https://cancard.com/store',
  ),
  4 =>
  array (
    'key' => 'action_text',
    'description' => 'Call to action button label',
    'example' => 'Explore Products & Shop Now',
  ),
  5 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{customer_name}},</h2>
<p>Congratulations! Your credit application for <strong>{{company_name}}</strong> (Account #{{customer_no}}) has been approved.</p>
<p>You can now checkout on <strong>{{app_name}}</strong> using <strong>Purchase Orders (PO)</strong> as a payment method.</p>

<p style="text-align: center; margin: 24px 0;">
    <a href="{{action_url}}" class="btn-primary">{{action_text}}</a>
</p>

<p>If you have any questions regarding your account limits or invoicing terms, please contact our finance team.</p>',
            ],

            // 20. Credit Terms Approval Request (Admin Alert)
            [
                'code' => 'credit_approval_request',
                'name' => 'Credit Terms Approval Request (Admin Alert)',
                'category' => 'admin',
                'subject' => 'Credit Approval Request Submitted - {{company_name}}',
                'description' => 'Notification to administrators when a customer applies for purchase order credit terms.',
                'variables' => [
                    [
                        'key' => 'real_email',
                        'description' => 'Real customer account email',
                        'example' => 'jane@example.com',
                    ],
                    [
                        'key' => 'real_name',
                        'description' => 'Real customer account name',
                        'example' => 'Jane Wilson',
                    ],
                    [
                        'key' => 'company_name',
                        'description' => 'Company Name',
                        'example' => 'Wilson Card Services',
                    ],
                    [
                        'key' => 'title',
                        'description' => 'Title',
                        'example' => 'Purchasing Manager',
                    ],
                    [
                        'key' => 'email',
                        'description' => 'Email',
                        'example' => 'ap@wilsoncards.com',
                    ],
                    [
                        'key' => 'phone',
                        'description' => 'Phone',
                        'example' => '(555) 234-5678',
                    ],
                    [
                        'key' => 'role',
                        'description' => 'Role',
                        'example' => 'Buyer',
                    ],
                    [
                        'key' => 'billing_address',
                        'description' => 'Billing Address',
                        'example' => '100 King St W, Toronto, ON M5H 1J9',
                    ],
                    [
                        'key' => 'customer_name',
                        'description' => 'Customer name',
                        'example' => 'Jane Wilson',
                    ],
                    [
                        'key' => 'customer_email',
                        'description' => 'Customer email',
                        'example' => 'jane@example.com',
                    ],
                    [
                        'key' => 'customer_id',
                        'description' => 'Customer ID',
                        'example' => 'CUST-1049',
                    ],
                    [
                        'key' => 'order_number',
                        'description' => 'Order number',
                        'example' => '10023',
                    ],
                    [
                        'key' => 'admin_review_url',
                        'description' => 'Link to credit approvals in admin',
                        'example' => 'https://cancard.com/admin/customer/credit-approvals',
                    ],
                    [
                        'key' => 'app_name',
                        'description' => 'Application name',
                        'example' => 'Can-Card',
                    ],
                ],
                'content' => '<h2>Hello Admin,</h2>
<p>{{real_name}} ({{real_email}}) has requested Purchase Order credit terms approval:</p>

<div class="panel">
    <p style="margin: 0 0 8px 0;"><strong>Company Name:</strong> {{company_name}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Title:</strong> {{title}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Email:</strong> {{email}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Phone:</strong> {{phone}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Role:</strong> {{role}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Billing Address:</strong> {{billing_address}}</p>
    <p style="margin: 0 0 8px 0;"><strong>Account Number:</strong> {{customer_id}}</p>
    <p style="margin: 0;"><strong>Order Number:</strong> {{order_number}}</p>
</div>

<p style="text-align: center; margin: 24px 0;">
    <a href="{{admin_review_url}}" class="btn-primary">Review & Decide Credit Approval</a>
</p>',
            ],

            // 21. Service Ticket Created (Customer Acknowledgment)
            [
                'code' => 'service_ticket_customer',
                'name' => 'Service Ticket Created (Customer Acknowledgment)',
                'category' => 'service',
                'subject' => 'Service Ticket #{{ticket_number}} Received - {{app_name}}',
                'description' => 'Confirmation sent to customer when a new support/service ticket is submitted.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer contact name',
    'example' => 'Mukesh Sharma',
  ),
  1 =>
  array (
    'key' => 'ticket_number',
    'description' => 'Service ticket number',
    'example' => 'TK-2026-8021',
  ),
  2 =>
  array (
    'key' => 'ticket_subject',
    'description' => 'Ticket subject',
    'example' => 'Card printer ribbon breakage',
  ),
  3 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<p>Dear {{customer_name}},</p>
<p>Thank you for submitting your service request.</p>
<p>Your ticket number is <strong>{{ticket_number}}</strong>.</p>
<p>Someone from the service team will contact you for next steps.</p>
<p>Please login to your cancard.com account to review updates and status.</p>
<p>Thank you.</p>',
            ],

            // 22. New Service Ticket Submitted (Internal/Admin Alert)
            [
                'code' => 'service_ticket_internal',
                'name' => 'New Service Ticket Submitted (Internal/Admin Alert)',
                'category' => 'service',
                'subject' => 'New Service Ticket: #{{ticket_number}} - {{ticket_subject}}',
                'description' => 'Internal notification sent to support staff when a service ticket is created.',
                'variables' => array (
  0 =>
  array (
    'key' => 'ticket_number',
    'description' => 'Ticket number',
    'example' => 'TK-2026-8021',
  ),
  1 =>
  array (
    'key' => 'customer_name',
    'description' => 'Contact name',
    'example' => 'Mukesh Sharma',
  ),
  2 =>
  array (
    'key' => 'company_name',
    'description' => 'Company',
    'example' => 'Acme Hospital',
  ),
  3 =>
  array (
    'key' => 'customer_email',
    'description' => 'Email',
    'example' => 'mukesh@example.com',
  ),
  4 =>
  array (
    'key' => 'phone',
    'description' => 'Phone',
    'example' => '+1 (555) 019-3321',
  ),
  5 =>
  array (
    'key' => 'product_name',
    'description' => 'Product / Equipment',
    'example' => 'Matica XID8300',
  ),
  6 =>
  array (
    'key' => 'manufacturer',
    'description' => 'Manufacturer',
    'example' => 'Matica',
  ),
  7 =>
  array (
    'key' => 'serial_number',
    'description' => 'Serial number',
    'example' => 'SN-10293847',
  ),
  8 =>
  array (
    'key' => 'ticket_subject',
    'description' => 'Subject',
    'example' => 'Ribbon breaking repeatedly',
  ),
  9 =>
  array (
    'key' => 'description',
    'description' => 'Message description',
    'example' => 'Every time we print more than 10 cards, the ribbon tears.',
  ),
  10 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello Team,</h2>
<p>A new service ticket <strong>#{{ticket_number}}</strong> has been submitted on <strong>{{app_name}}</strong>:</p>

<div class="panel">
    <p style="margin: 0 0 6px 0;"><strong>Ticket Number:</strong> #{{ticket_number}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Customer:</strong> {{customer_name}} (<code>{{customer_email}}</code>)</p>
    <p style="margin: 0 0 6px 0;"><strong>Company:</strong> {{company_name}} | <strong>Phone:</strong> {{phone}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Equipment:</strong> {{product_name}} (Mfg: {{manufacturer}}, S/N: {{serial_number}})</p>
    <p style="margin: 0 0 6px 0;"><strong>Subject:</strong> {{ticket_subject}}</p>
    <p style="margin: 0;"><strong>Details:</strong> {{description}}</p>
</div>

<p>Please log in to the admin panel to assign this ticket or view uploaded photos/videos.</p>',
            ],

            // 23. Service Portal OTP Verification
            [
                'code' => 'service_otp',
                'name' => 'Service Portal OTP Verification',
                'category' => 'auth',
                'subject' => 'Your Service Portal Verification Code - {{app_name}}',
                'description' => 'One-time password for authenticating to the customer service portal.',
                'variables' => array (
  0 =>
  array (
    'key' => 'otp',
    'description' => 'One-time password code',
    'example' => '391048',
  ),
  1 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello,</h2>
<p>Here is your One-Time Password (OTP) to access the <strong>{{app_name}} Service Portal</strong>:</p>

<div class="panel">
    <div style="font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #005dab; font-family: monospace; text-align: center;">{{otp}}</div>
    <p style="margin: 8px 0 0 0; font-size: 13px; color: #64748b; text-align: center;">Valid for <strong>10 minutes</strong>.</p>
</div>

<p style="font-size: 13px; color: #64748b;">If you did not request this OTP, please ignore this email.</p>',
            ],

            // 24. Newsletter Subscription Alert (Admin)
            [
                'code' => 'newsletter_subscription',
                'name' => 'Newsletter Subscription Alert (Admin)',
                'category' => 'admin',
                'subject' => 'New Newsletter Subscription: {{customer_email}}',
                'description' => 'Alert sent to administrators when a user subscribes to the newsletter.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_email',
    'description' => 'Subscriber email address',
    'example' => 'subscriber@example.com',
  ),
  1 =>
  array (
    'key' => 'customer_name',
    'description' => 'Subscriber name (if provided)',
    'example' => 'David Lee',
  ),
  2 =>
  array (
    'key' => 'company',
    'description' => 'Company name',
    'example' => 'Lee Security Systems',
  ),
  3 =>
  array (
    'key' => 'phone',
    'description' => 'Phone number',
    'example' => '+1 (555) 018-9921',
  ),
  4 =>
  array (
    'key' => 'subscription_date',
    'description' => 'Timestamp of subscription',
    'example' => 'Oct 05, 2026 02:45 PM',
  ),
  5 =>
  array (
    'key' => 'subscribers_url',
    'description' => 'Admin subscribers list URL',
    'example' => 'https://cancard.com/admin/subscribers',
  ),
  6 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello Admin,</h2>
<p>A new subscriber has joined the <strong>{{app_name}}</strong> mailing list.</p>

<div class="panel">
    <p style="margin: 0 0 6px 0;"><strong>Email:</strong> <code>{{customer_email}}</code></p>
    <p style="margin: 0 0 6px 0;"><strong>Name:</strong> {{customer_name}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Company:</strong> {{company}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Phone:</strong> {{phone}}</p>
    <p style="margin: 0;"><strong>Date:</strong> {{subscription_date}}</p>
</div>

<p style="text-align: center; margin: 24px 0;">
    <a href="{{subscribers_url}}" class="btn-primary">View All Subscribers</a>
</p>',
            ],

            // 25. Product Advice Request (Admin Alert)
            [
                'code' => 'product_advice_admin',
                'name' => 'Product Advice Request (Admin Alert)',
                'category' => 'admin',
                'subject' => 'Product Advice Request: {{product_name}} from {{customer_name}}',
                'description' => 'Alert sent to administrators when a user requests expert advice on a product.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Sender name',
    'example' => 'Dr. Aris Thorne',
  ),
  1 =>
  array (
    'key' => 'customer_email',
    'description' => 'Email',
    'example' => 'aris@example.com',
  ),
  2 =>
  array (
    'key' => 'phone',
    'description' => 'Phone number',
    'example' => '+1 (555) 014-9988',
  ),
  3 =>
  array (
    'key' => 'product_name',
    'description' => 'Product of interest',
    'example' => 'Zebra ZC300 Card Printer',
  ),
  4 =>
  array (
    'key' => 'message',
    'description' => 'Inquiry message',
    'example' => 'Is this printer compatible with macOS Sonoma?',
  ),
  5 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello Admin,</h2>
<p>A visitor has requested product advice for <strong>{{product_name}}</strong> on <strong>{{app_name}}</strong>:</p>

<div class="panel">
    <p style="margin: 0 0 6px 0;"><strong>Product:</strong> {{product_name}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Contact Name:</strong> {{customer_name}}</p>
    <p style="margin: 0 0 6px 0;"><strong>Email:</strong> <code>{{customer_email}}</code></p>
    <p style="margin: 0 0 6px 0;"><strong>Phone:</strong> {{phone}}</p>
    <p style="margin: 0;"><strong>Message:</strong> {{message}}</p>
</div>',
            ],

            // 26. Product Advice Acknowledgment (Customer)
            [
                'code' => 'product_advice_user',
                'name' => 'Product Advice Acknowledgment (Customer)',
                'category' => 'marketing',
                'subject' => 'Thank you for requesting advice on {{product_name}} - {{app_name}}',
                'description' => 'Sent to customer confirming receipt of their product advice request.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Customer name',
    'example' => 'Dr. Aris Thorne',
  ),
  1 =>
  array (
    'key' => 'product_name',
    'description' => 'Product name',
    'example' => 'Zebra ZC300 Card Printer',
  ),
  2 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>Hello {{customer_name}},</h2>
<p>Thank you for reaching out to <strong>{{app_name}}</strong> regarding <strong>{{product_name}}</strong>.</p>
<p>One of our card system specialists will review your question and respond shortly with detailed recommendations.</p>',
            ],

            // 27. Product Brochure Download Request (Admin Alert)
            [
                'code' => 'product_brochure_admin',
                'name' => 'Product Brochure Download Request (Admin Alert)',
                'category' => 'admin',
                'subject' => 'New Brochure Request: {{product_name}} - {{customer_name}}',
                'description' => 'Alert sent to administrators when a user downloads/requests a product brochure.',
                'variables' => array (
  0 =>
  array (
    'key' => 'customer_name',
    'description' => 'Requester name',
    'example' => 'Jane Wilson',
  ),
  1 =>
  array (
    'key' => 'customer_email',
    'description' => 'Requester email',
    'example' => 'jane@example.com',
  ),
  2 =>
  array (
    'key' => 'phone',
    'description' => 'Contact number',
    'example' => '+1 (555) 019-2834',
  ),
  3 =>
  array (
    'key' => 'company_name',
    'description' => 'Company name',
    'example' => 'Wilson Card Services',
  ),
  4 =>
  array (
    'key' => 'product_name',
    'description' => 'Product model',
    'example' => 'Fargo HDP5000',
  ),
  5 =>
  array (
    'key' => 'language',
    'description' => 'Requested language',
    'example' => 'English',
  ),
  6 =>
  array (
    'key' => 'product_url',
    'description' => 'Link to product page',
    'example' => 'https://cancard.com/product/fargo-hdp5000',
  ),
  7 =>
  array (
    'key' => 'app_name',
    'description' => 'Application name',
    'example' => 'Can-Card',
  ),
),
                'content' => '<h2>New Brochure Request</h2>
<p>A new brochure has been requested for <strong>{{product_name}}</strong>.</p>
<p><strong>User Details:</strong></p>
<ul style="margin: 4px 0 16px 18px; padding: 0; line-height: 1.8;">
    <li><strong>Name:</strong> {{customer_name}}</li>
    <li><strong>Email:</strong> {{customer_email}}</li>
    <li><strong>Contact No:</strong> {{phone}}</li>
    <li><strong>Company Name:</strong> {{company_name}}</li>
    <li><strong>Requested Language:</strong> {{language}}</li>
</ul>
<p style="text-align: center; margin: 24px 0;">
    <a href="{{product_url}}" class="btn-primary">View Product</a>
</p>
<p>Best regards,<br>{{app_name}}</p>',
            ],

        ];

        foreach ($templates as $t) {
            $existing = DB::table('email_templates')->where('code', $t['code'])->first();

            $data = [
                'name'            => $t['name'],
                'category'        => $t['category'],
                'subject'         => $t['subject'],
                'default_subject' => $t['subject'],
                'content'         => $t['content'],
                'default_content' => $t['content'],
                'variables'       => json_encode($t['variables']),
                'description'     => $t['description'],
                'is_active'       => $existing ? $existing->is_active : 1,
                'is_system'       => 1,
                'updated_at'      => now(),
            ];

            if ($existing) {
                DB::table('email_templates')->where('code', $t['code'])->update($data);
            } else {
                $data['code'] = $t['code'];
                $data['created_at'] = now();
                DB::table('email_templates')->insert($data);
            }
        }
    }
}
