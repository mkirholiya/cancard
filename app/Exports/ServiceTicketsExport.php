<?php

namespace App\Exports;

use App\Models\ServiceTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

class ServiceTicketsExport implements 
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
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin ? $admin->canManageAllServiceTickets() : false;

        $query = ServiceTicket::with(['assignedAdmin', 'responses', 'user']);

        if (!$isSuperAdmin && $admin) {
            $query->where('assigned_to', $admin->id);
        } elseif ($this->request && $this->request->filled('assigned_to')) {
            if ($this->request->assigned_to === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', $this->request->assigned_to);
            }
        }

        if ($this->request) {
            $req = $this->request;

            // Status filter
            if ($req->filled('status') && $req->status !== 'all') {
                $query->where('status', $req->status);
            }

            // Search filter
            $search = is_array($req->search) ? ($req->search['value'] ?? null) : $req->search;
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'like', "%{$search}%")
                      ->orWhere('reference_no', 'like', "%{$search}%")
                      ->orWhere('created_by', 'like', "%{$search}%")
                      ->orWhere('contact_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('ship_to', 'like', "%{$search}%")
                      ->orWhere('product_name', 'like', "%{$search}%")
                      ->orWhere('manufacture', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%")
                      ->orWhere('po_no', 'like', "%{$search}%")
                      ->orWhere('work_order_no', 'like', "%{$search}%")
                      ->orWhere('case_no', 'like', "%{$search}%")
                      ->orWhere('subject', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            // Date range filter
            if ($req->filled('start_date')) {
                $query->whereDate('created_at', '>=', $req->start_date);
            }
            if ($req->filled('end_date')) {
                $query->whereDate('created_at', '<=', $req->end_date);
            }
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Ticket #',
            'Age',
            'Customer No',
            'Created By',
            'Contact Person Name',
            'Contact Person Email Id',
            'Phone',
            'Company Name',
            'Location',
            'Ship to',
            'Tracking No',
            'Tracking Company',
            'Product Name',
            'Manufacturer',
            'Product Serial No',
            'P O No',
            'Work Order No',
            'Case No',
            'Subject',
            'Issue Description',
            'Status',
            'Assigned To',
            'Total Responses',
            'Date Created',
            'Last Updated',
        ];
    }

    /**
     * @param ServiceTicket $ticket
     */
    public function map($ticket): array
    {
        $assignedName = $ticket->assignedAdmin ? $ticket->assignedAdmin->name : 'Unassigned';
        $createdDate = $ticket->created_at ? $ticket->created_at->format('Y-m-d H:i:s') : 'N/A';
        $updatedDate = $ticket->updated_at ? $ticket->updated_at->format('Y-m-d H:i:s') : 'N/A';
        $responsesCount = $ticket->responses ? $ticket->responses->count() : 0;
        $createdBy = $ticket->created_by ?: (optional($ticket->user)->name ?? 'Customer');
        $location = $ticket->location ?: ($ticket->service_address ?: 'N/A');
        $ageText = $ticket->created_at 
            ? $ticket->created_at->diffForHumans() . "\n" . ($ticket->status ?: 'Open') 
            : 'N/A';

        return [
            $ticket->ticket_number,
            $ageText,
            $ticket->customer_no ?: ($ticket->reference_no ?: 'N/A'),
            $createdBy,
            $ticket->contact_name ?: 'N/A',
            $ticket->email ?: 'N/A',
            $ticket->phone ?: 'N/A',
            $ticket->company_name ?: 'N/A',
            $location,
            $ticket->ship_to ?: 'N/A',
            $ticket->tracking_no ?: 'N/A',
            $ticket->tracking_company ?: 'N/A',
            $ticket->product_name ?: 'N/A',
            $ticket->manufacture ?: 'N/A',
            $ticket->serial_number ?: 'N/A',
            $ticket->po_no ?: 'N/A',
            $ticket->work_order_no ?: 'N/A',
            $ticket->case_no ?: 'N/A',
            $ticket->subject ?: 'N/A',
            $ticket->description ?: '',
            $ticket->status ?: 'Open',
            $assignedName,
            $responsesCount,
            $createdDate,
            $updatedDate,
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
        return 'Service Tickets';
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

                // Set vertical alignment to top for all cells
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                      ->getAlignment()
                      ->setVertical(Alignment::VERTICAL_TOP);

                if ($highestRow > 1) {
                    // Wrap text on Age (column B), Location (column I), Ship to (column J), and Issue Description (column R)
                    $sheet->getStyle('B2:B' . $highestRow)
                          ->getAlignment()
                          ->setWrapText(true);

                    $sheet->getStyle('I2:J' . $highestRow)
                          ->getAlignment()
                          ->setWrapText(true);

                    $sheet->getStyle('R2:R' . $highestRow)
                          ->getAlignment()
                          ->setWrapText(true);

                    // Center align specific columns: Ticket # (A), Age (B), Reference No (C), Product Serial No (M), P O No (N), Work Order No (O), Case No (P), Status (S), Total Responses (U), Date Created (V), Last Updated (W)
                    $sheet->getStyle('A2:C' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('M2:P' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('S2:S' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('U2:W' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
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
