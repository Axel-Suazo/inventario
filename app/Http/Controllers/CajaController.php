<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class CajaController extends Controller
{
    public function index()
    {
        // Trae todas las ventas hechas HOY y sus items
        $ventas = Sale::whereDate('created_at', now()->toDateString())
                        ->with('items')
                        ->latest()
                        ->get();

        $totalDelDia = $ventas->sum('total');

        return view('caja.index', compact('ventas', 'totalDelDia'));
    }

    
    public function descargarPDF()
    {
        $ventas = Sale::whereDate('created_at', now()->toDateString())
                        ->with('items')
                        ->latest()
                        ->get();

        $totalDelDia = $ventas->sum('total');

        $pdf = Pdf::loadView('caja.pdf', compact('ventas', 'totalDelDia'));

        return $pdf->download('cierre_caja_' . now()->format('Ymd') . '.pdf');
    }
    }

