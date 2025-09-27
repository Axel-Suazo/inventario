<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
{
    return Product::select('name', 'price', 'stock')
                 ->orderBy('name', 'asc') // 🔠 orden alfabético
                 ->get();
}

    public function headings(): array
    {
        return ['Nombre', 'Precio', 'Stock'];
    }

    public function map($product): array
    {
        return [
            $product->name,
            $product->price,
            $product->stock,
        ];
    }
}
