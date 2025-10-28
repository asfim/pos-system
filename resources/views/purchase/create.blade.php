@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
    <h3>Purchase – Add Stock</h3>
    <select id="supplier" class="form-control mb-2">
        <option value="">Select Supplier (Optional)</option>
        @foreach($suppliers as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select>

    <input type="text" id="search" class="form-control mb-2" placeholder="Search product to add...">

    <table class="table table-bordered">
        <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Action</th></tr></thead>
        <tbody id="purchase-items"></tbody>
    </table>

    <h5>Total: <span id="purchase-total">0.00</span> BDT</h5>
    <button id="save-purchase" class="btn btn-primary">Save Purchase</button>
</div>
<table class="table table-sm table-bordered">
    <thead><tr><th>#</th><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Supplier</th></tr></thead>
    <tbody>
        @forelse($purchases as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->product->name ?? 'N/A' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->price,2) }}</td>
            <td>{{ number_format($item->total,2) }}</td>
            <td>{{ $item->purchase->supplier->name ?? 'N/A' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No purchases yet</td></tr>
        @endforelse
    </tbody>
</table>

{{ $purchases->links() }} <!-- Pagination links -->


<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (!csrfToken) { alert('CSRF token not found!'); }

let purchaseCart = [];

async function searchProducts(query) {
    if (query.length < 2) return;
    const res = await fetch(`/pos/search?q=${encodeURIComponent(query)}`);
    if (!res.ok) return;
    return await res.json();
}

document.getElementById('search').addEventListener('input', async e => {
    const query = e.target.value.trim();
    const products = await searchProducts(query);
    if (!products || products.length === 0) return;

    const p = products[0];
    if (!purchaseCart.find(i => i.id === p.id)) {
        purchaseCart.push({
            id: p.id,
            name: p.name,
            qty: 1,
            price: parseFloat(p.purchase_price) || parseFloat(p.sale_price)
        });
        renderPurchaseCart();
    }
});

function renderPurchaseCart() {
    const body = document.getElementById('purchase-items');
    body.innerHTML = '';
    let total = 0;

    purchaseCart.forEach(item => {
        const lineTotal = item.price * item.qty;
        total += lineTotal;
        body.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td><input type="number" value="${item.qty}" min="1" onchange="updateQty(${item.id}, this.value)" class="form-control form-control-sm"></td>
                <td><input type="number" value="${item.price}" step="0.01" onchange="updatePrice(${item.id}, this.value)" class="form-control form-control-sm"></td>
                <td>${lineTotal.toFixed(2)}</td>
                <td><button class="btn btn-sm btn-danger" onclick="removeItem(${item.id})">✕</button></td>
            </tr>`;
    });

    document.getElementById('purchase-total').textContent = total.toFixed(2);
}

function updateQty(id, qty) {
    const item = purchaseCart.find(i => i.id === id);
    if (item) item.qty = parseInt(qty) || 1;
    renderPurchaseCart();
}

function updatePrice(id, price) {
    const item = purchaseCart.find(i => i.id === id);
    if (item) item.price = parseFloat(price) || 0;
    renderPurchaseCart();
}

function removeItem(id) {
    purchaseCart = purchaseCart.filter(i => i.id !== id);
    renderPurchaseCart();
}

document.getElementById('save-purchase').addEventListener('click', async () => {
    if (purchaseCart.length === 0) return alert('Add items!');

    const response = await fetch('/purchase', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            items: purchaseCart,
            supplier_id: document.getElementById('supplier').value || null
        })
    });

    const res = await response.json();
    if (res.success) {
        alert('Purchase saved!');
        purchaseCart = [];
        renderPurchaseCart();
    } else {
        alert('Error: ' + res.error);
    }
});
</script>
@endsection
