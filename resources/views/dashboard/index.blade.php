@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ede9fe; color:#7c3aed;">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-value">{{ number_format($totalProducts) }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-value">{{ number_format($totalSales) }}</div>
            <div class="stat-label">Total Penjualan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7; color:#d97706;">
                <i class="bi bi-cart-check"></i>
            </div>
            <div class="stat-value">{{ number_format($totalPurchases) }}</div>
            <div class="stat-label">Total Pembelian</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe; color:#1d4ed8;">
                <i class="bi bi-truck"></i>
            </div>
            <div class="stat-value">{{ number_format($totalSuppliers) }}</div>
            <div class="stat-label">Total Supplier</div>
        </div>
    </div>
</div>

<!-- Revenue Summary -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg,#4f46e5,#7c3aed); border:none;">
            <div class="stat-label" style="color:rgba(255,255,255,.75);">Total Pendapatan</div>
            <div class="stat-value" style="color:#fff; margin-top:.25rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg,#0891b2,#0e7490); border:none;">
            <div class="stat-label" style="color:rgba(255,255,255,.75);">Total Pengeluaran</div>
            <div class="stat-value" style="color:#fff; margin-top:.25rem;">Rp {{ number_format($totalSpending, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Sales -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-receipt me-2 text-primary"></i>Penjualan Terbaru</h6>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Total</th></tr></thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td><a href="{{ route('sales.show', $sale) }}" class="text-decoration-none fw-medium">{{ $sale->invoice_no }}</a></td>
                                <td>{{ $sale->customer?->name ?? 'Umum' }}</td>
                                <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada penjualan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stok Menipis</h6>
                <a href="{{ route('reports.stock') }}" class="btn btn-sm btn-outline-warning">Lap. Stok</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Produk</th><th>Stok</th><th>Min</th></tr></thead>
                        <tbody>
                            @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td><span class="badge {{ $product->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $product->stock }}</span></td>
                                <td class="text-muted">{{ $product->stock_min }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Semua stok aman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
