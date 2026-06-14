@extends('layouts.app')
@section('title', 'New Order')
@section('page-title', 'Create New Order')

@section('content')
<div class="row">
    {{-- Left Side: Menu Item Grid --}}
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header-brew">
                <span><i class="bi bi-cup-hot me-1 text-warning"></i> Menu Selection</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($menuItems as $item)
                        <div class="col-md-4 col-sm-6">
                            <div class="card h-100 border text-center p-2 shadow-sm item-card" 
                                 style="cursor: pointer; transition: 0.2s;"
                                 onclick="addItemToInvoice({{ $item->menu_item_id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, {{ $item->quantity_on_hand }})">
                                <div class="card-body p-1">
                                    <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                                    <small class="text-success d-block mb-2">${{ number_format($item->price, 2) }}</small>
                                    @if($item->quantity_on_hand > 0)
                                        <span class="badge bg-light text-dark border">Stock: {{ $item->quantity_on_hand }}</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Right Side: The Living Checkout Invoice --}}
    <div class="col-md-5">
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-receipt me-1"></i> Current Invoice</span>
                    <span class="badge bg-warning text-dark">Barista Process</span>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger p-2 small">{{ session('error') }}</div>
                    @endif

                    {{-- Customer & Meta Information Fields --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Customer (Optional)</label>
                            <select name="customer_id" class="form-select form-select-sm">
                                <option value="">Walk-in Customer</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->customer_id }}">{{ $c->first_name }} {{ $c->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Order Type</label>
                            <select name="order_type" class="form-select form-select-sm" required>
                                <option value="Dine-In">Dine-In</option>
                                <option value="Take-Out">Take-Out</option>
                                <option value="Delivery">Delivery</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Payment Method</label>
                            <select name="payment_method" class="form-select form-select-sm" required>
                                <option value="Cash">Cash</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25">

                    {{-- Dynamic Line Items List Table --}}
                    <div class="table-responsive" style="max-height: 250px;">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Item</th>
                                    <th width="80">Qty</th>
                                    <th class="text-end">Total</th>
                                    <th width="40"></th>
                                </tr>
                            </thead>
                            <tbody id="invoiceContainer">
                                <tr id="emptyRow">
                                    <td colspan="4" class="text-center text-muted py-4 small">No items added yet. Click on menu products on the left!</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="h6 fw-bold mb-0">Grand Total:</span>
                        <span class="h4 fw-black text-brew mb-0" id="totalDisplay">$0.00</span>
                    </div>

                    <div class="mb-3">
                        <textarea name="special_notes" class="form-control form-control-sm" rows="2" placeholder="Add special preparation notes here..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-brew w-100 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Finalize & Post Order
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Reactive Client-Side Calculator Logic Script --}}
<script>
let invoiceItems = {};

function addItemToInvoice(id, name, price, stock) {
    if (stock <= 0) {
        alert("This item is completely out of stock in inventory!");
        return;
    }

    if (invoiceItems[id]) {
        if (invoiceItems[id].qty >= stock) {
            alert(`Cannot add more. Only ${stock} items are available in stock.`);
            return;
        }
        invoiceItems[id].qty++;
    } else {
        invoiceItems[id] = { id: id, name: name, price: price, qty: 1, maxStock: stock };
    }

    renderInvoice();
}

function updateQuantity(id, newQty) {
    const qty = parseInt(newQty);
    if (isNaN(qty) || qty < 1) {
        removeItem(id);
        return;
    }
    if (qty > invoiceItems[id].maxStock) {
        alert(`Warning: Only ${invoiceItems[id].maxStock} units available in stock.`);
        invoiceItems[id].qty = invoiceItems[id].maxStock;
    } else {
        invoiceItems[id].qty = qty;
    }
    renderInvoice();
}

function removeItem(id) {
    delete invoiceItems[id];
    renderInvoice();
}

function renderInvoice() {
    const container = document.getElementById('invoiceContainer');
    container.innerHTML = '';
    
    let keys = Object.keys(invoiceItems);
    if (keys.length === 0) {
        container.innerHTML = `
            <tr id="emptyRow">
                <td colspan="4" class="text-center text-muted py-4 small">No items added yet. Click on menu products on the left!</td>
            </tr>`;
        document.getElementById('totalDisplay').innerText = '$0.00';
        return;
    }

    let grandTotal = 0;
    keys.forEach((key, index) => {
        let item = invoiceItems[key];
        let lineTotal = item.price * item.qty;
        grandTotal += lineTotal;

        let row = document.createElement('tr');
        row.innerHTML = `
            <td class="small fw-bold">
                ${item.name}
                <input type="hidden" name="items[${index}][id]" value="${item.id}">
            </td>
            <td>
                <input type="number" name="items[${index}][qty]" class="form-control form-control-sm px-1 py-0 text-center" 
                       value="${item.qty}" min="1" max="${item.maxStock}" onchange="updateQuantity(${item.id}, this.value)">
            </td>
            <td class="text-end small font-monospace">$${lineTotal.toFixed(2)}</td>
            <td class="text-end">
                <button type="button" class="btn btn-link btn-sm text-danger p-0 border-0" onclick="removeItem(${item.id})">
                    <i class="bi bi-x-circle"></i>
                </button>
            </td>
        `;
        container.appendChild(row);
    });

    document.getElementById('totalDisplay').innerText = '$' + grandTotal.toFixed(2);
}
</script>

<style>
.item-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    border-color: var(--bs-warning)!important;
}
</style>
@endsection