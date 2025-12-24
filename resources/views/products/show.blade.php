@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-white border-0 pt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2" style="color: var(--pink-dark);"></i>
                        Detail Produk
                    </h2>
                    <div class="btn-group">
                        @if(Auth::check() && Auth::user()->role === 'admin')
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning text-white">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        @endif
                        <a href="{{ route('products.index') }}" class="btn btn-pink-outline">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="text-center">
                            @if($product->image)
                                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded product-image">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="height: 250px;">
                                    <i class="fas fa-tshirt fa-5x" style="color: var(--pink-medium);"></i>
                                </div>
                                <small class="text-muted mt-2 d-block">Tidak ada gambar</small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <h3 class="mb-3">{{ $product->name }}</h3>
                        <p class="text-muted mb-4">{{ $product->description }}</p>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Informasi Produk</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <strong><i class="fas fa-tag me-2"></i> Kategori:</strong>
                                        <span class="category-badge ms-2">{{ $product->category }}</span>
                                    </li>
                                    <li class="mb-2">
                                        <strong><i class="fas fa-money-bill-wave me-2"></i> Harga:</strong>
                                        <span class="ms-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    </li>
                                    <li class="mb-2">
                                        <strong><i class="fas fa-boxes me-2"></i> Stok:</strong>
                                        <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }} ms-2">
                                            {{ $product->stock }} pcs
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Spesifikasi</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <strong><i class="fas fa-ruler me-2"></i> Ukuran:</strong>
                                        <span class="ms-2">{{ $product->size ?? 'Tidak ditentukan' }}</span>
                                    </li>
                                    <li class="mb-2">
                                        <strong><i class="fas fa-palette me-2"></i> Warna:</strong>
                                        <span class="ms-2">
                                            @if($product->color)
                                                @foreach(explode(',', $product->color) as $color)
                                                    <span class="badge bg-light text-dark border me-1">{{ trim($color) }}</span>
                                                @endforeach
                                            @else
                                                Tidak ditentukan
                                            @endif
                                        </span>
                                    </li>
                                    <li class="mb-2">
                                        <strong><i class="fas fa-cut me-2"></i> Bahan:</strong>
                                        <span class="ms-2">{{ $product->material ?? 'Tidak ditentukan' }}</span>
                                    </li>
                                    <li class="mb-2">
                                        <strong><i class="fas fa-calendar me-2"></i> Dibuat:</strong>
                                        <span class="ms-2">{{ $product->created_at->format('d M Y H:i') }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Add to Cart (User Only) -->
                        @auth
                            @if(Auth::user()->role !== 'admin')
                            
                            @if($product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="GET" class="mb-4">
                                <div class="mb-3">
                                    <label class="fw-bold mb-2"><i class="fas fa-ruler-combined me-2"></i>Pilih Ukuran:</label>
                                    <select name="size" class="form-select border-pink-light" required>
                                        <option value="" selected disabled>-- Pilih Ukuran --</option>
                                        @if($product->category == 'Sepatu')
                                            @foreach(['36', '37', '38', '39', '40'] as $size)
                                                <option value="{{ $size }}">{{ $size }}</option>
                                            @endforeach
                                        @else
                                            @foreach(['S', 'M', 'L', 'XL'] as $size)
                                                <option value="{{ $size }}">{{ $size }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-pink shadow-sm hover-scale flex-grow-1">
                                        <i class="fas fa-cart-plus me-2"></i> Masukkan Keranjang
                                    </button>
                                    <button type="submit" name="buy_now" value="1" class="btn shadow-sm hover-scale flex-grow-1" style="background-color: #D8B4E2; color: white; border: none;">
                                        <i class="fas fa-shopping-bag me-2"></i> Beli Langsung
                                    </button>
                                </div>
                            </form>
                            @else
                                <div class="alert alert-danger mb-4">
                                    <i class="fas fa-exclamation-circle me-2"></i> Stok barang habis. Tidak dapat dibeli saat ini.
                                </div>
                                <button class="btn btn-secondary w-100 mb-4" disabled>
                                    <i class="fas fa-ban me-2"></i> Stok Habis
                                </button>
                            @endif

                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-success w-100 rounded-pill shadow-sm hover-scale" data-bs-toggle="modal" data-bs-target="#chatModal">
                                    <i class="fas fa-comment-dots me-2"></i> Chat dengan Admin
                                </button>
                            </div>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Chat Modal -->


                <!-- Reviews Section -->
                <div class="mt-5">
                    <h4 class="fw-bold mb-4 text-pink-darker"><i class="fas fa-star text-warning me-2"></i>Ulasan Pelanggan</h4>
                    
                    @auth
                        @if(Auth::user()->role !== 'admin')
                            @php
                                $hasPurchased = \App\Models\Order::where('user_id', Auth::id())
                                    ->whereHas('items', function($q) use ($product) {
                                        $q->where('product_id', $product->id);
                                    })->exists();
                            @endphp

                            @if($hasPurchased)
                            <div class="card card-custom mb-4 border-0 bg-pink-soft">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Tulis Ulasan Anda</h6>
                                    <form action="{{ route('reviews.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Rating</label>
                                            <select name="rating" class="form-select border-pink-light" required>
                                                <option value="5">⭐⭐⭐⭐⭐ (5/5) - Suka Banget!</option>
                                                <option value="4">⭐⭐⭐⭐ (4/5) - Bagus</option>
                                                <option value="3">⭐⭐⭐ (3/5) - Biasa Aja</option>
                                                <option value="2">⭐⭐ (2/5) - Kurang</option>
                                                <option value="1">⭐ (1/5) - Kecewa</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Komentar</label>
                                            <textarea name="comment" class="form-control border-pink-light" rows="3" placeholder="Ceritakan pengalamanmu..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-pink btn-sm">Kirim Ulasan</button>
                                    </form>
                                </div>
                            </div>
                            @endif
                        @endif
                    @endauth

                    <div class="review-list">
                        @forelse($product->reviews as $review)
                            <div class="d-flex mb-4 border-bottom pb-3">
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle bg-gray-200 d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 50px; height: 50px; background-color: #eee;">
                                        {{ substr($review->user->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0">{{ $review->user->name }}</h6>
                                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="text-warning mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-muted opacity-25' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="mb-0 small text-dark">{{ $review->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="far fa-comment-dots fa-2x mb-2 opacity-50"></i>
                                <p>Belum ada ulasan untuk produk ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                
                @if(Auth::id() == $product->user_id || (Auth::user() && Auth::user()->role === 'admin'))
                <div class="d-flex justify-content-between mt-4 pt-4 border-top">
                    <div>
                        <form action="{{ route('products.destroy', $product->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i> Hapus Produk
                            </button>
                        </form>
                    </div>
                    <div>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-pink">
                            <i class="fas fa-edit me-1"></i> Edit Produk
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Chat Modal (Moved Outside) -->
@auth
<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="z-index: 1070;">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0" style="background-color: #ffb7c5; color: #880e4f;">
                <h5 class="modal-title fw-bold" id="chatModalLabel"><i class="fas fa-comments me-2"></i>Tanya Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('chat.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                        @if($product->image)
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" 
                                 class="rounded-3 shadow-sm me-3" 
                                 style="width: 80px; height: 80px; object-fit: cover;" 
                                 alt="{{ $product->name }}">
                        @else
                            <div class="rounded-3 shadow-sm me-3 d-flex align-items-center justify-content-center bg-white text-muted" style="width: 80px; height: 80px;">
                                <i class="fas fa-image fa-2x"></i>
                            </div>
                        @endif
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">{{ $product->name }}</h6>
                            <p class="mb-0 text-pink-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="mb-3">
                        <label for="message" class="form-label fw-bold text-muted">Pesan Anda</label>
                        <textarea class="form-control border-pink-light rounded-3 shadow-sm focus-ring" id="message" name="message" rows="4" placeholder="Halo Admin, apakah produk {{ $product->name }} ready?" required autofocus>Halo Admin, saya mau tanya tentang produk: {{ $product->name }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-5 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pink rounded-pill px-5 shadow-sm hover-scale"><i class="fas fa-paper-plane me-1"></i> Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection