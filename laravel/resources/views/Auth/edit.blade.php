@extends('products.layout.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="/products" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Produk</h5>
            
            <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3 d-flex align-items-center gap-3 bg-light p-3 rounded">
                    <img src="{{ asset('storage/'.$product->image) }}" class="rounded border shadow-sm" width="80" height="80" style="object-fit: cover;">
                    <div>
                        <small class="text-muted d-block">Gambar Saat Ini</small>
                        <label class="form-label fw-semibold mb-0 mt-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="form-control form-control-sm mt-1">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="title" value="{{ $product->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control" required>{{ $product->description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-warning text-white"><i class="bi bi-check2-circle me-1"></i>Update Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection