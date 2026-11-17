<?php

namespace App\Exports;

use App\Models\Quote;
use App\Models\Productoptions;
use App\Services\ProductAccessoryService;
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

class QuotesExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithTitle,
    WithEvents
{
    protected $request;
    protected $optionNamesCache = [];

    public function __construct($request = null)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Quote::with(['quoteItems.product']);

        if ($this->request) {
            $req = $this->request;

            // Search filter
            $search = is_array($req->search) ? ($req->search['value'] ?? null) : $req->search;
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('quoteno', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('company_name', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%')
                      ->orWhere(DB::raw("CONCAT(COALESCE(firstname,''), ' ', COALESCE(lastname,''))"), 'like', '%' . $search . '%');
                });
            }

            // Status filter
            if (!empty($req->status) && $req->status !== 'all') {
                $query->where('status', $req->status);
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
            'Quote No',
            'Date',
            'Customer Name',
            'Company Name',
            'Email',
            'Phone',
            'Status',
            'Products / Items',
            'Customer Message',
        ];
    }

    /**
     * @param Quote $quote
     */
    public function map($quote): array
    {
        $customerName = trim(($quote->firstname ?? '') . ' ' . ($quote->lastname ?? ''));
        if ($customerName === '') {
            $customerName = 'N/A';
        }

        $itemsList = [];
        if ($quote->quoteItems && $quote->quoteItems->count()) {
            foreach ($quote->quoteItems as $item) {
                $pName = optional($item->product)->productname ?: 'Item';
                $qty = $item->qty ?? 1;
                $opt = '';
                if ($item->optionid !== null && $item->optionid !== '') {
                    $optId = (int) $item->optionid;
                    if (!array_key_exists($optId, $this->optionNamesCache)) {
                        $optRow = Productoptions::find($optId);
                        $this->optionNamesCache[$optId] = $optRow ? $optRow->optionname : '';
                    }
                    if ($this->optionNamesCache[$optId] !== '') {
                        $opt = " [{$this->optionNamesCache[$optId]}]";
                    }
                }

                $accLabel = '';
                if (!empty($item->accessories_json) && (int) $item->productid > 0) {
                    $resolved = ProductAccessoryService::resolvePricing((int) $item->productid, $item->accessories_json);
                    $formatted = ProductAccessoryService::formatLinesForDisplay($resolved['lines']);
                    if ($formatted !== '') {
                        $accLabel = " ({$formatted})";
                    }
                }

                $itemsList[] = "{$pName}{$opt}{$accLabel} (x{$qty})";
            }
        }
        $itemsSummary = !empty($itemsList) ? implode("\n", $itemsList) : 'N/A';

        $quoteDate = $quote->created_at ? $quote->created_at->format('Y-m-d H:i:s') : 'N/A';

        return [
            $quote->quoteno ?: ('#' . $quote->id),
            $quoteDate,
            $customerName,
            $quote->company_name ?: 'N/A',
            $quote->email ?: 'N/A',
            $quote->phone ?: 'N/A',
            ucfirst($quote->status ?: 'pending'),
            $itemsSummary,
            $quote->message ?: '',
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
        return 'Quotes';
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

                // Vertical alignment to top for all cells
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                      ->getAlignment()
                      ->setVertical(Alignment::VERTICAL_TOP);

                if ($highestRow > 1) {
                    // Wrap text on Products / Items (H) and Customer Message (I)
                    $sheet->getStyle('H2:I' . $highestRow)
                          ->getAlignment()
                          ->setWrapText(true);
                }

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
