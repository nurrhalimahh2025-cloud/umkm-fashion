@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1" style="color: #5cb3cc;">
                <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
            </h2>
            <p class="text-muted mb-0">Dashboard ringkasan bisnis Huntrix Fashion</p>
        </div>
        <div>
            <span class="badge rounded-pill px-3 py-2" style="background-color: #e8f4f8; color: #5cb3cc;">
                <i class="fas fa-calendar me-1"></i>{{ date('d M Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <!-- Total Pendapatan -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-body p-4" style="background: linear-gradient(135deg, #5cb3cc 0%, #7ec8e3 100%);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white opacity-75 small fw-bold text-uppercase mb-2">Total Pendapatan</p>
                            <h3 class="fw-bold text-white mb-0">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2);">
                            <i class="fas fa-wallet fa-lg text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Pesanan -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-bold text-uppercase mb-2">Total Pesanan</p>
                            <h3 class="fw-bold mb-0" style="color: #5cb3cc;">{{ $stats['total_orders'] }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #e8f4f8;">
                            <i class="fas fa-shopping-bag" style="color: #5cb3cc;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Produk -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-bold text-uppercase mb-2">Total Produk</p>
                            <h3 class="fw-bold mb-0" style="color: #5cb3cc;">{{ $stats['total_products'] }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #e8f4f8;">
                            <i class="fas fa-box" style="color: #5cb3cc;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-4 px-4 rounded-top-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: #5cb3cc;">
                    <i class="fas fa-list me-2"></i>Pesanan Terbaru
                </h5>
                <span class="badge rounded-pill px-3 py-2" style="background-color: #e8f4f8; color: #888;">
                    {{ count($latest_orders) }} pesanan
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f0f9ff;">
                        <tr>
                            <th class="ps-4 py-3 fw-bold text-muted small">ID</th>
                            <th class="py-3 fw-bold text-muted small">PEMBELI</th>
                            <th class="py-3 fw-bold text-muted small">PRODUK</th>
                            <th class="py-3 fw-bold text-muted small">TOTAL</th>
                            <th class="py-3 fw-bold text-muted small">STATUS</th>
                            <th class="py-3 fw-bold text-muted small">TANGGAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latest_orders as $order)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold" style="color: #5cb3cc;">#{{ $order->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #7ec8e3;">
                                        <i class="fas fa-user text-white small"></i>
                                    </div>
                                    <span class="fw-semibold">{{ $order->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                @foreach($order->items as $item)
                                    <span class="badge rounded-pill px-2 py-1 me-1 mb-1" style="background-color: #e8f4f8; color: #5cb3cc; font-weight: 500;">
                                        {{ $item->product->name ?? 'Produk' }} ({{ $item->size ?? 'All Size' }} x{{ $item->quantity }})
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <span class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                @if($order->cancellation_requested)
                                    <span class="badge bg-danger rounded-pill px-2 py-1 mb-1">Minta Batal</span>
                                    <form action="{{ route('admin.approve_cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui pembatalan pesanan ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-outline-danger rounded-pill" title="Setujui Batal">
                                            <i class="fas fa-check"></i> Terima
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reject_cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak pembatalan pesanan ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-outline-secondary rounded-pill" title="Tolak Batal">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>
                                @elseif($order->status == 'pending')
                                    <span class="badge rounded-pill px-3 py-2 bg-warning text-dark border border-warning">
                                        <i class="fas fa-hourglass-half me-1"></i>Belum Lunas
                                    </span>
                                @else
                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm" style="width: 140px;">
                                            <select name="status" class="form-select form-select-sm rounded-start-pill border-secondary" style="font-size: 0.8rem; padding-left: 0.5rem;" onchange="this.form.submit()">
                                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </div>
                                    </form>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small">{{ $order->created_at->format('d M Y') }}</span>
                                <br>
                                <span class="text-muted small opacity-75">{{ $order->created_at->format('H:i') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada data penjualan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
