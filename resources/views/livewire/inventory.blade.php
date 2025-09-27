<div>
    <div class="max-w-6xl mx-auto p-6 bg-white shadow-md rounded-lg">
        
        <!-- Mensajes de Éxito -->
        @if (session()->has('message'))
            <div class="bg-green-500 text-white p-3 rounded mb-4 text-center fixed top-5 left-1/2 transform -translate-x-1/2 z-50">
                {{ session('message') }}
            </div>
        @endif

        <!-- Formulario de Agregar Producto -->
       <!-- Botón para mostrar/ocultar el formulario -->
 
<button wire:click="$toggle('showAddForm')"
    style="
        cursor: pointer;
        margin-bottom: 12px;
        padding: 10px 20px;
        background: linear-gradient(to right, #14b8a6, #0d9488); /* verde azulado */
        color: white;
        font-weight: bold;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    ">
    ➕ Agregar Nuevo Producto
</button>



    <!-- Formulario de Agregar Producto (oculto por defecto) -->
    @if($showAddForm)
        <div class="mb-4 bg-gray-100 p-4 rounded shadow">
            <h2 class="text-lg font-bold text-gray-700 mb-2">📦 Nuevo Producto</h2>
            <input type="text" wire:model="name" placeholder="Nombre del producto" class="border p-2 rounded w-full mb-2">
            <input type="number" wire:model="price" placeholder="Precio" class="border p-2 rounded w-full mb-2">
            <input type="number" wire:model="stock" placeholder="Stock" class="border p-2 rounded w-full mb-2">
            <button wire:click="save" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">Agregar</button>
        </div>
    @endif
 <div class="mb-4 flex justify-center">
    <div style="
        position: relative;
        width: 50%;
        max-width: 400px;
    ">
        <span style="
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 18px;
        ">🔍</span>

        <input
            type="text"
            wire:model.lazy="searchTerm"
            placeholder="Buscar producto"
            style="
                padding: 10px 12px 10px 40px;
                width: 100%;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                font-size: 16px;
                outline: none;
                transition: all 0.3s ease;
            "
            onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.2)'"
            onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.05)'"
        />
    </div>
</div>


<!-- 🔽 Botones de exportación -->
<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px; margin-bottom: 15px;">
    
    <!-- Botón Exportar Productos a Excel -->
<button wire:click="exportExcel"
    style="cursor: pointer; background-color: orange; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;"
    class="hover:bg-pink-600 text-white px-4 py-2 rounded font-bold">
    📦 Exportar Productos a Excel
</button>

    <a href="{{ route('exportar.stock.bajo') }}"
       style="background-color: #6b21a8; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
        📉 Exportar Stock Bajo
    </a>
</div>

<div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
  <a href="{{ route('cierre.caja') }}" target="_blank"
     style="
        display: inline-flex;
        align-items: center;
        background-color: #15363c;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: background-color 0.3s ease;
     "
     onmouseover="this.style.backgroundColor='#1e40af'"
     onmouseout="this.style.backgroundColor='#2563eb'"
  >
    📅 Ver Cierre de Caja
  </a>
</div>




        <!-- Tabla de Productos -->
      <table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">Nombre</th>
            <th class="border px-4 py-2">Precio</th>
            <th class="border px-4 py-2">Stock</th>
            <th class="border px-4 py-2">Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td class="border px-4 py-2">{{ $product->name }}</td>
            <td class="border px-4 py-2">Lps {{ number_format($product->price, 2) }}</td>
            <td class="border px-4 py-2">
                {{ $product->stock }}
                @if($product->stock <= 10)
                    <span class="text-red-500 font-bold">⚠️ Stock bajo</span>
                @endif
            </td>
    <td class="border px-4 py-2">
    <div style="display: flex; gap: 6px; flex-wrap: wrap; justify-content: center;">
        <button wire:click="sell({{ $product->id }})"
            style="cursor: pointer;"
            class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded">
            Vender Producto
        </button>

        <button wire:click="edit({{ $product->id }})"
            style="cursor: pointer;"
            class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded">
            Editar Producto
        </button>

        <button wire:click="confirmDelete({{ $product->id }})"
            style="cursor: pointer;"
            class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded">
            Eliminar Producto
        </button>
    </div>
