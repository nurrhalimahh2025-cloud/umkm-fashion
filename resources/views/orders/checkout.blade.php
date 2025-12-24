@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4" style="letter-spacing: -0.5px;">SECURE CHECKOUT</h4>
            
            <div class="card card-custom border-0 shadow-lg" style="border-radius: 30px; overflow: hidden;">
                <div class="card-body p-5">
                    <div class="row align-items-center mb-5">
                        <div class="col-md-4 text-center">
                            <div class="bg-white p-3 shadow-sm" style="border-radius: 25px; transform: rotate(-3deg);">
                                @if($product->image)
                                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" class="w-100 rounded-4" alt="{{ $product->name }}">
                                @else
                                    <div class="w-100 d-flex align-items-center justify-content-center text-muted rounded-4 bg-pink-bg" style="height: 200px;">
                                        <i class="fas fa-heart fa-3x text-pink-secondary"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-pink-soft text-pink-dark fw-bold mb-3 px-3 py-2 rounded-pill">
                                <i class="fas fa-star me-1"></i> Excellent Choice!
                            </span>
                            <h3 class="fw-bold mb-2 text-dark">{{ $product->name }}</h3>
                            <h2 class="text-pink-primary fw-bold mb-3 display-6">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                            <p class="text-muted" style="font-size: 1.1rem; line-height: 1.6;">{{ $product->description }}</p>
                        </div>
                    </div>
                    
                    <div class="p-4 bg-pink-bg rounded-4 mb-4 border border-white shadow-inner">
                        <h5 class="fw-bold mb-4 text-pink-dark"><i class="fas fa-clipboard-check me-2"></i> Order Details</h5>
                        
                        <form action="{{ route('orders.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Berapa Banyak?</label>
                                    <input type="number" name="quantity" class="form-control rounded-pill p-3 border-0 shadow-sm" value="{{ $quantity }}" min="1" max="{{ $product->stock }}" required placeholder="1">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Bayar Pakai Apa?</label>
                                    <select name="payment_method" class="form-select rounded-pill p-3 border-0 shadow-sm" style="cursor: pointer;">
                                        <option value="transfer_bca">🏦 Bank Transfer (BCA)</option>
                                        <option value="qris">🤳 QRIS (Sat set!)</option>
                                        <option value="cod">🏠 COD (Bayar di Rumah)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-pink btn-lg shadow-lg py-3" style="font-size: 1.2rem;">
                                    <i class="fas fa-check-circle me-2"></i> Checkout Sekarang 💖
                                </button>
                                <small class="text-center text-muted mt-3">Tenang, transaksimu aman 100%!</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
