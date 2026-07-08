@extends('layouts.app')
@section('title', 'Pelanggan')
@section('page-title', 'Manajemen Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Daftar Pelanggan</h5>
    <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pelanggan
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Transaksi</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($customers as $i => $cust)
                    <tr>
                        <td class="text-muted">{{ $customers->firstItem() + $i }}</td>
                        <td class="fw-medium">{{ $cust->name }}</td>
                        <td>{{ $cust->phone ?? '-' }}</td>
                        <td>{{ $cust->email ?? '-' }}</td>
                        <td class="text-muted" style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $cust->address ?? '-' }}</td>
                        <td><span class="badge bg-success-subtle text-success">{{ $cust->sales_count }}</span></td>
                        <td>
                            <a href="{{ route('customers.edit', $cust) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('customers.destroy', $cust) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer bg-white">{{ $customers->links() }}</div>
    @endif
</div>
@endsection
