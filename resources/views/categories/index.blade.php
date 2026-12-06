@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">CRUD 1: Kategori Perlengkapan Outdoor</h4>
    <button class="btn btn-outdoor" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $index => $cat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td>{{ $cat->description ?? '-' }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editCategory{{ $cat->id }}">Edit</button>
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editCategory{{ $cat->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('categories.update', $cat->id) }}" method="POST" class="modal-content">
                            @csrf @method('PUT')
                            <div class="modal-header"><h5 class="modal-title">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <div class="mb-2"><label>Nama Kategori</label><input type="text" name="name" class="form-control" value="{{ $cat->name }}" required></div>
                                <div class="mb-2"><label>Deskripsi</label><textarea name="description" class="form-control">{{ $cat->description }}</textarea></div>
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
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label>Nama Kategori</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-2"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-outdoor">Simpan</button></div>
        </form>
    </div>
</div>
@endsection