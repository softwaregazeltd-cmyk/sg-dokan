@extends('layouts.app')

@section('title', 'POS - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 fw-bold text-primary mb-1">{{ $shop->name }} - POS</h1>
            <p class="text-muted mb-0">Create a new sale</p>
        </div>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger py-2">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        {{-- Products list --}}
        <div class="col-md-7 mb-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Products</h5>
                        <input
                            type="text"
                            id="product-search"
                            class="form-control form-control-sm w-50"
                            placeholder="Search products..."
                        >
                    </div>

                    <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                        <table class="table table-sm align-middle mb-0" id="products-table">
                            <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Add</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($products as $product)
                                <tr data-name="{{ strtolower($product->name) }}">
                                    <td>{{ $product->name }}</td>
                                    <td class="text-end">{{ number_format($product->price, 2) }}</td>
                                    <td class="text-end">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-primary add-to-cart-btn"
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}"
                                            data-product-price="{{ $product->price }}"
                                        >
                                            Add
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                            @if ($products->isEmpty())
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No products found. Please add products first.
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cart --}}
        <div class="col-md-5 mb-3">
            <form method="POST" action="{{ route('owner.pos.order') }}" id="pos-form">
                @csrf
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Cart</h5>

                        <div id="cart-empty" class="text-muted small mb-2">
                            No items in cart. Click "Add" to start.
                        </div>

                        <div class="table-responsive" style="max-height: 260px; overflow-y: auto;">
                            <table class="table table-sm align-middle mb-2" id="cart-table" style="display:none;">
                                <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center" style="width: 90px;">Qty</th>
                                    <th class="text-end" style="width: 80px;">Price</th>
                                    <th class="text-end" style="width: 90px;">Total</th>
                                    <th class="text-end" style="width: 40px;"></th>
                                </tr>
                                </thead>
                                <tbody>
                                {{-- Cart rows added via JS --}}
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="mb-2 d-flex justify-content-between">
                            <span class="text-muted small">Subtotal</span>
                            <span id="subtotal-display" class="fw-semibold">0.00</span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Discount</span>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control form-control-sm text-end"
                                style="width: 120px;"
                                name="discount"
                                id="discount-input"
                                value="0"
                            >
                        </div>

                        <div class="mb-3 d-flex justify-content-between">
                            <span class="fw-bold">Total</span>
                            <span id="total-display" class="fw-bold fs-5">0.00</span>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Customer Name (optional)</label>
                            <input type="text" name="customer_name" class="form-control form-control-sm">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Customer Phone (optional)</label>
                            <input type="text" name="customer_phone" class="form-control form-control-sm">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Payment Method</label>
                            <select name="payment_method" class="form-select form-select-sm" required>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="mobile">Mobile</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <input type="hidden" name="items_json" id="items-json">

                        <button type="submit" class="btn btn-success w-100" id="complete-sale-btn" disabled>
                            Complete Sale
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const productsTable = document.getElementById('products-table');
        const searchInput = document.getElementById('product-search');
        const cartTable = document.getElementById('cart-table');
        const cartBody = cartTable.querySelector('tbody');
        const cartEmpty = document.getElementById('cart-empty');
        const subtotalDisplay = document.getElementById('subtotal-display');
        const totalDisplay = document.getElementById('total-display');
        const discountInput = document.getElementById('discount-input');
        const itemsJsonInput = document.getElementById('items-json');
        const completeSaleBtn = document.getElementById('complete-sale-btn');

        let cart = {}; // { productId: {id, name, price, quantity} }

        // Search products (frontend filter)
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase();
                const rows = productsTable.querySelectorAll('tbody tr');

                rows.forEach(row => {
                    const name = row.getAttribute('data-name') || '';
                    row.style.display = name.includes(term) ? '' : 'none';
                });
            });
        }

        // Add to cart buttons
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-product-id');
                const name = this.getAttribute('data-product-name');
                const price = parseFloat(this.getAttribute('data-product-price') || '0');

                if (!id || price < 0) return;

                if (!cart[id]) {
                    cart[id] = {
                        product_id: parseInt(id, 10),
                        name: name,
                        price: price,
                        quantity: 1
                    };
                } else {
                    cart[id].quantity += 1;
                }

                renderCart();
            });
        });

        function renderCart() {
            cartBody.innerHTML = '';

            const items = Object.values(cart);

            if (items.length === 0) {
                cartTable.style.display = 'none';
                cartEmpty.style.display = 'block';
                subtotalDisplay.textContent = '0.00';
                totalDisplay.textContent = '0.00';
                completeSaleBtn.disabled = true;
                itemsJsonInput.value = '';
                return;
            }

            cartTable.style.display = '';
            cartEmpty.style.display = 'none';

            let subtotal = 0;

            items.forEach(item => {
                const lineTotal = item.price * item.quantity;
                subtotal += lineTotal;

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td>${item.name}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center gap-1">
                            <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease">-</button>
                            <span class="px-2 fw-semibold qty-display">${item.quantity}</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm qty-increase">+</button>
                        </div>
                    </td>
                    <td class="text-end">${item.price.toFixed(2)}</td>
                    <td class="text-end">${lineTotal.toFixed(2)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-item">&times;</button>
                    </td>
                `;

                // Decrease quantity
                tr.querySelector('.qty-decrease').addEventListener('click', () => {
                    if (item.quantity > 1) {
                        item.quantity -= 1;
                    } else {
                        delete cart[item.product_id];
                    }
                    renderCart();
                });

                // Increase quantity
                tr.querySelector('.qty-increase').addEventListener('click', () => {
                    item.quantity += 1;
                    renderCart();
                });

                // Remove item
                tr.querySelector('.remove-item').addEventListener('click', () => {
                    delete cart[item.product_id];
                    renderCart();
                });

                cartBody.appendChild(tr);
            });

            subtotalDisplay.textContent = subtotal.toFixed(2);

            const discount = parseFloat(discountInput.value || '0');
            const total = Math.max(subtotal - discount, 0);
            totalDisplay.textContent = total.toFixed(2);

            itemsJsonInput.value = JSON.stringify(items);
            completeSaleBtn.disabled = total <= 0;
        }

        // Recalculate total when discount changes
        discountInput.addEventListener('input', function () {
            renderCart();
        });
    })();
</script>
@endpush
