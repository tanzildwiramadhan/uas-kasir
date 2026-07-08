@extends('layouts.app')
@section('title', 'POS / Kasir')
@section('page-title', 'Point of Sale')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-cart me-2"></i>Daftar Produk</h6>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <input type="text" id="search-product" class="form-control" placeholder="Cari nama produk...">
                    </div>
                </div>
                <div class="row g-3" id="product-list">
                    @foreach($products as $product)
                    <div class="col-md-4 col-sm-6 product-item" data-name="{{ strtolower($product->name) }}">
                        <div class="card shadow-sm border-0 h-100" style="cursor: pointer;" onclick="addItem({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->sell_price }}, {{ $product->stock }})">
                            <div class="card-body text-center p-3">
                                <div class="fw-semibold mb-1 text-truncate" title="{{ $product->name }}">{{ $product->name }}</div>
                                <div class="text-primary fw-bold mb-2">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</div>
                                <div class="badge bg-secondary text-white">Stok: {{ $product->stock }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @if($products->isEmpty())
                    <div class="col-12 text-center text-muted py-4">
                        Tidak ada produk dengan stok tersedia.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-receipt me-2"></i>Detail Pesanan</h6>
            </div>
            <div class="card-body d-flex flex-column p-0">
                <form action="{{ route('sales.store') }}" method="POST" id="sale-form" class="d-flex flex-column h-100">
                    @csrf
                    
                    <div class="p-3 border-bottom flex-grow-1 overflow-auto" style="max-height: 350px;" id="order-items">
                        <div class="text-center text-muted py-4" id="empty-state">
                            Belum ada produk dipilih.
                        </div>
                        <!-- Order items will be appended here -->
                    </div>

                    <div class="p-3 bg-light mt-auto">
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Pelanggan</label>
                            <select name="customer_id" class="form-select form-select-sm">
                                <option value="">-- Pelanggan Umum --</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Subtotal</span>
                            <span class="fw-semibold" id="subtotal-display">Rp 0</span>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium small mb-1">Diskon (Rp)</label>
                            <input type="number" name="discount" id="discount" class="form-control form-control-sm text-end" value="0" min="0" oninput="calculateTotal()">
                        </div>

                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <span class="fw-bold fs-5">Total</span>
                            <span class="fw-bold fs-4 text-primary" id="total-display">Rp 0</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small mb-1">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select form-select-sm">
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small mb-1">Tunai Diterima (Rp)</label>
                            <input type="number" name="cash_received" id="cash_received" class="form-control form-control-sm text-end" placeholder="0" oninput="calculateChange()">
                        </div>

                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <span class="text-muted small">Kembalian</span>
                            <span class="fw-bold fs-6 text-success" id="change-display">Rp 0</span>
                        </div>
                        
                        <div class="mb-3">
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan transaksi (opsional)">
                        </div>

                        <button type="button" class="btn btn-primary w-100 fw-semibold py-2" onclick="submitForm()">
                            <i class="bi bi-check-circle me-1"></i> Proses Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];

    // Search product
    document.getElementById('search-product')?.addEventListener('input', function(e) {
        let keyword = e.target.value.toLowerCase();
        let items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            if (item.dataset.name.includes(keyword)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    function addItem(id, name, price, stock) {
        let existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            if (existingItem.qty < stock) {
                existingItem.qty++;
            } else {
                alert('Stok tidak mencukupi!');
                return;
            }
        } else {
            cart.push({ id, name, price, stock, qty: 1 });
        }
        
        renderCart();
    }

    function updateQty(id, change) {
        let itemIndex = cart.findIndex(item => item.id === id);
        if (itemIndex === -1) return;
        
        let item = cart[itemIndex];
        let newQty = item.qty + change;
        
        if (newQty > 0) {
            if (newQty <= item.stock) {
                item.qty = newQty;
            } else {
                alert('Stok tidak mencukupi!');
                return;
            }
        } else {
            cart.splice(itemIndex, 1);
        }
        
        renderCart();
    }
    
    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function renderCart() {
        const container = document.getElementById('order-items');
        const emptyState = document.getElementById('empty-state');
        
        if (cart.length === 0) {
            emptyState.style.display = 'block';
            container.innerHTML = '';
            container.appendChild(emptyState);
        } else {
            emptyState.style.display = 'none';
            container.innerHTML = '';
            
            cart.forEach((item, index) => {
                let itemHtml = `
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div class="flex-grow-1">
                            <div class="fw-medium small mb-1">${item.name}</div>
                            <div class="text-primary small">${formatRupiah(item.price)}</div>
                            
                            <!-- Hidden inputs for form submission -->
                            <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                            <input type="hidden" name="items[${index}][price]" value="${item.price}">
                            <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="updateQty(${item.id}, -1)">-</button>
                            <span class="fw-semibold px-1" style="min-width:20px; text-align:center;">${item.qty}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                        <div class="ms-3 text-end" style="min-width:80px;">
                            <div class="fw-semibold small">${formatRupiah(item.price * item.qty)}</div>
                            <a href="#" class="text-danger small text-decoration-none" onclick="event.preventDefault(); removeItem(${item.id});"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', itemHtml);
            });
        }
        
        calculateTotal();
    }

    function calculateTotal() {
        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        let discount = parseInt(document.getElementById('discount').value) || 0;
        let total = subtotal - discount;
        
        document.getElementById('subtotal-display').innerText = formatRupiah(subtotal);
        document.getElementById('total-display').innerText = formatRupiah(total);
        
        calculateChange();
    }

    function calculateChange() {
        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        let discount = parseInt(document.getElementById('discount').value) || 0;
        let total = subtotal - discount;
        
        let cash = parseInt(document.getElementById('cash_received').value) || 0;
        let change = cash - total;
        
        if (cash > 0 && change >= 0) {
            document.getElementById('change-display').innerText = formatRupiah(change);
            document.getElementById('change-display').className = 'fw-bold fs-6 text-success';
        } else if (cash > 0 && change < 0) {
            document.getElementById('change-display').innerText = 'Kurang ' + formatRupiah(Math.abs(change));
            document.getElementById('change-display').className = 'fw-bold fs-6 text-danger';
        } else {
            document.getElementById('change-display').innerText = 'Rp 0';
            document.getElementById('change-display').className = 'fw-bold fs-6 text-muted';
        }
    }

    function submitForm() {
        if (cart.length === 0) {
            alert('Keranjang belanja masih kosong!');
            return;
        }
        
        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        let discount = parseInt(document.getElementById('discount').value) || 0;
        let total = subtotal - discount;
        
        let cashStr = document.getElementById('cash_received').value;
        if (cashStr) {
            let cash = parseInt(cashStr);
            if (cash < total) {
                alert('Uang tunai kurang dari total pembayaran!');
                return;
            }
        }
        
        document.getElementById('sale-form').submit();
    }
</script>
@endpush
