@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4 text-center fw-bold text-pink-darker">
                <i class="fas fa-money-bill-wave me-2"></i>Pembayaran & Pesanan
            </h2>



            @if($orders->count() > 0)
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-pink-soft text-pink-darker">
                                    <tr>
                                        <th scope="col" class="py-3 px-4">ID Order</th>
                                        <th scope="col" class="py-3">Tanggal</th>
                                        <th scope="col" class="py-3">Total Belanja</th>
                                        <th scope="col" class="py-3">Status</th>
                                        <th scope="col" class="py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td class="px-4 py-3 fw-semibold">#{{ $order->id }}</td>
                                            <td class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</td>
                                            <td class="fw-bold text-pink-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            <td>
                                                @if($order->status == 'pending')
                                                    <span class="badge bg-warning text-dark rounded-pill px-3">Pending</span>
                                                @elseif($order->status == 'paid')
                                                    <span class="badge bg-success rounded-pill px-3">Lunas</span>
                                                @elseif($order->status == 'shipped')
                                                    <span class="badge bg-info text-white rounded-pill px-3">Dikirim</span>
                                                @else
                                                    <span class="badge bg-secondary rounded-pill px-3">{{ ucfirst($order->status) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                            <td class="text-center">
                                                @if($order->status == 'pending')
                                                    <a href="{{ route('payments.show', $order->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 mb-1">
                                                        <i class="fas fa-wallet me-1"></i> Bayar
                                                    </a>
                                                    
                                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 mb-1">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                    </form>
                                                @elseif(in_array($order->status, ['paid', 'processing']))
                                                    @if($order->cancellation_requested)
                                                        <span class="badge bg-warning text-dark rounded-pill px-3">
                                                            <i class="fas fa-clock me-1"></i> Menunggu Persetujuan Batal
                                                        </span>
                                                    @else
                                                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ajukan pembatalan pesanan ke admin?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3 mb-1">
                                                                <i class="fas fa-undo me-1"></i> Ajukan Batal
                                                            </button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <a href="{{ route('payments.show', $order->id) }}" class="btn btn-sm btn-light rounded-pill px-3 mb-1 text-muted">
                                                        <i class="fas fa-eye me-1"></i> Lihat
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-receipt fa-4x text-muted opacity-50"></i>
                    </div>
                    <h4 class="text-muted mb-4">Belum ada pesanan nih... Yuk belanja! 🛍️</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-pink rounded-pill px-5 py-3 shadow hover-scale">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