</td>


        </tr>
        @endforeach
    </tbody>
</table>


        @if($products->hasPages())
    <div style="margin-top: 20px; text-align: center;">
        {{ $products->links() }}
    </div>
@endif

       <!-- 🛒 Carrito de Compras -->
@if(is_array($cart) && count($cart) > 0)
<div class="mt-6 bg-gray-100 p-4 rounded shadow">
    <h2 class="text-lg font-bold mb-2 text-gray-700">🛒 Carrito de Compras</h2>
    <table class="w-full text-sm border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-2 py-1">Producto</th>
                <th class="border px-2 py-1">Cantidad</th>
                <th class="border px-2 py-1">Precio</th>
                <th class="border px-2 py-1">Total</th>
                <th class="border px-2 py-1">Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $item)
            <tr>
                <td class="border px-2 py-1">{{ $item['name'] }}</td>
                <td class="border px-2 py-1">{{ $item['quantity'] }}</td>
                <td class="border px-2 py-1">Lps {{ number_format($item['price'], 2) }}</td>
                <td class="border px-2 py-1 font-semibold text-green-700">Lps {{ number_format($item['total'], 2) }}</td>
                <td class="border px-2 py-1">
                <button onclick="confirmDeleteCartItem({{ $item['id'] }})" class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded">Eliminar</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    


   <div class="text-right mt-4">
    <p class="font-bold text-xl text-green-700">Total a Pagar: Lps {{ number_format($this->cartTotal, 2) }}</p>
</div>

<div class="flex justify-end mt-4" style="position: relative;">
    <button wire:click="confirmCartSell" wire:loading.attr="disabled" class="confirmar-venta-btn">
        <span wire:loading.remove>✅ Confirmar Venta Múltiple</span>
        
    </button>
</div>

@endif

        <!-- Modal de Venta -->
        @if($isSelling)
