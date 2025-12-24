@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header text-center py-4" style="background: var(--gradient-primary); color: white;">
                    <h3 class="fw-bold mb-0"><i class="fas fa-crown me-2"></i>{{ __('Daftar Member Baru') }}</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold text-pink-darker">{{ __('Nama Lengkap') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink-light border-pink-light text-pink-dark">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Masukkan nama cantikmu...">
                                
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold text-pink-darker">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink-light border-pink-light text-pink-dark">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="example@email.com">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold text-pink-darker">{{ __('Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink-light border-pink-light text-pink-dark">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Rahasia dong...">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="password-confirm" class="form-label fw-bold text-pink-darker">{{ __('Konfirmasi Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink-light border-pink-light text-pink-dark">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password" placeholder="Tulis ulang password...">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-pink btn-lg shadow">
                                {{ __('Daftar Sekarang') }} <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-pink-dark fw-bold text-decoration-none">Login disini</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control-lg {
        border-radius: 0 10px 10px 0;
        border: 2px solid #ffe6f2;
        padding: 12px 20px;
        font-size: 1rem;
    }
    .form-control-lg:focus {
        border-color: var(--pink-dark);
        box-shadow: 0 0 0 0.2rem rgba(255, 102, 178, 0.25);
    }
    .input-group-text {
        border-radius: 10px 0 0 10px;
        border: 2px solid #ffe6f2;
        border-right: none;
        background-color: #fff0f5;
        color: var(--pink-dark);
    }
    .text-pink-darker {
        color: var(--pink-darker);
    }
</style>
@endsection
