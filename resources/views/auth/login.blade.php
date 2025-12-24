@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-custom shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header text-center py-4" style="background: var(--gradient-primary); color: white;">
                    <h3 class="fw-bold mb-0"><i class="fas fa-sign-in-alt me-2"></i>{{ __('Login Member') }}</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold text-pink-darker">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink-light border-pink-light text-pink-dark">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Masukkan email kamu...">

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
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password...">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">
                                    {{ __('Ingat Saya') }}
                                </label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a class="btn btn-link text-pink-dark text-decoration-none small" href="{{ route('password.request') }}">
                                    {{ __('Lupa Password?') }}
                                </a>
                            @endif
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-pink btn-lg shadow">
                                {{ __('Masuk Sekarang') }} <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0 text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-pink-dark fw-bold text-decoration-none">Daftar dulu yuk!</a></p>
                        </div>
                        
                        <hr class="my-4" style="border-color: #ffe4e1;">
                        
                        <div class="text-center">
                            <a href="{{ route('admin.login') }}" class="text-muted text-decoration-none small">
                                <i class="fas fa-shield-alt me-1"></i> Login sebagai Admin
                            </a>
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
