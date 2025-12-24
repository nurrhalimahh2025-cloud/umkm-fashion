@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-pink-darker mb-1"><i class="fas fa-boxes me-2"></i>Manajemen Produk</h2>
            <p class="text-muted">Kelola stok dan katalog produk Anda</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-pink rounded-pill shadow-sm px-4">
            <i class="fas fa-plus me-2"></i>Tambah Produk
        </a>
    </div>

    <!-- Stats Overview -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100" style="background: linear-gradient(135deg, #7ec8e3, #5cb3cc) !important;">
                <div class="card-body">
                    <h6 class="fw-bold opacity-75">Total Produk</h6>
                    <h2 class="fw-bold mb-0">{{ $products->total() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-pink text-white h-100" style="background: linear-gradient(135deg, #ffb7c5, #ff8da1) !important;">
                <div class="card-body">
                    <h6 class="fw-bold opacity-75">Total Stok</h6>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Product::sum('stock') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 py-3">
            <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Cari nama produk, kategori..." value="{{ request('search') }}">
                </div>
                <select name="category" class="form-select border-0 bg-light" style="max-width: 200px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="Dress" {{ request('category') == 'Dress' ? 'selected' : '' }}>Dress</option>
                    <option value="Sepatu" {{ request('category') == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                    <option value="Aksesoris" {{ request('category') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                    <option value="Baju" {{ request('category') == 'Baju' ? 'selected' : '' }}>Baju</option>
                    <option value="Celana" {{ request('category') == 'Celana' ? 'selected' : '' }}>Celana</option>
                    <option value="Rok" {{ request('category') == 'Rok' ? 'selected' : '' }}>Rok</option>
                </select>
                <button type="submit" class="btn btn-secondary px-4">Cari</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" style="width: 100px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="rounded-3 overflow-hidden bg-light" style="width: 60px; height: 60px;">
                                @if($product->image)
                                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                                @else
                                    <img src="https://placehold.co/100x100/ffe4e1/ff8da1?text=IMG" class="w-100 h-100 object-fit-cover">
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $product->name }}</div>
                            <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.index', ['category' => $product->category]) }}" class="text-decoration-none">
                                <span class="badge bg-light text-dark border hover-shadow">{{ $product->category }}</span>
                            </a>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if($product->trashed())
                                <span class="badge bg-secondary text-white rounded-pill px-3">Diarsipkan (Stok Habis)</span>
                            @elseif($product->stock <= 5)
                                <span class="badge bg-danger text-white rounded-pill px-3">{{ $product->stock }} (Stok Menipis)</span>
                            @else
                                <span class="badge bg-success text-white rounded-pill px-3">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" title="Edit">
                                    <i class="fas fa-pen fa-xs"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" title="Hapus">
                                        <i class="fas fa-trash fa-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="No Data" style="width: 80px; opacity: 0.5;" class="mb-3">
                            <h6 class="text-muted fw-bold">Belum ada produk</h6>
                            <p class="text-muted small">Mulai tambahkan produk jualan Anda sekarang!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
