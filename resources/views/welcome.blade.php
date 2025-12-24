@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="container">
    <div class="row min-vh-75 align-items-center justify-content-center text-center">
        <div class="col-md-8">
            <div class="mb-5 fade-in-up">
                <span class="d-inline-block py-2 px-4 rounded-pill bg-pink-soft text-pink-darker fw-bold shadow-sm mb-3" style="font-size: 1.1rem;">
                    ✨ Welcome to Huntrix Fashion ✨
                </span>
                <h1 class="display-3 fw-bold mb-3" style="color: var(--pink-dark); letter-spacing: -1px;">
                    Express Your <span class="text-pink-primary">Cutie</span> Vibe!
                </h1>

                
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('login') }}" class="btn btn-pink btn-lg px-5 py-3 shadow-lg hover-scale">
                        <i class="fas fa-arrow-right-to-bracket me-2"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-white btn-lg px-5 py-3 shadow-lg hover-scale text-pink-darker border-2" style="border-color: var(--pink-soft);">
                        <i class="fas fa-user-plus me-2"></i> Daftar
                    </a>
                </div>
            </div>

            <!-- Cute Features Grid -->
            <div class="row g-4 mt-5">
                <div class="col-md-4 col-sm-6">
                    <div class="p-4 rounded-4 bg-white shadow-sm hover-float h-100 border border-pink-light">
                        <div class="rounded-circle bg-pink-soft d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-star fa-2x text-pink-primary"></i>
                        </div>
                        <h5 class="fw-bold text-pink-dark">Original Local</h5>
                        <p class="text-muted small">Produk lokal Indonesia berkualitas tinggi.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="p-4 rounded-4 bg-white shadow-sm hover-float h-100 border border-pink-light">
                        <div class="rounded-circle bg-pink-soft d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-heart fa-2x text-pink-primary"></i>
                        </div>
                        <h5 class="fw-bold text-pink-dark">Super Cute</h5>
                        <p class="text-muted small">Desain yang bikin kamu tampil beda & percaya diri.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="p-4 rounded-4 bg-white shadow-sm hover-float h-100 border border-pink-light">
                        <div class="rounded-circle bg-pink-soft d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-shipping-fast fa-2x text-pink-primary"></i>
                        </div>
                        <h5 class="fw-bold text-pink-dark">Fast Shipping</h5>
                        <p class="text-muted small">Pengiriman cepat ke seluruh Indonesia.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .min-vh-75 { min-height: 75vh; }
    
    .hover-scale { transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .hover-scale:hover { transform: scale(1.05); }
    
    .hover-float { transition: transform 0.3s ease; }
    .hover-float:hover { transform: translateY(-10px); }
    
    .fade-in-up { animation: fadeInUp 0.8s ease-out; }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .border-pink-light { border-color: #ffe4e1 !important; }
    
    .btn-white { background: white; }
    .btn-white:hover { background: #fff0f5; }
</style>
@endsection
