@extends('layouts.app')

@section('title', 'Riwayat Pembelian')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4 text-pink-darker">Riwayat Pembelian 🛍️</h2>

    {{-- Duplicate header removed --}}

    @if($orders->count() > 0)
        <div class="row">
            <div class="col-md-12">
                @foreach($orders as $order)
                <div class="card card-custom mb-4 border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-pink-darker">Order #{{ $order->id }}</span>
                            <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                            @elseif($order->status == 'paid')
                                <span class="badge bg-info text-white">Sudah Dibayar</span>
                            @elseif($order->status == 'shipped')
                                <span class="badge bg-primary">Dikirim</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->status }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr class="border-bottom">
                                        <td style="width: 80px;">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : Storage::url($item->product->image) }}" alt="" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-pink-soft rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-image text-pink-primary"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <h6 class="mb-0 fw-bold">{{ $item->product->name ?? 'Produk Dihapus' }}</h6>
                                            <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                                        </td>
                                        <td class="text-end fw-bold text-pink-dark align-middle">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end align-items-center mt-3">
                            <div class="me-auto">
                                @if($order->status == 'pending')
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                                            <i class="fas fa-times me-1"></i> Batalkan Pesanan
                                        </button>
                                    </form>
                                @elseif(in_array($order->status, ['paid', 'processing']))
                                    @if($order->cancellation_requested)
                                        <button class="btn btn-secondary btn-sm rounded-pill" disabled>
                                            <i class="fas fa-clock me-1"></i> Menunggu Persetujuan Batal
                                        </button>
                                    @else
                                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Pesanan sedang diproses. Apakah Anda ingin mengajukan pembatalan? Admin perlu menyetujui ini.');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                                                <i class="fas fa-exclamation-circle me-1"></i> Ajukan Pembatalan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                            <h5 class="mb-0 fw-bold">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-bag fa-4x text-pink-soft"></i>
            </div>
            <h4 class="fw-bold text-muted mb-3">Belum Ada Pembelian</h4>
            <p class="text-muted mb-4">Kamu belum pernah berbelanja di sini.</p>
            <a href="{{ route('products.index') }}" class="btn btn-pink px-5 py-3 hover-scale">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
