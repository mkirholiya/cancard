<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Seeder;

class OrderStatusesSeeder extends Seeder
{
    /**
     * Canonical order workflow statuses (code => [label, badge, sort]).
     */
    public function run(): void
    {
        $rows = [
            ['pending', 'Pending', 'warning', 'icon-bx-time-five', 1],
            ['received', 'Received', 'info', null, 2],
            ['under_review', 'Under review', 'primary', null, 3],
            ['processing', 'processing', 'success', 'icon-bx-loader-circle', 4],
            ['shipped', 'Shipped', 'primary', 'icon-bx-trip', 5],
            ['delivered', 'Delivered', 'success', 'icon-bx-package', 6],
            ['not_delivered', 'Not delivered', 'danger', 'icon-bx-package', 7],
            ['requested_return', 'Requested Return', 'warning', 'icon-bx-undo', 8],
            ['returned', 'Returned', 'secondary', 'icon-bx-undo', 9],
            ['refunded', 'Refunded', 'dark', 'icon-bx-revision', 10],
            ['cancelled', 'Cancelled', 'danger', 'icon-bx-x-circle', 11],
        ];

        foreach ($rows as [$code, $label, $badge, $icon, $sort]) {
            OrderStatus::updateOrCreate(
                ['code' => $code],
                [
                    'label' => $label,
                    'badge_color' => $badge,
                    'icon' => $icon,
                    'sort_order' => $sort,
                    'is_active' => true,
                ]
            );
        }
    }
}
