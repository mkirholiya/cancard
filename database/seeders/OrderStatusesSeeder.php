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
            ['pending', 'Pending', 'warning', 1],
            ['received', 'Received', 'info', 2],
            ['under_review', 'Under review', 'info', 3],
            ['processing', 'Processing', 'primary', 4],
            ['shipped', 'Shipped', 'primary', 5],
            ['delivered', 'Delivered', 'success', 6],
            ['not_delivered', 'Not delivered', 'danger', 7],
            ['requested_return', 'Requested Return', 'warning', 8],
            ['returned', 'Returned', 'secondary', 9],
            ['refunded', 'Refunded', 'dark', 10],
            ['cancelled', 'Cancelled', 'danger', 11],
        ];

        foreach ($rows as [$code, $label, $badge, $sort]) {
            OrderStatus::updateOrCreate(
                ['code' => $code],
                [
                    'label' => $label,
                    'badge_color' => $badge,
                    'icon' => null,
                    'sort_order' => $sort,
                    'is_active' => true,
                ]
            );
        }
    }
}
