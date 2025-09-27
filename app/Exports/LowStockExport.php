<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LowStockExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::where('stock', '<=', 10)
             ->orderBy('name', 'asc') // 🔠 ordenado alfabéticamente
             ->get(['name', 'price', 'stock']);

    }

    public function headings(): array
    {
        return ['Nombre', 'Precio', 'Stock'];
    }
}
