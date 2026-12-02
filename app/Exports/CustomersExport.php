<?php

namespace App\Exports;

use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CustomersExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithTitle,
    WithEvents
{
    protected $request;
    protected $admin;
    protected Collection $productNames;

    public function __construct($request = null, $admin = null)
    {
        $this->request = $request;
        $this->admin = $admin;
        $this->productNames = collect();
    }

    public function collection()
    {
        $query = User::visibleToAdmin($this->admin)->with([
            'applications',
        ]);

        if ($this->request) {
            $search = is_array($this->request->search)
                ? ($this->request->search['value'] ?? null)
                : $this->request->search;

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'like', '%' . $search . '%')
                        ->orWhere('users.username', 'like', '%' . $search . '%')
                        ->orWhere('users.email', 'like', '%' . $search . '%')
                        ->orWhere('users.phoneno', 'like', '%' . $search . '%')
                        ->orWhere('users.company', 'like', '%' . $search . '%')
                        ->orWhere('users.customerno', 'like', '%' . $search . '%')
                        ->orWhere('users.customer_id', 'like', '%' . $search . '%')
                        ->orWhereHas('addresses', function ($address) use ($search) {
                            $address->where('firstname', 'like', '%' . $search . '%')
                                ->orWhere('lastname', 'like', '%' . $search . '%')
                                ->orWhere(DB::raw("CONCAT(firstname, ' ', lastname)"), 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('orders', function ($order) use ($search) {
                            $order->where('orderno', 'like', '%' . $search . '%');
                        });
                });
            }

            if ($this->request->filled('status') && $this->request->status !== 'all') {
                $query->where('users.status', $this->request->status);
            }

            if ($this->request->filled('start_date')) {
                $query->whereDate('users.created_at', '>=', $this->request->start_date);
            }

            if ($this->request->filled('end_date')) {
                $query->whereDate('users.created_at', '<=', $this->request->end_date);
            }
        }

        $users = $query->orderBy('users.id', 'desc')->get();

        $productIds = $users->flatMap(function ($user) {
            return collect([$user->target_product, $user->products_sold])->flatMap(function ($storedProducts) {
                $products = json_decode((string) $storedProducts, true);

                return is_array($products)
                    ? array_filter($products, function ($productId) {
                        return ctype_digit((string) $productId);
                    })
                    : [];
            });
        })->unique()->values();

        $this->productNames = $productIds->isNotEmpty()
            ? Product::whereIn('id', $productIds)->pluck('productname', 'id')
            : collect();

        return $users;
    }

    public function headings(): array
    {
        return [
            'Customer',
            'Name',
            'Parent',
            'Industry',
            'Segment',
            'City',
            'Prov',
            'Lead',
            'Last Invoice',
            'Products Sold',
            'Quotes',
            'Last Comm',
            'Target Product',
            'Plan / Notes',
        ];
    }

    public function map($user): array
    {
        $hasCustomerNo = $user->customerno !== null && trim((string) $user->customerno) !== '';
        $displayName = $hasCustomerNo
            ? ($user->company ?: '')
            : ($user->company ?: ($user->name ?: ($user->username ?: '')));

        $industry = $user->applications
            ? $user->applications->pluck('applicationname')->filter()->implode(', ')
            : '';

        return [
            $user->username ?: '',
            $displayName,
            $user->parent_name ?: '',
            $industry,
            $user->segment ?: '',
            $user->city ?: '',
            $user->province ?: '',
            $user->spire_salesperson ?: '',
            $user->spire_last_invoice ? Carbon::parse($user->spire_last_invoice)->format('Y-m-d') : '',
            $this->formatProducts($user->products_sold),
            '',
            '',
            $this->formatProducts($user->target_product),
            $user->plan_notes ?: '',
        ];
    }

    protected function formatProducts($storedValue): string
    {
        if ($storedValue === null || $storedValue === '') {
            return '';
        }

        $products = json_decode((string) $storedValue, true);
        if (!is_array($products)) {
            return (string) $storedValue;
        }

        return collect($products)->map(function ($product) {
            $product = (string) $product;

            return ctype_digit($product)
                ? ($this->productNames[(int) $product] ?? null)
                : $product;
        })->filter()->unique()->implode(', ');
    }

    public function title(): string
    {
        return 'Customers';
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getRowDimension(1)->setRowHeight(28);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '107C41'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->freezePane('A2');
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();
                $sheet->setAutoFilter("A1:{$highestColumn}{$highestRow}");
            },
        ];
    }
}
