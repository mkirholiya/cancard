<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class OrdersExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    ShouldAutoSize, 
    WithTitle, 
    WithEvents
{
    protected $request;

    public function __construct($request = null)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Order::with(['user', 'payment', 'order_items.product']);

        if ($this->request) {
            $req = $this->request;

            // Search filter
            $search = is_array($req->search) ? ($req->search['value'] ?? null) : $req->search;
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('orderno', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('companyname', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%')
                      ->orWhere(DB::raw('CONCAT(COALESCE(bfirstname,""), " ", COALESCE(blastname,""))'), 'like', '%' . $search . '%')
                      ->orWhere(DB::raw('CONCAT(COALESCE(sfirstname,""), " ", COALESCE(slastname,""))'), 'like', '%' . $search . '%')
                      ->orWhere('name', 'like', '%' . $search . '%')
                      ->orWhere('payment_type', 'like', '%' . $search . '%')
                      ->orWhere('stripe_status', 'like', '%' . $search . '%');
                });
            }

            // Order status filter
            if (!empty($req->status) && $req->status !== 'all') {
                $query->where('status', $req->status);
            }

            // Payment status filter
            if (!empty($req->payment_status) && $req->payment_status !== 'all') {
                $pStatus = $req->payment_status;
                if ($pStatus === 'succeeded') {
                    $query->where(function ($q) {
                        $q->where('stripe_status', 'succeeded')
                          ->orWhereHas('payment', function ($pq) {
                              $pq->where('stripe_status', 'succeeded')
                                ->orWhere('txn_status', 'succeeded');
                          });
                    });
                } elseif ($pStatus === 'failed') {
                    $query->where(function ($q) {
                        $q->whereIn('stripe_status', ['failed', 'payment_failed'])
                          ->orWhereHas('payment', function ($pq) {
                              $pq->whereIn('stripe_status', ['failed', 'payment_failed'])
                                ->orWhereIn('txn_status', ['failed', 'FAILED', 'payment_failed']);
                          });
                    });
                } elseif ($pStatus === 'pending') {
                    $query->where(function ($q) {
                        $q->whereNotIn('stripe_status', ['succeeded', 'failed', 'payment_failed'])
                          ->orWhereNull('stripe_status');
                    });
                }
            }

            // Date range filter
            if (!empty($req->start_date)) {
                $query->whereDate('created_at', '>=', $req->start_date);
            }
            if (!empty($req->end_date)) {
                $query->whereDate('created_at', '<=', $req->end_date);
            }
        }

        return $query->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Order No',
            'Date',
            'Customer Name',
            'Company',
            'Email',
            'Phone',
            'Order Status',
            'Payment Type',
            'Payment Status',
            'Currency',
            'Subtotal',
            'Tax',
            'Shipping',
            'Discount',
            'Total Amount',
            'Coupon Code',
            'Items Summary',
            'Billing Address',
            'Shipping Address',
            'Delivery Method',
            'Tracking No',
            'Order Notes',
        ];
    }

    /**
     * @param Order $order
     */
    public function map($order): array
    {
        // Customer Name
        $customerName = trim(($order->bfirstname ?? '') . ' ' . ($order->blastname ?? ''));
        if (empty($customerName)) {
            $customerName = $order->name ?: (optional($order->user)->name ?? 'N/A');
        }

        // Payment Status
        $paymentStatus = 'Pending';
        if ($order->stripe_status === 'succeeded' || optional($order->payment)->stripe_status === 'succeeded' || optional($order->payment)->txn_status === 'succeeded') {
            $paymentStatus = 'Paid';
        } elseif (in_array($order->stripe_status, ['failed', 'payment_failed']) || in_array(optional($order->payment)->stripe_status, ['failed', 'payment_failed'])) {
            $paymentStatus = 'Failed';
        }

        // Items Summary
        $itemsList = [];
        if ($order->order_items && $order->order_items->count()) {
            foreach ($order->order_items as $item) {
                $pName = $item->productname ?: (optional($item->product)->productname ?: 'Item');
                $qty = $item->qty ?? 1;
                $opt = $item->optionname ? " [{$item->optionname}]" : '';
                $itemsList[] = "{$pName}{$opt} (x{$qty})";
            }
        }
        $itemsSummary = !empty($itemsList) ? implode("\n", $itemsList) : 'N/A';

        // Addresses
        $billingParts = array_filter([
            $order->bstreetaddress1,
            $order->bstreetaddress2,
            $order->bcity,
            $order->bpostcode,
            $order->bcountry,
        ]);
        $billingAddress = !empty($billingParts) ? implode(', ', $billingParts) : 'N/A';

        $shippingParts = array_filter([
            $order->sstreetaddress1,
            $order->sstreetaddress2,
            $order->scity,
            $order->spostcode,
            $order->scountry,
        ]);
        $shippingAddress = !empty($shippingParts) ? implode(', ', $shippingParts) : 'N/A';

        // Date
        $orderDate = $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : ($order->order_date ?? 'N/A');

        return [
            $order->orderno ?: ('#' . $order->id),
            $orderDate,
            $customerName,
            $order->companyname ?: 'N/A',
            $order->email ?: 'N/A',
            $order->phone ?: 'N/A',
            ucfirst($order->status ?? 'pending'),
            $order->payment_type ?: 'N/A',
            $paymentStatus,
            strtoupper($order->currency ?: 'USD'),
            number_format((float)($order->subtotal ?? 0), 2, '.', ''),
            number_format((float)($order->tax ?? 0), 2, '.', ''),
            number_format((float)($order->shipping ?? 0), 2, '.', ''),
            number_format((float)($order->discountamount ?? 0), 2, '.', ''),
            number_format((float)($order->totalamount ?? 0), 2, '.', ''),
            $order->couponcode ?: 'None',
            $itemsSummary,
            $billingAddress,
            $shippingAddress,
            ucfirst($order->delivery_method ?: 'shipping'),
            $order->trackingno ?: 'N/A',
            $order->ordernotes ?: ($order->notes ?: ''),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0958A3'], // Cancard brand blue
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Orders';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Set header row height
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Enable wrap text on all cells
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                      ->getAlignment()
                      ->setVertical(Alignment::VERTICAL_TOP);

                // Wrap text specifically on Items Summary and Addresses
                $sheet->getStyle('Q2:S' . $highestRow)
                      ->getAlignment()
                      ->setWrapText(true);

                // Add thin light borders
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'E2E8F0'],
                        ],
                    ],
                ]);

                // Freeze header row
                $sheet->freezePane('A2');
            },
        ];
    }
}