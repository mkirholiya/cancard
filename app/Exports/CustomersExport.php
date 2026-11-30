<?php

namespace App\Exports;

use App\Models\User;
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

    public function __construct($request = null, $admin = null)
    {
        $this->request = $request;
        $this->admin = $admin;
    }

    public function collection()
    {
        $query = User::visibleToAdmin($this->admin)->with([
            'addresses.country',
            'addresses.province',
            'orders',
        ]);

        if ($this->request) {
            $search = is_array($this->request->search)
                ? ($this->request->search['value'] ?? null)
                : $this->request->search;

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'like', '%' . $search . '%')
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

        return $query->orderBy('users.id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Customer ID',
            'Customer Number',
            'Customer Name',
            'Company',
            'Email',
            'Phone',
            'Account Type',
            'Status',
            'Credit Status',
            'Country',
            'Province',
            'Address',
            'City',
            'Postal Code',
            'Last Order Number',
            'Last Order Date',
            'Last Order Amount',
            'Created At',
            'Last Login',
        ];
    }

    public function map($user): array
    {
        $address = $user->addresses
            ? $user->addresses->sortByDesc('is_default')->sortByDesc('id')->first()
            : null;

        $latestOrder = $user->orders
            ? $user->orders->sortByDesc('id')->first()
            : null;

        $status = [
            0 => 'Inactive',
            1 => 'Active',
            2 => 'Pending',
        ];

        $addressParts = $address ? array_filter([
            $address->address1,
            $address->address2,
        ]) : [];

        return [
            $user->customer_id ?: ('#' . $user->id),
            $user->customerno ?: 'N/A',
            $user->name ?: 'N/A',
            $user->company ?: 'N/A',
            $user->email ?: 'N/A',
            $user->phoneno ?: 'N/A',
            $user->account_type ?: 'N/A',
            $status[(int) $user->status] ?? 'Unknown',
            $user->isCreditApproved() ? 'Approved' : 'Not Approved',
            $address && $address->country ? ($address->country->name ?? 'N/A') : 'N/A',
            $address && $address->province ? ($address->province->name ?? 'N/A') : 'N/A',
            $addressParts ? implode(', ', $addressParts) : 'N/A',
            $address->city ?? 'N/A',
            $address->zipcode ?? 'N/A',
            $latestOrder->orderno ?? 'N/A',
            $latestOrder && $latestOrder->created_at ? $latestOrder->created_at->format('Y-m-d H:i:s') : 'N/A',
            $latestOrder ? number_format((float) $latestOrder->totalamount, 2, '.', '') : 'N/A',
            $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : 'N/A',
            $user->last_login ? $user->last_login->format('Y-m-d H:i:s') : 'N/A',
        ];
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
