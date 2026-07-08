@extends('layouts.app')
@section('title', 'Detail Pembelian #' . $purchase->invoice_no)
@section('page-title', 'Detail Pembelian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-cart-check me-2"></i>Invoice: {{ $purchase->invoice_no }}</h6>
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted small" style="width:120px">No. Invoice</td><td class="fw-semibold">{{ $purchase->invoice_no }}</td></tr>
                            <tr><td class="text-muted small">Tanggal</td><td>{{ \Carbon\Carbon::parse($purchase->date)->format('d/m/Y') }}</td></tr>
                            <tr><td class="text-muted small">Operator</td><td>{{ $purchase->user->name }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted small" style="width:120px">Supplier</td><td>{{ $purchase->supplier->name ?? '-' }}</td></tr>
                            @if($purchase->notes)
                            <tr><td class="text-muted small">Catatan</td><td>{{ $purchase->notes }}</td></tr>
                            @endif
                        </table>
                    </div>
                </div>

                <h6 class="fw-semibold mb-3"><i class="bi bi-box-seam me-2"></i>Daftar Barang</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Produk</th>
                                <th class="text-end">Harga Beli</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchase->details as $i => $detail)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $detail->product->name }}</td>
                                <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->qty }}</td>
                                <td class="text-end fw-medium">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-5">Total</td>
                                <td class="text-end fw-bold fs-5 text-danger">Rp {{ number_format($purchase->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
