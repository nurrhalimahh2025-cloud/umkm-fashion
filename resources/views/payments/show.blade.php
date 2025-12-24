@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-4">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Pembayaran
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-pink-soft py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-pink-darker">
                            Order #{{ $order->id }}
                        </h5>
                        <span class="badge bg-pink-soft text-pink-darker shadow-sm px-3 py-2 rounded-pill">
                            <i class="fas fa-calendar-alt me-2"></i>Tanggal: {{ $order->created_at->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted small text-uppercase fw-bold mb-3">Status Pesanan</h6>
                            @if($order->status == 'pending')
                                <div class="alert alert-warning d-flex align-items-center rounded-3 p-3" role="alert">
                                    <i class="fas fa-clock fa-2x me-3"></i>
                                    <div>
                                        <div class="fw-bold">Menunggu Pembayaran</div>
                                        <div class="small">Silahkan lakukan pembayaran untuk memproses pesanan ini.</div>
                                    </div>
                                </div>
                            @elseif($order->status == 'paid')
                                <div class="alert alert-success d-flex align-items-center rounded-3 p-3" role="alert">
                                    <i class="fas fa-check-circle fa-2x me-3"></i>
                                    <div>
                                        <div class="fw-bold">Pembayaran Diterima</div>
                                        <div class="small">Terima kasih! Pesananmu sedang diproses.</div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-secondary d-flex align-items-center rounded-3 p-3" role="alert">
                                    <i class="fas fa-info-circle fa-2x me-3"></i>
                                    <div>
                                        <div class="fw-bold">{{ ucfirst($order->status) }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <h6 class="text-muted small text-uppercase fw-bold mb-2">Total Pembayaran</h6>
                            <h2 class="fw-bold text-pink-primary display-6">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h2>
                        </div>
                    </div>

                    <h6 class="text-muted small text-uppercase fw-bold mb-3">Rincian Barang</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered border-pink-light">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3">Produk</th>
                                    <th class="py-3 text-center">Jumlah</th>
                                    <th class="py-3 text-end">Harga Satuan</th>
                                    <th class="py-3 text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="rounded bg-light d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <span class="fw-semibold">{{ $item->product ? $item->product->name : 'Product Removed' }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center py-3">{{ $item->quantity }}</td>
                                        <td class="text-end py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-end py-3 fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-end py-3 fw-bold">Total</td>
                                    <td class="text-end py-3 fw-bold text-pink-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($order->status == 'pending')
                    <div class="mt-4">
                        <h6 class="text-muted small text-uppercase fw-bold mb-3">Pilih Metode Pembayaran</h6>
                        <form action="{{ route('payments.process', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row g-3">
                                <!-- Bank Transfer (BRI) -->
                                <div class="col-md-4">
                                    <label class="card-radio-label h-100">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="card-input-element" onchange="togglePayment(this.value)">
                                        <div class="card card-body h-100">
                                            <div class="text-center">
                                                <i class="fas fa-university fa-2x text-primary mb-2"></i>
                                                <h6 class="fw-bold mb-0">Bank BRI</h6>
                                                <small class="text-muted">Transfer Bank</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <!-- E-Wallet -->
                                <div class="col-md-4">
                                    <label class="card-radio-label h-100">
                                        <input type="radio" name="payment_method" value="e_wallet" class="card-input-element" onchange="togglePayment(this.value)">
                                        <div class="card card-body h-100">
                                            <div class="text-center">
                                                <i class="fas fa-wallet fa-2x text-info mb-2"></i>
                                                <h6 class="fw-bold mb-0">E-Wallet</h6>
                                                <small class="text-muted">Dana</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <!-- COD -->
                                <div class="col-md-4">
                                    <label class="card-radio-label h-100">
                                        <input type="radio" name="payment_method" value="cod" class="card-input-element" onchange="togglePayment(this.value)">
                                        <div class="card card-body h-100">
                                            <div class="text-center">
                                                <i class="fas fa-hand-holding-usd fa-2x text-success mb-2"></i>
                                                <h6 class="fw-bold mb-0">COD</h6>
                                                <small class="text-muted">Bayar Ditempat</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Payment Details Sections -->
                            <div class="mt-4 p-4 border rounded-3 bg-light d-none" id="section-bank">
                                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Instruksi Transfer Bank BRI</h6>
                                <p class="mb-1">Silahkan transfer ke nomor rekening berikut:</p>
                                <div class="alert alert-white border fw-bold fs-5 text-center mb-3">
                                    0812-3456-7890 (a.n Huntrix Shop)
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Upload Bukti Transfer</label>
                                    <input type="file" name="payment_proof" class="form-control" accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill">Kirim Bukti Pembayaran</button>
                            </div>

                            <div class="mt-4 p-4 border rounded-3 bg-light d-none" id="section-wallet">
                                <h6 class="fw-bold text-info mb-3"><i class="fas fa-info-circle me-2"></i>Instruksi E-Wallet</h6>
                                <p class="mb-1">Scan QRIS atau transfer ke nomor:</p>
                                <div class="alert alert-white border fw-bold fs-5 text-center mb-3">
                                    0812-3456-7890 (Dana)
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Upload Bukti Transfer</label>
                                    <input type="file" name="payment_proof" class="form-control" accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-info text-white w-100 rounded-pill">Kirim Bukti Pembayaran</button>
                            </div>

                            <div class="mt-4 p-4 border rounded-3 bg-light d-none" id="section-cod">
                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-truck me-2"></i>Konfirmasi COD</h6>
                                <p class="mb-3">
                                    Pesanan akan langsung diproses. Pastikan alamat Anda sudah benar dan siapkan uang tunai sebesar 
                                    <strong class="text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> saat kurir datang.
                                </p>
                                <button type="submit" class="btn btn-success w-100 rounded-pill">Konfirmasi Pesanan COD</button>
                            </div>

                        </form>
                    </div>

                    <style>
                        .card-input-element {
                            display: none;
                        }
                        .card-radio-label:hover {
                            cursor: pointer;
                        }
                        .card-input-element:checked + .card {
                            border: 2px solid var(--pink-primary);
                            background-color: var(--pink-soft);
                        }
                    </style>

                    <script>
                        function togglePayment(method) {
                            document.getElementById('section-bank').classList.add('d-none');
                            document.getElementById('section-wallet').classList.add('d-none');
                            document.getElementById('section-cod').classList.add('d-none');
                            
                            // Remove required attribute from all file inputs first
                            document.querySelectorAll('input[type="file"]').forEach(input => input.required = false);

                            if(method == 'bank_transfer') {
                                document.getElementById('section-bank').classList.remove('d-none');
                                document.querySelector('#section-bank input[type="file"]').required = true;
                            } else if(method == 'e_wallet') {
                                document.getElementById('section-wallet').classList.remove('d-none');
                                document.querySelector('#section-wallet input[type="file"]').required = true;
                            } else if(method == 'cod') {
                                document.getElementById('section-cod').classList.remove('d-none');
                            }
                        }
                    </script>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
