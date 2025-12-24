@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container-fluid">
    <!-- Category Carousel/Marquee -->
    <!-- Category Carousel (Manual Scroll) -->
    <div class="mb-5 position-relative py-5" style="background: white; border-radius: 40px; box-shadow: var(--shadow-soft);">
        <h3 class="text-center fw-bold text-pink-darker mb-4" style="font-size: 1.8rem;">✨ Pick Your Cutie Style ✨</h3>
        
        <div class="category-scroll-container d-flex overflow-auto px-4 pb-3" style="scroll-behavior: smooth; -ms-overflow-style: none; scrollbar-width: none;">
            @php
                $categories = [
                    ['name' => 'Dress', 'img' => 'category_dress_real_1766200252921.png'],
                    ['name' => 'Sepatu', 'img' => 'prod_shoes_real_1766051221051.png'],
                    ['name' => 'Aksesoris', 'img' => 'category_accessories_real_1766200302209.png'],
                    ['name' => 'Baju', 'img' => 'prod_baju_real.png'],
                    ['name' => 'Celana', 'img' => 'prod_pants_real_1766051368750.png'],
                    ['name' => 'Rok', 'img' => 'category_skirt_real_1766200272446.png'],
                ];
            @endphp

            @foreach($categories as $cat)
            <div class="category-item mx-2 position-relative rounded-4 overflow-hidden shadow-sm" style="min-width: 200px; height: 300px; flex-shrink: 0;">
                <img src="{{ asset('images/' . $cat['img']) }}" alt="{{ $cat['name'] }}" class="w-100 h-100 object-fit-cover transition-scale">
                <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-pink text-white text-center">
                    <h5 class="fw-bold mb-0 text-shadow">{{ $cat['name'] }}</h5>
                </div>
                <a href="?category={{ $cat['name'] }}" class="stretched-link"></a>
            </div>
            @endforeach
        </div>

        <!-- Scroll Buttons -->
        <button class="btn btn-light rounded-circle shadow position-absolute start-0 top-50 translate-middle-y ms-2" onclick="scrollCategories(-250)" style="width: 40px; height: 40px; z-index: 10;">
            <i class="fas fa-chevron-left text-pink-dark"></i>
        </button>
        <button class="btn btn-light rounded-circle shadow position-absolute end-0 top-50 translate-middle-y me-2" onclick="scrollCategories(250)" style="width: 40px; height: 40px; z-index: 10;">
            <i class="fas fa-chevron-right text-pink-dark"></i>
        </button>
    </div>

    <div class="row mb-5 align-items-center">
        <div class="col-lg-4 mb-3 mb-lg-0">
             <h4 class="fw-bold fs-3" style="color: var(--pink-dark);">Shop Collection</h4>
             <p class="text-muted mb-0">Temukan gaya favoritmu dari koleksi kami.</p>
        </div>
        <div class="col-lg-8">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-lg-end">
                 <!-- Search Form -->
                 <form action="{{ route('products.index') }}" method="GET" class="flex-grow-1 flex-lg-grow-0">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden border-pink-light">
                        <select name="category" class="form-select border-0 bg-white ps-3 text-muted" style="max-width: 130px; cursor: pointer;" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="Dress" {{ request('category') == 'Dress' ? 'selected' : '' }}>Dress</option>
                            <option value="Sepatu" {{ request('category') == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                            <option value="Aksesoris" {{ request('category') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="Baju" {{ request('category') == 'Baju' ? 'selected' : '' }}>Baju</option>
                            <option value="Celana" {{ request('category') == 'Celana' ? 'selected' : '' }}>Celana</option>
                            <option value="Rok" {{ request('category') == 'Rok' ? 'selected' : '' }}>Rok</option>
                        </select>
                        <div class="vr bg-light"></div>
                        <input type="search" name="search" class="form-control border-0 ps-3" placeholder="Cari baju lucu..." value="{{ request('search') }}" style="min-width: 200px;">
                        <button class="btn btn-pink px-4" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                 <!-- Sort/Filter -->
                 <div class="dropdown">
                     <button class="btn btn-white border border-pink-light shadow-sm rounded-pill px-4 py-2 dropdown-toggle w-100 text-muted" type="button" data-bs-toggle="dropdown" style="height: 100%;">
                         <i class="fas fa-sort me-2 text-pink-primary"></i>Urutkan
                     </button>
                     <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 mt-2" style="min-width: 200px;">
                         <li><a class="dropdown-item rounded-3 py-2 mb-1" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}"><i class="fas fa-clock me-2 text-muted"></i>Terbaru</a></li>
                         <li><a class="dropdown-item rounded-3 py-2 mb-1" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}"><i class="fas fa-sort-amount-down-alt me-2 text-muted"></i>Harga Terendah</a></li>
                         <li><a class="dropdown-item rounded-3 py-2 mb-1" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}"><i class="fas fa-sort-amount-up me-2 text-muted"></i>Harga Tertinggi</a></li>
                         <li><a class="dropdown-item rounded-3 py-2" href="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}"><i class="fas fa-font me-2 text-muted"></i>Nama A-Z</a></li>
                     </ul>
                 </div>
            </div>
        </div>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-5">
            <h4 class="fw-bold">No products found</h4>
            <p class="text-muted">Stay tuned for our latest collection!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-md-3 col-6"> <!-- 2 columns on mobile, 4 on desktop -->
                <div class="card card-custom h-100 border-0 shadow-sm" style="border-radius: 25px;">
                    <div class="position-relative">
                        <div class="img-wrapper" style="aspect-ratio: 1/1; overflow: hidden; background: var(--pink-soft); border-radius: 25px 25px 0 0;">
                            @if($product->image)
                                <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                            @else
                                <img src="https://placehold.co/400x400/ffe4e1/ff8da1?text={{ urlencode($product->name) }}" class="w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                            @endif
                        </div>
                        
                        <!-- Quick Actions Overlay -->
                        <!-- User management removed for customer view -->

                        <div class="position-absolute bottom-0 start-0 w-100 p-3 opacity-0 hover-visible transition-opacity">
                             <a href="{{ route('products.show', $product->id) }}" class="btn btn-pink w-100 rounded-pill shadow-sm">
                                <i class="fas fa-eye me-1"></i> Lihat Detail
                             </a>
                        </div>
                    </div>
                    
                    <div class="card-body px-3 pt-3 pb-4 text-center">
                        <span class="badge bg-pink-soft text-pink-dark fw-bold mb-2 rounded-pill px-3">{{ $product->category }}</span>
                        <h6 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                        <div class="d-flex justify-content-center align-items-center mt-2">
                            <span class="text-pink-primary fw-bold fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $products->links() }}
        </div>
    @endif

<style>
    .card-custom:hover .hover-visible { opacity: 1 !important; }
    .transition-opacity { transition: opacity 0.3s ease; }
    .fw-600 { font-weight: 600; }
    
    /* Hide scrollbar for Chrome, Safari and Opera */
    .category-scroll-container::-webkit-scrollbar {
        display: none;
    }
    
    .bg-gradient-pink {
        background: linear-gradient(to top, rgba(255, 141, 161, 0.9), transparent);
    }
    
    .text-shadow {
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
</style>

<script>
    function scrollCategories(amount) {
        const container = document.querySelector('.category-scroll-container');
        container.scrollBy({
            left: amount,
            behavior: 'smooth'
        });
    }
</script>
</style>
@endsection