@extends('layouts.app')
@section('title', 'Supplier')
@section('page-title', 'Manajemen Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Daftar Supplier</h5>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Supplier
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Produk</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $i => $sup)
                    <tr>
                        <td class="text-muted">{{ $suppliers->firstItem() + $i }}</td>
                        <td class="fw-medium">{{ $sup->name }}</td>
                        <td>{{ $sup->phone ?? '-' }}</td>
                        <td>{{ $sup->email ?? '-' }}</td>
                        <td class="text-muted" style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $sup->address ?? '-' }}</td>
                        <td><span class="badge bg-info-subtle text-info">{{ $sup->products_count }}</span></td>
                        <td>
                            <a href="{{ route('suppliers.edit', $sup) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada supplier</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer bg-white">{{ $suppliers->links() }}</div>
    @endif
</div>
@endsection