<!-- Overlay: fondo oscurecido -->
<div style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
">
    <!-- Modal -->
    <div style="
        background-color: #f8f9fa;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 600px;
        font-size: 14px;
        animation: fadeIn 0.3s ease-in-out;
    ">
        <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 16px; color: #374151; text-align: center;">
            🛒 Vender Producto
        </h2>

        <table style="width: 100%; margin-bottom: 20px;">
            <tbody>
                <tr>
                    <td style="padding: 10px 12px; font-weight: 600; color: #374151;">📦 Producto:</td>
                    <td style="padding: 10px 12px; color: #111827;">{{ $sellName }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; font-weight: 600; color: #374151;">💰 Precio:</td>
                    <td style="padding: 10px 12px;">Lps {{ number_format($sellPrice, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; font-weight: 600; color: #374151;">📦 Stock Disponible:</td>
                    <td style="padding: 10px 12px;">{{ $sellStock }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; font-weight: 600; color: #374151;">🔢 Cantidad:</td>
                    <td style="padding: 10px 12px;">
                        <input type="number" wire:model="sellQuantity" min="1" max="{{ $sellStock }}"
                            wire:change="updateTotal"
                            style="border: 1px solid #ccc; border-radius: 6px; padding: 6px 10px; width: 70px; text-align: center;">
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; font-weight: 600; color: #16a34a;">💵 Total:</td>
                    <td style="padding: 10px 12px; color: #16a34a; font-weight: bold;">
                        Lps {{ number_format($sellTotal, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="display: flex; justify-content: center; gap: 16px; margin-top: 20px;">
            <button wire:click="confirmSell"
                style="background-color: #28a745; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: bold; transition: background-color 0.2s;">
                ✅ Confirmar Venta
            </button>
            <button wire:click="closeSellModal"
                style="background-color: #007bff; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: bold; transition: background-color 0.2s;">
                ❌ Cancelar
            </button>
        </div>
    </div>
</div>
@endif

        <!-- Modal de Pago -->
@if($isPaying)
<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-1/3 text-center">
        <h2 class="text-xl font-bold mb-4 text-gray-700">💳 Seleccione el método de pago</h2>

        <!-- Nombre del Cliente (opcional) -->
        <input type="text" wire:model.defer="customerName" placeholder="Nombre del Cliente (opcional)" class="border p-2 rounded w-full mb-2">
        <input type="text" wire:model.defer="customerRtn" placeholder="RTN o ID (opcional)" class="border p-2 rounded w-full mb-2">


        <select wire:model="paymentMethod" class="border p-2 rounded w-full mb-2">
            <option value="" disabled selected>🔽 Seleccione un método de pago</option>
            <option value="cash">💵 Pago en Efectivo</option>
           
        </select>

        @if($paymentMethod === 'card')
            <input type="text" wire:model.defer="cardName" placeholder="Nombre en la Tarjeta" class="border p-2 rounded w-full mb-2">
            <input type="text" wire:model.defer="cardNumber" placeholder="Número de Tarjeta" class="border p-2 rounded w-full mb-2">
            <input type="text" wire:model.defer="cardExpiry" placeholder="Fecha de Vencimiento (MM/AA)" class="border p-2 rounded w-full mb-2">
            <input type="text" wire:model.defer="cardCVV" placeholder="CVV" class="border p-2 rounded w-full mb-2">
        @endif

        <div class="flex justify-center gap-4 mt-4">
            <button wire:click="processPayment" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">✅ Confirmar Pago</button>
            <button wire:click="closePaymentModal" class="bg-blue-500 hover:bg-red-700 text-white px-4 py-2 rounded">❌ Cancelar</button>
        </div>
    </div>
</div>
@endif
 </div>

        @if($isOpen)
    <div style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    ">
        <div style="
            background-color: white;
            padding: 24px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        ">
            <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 16px; text-align: center;">✏️ Editar Producto</h2>

            <input type="text" wire:model="editName" placeholder="Nombre" style="margin-bottom: 12px; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            <input type="number" wire:model="editPrice" placeholder="Precio" style="margin-bottom: 12px; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            <input type="number" wire:model="editStock" placeholder="Stock" style="margin-bottom: 20px; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">

            <div style="display: flex; justify-content: center; gap: 12px;">
                 <button wire:click="updateProduct" style="background-color: orange; color: white; padding: 10px 20px; border-radius: 6px; border: none;">💾 Guardar</button>
                <button wire:click="closeModal" style="background-color: #0f86db; color: white; padding: 10px 20px; border-radius: 6px; border: none;">❌ Cancelar</button>
               
            </div>
        </div>
    </div>
@endif


       @if($confirmingDelete)
    <div style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    ">
        <div style="
            background-color: white;
            padding: 24px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        ">
            <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 16px; color: red; text-align: center;">⚠️ ¿Eliminar Producto?</h2>
            <p style="text-align: center; margin-bottom: 20px;">Esta acción no se puede deshacer.</p>

            <div style="display: flex; justify-content: center; gap: 12px;">
                <button wire:click="deleteProduct" style="background-color: #0fa582; color: white; padding: 10px 20px; border-radius: 6px; border: none;">🗑️ Eliminar</button>
                <button wire:click="closeConfirm" style="background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 6px; border: none;">❌ Cancelar</button>
                
            </div>
        </div>
    </div>
@endif


    <script>
        document.addEventListener("livewire:load", function () {
            Livewire.on('refreshComponent', () => {
                console.log("Componente actualizado");
            });
        });
    </script>
    <script>
    function confirmDeleteCartItem(id) {
        if (confirm("⚠️ ¿Seguro que querés eliminar este producto del carrito?")) {
            @this.call('removeFromCart', id);
        }
    }
</script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</div>
