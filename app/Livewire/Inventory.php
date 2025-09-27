<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\WithPagination; // ya lo tenés
use App\Models\Sale;
use App\Models\SaleItem;



class Inventory extends Component
{
    public $name, $price, $stock;
    public $editId, $editName, $editPrice, $editStock;
    public $isOpen = false, $confirmingDelete = false;
    public $deleteId;
    public $showAddForm = false;
    public $customerName = ''; // 🧑 Nombre del cliente (opcional)
    public $customerRtn = ''; // RTN o ID del cliente
    use WithPagination;

    public $cart = []; // ✅ Carrito

    public $sellId, $sellName, $sellPrice, $sellStock, $sellQuantity = 1, $sellTotal = 0;
    public $isSelling = false;

    public $paymentMethod = '';
    public $cardName, $cardNumber, $cardExpiry, $cardCVV;
    public $isPaying = false;
    public $showInvoice = false;
    public $searchTerm = '';
    public bool $showCartModal = false;
    public $page = 1;


public function updatingSearchTerm()
{
    $this->resetPage(); // 👈 Esto hace que la paginación vuelva a la página 1 al buscar
}


public function render()
{
    $query = Product::query();

    if (!empty(trim($this->searchTerm))) {
        $query->where('name', 'like', '%' . $this->searchTerm . '%');
    }

  $products = $query->orderBy('name')->paginate(10)->withQueryString();


    return view('livewire.inventory', [
        'products' => $products,
    ]);
}

    public function exportExcel()
    {
        return Excel::download(new ProductsExport, 'productos.xlsx');
        
    }
public function save()
{
    $this->validate([
        'name' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
    ]);

    Product::create([
        'name' => $this->name,
        'price' => $this->price,
        'stock' => $this->stock,
    ]);

    // 👇 Retroceder a la última página después de agregar
    $total = Product::count();
    $this->setPage(ceil($total / 10));


    $this->reset(['name', 'price', 'stock']);
    $this->showAddForm = false;
    session()->flash('message', '✅ Producto agregado con éxito.');
}

public function confirmCartSell()
{
    // ✅ Validar que el carrito no esté vacío
    if (empty($this->cart)) {
        session()->flash('message', '❌ El carrito está vacío. Agrega productos antes de pagar.');
        return;
    }

    // ❌ Ya no descontamos stock aquí
    // ❌ Ya no vaciamos el carrito aquí

    // ✅ Solo mostramos el modal de pago
    $this->isPaying = true;
}


    public function edit($id)
    {
        $product = Product::find($id);
        if ($product) {
            $this->editId = $product->id;
            $this->editName = $product->name;
            $this->editPrice = $product->price;
            $this->editStock = $product->stock;
            $this->isOpen = true;
        }
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->reset(['editId', 'editName', 'editPrice', 'editStock']);
    }

    public function updateProduct()
    {
        $this->validate([
            'editName' => 'required|string',
            'editPrice' => 'required|numeric|min:0',
            'editStock' => 'required|integer|min:0',
        ]);

        $product = Product::find($this->editId);
        if ($product) {
            $product->update([
                'name' => $this->editName,
                'price' => $this->editPrice,
                'stock' => $this->editStock,
            ]);
        }

        $this->closeModal();
        session()->flash('message', '✅ Producto actualizado exitosamente.');
    }

    public function sell($id)
    {
          $this->reset(['sellId', 'sellName', 'sellPrice', 'sellStock', 'sellQuantity', 'sellTotal']); // limpia anterior

        $product = Product::find($id);
        if ($product) {
            $this->sellId = $product->id;
            $this->sellName = $product->name;
            $this->sellPrice = $product->price;
            $this->sellStock = $product->stock;
            $this->sellQuantity = 1;
            $this->sellTotal = $product->price;
            $this->isSelling = true;
        }
    }

    public function updateTotal()
    {
        $this->sellTotal = $this->sellPrice * $this->sellQuantity;
    }

