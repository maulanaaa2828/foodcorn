@extends('products.layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Daftar Produk</h4>
        <p class="text-muted small">Kelola data produk Anda dengan mudah.</p>
    </div>
    <a href="/products/create" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="100">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>
                        <img src="{{ asset('storage/'.$p->image) }}" class="rounded shadow-sm" width="70" height="70" style="object-fit: cover;">
                    </td>
                    <td>
                        <span class="fw-bold text-dark d-block">{{ $p->title }}</span>
                        <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;">{{ $p->description }}</small>
                    </td>
                    <td class="fw-semibold text-success">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $p->stock > 0 ? 'success' : 'danger' }} px-2 py-1">
                            {{ $p->stock > 0 ? $p->stock . ' Unit' : 'Habis' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/products/{{ $p->id }}" class="btn btn-info btn-sm text-white" title="Lihat"><i class="bi bi-eye"></i></a>
                            <a href="/products/{{ $p->id }}/edit" class="btn btn-warning btn-sm text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                            
                            <form action="/products/{{ $p->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection