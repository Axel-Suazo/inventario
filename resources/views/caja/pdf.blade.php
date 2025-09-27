<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cierre de Caja</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { color: #1d4ed8; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .total-venta {
            font-weight: bold;
            margin: 0 0 15px 0;
        }
    </style>
</head>
<body>
    <h1>📅 Cierre de Caja - {{ now()->format('d/m/Y') }}</h1>
    <p><strong>Total Vendido Hoy:</strong> Lps {{ number_format($totalDelDia, 2) }}</p>

    @forelse ($ventas as $venta)
        <p><strong>Cliente:</strong> {{ $venta->customer_name ?? 'N/A' }}</p>
        <p><strong>RTN:</strong> {{ $venta->customer_rtn ?? 'N/A' }}</p>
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

        <p class="total-venta">Total de esta venta: Lps {{ number_format($venta->items->sum('total'), 2) }}</p>

        <hr style="border: none; border-top: 1px solid #ccc; margin: 15px 0;">
    @empty
        <p>No hay ventas hoy.</p>
    @endforelse
</body>
</html>