    public function closeSellModal()
    {
        $this->isSelling = false;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    public function closeConfirm()
    {
        $this->confirmingDelete = false;
        $this->deleteId = null;
    }

    public function deleteProduct()
    {
        $product = Product::find($this->deleteId);
        if ($product) {
            $product->delete();
            session()->flash('message', '✅ Producto eliminado con éxito.');
        }

        $this->closeConfirm();
    }

    public function confirmSell()
    {
        // En lugar de vender directamente, lo agregamos al carrito
        $product = Product::find($this->sellId);
        if ($product && $product->stock >= $this->sellQuantity) {
            $total = $product->price * $this->sellQuantity;

            $this->cart[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $this->sellQuantity,
                'total' => $total,
            ];

            $this->isSelling = false;
            session()->flash('message', '✅ Producto agregado al carrito.');
        } else {
            session()->flash('message', '❌ No hay suficiente stock.');
        }
    }

    protected $listeners = [
    'deleteCartItemConfirmed' => 'removeFromCart',
];
  


public function removeFromCart($id)
{
    $this->cart = array_values(array_filter($this->cart, function ($item) use ($id) {
        return $item['id'] != $id;
    }));
}

    public function getCartTotalProperty()
    {
        return collect($this->cart)->sum('total');
    }



    public function updatedPaymentMethod($value)
    {
        if ($value === 'card') {
            $this->cardName = '';
            $this->cardNumber = '';
            $this->cardExpiry = '';
            $this->cardCVV = '';
        }
        $this->dispatch('refreshComponent');
    }

    public function closePaymentModal()
    {
        $this->isPaying = false;
        $this->paymentMethod = '';
    }

public function processPayment()
{
    // ⚠️ Validación adicional: evitar facturas vacías
    if (empty($this->cart)) {
        session()->flash('message', '❌ El carrito está vacío. Agrega productos antes de pagar.');
        return;
    }

    if ($this->paymentMethod == '') {
        session()->flash('message', '❌ Por favor seleccione un método de pago.');
        return;
    }

    if ($this->paymentMethod == 'card') {
        if (!$this->cardName || !$this->cardNumber || !$this->cardExpiry || !$this->cardCVV) {
            session()->flash('message', '❌ Todos los campos de la tarjeta son obligatorios.');
            return;
        }

        session()->flash('message', '✅ Pago con tarjeta realizado correctamente.');
    } else {
        session()->flash('message', '✅ Compra registrada, Efectuar pago ahora.');
    }

    $this->validate([
        'customerName' => 'nullable|string|max:100',
    ]);

    // ✅ NUEVO: Generar número consecutivo de factura
    $lastSale = \App\Models\Sale::orderByDesc('id')->first();
    $nextNumber = $lastSale ? $lastSale->id + 1 : 1;
    $invoiceNumber = 'FAC-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

    $data = [
        'invoiceNumber' => $invoiceNumber,
        'cart' => $this->cart,
        'paymentMethod' => $this->paymentMethod,
        'total' => $this->cartTotal,
        'customerName' => $this->customerName,
        'customerRtn' => $this->customerRtn,
    ];

    $pdf = Pdf::loadView('livewire.invoice', $data);

    foreach ($this->cart as $item) {
        $product = Product::find($item['id']);
        if ($product && $product->stock >= $item['quantity']) {
            $product->stock -= $item['quantity'];
            $product->save();
        }
    }

    $sale = \App\Models\Sale::create([
        'customer_name' => $this->customerName,
        'customer_rtn' => $this->customerRtn,
        'total' => $this->cartTotal,
        'payment_method' => $this->paymentMethod,
    ]);

    foreach ($this->cart as $item) {
        $sale->items()->create([
            'product_name' => $item['name'],
            'quantity' => $item['quantity'],
            'price' => $item['price'],
            'total' => $item['total'],
        ]);
    }

    $this->cart = [];
    $this->customerName = '';
    $this->isPaying = false;

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->stream();
    }, 'factura_' . $invoiceNumber . '.pdf');
}



public function generateInvoice()
{
    $lastSale = \App\Models\Sale::orderByDesc('id')->first();
    $nextNumber = $lastSale ? $lastSale->id + 1 : 1;
    $invoiceNumber = 'FAC-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

    $data = [
        'invoiceNumber' => $invoiceNumber,
        'cart' => $this->cart,
        'paymentMethod' => $this->paymentMethod,
        'total' => $this->cartTotal,
        'customerName' => $this->customerName,
        'customerRtn' => $this->customerRtn,
    ];

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('livewire.invoice', $data);

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->stream();
    }, 'factura_' . $invoiceNumber . '.pdf');
}

}


