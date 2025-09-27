<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>📅 Cierre de Caja - {{ now()->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
            color: #333;
        }
        h1 {
            color: #111827;
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .total-dia {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: #065f46;
            font-weight: bold;
        }
        .venta {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .venta p {
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
        }
        .no-ventas {
            color: #9ca3af;
            font-style: italic;
            margin-top: 40px;
        }
        .total-venta {
            text-align: right;
            margin-top: 10px;
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <a href="{{ route('cierre.pdf') }}"
           style="background-color: #10b981; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            📄 Descargar PDF
        </a>
    </div>

    <h1>📅 Cierre de Caja - {{ now()->format('d/m/Y') }}</h1>

    <div class="total-dia">
        Total Vendido Hoy: Lps {{ number_format($totalDelDia, 2) }}
    </div>

    @forelse ($ventas as $venta)
        <div class="venta">
            <p><strong>Cliente:</strong> {{ $venta->customer_name }}</p>
            <p><strong>RTN:</strong> {{ $venta->customer_rtn }}</p>
            <p><strong>Hora:</strong> {{ $venta->created_at->format('h:i A') }}</p>

            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($venta->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Lps {{ number_format($item->price, 2) }}</td>
                            <td>Lps {{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Total individual por venta -->
            <div class="total-venta">
                Total de esta venta: Lps {{ number_format($venta->items->sum('total'), 2) }}
            </div>
        </div>
    @empty
        <p class="no-ventas">No hay ventas hoy.</p>
    @endforelse

</body>
</html>
