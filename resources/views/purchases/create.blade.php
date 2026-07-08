@extends('layouts.app')
@section('title', 'Tambah Pembelian')
@section('page-title', 'Tambah Pembelian')

@section('content')
<form action="{{ route('purchases.store') }}" method="POST" id="purchase-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-box-seam me-2"></i>Item Pembelian</h6>
                </div>
                <div class="card-body">
                    <div id="item-list">
                        <div class="item-row row g-2 mb-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label small">Produk</label>
                                <select name="items[0][product_id]" class="form-select" required>
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Harga Beli</label>
                                <input type="number" name="items[0][price]" class="form-control item-price" placeholder="0" min="0" required oninput="calculateTotal()">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Qty</label>
                                <input type="number" name="items[0][qty]" class="form-control item-qty" value="1" min="1" required oninput="calculateTotal()">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)" title="Hapus baris">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Item
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-clipboard-check me-2"></i>Detail Pembelian</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Supplier</label>
                        <select name="supplier_id" class="form-select form-select-sm">
                            <option value="">-- Tanpa Supplier --</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Tanggal Pembelian <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small">Catatan *</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Opsional" required></textarea>
                    </div>

                    <div class="d-flex justify-content-between mb-4 align-items-center">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-4 text-danger" id="total-display">Rp 0</span>
                    </div>

                    <button type="button" class="btn btn-primary w-100 fw-semibold py-2" onclick="submitPurchase()">
                        <i class="bi bi-check-circle me-1"></i>Simpan Pembelian
                    </button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let rowIndex = 1;
    const productsJson = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name]));

    function buildOptions(selectedId = '') {
        let opts = '<option value="">-- Pilih Produk --</option>';
        productsJson.forEach(p => {
            opts += `<option value="${p.id}" ${p.id == selectedId ? 'selected' : ''}>${p.name}</option>`;
        });
        return opts;
    }

    function addRow() {
        let html = `
            <div class="item-row row g-2 mb-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small">Produk</label>
                    <select name="items[${rowIndex}][product_id]" class="form-select" required>
                        ${buildOptions()}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Harga Beli</label>
                    <input type="number" name="items[${rowIndex}][price]" class="form-control item-price" placeholder="0" min="0" required oninput="calculateTotal()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Qty</label>
                    <input type="number" name="items[${rowIndex}][qty]" class="form-control item-qty" value="1" min="1" required oninput="calculateTotal()">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger w-100" onclick="removeRow(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>`;
        document.getElementById('item-list').insertAdjacentHTML('beforeend', html);
        rowIndex++;
    }

    function removeRow(btn) {
        let rows = document.querySelectorAll('.item-row');
        if (rows.length <= 1) { alert('Minimal harus ada satu item.'); return; }
        btn.closest('.item-row').remove();
        calculateTotal();
    }

    function calculateTotal() {
        let prices = document.querySelectorAll('.item-price');
        let qtys   = document.querySelectorAll('.item-qty');
        let total  = 0;
        prices.forEach((p, i) => {
            total += (parseFloat(p.value) || 0) * (parseInt(qtys[i].value) || 0);
        });
        document.getElementById('total-display').innerText =
            new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(total);
    }

    function submitPurchase() {
        let hasInvalidProduct = false;
        document.querySelectorAll('.item-row select').forEach(s => {
            if (!s.value) hasInvalidProduct = true;
        });
        if (hasInvalidProduct) { alert('Pastikan semua item memilih produk!'); return; }
        
        // Renumber items before submitting
        let itemRows = document.querySelectorAll('.item-row');
        itemRows.forEach((row, idx) => {
            row.querySelectorAll('select, input').forEach(el => {
                let name = el.getAttribute('name');
                if (name) {
                    let newName = name.replace(/items\[\d+\]/, `items[${idx}]`);
                    el.setAttribute('name', newName);
                }
            });
        });

        document.getElementById('purchase-form').submit();
    }
</script>
@endpush
