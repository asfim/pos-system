@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
    <div class="row">
        <!-- Left: Products + Quick Customer -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5>POS – Add Items</h5>

                </div>
                <div class="card-body">
                    <input type="text" id="search" class="form-control mb-2" placeholder="Search by name or code...">
                    <div id="products" class="row g-2"></div>
                </div>
            </div>
        </div>

        <!-- Right: Cart -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Cart (<span id="cart-count">0</span>)</h5>
                </div>
                <div class="card-body">
                    <select id="customer" class="form-control mb-2">
                        <option value="">Select Customer (Optional)</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?? 'N/A' }})</option>
                        @endforeach
                    </select>


                    <table class="table table-sm">
                        <tbody id="cart-body"></tbody>

                    </table>
                    </table>

                    <div class="row mb-2">
                        <div class="col"><input type="number" id="discount" class="form-control" placeholder="Discount (BDT)" step="0.01"></div>
                        <div class="col"><input type="number" id="tax" class="form-control" placeholder="Tax (BDT)" step="0.01"></div>
                    </div>

                    <h5>Total: <span id="total">0.00</span> BDT</h5>

                    <select id="payment-method" class="form-control mb-2">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="mixed">Mixed</option>
                    </select>

                    <input type="number" id="paid" class="form-control mb-2" placeholder="Paid Amount" step="0.01">

                    <button id="checkout" class="btn btn-success w-100">Complete Sale</button>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Today's Sales -->
<div class="card mt-3">
    <div class="card-header bg-info text-white">
        <h6>Today's Sales</h6>
    </div>
    <div class="card-body p-2">
        <table class="table table-sm mb-1">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSales as $sale)
                    <tr>
                        <td>#{{ $sale->id }}</td>
                        <td>{{ number_format($sale->total_amount, 2) }} BDT</td>
                        <td>{{ number_format($sale->paid, 2) }} BDT</td>
                        <td>{{ number_format($sale->due, 2) }} BDT</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No sales yet today</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <p class="mb-0"><strong>Today Total Sale:</strong> {{ number_format($recentSales->sum('total_amount'), 2) }} BDT</p>
        <p class="mb-0"><strong>Today Paid:</strong> {{ number_format($recentSales->sum('paid'), 2) }} BDT</p>
        <p class="mb-0"><strong>Today Due:</strong> {{ number_format($recentSales->sum('total_amount') - $recentSales->sum('paid'), 2) }} BDT</p>
    </div>
</div>




<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice #<span id="modal-invoice-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modal-invoice-content" style="font-family: monospace; font-size: 14px;">
                <!-- JS generated content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="print-modal-invoice">🖨️ Print</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

function renderCart() {
    const body = document.getElementById('cart-body');
    body.innerHTML = '';
    let subtotal = 0;
    cart.forEach(item => {
        const lineTotal = item.sale_price * item.qty;
        subtotal += lineTotal;
        body.innerHTML += `<tr>
            <td>${item.name} (${item.qty})</td>
            <td>${lineTotal.toFixed(2)}</td>
            <td><button class="btn btn-sm btn-danger remove-btn" data-id="${item.id}">✕</button></td>
        </tr>`;
    });

    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;
    const total = subtotal - discount + tax;

    document.getElementById('cart-count').textContent = cart.length;
    document.getElementById('total').textContent = total.toFixed(2);
}


function addToCart(product) {
    if (product.stock <= 0) { alert('Out of stock!'); return; }
    const item = cart.find(i => i.id === product.id);
    if (item) item.qty++;
    else cart.push({ ...product, qty: 1 });
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
}

// Search products
document.getElementById('search').addEventListener('input', async e => {
    const q = e.target.value.trim();
    if (q.length < 2) { document.getElementById('products').innerHTML = ''; return; }
    const res = await fetch(`/pos/search?q=${q}`);
    const products = await res.json();
    const html = products.map(p => `
        <div class="col-md-6">
            <div class="card product-card" data-product='${JSON.stringify(p).replace(/'/g,"\\'")}'>
                <div class="card-body p-2">
                    <h6>${p.name}</h6>
                    <small>Code: ${p.code} | Stock: ${p.stock}</small><br>
                    <strong>${p.sale_price} BDT</strong>
                </div>
            </div>
        </div>`).join('');
    document.getElementById('products').innerHTML = html;
});

// Click product to add to cart
document.getElementById('products').addEventListener('click', e => {
    const card = e.target.closest('.product-card');
    if (!card) return;
    const product = JSON.parse(card.dataset.product);
    addToCart(product);
});

// Remove button
document.getElementById('cart-body').addEventListener('click', e => {
    if (e.target.classList.contains('remove-btn')) {
        const id = parseInt(e.target.dataset.id);
        removeFromCart(id);
    }
});


// Discount/Tax
document.getElementById('discount').addEventListener('input', renderCart);
document.getElementById('tax').addEventListener('input', renderCart);

// Checkout
document.getElementById('checkout').addEventListener('click', async () => {
    if (cart.length === 0) { alert('Cart is empty!'); return; }
    const paid = parseFloat(document.getElementById('paid').value);
    if (isNaN(paid) || paid <= 0) { alert('Enter valid paid amount!'); return; }

    const items = cart.map(i => ({ id: i.id, qty: i.qty, price: parseFloat(i.sale_price) }));
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;
    const customer_id = document.getElementById('customer').value || null;
    const payment_method = document.getElementById('payment-method').value;

    const res = await fetch('/sale', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ items, discount, tax, paid, customer_id, payment_method })
    });

    const data = await res.json();
    if (data.success) {
        const invoiceId = data.invoice_id;
        const customerName = document.getElementById('customer').selectedOptions[0]?.text || 'Walk-In Customer';
        const total = parseFloat(document.getElementById('total').textContent || 0);
        const due = total - paid;
        const invoiceItems = cart.map(i => `<tr><td>${i.name}</td><td>${i.qty}</td><td>${i.sale_price}</td><td>${(i.qty*i.sale_price).toFixed(2)}</td></tr>`).join('');

        document.getElementById('modal-invoice-id').textContent = invoiceId;
        document.getElementById('modal-invoice-content').innerHTML = `
            <h4 class="text-center">My POS Shop</h4>
            <p><strong>Date:</strong> ${new Date().toLocaleString()}</p>
            <p><strong>Customer:</strong> ${customerName}</p>
            <table class="table table-bordered table-sm">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                <tbody>${invoiceItems}</tbody>
            </table>
            <div class="text-end mt-3">
                <p><strong>Discount:</strong> ${discount.toFixed(2)} BDT</p>
                <p><strong>Tax:</strong> ${tax.toFixed(2)} BDT</p>
                <p><strong>Paid:</strong> ${paid.toFixed(2)} BDT</p>
                <h5><strong>Due:</strong> ${due.toFixed(2)} BDT</h5>
            </div>`;

        new bootstrap.Modal(document.getElementById('invoiceModal')).show();
        cart = []; renderCart();
        document.getElementById('discount').value = '';
        document.getElementById('tax').value = '';
        document.getElementById('paid').value = '';
        document.getElementById('customer').value = '';
    } else alert('Sale failed: ' + data.error);
});

// Print Invoice
document.getElementById('print-modal-invoice').addEventListener('click', () => {
    const printContent = document.getElementById('modal-invoice-content').innerHTML;
    const win = window.open('', '', 'width=800,height=600');
    win.document.write('<html><head><title>Invoice</title></head><body>');
    win.document.write(printContent);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
});
</script>
@endsection



