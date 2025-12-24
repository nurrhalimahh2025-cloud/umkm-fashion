@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0" style="border-radius: 25px; overflow: hidden;">
                <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #a8d8ea 0%, #7ec8e3 100%); color: #2b5f82;">
                    <div class="mb-2">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Admin Login</h3>
                    <small class="opacity-75">Panel Khusus Administrator</small>
                </div>

                <div class="card-body p-5" style="background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);">
                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold" style="color: #4a90a4;">
                                <i class="fas fa-envelope me-1"></i> Alamat Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text border-0" style="background: #e8f4f8; color: #5cb3cc; border-radius: 15px 0 0 15px;">
                                    <i class="fas fa-user-shield"></i>
                                </span>
                                <input id="email" type="email" 
                                    class="form-control form-control-lg border-0 @error('email') is-invalid @enderror" 
                                    name="email" value="{{ old('email', 'admin@huntrix.com') }}" 
                                    required autocomplete="email" autofocus 
                                    placeholder="admin@huntrix.com"
                                    style="background: #e8f4f8; border-radius: 0 15px 15px 0;">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold" style="color: #4a90a4;">
                                <i class="fas fa-lock me-1"></i> Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text border-0" style="background: #e8f4f8; color: #5cb3cc; border-radius: 15px 0 0 15px;">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input id="password" type="password" 
                                    class="form-control form-control-lg border-0 @error('password') is-invalid @enderror" 
                                    name="password" required autocomplete="current-password" 
                                    value="admin123"
                                    placeholder="••••••••"
                                    style="background: #e8f4f8; border-radius: 0 15px 15px 0;">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="border-color: #7ec8e3;">
                                <label class="form-check-label text-muted" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-lg shadow-sm fw-bold" 
                                style="background: linear-gradient(135deg, #7ec8e3 0%, #5cb3cc 100%); color: white; border-radius: 50px; padding: 14px;">
                                <i class="fas fa-sign-in-alt me-2"></i> Masuk Admin
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none" style="color: #7ec8e3;">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Login User
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Cute decoration -->
            <div class="text-center mt-4">
                <span style="color: #a8d8ea;">✧ Admin Panel ✧</span>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control-lg:focus {
        box-shadow: 0 0 0 0.2rem rgba(126, 200, 227, 0.25);
        background: #e8f4f8 !important;
    }
    .form-check-input:checked {
        background-color: #7ec8e3;
        border-color: #7ec8e3;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(126, 200, 227, 0.4) !important;
    }
    .card {
        transition: transform 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection
