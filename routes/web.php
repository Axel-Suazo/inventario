<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CajaController;
use App\Exports\LowStockExport;
use Maatwebsite\Excel\Facades\Excel;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/cierre-caja', [CajaController::class, 'index'])->name('cierre.caja');
Route::get('/cierre-caja/pdf', [CajaController::class, 'descargarPDF'])->name('cierre.pdf');
Route::get('/exportar-stock-bajo', function () {
    return Excel::download(new LowStockExport, 'productos_stock_bajo.xlsx');
})->name('exportar.stock.bajo');


