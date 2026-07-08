@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0 fw-semibold"><i class="bi bi-filter me-2"></i>Filter</h6></div>
    <div class="card-body">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Metode Bayar</label>
                <select name="payment_method" class="form-select">
                    <option value="">Semua</option>
                    <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Tunai</option>
                    <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('reports.sales') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5; color: #059669;"><i class="bi bi-bag-check"></i></div>
            <div class="stat-value">{{ number_format($totalItems, 0, ',', '.') }}</div>
            <div class="stat-label">Total Item Terjual</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-graph-up me-2"></i>Data Penjualan ({{ $sales->count() }} transaksi)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Item</th>
                        <th>Metode</th>
                        <th class="text-end pe-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('sales.show', $sale->id) }}" class="text-decoration-none fw-semibold">{{ $sale->invoice_no }}</a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td>
                        <td>{{ $sale->customer ? $sale->customer->name : 'Umum' }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>{{ $sale->details->sum('qty') }} item</td>
                        <td>
                            @if($sale->payment_method === 'cash')
                                <span class="badge bg-success">Tunai</span>
                            @elseif($sale->payment_method === 'transfer')
                                <span class="badge bg-info text-white">Transfer</span>
                            @else
                                <span class="badge bg-warning text-dark">QRIS</span>
                            @endif
                        </td>
                        <td class="text-end pe-4 fw-medium text-primary">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada data penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
