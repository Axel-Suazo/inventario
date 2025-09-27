<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería San Francisco</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        /* Estilos personalizados */
            .header {
            background-color: rgb(176, 17, 17); /* rojo elegante */
            color: rgb(5, 5, 5);
            text-align: center;
            padding: 20px 15px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: white;
        }

        .header img {
            max-height: 100px; /* Tamaño reducido del logo */
            width: auto;
            display: block;
            margin: 0 auto 10px;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }
        .nav-buttons a {
            text-decoration: none;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }
        .btn-inventario { background-color: #28A745; }
        .btn-facturacion { background-color: #17A2B8; }
        .btn-reportes { background-color: #FFC107; color: #333; }
        .nav-buttons a:hover {
            opacity: 0.8;
        }
        .footer {
            margin-top: 20px;
            padding: 15px;
            background-color: #343A40;
            color: white;
            text-align: center;
            border-radius: 0 0 10px 10px;
            font-size: 14px;
        }
        .confirmar-venta-btn {
    background: linear-gradient(to right, #38a169, #2f855a);
    color: white;
    font-weight: bold;
    padding: 10px 20px;
    border: 3px solid #22543d;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    position: relative;
}

.confirmar-venta-btn:hover {
    background: linear-gradient(to right, #2f855a, #22543d);
    transform: scale(1.02);
}

.confirmar-venta-btn:disabled {
    background-color: #ccc;
    cursor: not-allowed;
    opacity: 0.7;
}

.loading-overlay {
    position: absolute;
    inset: 0;
    background-color: rgba(56, 161, 105, 0.85);
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    color: black;
    border-radius: 10px;
}
/* Animación opcional para que entre suavecito */
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fade-in {
  animation: fade-in 0.2s ease-out;
}
<style>
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>




    </style>
</head>
<body class="bg-gray-100 p-6">

    <!-- Contenedor principal -->
    <div class="container mx-auto max-w-4xl bg-white shadow-lg rounded-lg">
        
        <!-- Encabezado con logo y nombre -->
        <div class="header">
            <img src="{{ asset('storage/logo.jpg') }}" alt="Logo Ferretería">

            <h1 class="text-2xl font-bold">Ferretería San Francisco</h1>
        </div>

      
        </div>

        <!-- Sección de Inventario -->
        <div class="p-6">
            @livewire('inventory')
        </div>

        <!-- Pie de página -->
        <div class="footer">
            <p>&copy; 2025 Ferretería San Francisco - Todos los derechos reservados</p>
            <p>📞 Contacto: +504 9785-1601 - 3161-8586 | ✉️ ferreteriasanfrancisco@gmail.com</p>
        </div>
    </div>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
