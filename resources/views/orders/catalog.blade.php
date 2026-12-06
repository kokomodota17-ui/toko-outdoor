@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Katalog Perlengkapan Outdoor</h4>

<div class="row g-3 mb-5">
    @foreach($products as $p)
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-secondary mb-2">{{ $p->category->name }}</span>
                    <h5 class="card-title fw-bold">{{ $p->name }}</h5>
                    <p class="text-muted small mb-1">Brand: <strong>{{ $p->brand }}</strong> | SKU: {{ $p->sku }}</p>
                    <h6 class="text-success fw-bold mb-3">Rp {{ number_format($p->price, 0, ',', '.') }}</h6>
                </div>
                <form action="{{ route('catalog.store') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                    <input type="number" name="qty" class="form-control form-control-sm" value="1" min="1" max="{{ $p->stock }}" style="width: 70px;" required>
                    <button type="submit" class="btn btn-sm btn-outdoor w-100">Pesan (Stok: {{ $p->stock }})</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<h5 class="fw-bold mb-3">Riwayat Pesanan Saya</h5>
<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myOrders as $o)
                <tr>
                    <td class="fw-bold">{{ $o->invoice_number }}</td>
                    <td>{{ $o->product->name }}</td>
                    <td>{{ $o->qty }}</td>
                    <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $o->status == 'selesai' ? 'bg-success' : ($o->status == 'batal' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ strtoupper($o->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Anda belum memiliki pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection