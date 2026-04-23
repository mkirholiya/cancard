<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\DB;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $categorylist;

    public function __construct()
    {
        $categories = DB::table('categories')->get();
        $this->categorylist = [];
        foreach ($categories as $category) {
            $this->categorylist[$category->id] = $category->name;
        }
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Product::all();
    }

    public function headings(): array
    {
        return [
            'id',
            'productname',
            'slug',
            'brouchure_availale',
            'productsku',
            'category',
            'price',
            'discountprice',
            'shortdescription',
            'longdescription',
            'istopproduct',
            'sourcelink',
            'status',
            'metatitle',
            'metakeywords',
            'metadescription'
        ];
    }

    /**
    * @var Product $product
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

        return [
            $product->id,
            $product->productname,
            $product->slug,
            $brochureAvailable,
            $product->productsku,
            ($product->catids != '' && isset($this->categorylist[$product->catids])) ? $this->categorylist[$product->catids] : '',
            $product->price,
            $product->discountprice,
            $product->shortdescription,
            $product->longdescription,
            $product->istopproduct,
            $product->sourcelink,
            $product->status,
            $product->metatitle,
            $product->metakeywords,
            $product->metadescription,
        ];
    }
}
