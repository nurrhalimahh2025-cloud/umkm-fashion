@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="container-fluid p-0 mb-5">
    <div class="position-relative" style="height: 550px; overflow: hidden; background-color: #ffe4e1;">
        <img src="{{ asset('images/cute_banner.png') }}" class="w-100 h-95 object-fit-cover" alt="Cute Fashion Banner">
        <div class="position-absolute top-50 start-0 translate-middle-y p-5 ms-5" style="background: rgba(255,255,255,0.85); max-width: 450px; border-radius: 30px; border: 3px solid #fff;">
            <h1 class="display-4 fw-bold mb-3" style="color: var(--pink-dark);">Hello, Cutie! 🌸</h1>
            <p class="lead mb-4 text-muted" style="font-size: 1.1rem;">Koleksi fashion super gemes buat nemenin hari-harimu yang ceria! Yuk intip~ ✨</p>
            <a href="{{ route('products.index') }}" class="btn btn-pink btn-lg px-5 py-3 shadow-sm hover-scale" style="font-size: 1.2rem;">
                <i class="fas fa-shopping-basket me-2"></i> Shop Now
            </a>
        </div>
    </div>
    <!-- Wave Separator -->
    <div style="margin-top: -50px; position: relative; z-index: 10;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#fff9fb" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>
    </div>
</div>

<div class="container mb-5">
    <!-- Featured Products Grid -->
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
                <a href="{{ route('products.index', ['category' => $cat['name']]) }}" class="stretched-link"></a>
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

<style>
    .transition-scale { transition: transform 0.3s; }
    .transition-scale:hover { transform: scale(1.1); }
    .object-fit-cover { object-fit: cover; }
    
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
</div>

<style>
    .transition-scale { transition: transform 0.3s; }
    .transition-scale:hover { transform: scale(1.1); }
    .object-fit-cover { object-fit: cover; }
</style>
@endsection