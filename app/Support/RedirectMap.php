<?php

namespace App\Support;

class RedirectMap
{
    /**
     * Single source of truth for 301 permanent redirects [fromUrl => toUrl].
     *
     * @return array<string, string>
     */
    public static function get301Map(): array
    {
        return [
            '/news' => '/blog',
            '/rural-healthcare-transformation' => '/rural-healthcare-transformation-program',

            // Category Redirects
            '/category/bin-transfer' => '/category/bin-cart',
            '/category/lable-accessories' => '/category/label-accessories',
            '/category/pharmacy-automation' => '/category/pharmacy-counting-inventory',
            '/category/telehealth' => '/category/telemedicine-cart',
            '/category/pvc-cards-color-orange' => '/category/orange-pvc-cards',
            '/category/pvc-cards-color-red' => '/category/red-pvc-cards',

            // Product Redirects
            '/product/i-series-medical-cart-compact-4' => '/product/i-series-medical-cart-compact',
            '/product/i-series-medical-cart-compact-3' => '/product/i-series-medical-cart-compact',
            '/product/i-series-medical-cart-compact-2' => '/product/i-series-medical-cart-compact',
            '/product/m38e-registration-workstation-2' => '/product/m38e-registration-workstation',
            '/product/rt730i-thermal-transfer-desktop-printer-2' => '/product/rt730i-thermal-transfer-desktop-printer',
            '/product/newborn-tag-conf-id-ent-dt-1-1-2-core-white-ducks-500-per-case-2' => '/product/newborn-tag-conf-id-ent-dt-1-1-2-core-white-ducks-500-per-case',
            '/product/speedi-print-imprinter-wristband-vinyl-serialized-3pt-mother-infant-x-9-1-4-l-x-1-h-adult-6-1-2-l-x-3-4-h-infant-light-blue-300-per-box-2' => '/product/speedi-print-imprinter-wristband-vinyl-serialized-3pt-mother-infant-x-9-1-4-l-x-1-h-adult-6-1-2-l-x-3-4-h-infant-light-blue-300-per-box',
            '/product/tendercare-thermal-wristband-4pt-mother-father-baby-set-adhesive-closure-11-l-x-1-h-adult-8-l-x-7-8-h-infant-white-with-ducks-400-per-box-2' => '/product/tendercare-thermal-wristband-4pt-mother-father-baby-set-adhesive-closure-11-l-x-1-h-adult-8-l-x-7-8-h-infant-white-with-ducks-400-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-white-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-white-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-light-blue-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-light-blue-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-4' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-5' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-gray-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-gray-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-pink-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-pink-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-4' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-4' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box',
            '/product/sentry-bar-code-labelband-shield-wristband-poly-3-4-x-6-3-4-infant-pink-500-per-box-2' => '/product/sentry-bar-code-labelband-shield-wristband-poly-3-4-x-6-3-4-infant-pink-500-per-box',
            '/product/m38e-rx-medication-workstation-2' => '/product/m38e-rx-medication-workstation',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-4' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box-2' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box',
            '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box-3' => '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box',
            '/product/slimcart-documentation-cart-3' => '/product/slimcart-documentation-cart',
            '/product/slimcart-documentation-cart-2' => '/product/slimcart-documentation-cart',
            '/product/alert-labels-2' => '/product/alert-labels',
            '/product/alert-wristbands-2' => '/product/alert-wristbands',
            '/product/ident-alert-color-coded-wraps-2' => '/product/ident-alert-color-coded-wraps',
            '/product/alert-snaps-clasps-and-accessories-2' => '/product/alert-snaps-clasps-and-accessories',
        ];
    }

    /**
     * Get redirected slugs for a given URL prefix ('product' or 'category').
     *
     * @param string $prefix
     * @return array<string>
     */
    public static function getRedirectedSlugs(string $prefix): array
    {
        $slugs = [];
        $prefix = '/' . trim($prefix, '/') . '/';

        foreach (array_keys(self::get301Map()) as $fromUrl) {
            if (strpos($fromUrl, $prefix) === 0) {
                $slugs[] = substr($fromUrl, strlen($prefix));
            }
        }

        return $slugs;
    }

    /**
     * Get all redirected product slugs.
     *
     * @return array<string>
     */
    public static function getRedirectedProductSlugs(): array
    {
        return self::getRedirectedSlugs('product');
    }

    /**
     * Get all redirected category slugs.
     *
     * @return array<string>
     */
    public static function getRedirectedCategorySlugs(): array
    {
        return self::getRedirectedSlugs('category');
    }
}
