<?php

namespace App\Services;

use App\Models\EmailTemplate;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EmailTemplateService
{
    /**
     * When true, bypasses database dynamic templates to render the original stashed Markdown/Blade template.
     */
    public static bool $bypassTemplates = false;

    /**
     * Replace dynamic variables and special tags in text/html.
     *
     * @param string|null $text
     * @param array $variables
     * @return string
     */
    public static function replaceVariables(?string $text, array $variables = []): string
    {
        if (empty($text)) {
            return '';
        }

        // Inject sensible global defaults if not passed
        $variables['app_name'] = $variables['app_name'] ?? config('app.name', 'Cancard');
        $variables['app_url'] = $variables['app_url'] ?? config('app.url', url('/'));
        $variables['year'] = $variables['year'] ?? date('Y');
        $variables['support_email'] = $variables['support_email'] ?? config('mail.from.address', 'support@cancard.com');

        // Parse custom button tags: {button:Label|Url} or [button:Label|Url]
        $text = preg_replace_callback('/[\{\[]button:([^\|\]\}]+)\|([^\]\}]+)[\}\]]/i', function ($matches) {
            $label = trim($matches[1]);
            $url = trim($matches[2]);
            return '<p style="text-align: center; margin: 24px 0;"><a href="' . htmlspecialchars($url) . '" class="btn-primary">' . htmlspecialchars($label) . '</a></p>';
        }, $text);

        // Replace variables: {{key}}, {{ key }}, and {key}
        foreach ($variables as $key => $value) {
            if (is_array($value) || is_object($value)) {
                continue;
            }
            $val = (string) $value;
            $quotedKey = preg_quote($key, '/');
            // {{ key }} or {{key}}
            $text = preg_replace_callback('/\{\{\s*' . $quotedKey . '\s*\}\}/i', static function () use ($val) {
                return $val;
            }, $text);
            // {key} or { key }
            $text = preg_replace_callback('/\{\s*' . $quotedKey . '\s*\}/i', static function () use ($val) {
                return $val;
            }, $text);
        }

        return $text;
    }

    /**
     * Fetch template and render subject + content with substituted variables.
     *
     * @param string $code
     * @param array $variables
     * @param string|null $defaultSubject
     * @param string|null $defaultContent
     * @return array{subject: string, content: string, is_active: bool, template: ?EmailTemplate}
     */
    public static function render(string $code, array $variables = [], ?string $defaultSubject = null, ?string $defaultContent = null): array
    {
        if (self::$bypassTemplates) {
            return [
                'subject'   => '',
                'content'   => '',
                'is_active' => false,
                'template'  => null,
            ];
        }

        try {
            $template = EmailTemplate::where('code', $code)->first();
        } catch (\Throwable $e) {
            Log::warning("Could not fetch EmailTemplate [{$code}]: " . $e->getMessage());
            $template = null;
        }

        if ($template) {
            $subject = self::replaceVariables($template->subject, $variables);
            $content = self::replaceVariables($template->content, $variables);

            return [
                'subject'   => $subject,
                'content'   => $content,
                'is_active' => (bool) $template->is_active,
                'template'  => $template,
            ];
        }

        // Fallback if template doesn't exist in DB
        $subject = self::replaceVariables($defaultSubject ?? config('app.name', 'Cancard'), $variables);
        $content = self::replaceVariables($defaultContent ?? '', $variables);

        return [
            'subject'   => $subject,
            'content'   => $content,
            'is_active' => true,
            'template'  => null,
        ];
    }

    /**
     * Extract sample data dictionary for a template based on its defined variables.
     *
     * @param EmailTemplate $template
     * @return array
     */
    public static function getSampleData(EmailTemplate $template): array
    {
        $samples = [
            'app_name'      => config('app.name', 'Cancard'),
            'app_url'       => config('app.url', url('/')),
            'year'          => date('Y'),
            'support_email' => config('mail.from.address', 'support@cancard.com'),
        ];

        $vars = $template->variables_list;
        if (is_array($vars)) {
            foreach ($vars as $item) {
                if (isset($item['key'])) {
                    $key = $item['key'];
                    $example = $item['example'] ?? ('[' . ($item['description'] ?? $key) . ']');
                    $samples[$key] = $example;
                }
            }
        }

        return $samples;
    }

    /**
     * Render full HTML preview of a template with sample or custom data.
     *
     * @param EmailTemplate $template
     * @param array $customVariables
     * @param string|null $overrideSubject
     * @param string|null $overrideContent
     * @return array{subject: string, content: string, html: string}
     */
    public static function renderPreview(EmailTemplate $template, array $customVariables = [], ?string $overrideSubject = null, ?string $overrideContent = null): array
    {
        $variables = array_merge(self::getSampleData($template), $customVariables);

        $rawSubject = $overrideSubject ?? $template->subject;
        $rawContent = $overrideContent ?? $template->content;

        $subject = self::replaceVariables($rawSubject, $variables);
        $content = self::replaceVariables($rawContent, $variables);

        $html = view('emails.dynamic', [
            'subject' => $subject,
            'content' => $content,
        ])->render();

        return [
            'subject' => $subject,
            'content' => $content,
            'html'    => $html,
        ];
    }

    /**
     * Reset a template to its pristine default subject and content.
     *
     * @param EmailTemplate $template
     * @return bool
     */
    public static function resetToDefault(EmailTemplate $template): bool
    {
        if (!empty($template->default_subject)) {
            $template->subject = $template->default_subject;
        }
        if (!empty($template->default_content)) {
            $template->content = $template->default_content;
        }

        return $template->save();
    }

    /**
     * Render the order items HTML table preserving all columns and configurations.
     */
    public static function renderOrderItemsTable($orderitems): string
    {
        if (empty($orderitems)) {
            return '';
        }

        $html = '<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">';
        $html .= '<thead><tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Product</th>';
        $html .= '<th style="padding: 10px 12px; text-align: center; font-weight: 600; color: #1e293b; width: 60px;">Qty</th>';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Configuration</th>';
        $html .= '<th style="padding: 10px 12px; text-align: right; font-weight: 600; color: #1e293b; width: 110px;">Unit price</th>';
        $html .= '</tr></thead><tbody>';

        foreach ($orderitems as $orderitem) {
            $productName = is_array($orderitem) ? ($orderitem['productname'] ?? '') : ($orderitem->productname ?? '');
            $qty = is_array($orderitem) ? ($orderitem['qty'] ?? 1) : ($orderitem->qty ?? 1);
            $optionname = is_array($orderitem) ? ($orderitem['optionname'] ?? null) : ($orderitem->optionname ?? null);
            $accessoriesJson = is_array($orderitem) ? ($orderitem['accessories_json'] ?? null) : ($orderitem->accessories_json ?? null);
            $price = is_array($orderitem) ? ($orderitem['price'] ?? 0) : ($orderitem->price ?? 0);

            $configCell = class_exists(\App\Services\ProductAccessoryService::class)
                ? \App\Services\ProductAccessoryService::orderItemConfigurationSummary($optionname, $accessoriesJson)
                : '';

            $priceFormatted = function_exists('formatAmount') ? formatAmount($price) : '$' . number_format($price, 2);

            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;">';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; font-weight: 500;">' . htmlspecialchars(Str::limit($productName, 60)) . '</td>';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; text-align: center;">' . (int)$qty . '</td>';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; color: #64748b; font-size: 13px;">' . ($configCell ? htmlspecialchars(Str::limit($configCell, 220)) : '—') . '</td>';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; text-align: right; font-weight: 500;">' . $priceFormatted . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        return $html;
    }

    /**
     * Render the order financial totals table (subtotal, tax, shipping, discount, payment details).
     */
    public static function renderOrderTotalsTable($order, $orderpaymentdetail = null): string
    {
        if (!$order) {
            return '';
        }

        $subtotal = $order->subtotal ?? 0;
        $couponcode = $order->couponcode ?? '';
        $discountamount = $order->discountamount ?? 0;
        $totalamount = $order->totalamount ?? 0;
        $payment_type = $order->payment_type ?? '';
        $purchasedoc = $order->purchasedoc ?? '';
        $purchaseno = $order->purchaseno ?? '';

        $payment_method = '';
        $txn_id = '';
        if (!empty($orderpaymentdetail)) {
            $payment_method = is_object($orderpaymentdetail) ? ($orderpaymentdetail->payment_method ?? '') : ($orderpaymentdetail['payment_method'] ?? '');
            $txn_id = is_object($orderpaymentdetail) ? ($orderpaymentdetail->txn_id ?? '') : ($orderpaymentdetail['txn_id'] ?? '');
        }

        $html = '<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;"><tbody>';

        $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Subtotal</td><td style="padding: 8px 12px; text-align: right;">' . (function_exists('formatAmount') ? formatAmount($subtotal) : '$' . number_format($subtotal, 2)) . '</td></tr>';

        if (!empty($discountamount) && $discountamount > 0) {
            $subtotalAfterDiscount = max(0, (float)$subtotal - (float)$discountamount);
            $discLabel = 'Discount ' . ($couponcode ? htmlspecialchars($couponcode) . ' ' : '') . '(-' . (function_exists('formatAmount') ? formatAmount($discountamount) : '$' . number_format($discountamount, 2)) . ')';
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; color: #dc2626;">' . $discLabel . '</td><td style="padding: 8px 12px; text-align: right;">' . (function_exists('formatAmount') ? formatAmount($subtotalAfterDiscount) : '$' . number_format($subtotalAfterDiscount, 2)) . '</td></tr>';
        }

        if (isset($order->tax) && $order->tax > 0) {
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px;">Tax</td><td style="padding: 8px 12px; text-align: right;">' . (function_exists('formatAmount') ? formatAmount($order->tax) : '$' . number_format($order->tax, 2)) . '</td></tr>';
        }

        if (isset($order->shipping) && $order->shipping > 0) {
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px;">Shipping</td><td style="padding: 8px 12px; text-align: right;">' . (function_exists('formatAmount') ? formatAmount($order->shipping) : '$' . number_format($order->shipping, 2)) . '</td></tr>';
        }

        $html .= '<tr style="border-bottom: 1px solid #e2e8f0; background-color: #f8fafc;"><td style="padding: 10px 12px; font-weight: 700; color: #005dab;">Total</td><td style="padding: 10px 12px; text-align: right; font-weight: 700; color: #005dab;">' . (function_exists('formatAmount') ? formatAmount($totalamount) : '$' . number_format($totalamount, 2)) . '</td></tr>';

        if ($payment_type) {
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Payment Type</td><td style="padding: 8px 12px; text-align: right;">' . htmlspecialchars($payment_type) . '</td></tr>';
        }

        if ($payment_type == 'Purchase Order' && $purchaseno != '') {
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Purchase Order No</td><td style="padding: 8px 12px; text-align: right;">' . htmlspecialchars($purchaseno) . '</td></tr>';
        }

        if ($purchasedoc != '' && $payment_type == 'Purchase Order') {
            $poUrl = asset('storage/uploads/orders/' . $purchasedoc);
            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Purchase Order</td><td style="padding: 8px 12px; text-align: right;"><a href="' . htmlspecialchars($poUrl) . '" target="_blank" style="color: #005dab; text-decoration: underline;">Click Here</a></td></tr>';
        }

        if (!empty($orderpaymentdetail) && $payment_type == 'Online Paid') {
            if ($payment_method) {
                $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Payment Method</td><td style="padding: 8px 12px; text-align: right;">' . htmlspecialchars($payment_method) . '</td></tr>';
            }
            if ($txn_id) {
                $html .= '<tr style="border-bottom: 1px solid #e2e8f0;"><td style="padding: 8px 12px; font-weight: 500;">Transaction NO</td><td style="padding: 8px 12px; text-align: right;">' . htmlspecialchars($txn_id) . '</td></tr>';
            }
        }

        $html .= '</tbody></table>';
        return $html;
    }

    /**
     * Render side-by-side Billing and Shipping addresses.
     */
    public static function renderOrderAddressesTable($order): string
    {
        if (!$order) {
            return '';
        }

        $bName = trim(($order->bfirstname ?? '') . ' ' . ($order->blastname ?? ''));
        $sName = trim(($order->sfirstname ?? '') . ' ' . ($order->slastname ?? ''));
        if (empty($sName)) {
            $sName = $bName;
        }

        $bLines = array_filter([
            $bName,
            $order->bstreetaddress1 ?? '',
            $order->bstreetaddress2 ?? '',
            $order->bcity ?? '',
            $order->bpostcode ?? '',
            $order->bcountry ?? '',
            $order->email ?? '',
        ]);

        $sLines = array_filter([
            $sName,
            $order->sstreetaddress1 ?? '',
            $order->sstreetaddress2 ?? '',
            $order->scity ?? '',
            $order->spostcode ?? '',
            $order->scountry ?? '',
        ]);

        $html = '<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">';
        $html .= '<thead><tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b; width: 50%;">Billing Address</th>';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b; width: 50%;">Shipping Address</th>';
        $html .= '</tr></thead><tbody><tr>';
        $html .= '<td style="padding: 12px; vertical-align: top; border-bottom: 1px solid #e2e8f0; line-height: 1.6;">' . implode('<br>', array_map('htmlspecialchars', $bLines)) . '</td>';
        $html .= '<td style="padding: 12px; vertical-align: top; border-bottom: 1px solid #e2e8f0; line-height: 1.6;">' . implode('<br>', array_map('htmlspecialchars', $sLines)) . '</td>';
        $html .= '</tr></tbody></table>';
        return $html;
    }

    /**
     * Render order notes callout box if present.
     */
    public static function renderOrderNotes($order): string
    {
        if (empty($order->ordernotes)) {
            return '';
        }

        return '<div class="panel" style="background-color: #f8fafc; border-left: 4px solid #005dab; padding: 12px 16px; margin: 16px 0;"><strong>Order Notes / Instructions:</strong><br>' . nl2br(htmlspecialchars($order->ordernotes)) . '</div>';
    }

    /**
     * Render quote items table.
     */
    public static function renderQuoteItemsTable($quoteitems): string
    {
        if (empty($quoteitems)) {
            return '';
        }

        $html = '<table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">';
        $html .= '<thead><tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Product Name</th>';
        $html .= '<th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Accessories</th>';
        $html .= '<th style="padding: 10px 12px; text-align: center; font-weight: 600; color: #1e293b; width: 60px;">Qty</th>';
        $html .= '</tr></thead><tbody>';

        foreach ($quoteitems as $quoteitem) {
            $pName = is_array($quoteitem) ? ($quoteitem['productname'] ?? '') : ($quoteitem->productname ?? '');
            $slug = is_array($quoteitem) ? ($quoteitem['slug'] ?? '') : ($quoteitem->slug ?? '');
            $acc = is_array($quoteitem) ? ($quoteitem['accessories_label'] ?? null) : ($quoteitem->accessories_label ?? null);
            $qty = is_array($quoteitem) ? ($quoteitem['qty'] ?? 1) : ($quoteitem->qty ?? 1);

            $link = $slug ? route('productdetail', $slug) : '#';

            $html .= '<tr style="border-bottom: 1px solid #e2e8f0;">';
            $html .= '<td style="padding: 10px 12px; vertical-align: top;"><a href="' . htmlspecialchars($link) . '" style="color: #005dab; font-weight: 500; text-decoration: underline;">' . htmlspecialchars(Str::limit($pName, 60)) . '</a></td>';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; color: #64748b; font-size: 13px;">' . ($acc ? htmlspecialchars(Str::limit($acc, 120)) : '—') . '</td>';
            $html .= '<td style="padding: 10px 12px; vertical-align: top; text-align: center;">' . (int)$qty . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        return $html;
    }
}

