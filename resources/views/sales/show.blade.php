@extends('layouts.app')
@section('title', 'Detail Penjualan #' . $sale->invoice_no)
@section('page-title', 'Detail Penjualan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-receipt me-2"></i>Invoice: {{ $sale->invoice_no }}</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('sales.receipt', $sale->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-printer me-1"></i>Cetak Struk
                    </a>
                    <a href="{{ route('sales.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><td class="text-muted small" style="width:120px">No. Invoice</td><td class="fw-semibold">{{ $sale->invoice_no }}</td></tr>
                            <tr><td class="text-muted small">Tanggal</td><td>{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td></tr>
                            <tr><td class="text-muted small">Kasir</td><td>{{ $sale->user->name }}</td></tr>
                            <tr><td class="text-muted small">Pelanggan</td><td>{{ $sale->customer ? $sale->customer->name : 'Umum' }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td class="text-muted small" style="width:120px">Metode Bayar</td>
                                <td>
                                    @if($sale->payment_method === 'cash')
                                        <span class="badge bg-success">Tunai</span>
                                    @elseif($sale->payment_method === 'transfer')
                                        <span class="badge bg-info text-white">Transfer</span>
                                    @else
                                        <span class="badge bg-warning text-dark">QRIS</span>
                                    @endif
                                </td>
                            </tr>
                            <tr><td class="text-muted small">Tunai Diterima</td><td>Rp {{ number_format($sale->cash_received, 0, ',', '.') }}</td></tr>
                            <tr><td class="text-muted small">Kembalian</td><td>Rp {{ number_format($sale->change, 0, ',', '.') }}</td></tr>
                            @if($sale->notes)
                            <tr><td class="text-muted small">Catatan</td><td>{{ $sale->notes }}</td></tr>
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
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->details as $i => $detail)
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
                                <td colspan="4" class="text-end text-muted">Subtotal</td>
                                <td class="text-end">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($sale->discount > 0)
                            <tr>
                                <td colspan="4" class="text-end text-muted">Diskon</td>
                                <td class="text-end text-danger">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-5">Total</td>
                                <td class="text-end fw-bold fs-5 text-primary">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
