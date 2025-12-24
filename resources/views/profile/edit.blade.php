@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom border-0 shadow-lg" style="border-radius: 30px;">
                <div class="card-header bg-white border-0 text-center pt-5 pb-0">
                    <h3 class="fw-bold text-pink-darker mb-0"><i class="fas fa-user-edit me-2"></i>Edit Profil</h3>
                    <p class="text-muted small">Perbarui informasi pribadimu agar kami mengenalmu lebih dekat! ✨</p>
                </div>

                <div class="card-body p-5">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Avatar Upload -->
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block">
                                <div class="rounded-circle overflow-hidden border border-3 border-white shadow-sm" style="width: 150px; height: 150px; background-color: #ffe4e1;">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" id="avatarPreview" class="w-100 h-100 object-fit-cover" alt="Profile Picture">
                                    @else
                                        <div id="avatarPlaceholder" class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-dark">
                                            <i class="fas fa-user fa-4x"></i>
                                        </div>
                                        <img src="" id="avatarPreview" class="w-100 h-100 object-fit-cover d-none" alt="Profile Picture">
                                    @endif
                                </div>
                                <label for="avatar" class="position-absolute bottom-0 end-0 bg-pink text-white rounded-circle p-2 shadow-sm border border-2 border-white cursor-pointer hover-scale" style="width: 40px; height: 40px; cursor: pointer;">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" id="avatar" name="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                            @error('avatar')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted mt-2">Format: JPG, PNG (Max 2MB)</div>
                        </div>

                        <div class="row g-4">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold text-muted small text-uppercase">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-pink-primary ps-3"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control border-start-0 rounded-end-pill py-2 ps-1 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name')
                                    <div class="text-danger small mt-1 ps-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold text-muted small text-uppercase">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-pink-primary ps-3"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0 rounded-end-pill py-2 ps-1 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1 ps-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold text-muted small text-uppercase">No. Handphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-pink-primary ps-3"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control border-start-0 rounded-end-pill py-2 ps-1 @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                                </div>
                                @error('phone')
                                    <div class="text-danger small mt-1 ps-3">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Address -->
                            <div class="col-12">
                                <label for="address" class="form-label fw-bold text-muted small text-uppercase">Alamat Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 border-bottom-0 rounded-top-left-3 align-items-start pt-2 text-pink-primary ps-3"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea class="form-control border-start-0 rounded-3 rounded-start-0 py-2 ps-1 @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Masukkan alamat pengiriman lengkap...">{{ old('address', $user->address) }}</textarea>
                                </div>
                                @error('address')
                                    <div class="text-danger small mt-1 ps-3">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                            <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 py-2">Batal</a>
                            <button type="submit" class="btn btn-pink rounded-pill px-5 py-2 shadow-sm hover-scale">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var preview = document.getElementById('avatarPreview');
                var placeholder = document.getElementById('avatarPlaceholder');
                
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if(placeholder) placeholder.classList.add('d-none');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .form-control:focus, .form-select:focus {
        border-color: var(--pink-primary);
        box-shadow: 0 0 0 0.25rem rgba(255, 183, 197, 0.25);
    }
    .input-group-text { border-color: #dee2e6; }
</style>
@endsection
