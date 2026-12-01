@extends('layouts.app')

@section('title', 'New Order')
@section('page-title', 'Create Order')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('orders.store') }}" id="order-form">
        @csrf
        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header bg-white fw-semibold">Customer Details</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Existing Customer</label>
                            <select id="customer-select" class="form-select">
                                <option value="">New customer...</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} &mdash; {{ $customer->phone }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Pick an existing customer to auto-fill their details, or leave as "New customer".</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea id="customer_address" name="customer_address" class="form-control" rows="2" required>{{ old('customer_address') }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" id="customer_city" name="customer_city" value="{{ old('customer_city') }}" class="form-control">
                            </div>
                            <div class="col-md-7 mb-3">
                                <label class="form-label">Delivery Address (if different)</label>
                                <input type="text" id="customer_delivery_address" name="customer_delivery_address" value="{{ old('customer_delivery_address') }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (optional)</label>
                            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Order Notes</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-white fw-semibold">Shipping</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Package Weight (kg)</label>
                            <input type="number" step="0.01" min="0" name="total_weight_kg" value="{{ old('total_weight_kg') }}" class="form-control" placeholder="Optional">
                            <div class="form-text">Used by automation rules to auto-assign a courier (e.g. weight &gt; 5kg).</div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Courier</label>
                            <select name="courier_id" class="form-select">
                                <option value="">Auto-assign via rules</option>
                                @foreach ($couriers as $courier)
                                    <option value="{{ $courier->id }}" @selected(old('courier_id') == $courier->id)>{{ $courier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                        <span>Order Items</span>
                        <button type="button" id="add-item-row" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> Add Item</button>
                    </div>
                    <div class="card-body">
                        <div id="item-rows"></div>
                        <div class="text-end fw-semibold pt-2 border-top">
                            Order Total: <span id="order-total">0.00</span>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary mt-3"><i class="bi bi-check-lg"></i> Place Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-link mt-3">Cancel</a>
            </div>
        </div>
    </form>

    <template id="item-row-template">
        <div class="row g-2 align-items-end item-row border-bottom pb-2 mb-2">
            <div class="col-md-4">
                <label class="form-label small mb-0">Dress</label>
                <select class="form-select form-select-sm design-select" required>
                    <option value="">Select design...</option>
                    @foreach ($designs as $design)
                        <option value="{{ $design->id }}">{{ $design->dress_code }} &mdash; {{ $design->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-0">Size</label>
                <select class="form-select form-select-sm size-select" required disabled>
                    <option value="">--</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-0">Color</label>
                <select class="form-select form-select-sm color-select variant-select" required disabled>
                    <option value="">--</option>
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label small mb-0">Qty</label>
                <input type="number" class="form-control form-control-sm qty-input" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-0">Price</label>
                <input type="number" class="form-control form-control-sm price-input" min="0" step="0.01" value="0" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-outline-danger remove-item-row"><i class="bi bi-trash"></i></button>
            </div>
            <div class="col-12 stock-hint small text-muted"></div>
        </div>
    </template>

    @push('scripts')
    <script>
        const designsData = @json($designsJson);
        const customersData = @json($customersJson);

        document.getElementById('customer-select').addEventListener('change', function () {
            const customer = customersData[this.value];
            if (!customer) return;

            document.getElementById('customer_name').value = customer.name ?? '';
            document.getElementById('customer_phone').value = customer.phone ?? '';
            document.getElementById('customer_address').value = customer.address ?? '';
            document.getElementById('customer_city').value = customer.city ?? '';
            document.getElementById('customer_delivery_address').value = customer.delivery_address ?? '';
            document.getElementById('customer_email').value = customer.email ?? '';
        });

        const rowsContainer = document.getElementById('item-rows');
        const template = document.getElementById('item-row-template');
        let rowIndex = 0;

        function recalcTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                total += qty * price;
            });
            document.getElementById('order-total').textContent = total.toFixed(2);
        }

        function addRow() {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('.item-row');
            const index = rowIndex++;

            const designSelect = row.querySelector('.design-select');
            const sizeSelect = row.querySelector('.size-select');
            const colorSelect = row.querySelector('.color-select');
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const hint = row.querySelector('.stock-hint');

            colorSelect.setAttribute('name', `items[${index}][design_variant_id]`);
            qtyInput.setAttribute('name', `items[${index}][quantity]`);
            priceInput.setAttribute('name', `items[${index}][unit_price]`);

            designSelect.addEventListener('change', function () {
                const design = designsData[this.value];
                sizeSelect.innerHTML = '<option value="">--</option>';
                colorSelect.innerHTML = '<option value="">--</option>';
                colorSelect.disabled = true;
                hint.textContent = '';

                if (!design) {
                    sizeSelect.disabled = true;
                    return;
                }

                const sizes = [...new Set(design.variants.map(v => v.size))];
                sizes.forEach(size => {
                    const opt = document.createElement('option');
                    opt.value = size;
                    opt.textContent = size;
                    sizeSelect.appendChild(opt);
                });
                sizeSelect.disabled = false;
            });

            sizeSelect.addEventListener('change', function () {
                const design = designsData[designSelect.value];
                colorSelect.innerHTML = '<option value="">--</option>';
                hint.textContent = '';

                if (!design || !this.value) {
                    colorSelect.disabled = true;
                    return;
                }

                const variants = design.variants.filter(v => v.size === this.value);
                variants.forEach(v => {
                    const opt = document.createElement('option');
                    opt.value = v.id;
                    opt.textContent = v.color + (v.quantity <= 0 ? ' (Out of Stock)' : ' (' + v.quantity + ' in stock)');
                    opt.disabled = v.quantity <= 0;
                    opt.dataset.stock = v.quantity;
                    colorSelect.appendChild(opt);
                });
                colorSelect.disabled = false;
            });

            colorSelect.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const stock = selected ? selected.dataset.stock : null;
                hint.textContent = stock !== undefined && stock !== null ? `Available stock: ${stock}` : '';
                if (stock !== undefined) {
                    qtyInput.max = stock;
                }
            });

            [qtyInput, priceInput].forEach(el => el.addEventListener('input', recalcTotal));

            row.querySelector('.remove-item-row').addEventListener('click', function () {
                row.remove();
                recalcTotal();
            });

            rowsContainer.appendChild(row);
        }

        document.getElementById('add-item-row').addEventListener('click', addRow);
        addRow();
    </script>
    @endpush
@endsection
