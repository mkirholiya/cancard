<?php

namespace App\Exports;

use App\Models\BrochureRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BrochureRequestsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return BrochureRequest::with('product')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Product Name',
            'User Name',
            'Email',
            'Contact No',
            'Company Name',
            'Language',
            'Requested At',
        ];
    }

    /**
    * @var BrochureRequest $request
    */
    public function map($request): array
    {
        return [
            $request->id,
            $request->product ? $request->product->productname : 'N/A',
            $request->name,
            $request->email,
            $request->contact_no,
            $request->company_name,
            strtoupper($request->lang),
            $request->created_at->format('m-d-Y H:i:s'),
        ];
    }
}
