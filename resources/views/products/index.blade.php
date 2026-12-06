@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">CRUD 2: Produk Perlengkapan Outdoor</h4>
    <button class="btn btn-outdoor" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Brand</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr>
                    <td><span class="badge bg-secondary">{{ $p->sku }}</span></td>
                    <td class="fw-semibold">{{ $p->name }}</td>
                    <td>{{ $p->category->name }}</td>
                    <td>{{ $p->brand }}</td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $p->stock <= 3 ? 'bg-danger' : 'bg-success' }}">{{ $p->stock }}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editProduct{{ $p->id }}">Edit</button>
                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editProduct{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('products.update', $p->id) }}" method="POST" class="modal-content">
                            @csrf @method('PUT')
                            <div class="modal-header"><h5 class="modal-title">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <div class="mb-2"><label>SKU</label><input type="text" name="sku" class="form-control" value="{{ $p->sku }}" required></div>
                                <div class="mb-2">
                                    <label>Kategori</label>
                                    <select name="category_id" class="form-select" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $p->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2"><label>Nama Produk</label><input type="text" name="name" class="form-control" value="{{ $p->name }}" required></div>
                                <div class="mb-2"><label>Brand</label><input type="text" name="brand" class="form-control" value="{{ $p->brand }}" required></div>
                                <div class="row">
                                    <div class="col-6"><label>Harga (Rp)</label><input type="number" name="price" class="form-control" value="{{ $p->price }}" required></div>
                                    <div class="col-6"><label>Stok</label><input type="number" name="stock" class="form-control" value="{{ $p->stock }}" required></div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="submit" class="btn btn-outdoor">Simpan</button></div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('products.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tambah Produk Outdoor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label>SKU</label><input type="text" name="sku" class="form-control" placeholder="SPT-001" required></div>
                <div class="mb-2">
                    <label>Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><label>Nama Produk</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-2"><label>Brand</label><input type="text" name="brand" class="form-control" required></div>
                <div class="row">
                    <div class="col-6"><label>Harga (Rp)</label><input type="number" name="price" class="form-control" required></div>
                    <div class="col-6"><label>Stok</label><input type="number" name="stock" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-outdoor">Simpan</button></div>
        </form>
    </div>
</div>
@endsection