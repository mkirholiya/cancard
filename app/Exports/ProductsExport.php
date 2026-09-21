<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ProductsExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithColumnWidths, 
    WithColumnFormatting, 
    WithStyles, 
    WithTitle, 
    WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Product::with('category')->orderBy('id', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'id',
            'productname',
            'slug',
            'sku',
            'category',
            'price',
            'discountprice',
            'stock_quantity',
            'status',
            'shortdescription',
            'longdescription',
            'brochure_available',
            'istopproduct',
            'sourcelink',
            'metatitle',
            'metakeywords',
            'metadescription',
            'created_at',
        ];
    }

    /**
     * @param Product $product
     */
    public function map($product): array
    {
        $brochures = [];
        if (!empty($product->englishbrochure)) {
            $brochures[] = 'english';
        }
        if (!empty($product->frenchbrochure)) {
            $brochures[] = 'french';
        }
        $brochureAvailable = implode(',', $brochures);

        $sku = $product->productsku ?? '';
        $categoryName = $product->category ? $product->category->name : '';
        $statusText = $product->status == 1 ? 'Active' : 'Inactive';

        // Clean HTML tags and decode HTML entities from descriptions
        $shortDesc = trim(strip_tags(html_entity_decode($product->shortdescription ?? '', ENT_QUOTES, 'UTF-8')));
        $longDesc = trim(strip_tags(html_entity_decode($product->longdescription ?? '', ENT_QUOTES, 'UTF-8')));

        return [
            $product->id,
            $product->productname,
            $product->slug,
            $sku,
            $categoryName,
            $product->price,
            $product->discountprice,
            $product->stock_quantity ?? 'N/A',
            $statusText,
            $shortDesc,
            $longDesc,
            $brochureAvailable,
            $product->istopproduct ? 'Yes' : 'No',
            $product->sourcelink,
            $product->metatitle,
            $product->metakeywords,
            $product->metadescription,
            $product->created_at ? $product->created_at->format('Y-m-d H:i:s') : '',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT, // sku
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10, // id
            'B' => 35, // productname
            'C' => 30, // slug
            'D' => 18, // sku
            'E' => 25, // category
            'F' => 12, // price
            'G' => 15, // discountprice
            'H' => 15, // stock_quantity
            'I' => 12, // status
            'J' => 40, // shortdescription
            'K' => 50, // longdescription
            'L' => 20, // brochure_available
            'M' => 15, // istopproduct
            'N' => 35, // sourcelink
            'O' => 30, // metatitle
            'P' => 30, // metakeywords
            'Q' => 40, // metadescription
            'R' => 20, // created_at
        ];
    }

    public function title(): string
    {
        return 'Products';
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
                    'startColor' => ['rgb' => '2A3042'],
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
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                // Freeze top row
                $sheet->freezePane('A2');

                // Enable AutoFilter
                $sheet->setAutoFilter("A1:{$highestColumn}{$highestRow}");

                // Center align specific columns
                $sheet->getStyle("A2:A{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D2:D{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("I2:I{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("M2:M{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}
