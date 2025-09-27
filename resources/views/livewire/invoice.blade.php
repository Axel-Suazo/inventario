<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura - Ferretería San Francisco</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 0; padding: 0; }
        .container { width: 90%; margin: auto; padding: 20px; border: 2px solid #000; }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { width: 100px; height: auto; }
        .title { font-size: 22px; font-weight: bold; }
        .info { margin-bottom: 20px; text-align: left; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #000; padding: 10px; text-align: center; }
        .table th { background-color: #f4f4f4; font-weight: bold; }
        .total { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; padding-right: 20px; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; }
    </style>
</head>
<body>

    <div class="container">
        <!-- Encabezado con Logo y Nombre de la Ferretería -->
        <div class="header">
            <img src="{{ public_path('images/logo.jpg') }}" class="logo" alt="Logo Ferretería">
            <h1 class="title">Ferretería San Francisco</h1>
            <p>Dirección: La paz</p>
            <p>Teléfono: +504 9785-1601 - 3161-8586</p>
            <p>Correo Electrónico: ferreteriasanfrancisco@gmail.com</p>
            <p>Horario de Atención: Lunes a sabado 8:00 AM - 5:00 PM</p>
        </div>

        <!-- Información de la Factura -->
        <!-- Información de la Factura -->
        <div class="info">
            <p><strong> Fecha:</strong> {{ now()->format('d/m/Y') }}</p>
            <p><strong>Código de Factura:</strong> {{ $invoiceNumber ?? 'No definido' }}</p>
            <p><strong> Hora:</strong> {{ now()->format('h:i A') }}</p>
            <p><strong> Método de Pago:</strong> {{ $paymentMethod == 'card' ? 'Tarjeta de Crédito/Débito' : 'Efectivo' }}</p>

            @if(!empty($customerName))
                <p><strong> Cliente:</strong> {{ $customerName }}</p>
            @endif
            @if(!empty($customerRtn))
            <p><strong>RTN/ID:</strong> {{ $customerRtn }}</p>
            @endif
        </div>

        <!-- Detalles de la Compra -->
        <table class="table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Lps {{ number_format($item['price'], 2) }}</td>
                        <td>Lps {{ number_format($item['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total a Pagar -->
        <div class="total">
            <p>Total a Pagar: <strong>Lps {{ number_format($total, 2) }}</strong></p>
        </div>

        <!-- Pie de Página -->
        <div class="footer">
            <p>Gracias por su compra. ¡Esperamos verlo pronto!</p>
            <p>Factura generada automáticamente por el sistema de inventario.</p>
        </div>
    </div>

</body>
</html>
