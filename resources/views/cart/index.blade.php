@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4 text-center fw-bold text-pink-darker">
                <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja Kamu
            </h2>

            @if(session('cart') && count(session('cart')) > 0)
                <form action="{{ route('cart.checkout') }}" method="POST" id="checkout-form">
                    @csrf
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-pink-soft text-pink-darker">
                                        <tr>
                                            <th scope="col" class="py-3 px-4 text-center" style="width: 50px;">
                                                <input type="checkbox" id="check-all" class="form-check-input border-pink cursor-pointer">
                                            </th>
                                            <th scope="col" class="py-3">Produk</th>
                                            <th scope="col" class="py-3">Harga</th>
                                            <th scope="col" class="py-3">Jumlah</th>
                                            <th scope="col" class="py-3">Subtotal</th>
                                            <th scope="col" class="py-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(session('cart') as $id => $details)
                                            <tr data-id="{{ $id }}">
                                                <td class="px-4 py-3 text-center">
                                                    <input type="checkbox" name="selected_items[]" value="{{ $id }}" class="form-check-input item-check border-pink cursor-pointer" data-subtotal="{{ $details['price'] * $details['quantity'] }}">
                                                </td>
                                                <td class="py-3">
                                                    <div class="d-flex align-items-center">
                                                        @if(isset($details['image']))
                                                            <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="rounded-3 shadow-sm me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        @else
                                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-image text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-semibold text-dark">{{ $details['name'] }}</div>
                                                            <div class="small text-muted">Size: {{ $details['size'] ?? 'All Size' }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                                <td style="width: 150px;">
                                                    <input type="number" 
                                                           value="{{ $details['quantity'] }}" 
                                                           class="form-control form-control-sm border-pink quantity update-cart text-center rounded-pill" 
                                                           min="1">
                                                </td>
                                                <td class="fw-bold text-pink-primary subtotal-display">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-icon remove-from-cart rounded-circle" title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white p-4 border-top-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-4 mb-2 mb-md-0">
                                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                                </a>
                                <div class="text-end">
                                    <h4 class="mb-3 fw-bold text-dark">Total: <span class="text-pink-primary" id="total-price">Rp 0</span></h4>
                                    <button type="submit" class="btn btn-pink rounded-pill px-5 py-2 shadow-sm hover-scale" id="checkout-btn" disabled>
                                        Checkout <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-shopping-basket fa-4x text-muted opacity-50"></i>
                    </div>
                    <h4 class="text-muted mb-4">Yah, keranjangmu masih kosong nih... 🛍️</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-pink rounded-pill px-5 py-3 shadow hover-scale">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script type="module">
    // Update Total Calculation based on checked items
    function calculateTotal() {
        let total = 0;
        $('.item-check:checked').each(function() {
            total += parseFloat($(this).data('subtotal'));
        });
        $('#total-price').text('Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 0 }));
        
        // Enable/Disable Checkout Button
        if ($('.item-check:checked').length > 0) {
            $('#checkout-btn').removeAttr('disabled').removeClass('btn-secondary').addClass('btn-pink');
        } else {
            $('#checkout-btn').attr('disabled', 'disabled').removeClass('btn-pink').addClass('btn-secondary');
        }
    }

    // Initial calculation
    calculateTotal();

    // Check All functionality
    $('#check-all').change(function() {
        $('.item-check').prop('checked', $(this).prop('checked'));
        calculateTotal();
    });

    // Individual Checkbox change
    $('.item-check').change(function() {
        calculateTotal();
        
        // Update master checkbox state
        if ($('.item-check:checked').length == $('.item-check').length) {
            $('#check-all').prop('checked', true);
        } else {
            $('#check-all').prop('checked', false);
        }
    });

    // Existing update cart logic
    $(".update-cart").change(function (e) {
        e.preventDefault();
        var ele = $(this);
        
        $.ajax({
            url: '{{ route('cart.update') }}',
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}', 
                _method: 'PATCH',
                id: ele.parents("tr").attr("data-id"), 
                quantity: ele.parents("tr").find(".quantity").val()
            },
            success: function (response) {
               window.location.reload();
            }
        });
    });

    // Existing remove logic
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();
        var ele = $(this);
        if(confirm("Yakin mau hapus barang lucu ini dari keranjang? 🥺")) {
            $.ajax({
                url: '{{ route('cart.remove') }}',
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}', 
                    _method: 'DELETE',
                    id: ele.parents("tr").attr("data-id")
                },
                success: function (response) {
                    window.location.reload();
                }
            });
        }
    });
</script>
@endsection
