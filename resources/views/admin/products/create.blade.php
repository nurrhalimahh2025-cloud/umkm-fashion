@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-white border-0 pt-4 pb-3">
                <h2 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2" style="color: var(--pink-dark);"></i>
                    Tambah Produk Fashion Baru
                </h2>
                <p class="text-muted">Isi formulir di bawah untuk menambahkan produk fashion baru</p>
            </div>
            
            <div class="card-body">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" 
                                    id="category" 
                                    name="category" 
                                    required>
                                <option value="">Pilih Kategori</option>
                                <option value="Dress" {{ old('category') == 'Dress' ? 'selected' : '' }}>Dress</option>
                                <option value="Sepatu" {{ old('category') == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                                <option value="Aksesoris" {{ old('category') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                                <option value="Baju" {{ old('category') == 'Baju' ? 'selected' : '' }}>Baju</option>
                                <option value="Celana" {{ old('category') == 'Celana' ? 'selected' : '' }}>Celana</option>
                                <option value="Rok" {{ old('category') == 'Rok' ? 'selected' : '' }}>Rok</option>
                                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('price') is-invalid @enderror" 
                                   id="price" 
                                   name="price" 
                                   min="0" 
                                   step="100" 
                                   value="{{ old('price') }}" 
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('stock') is-invalid @enderror" 
                                   id="stock" 
                                   name="stock" 
                                   min="0" 
                                   value="{{ old('stock') }}" 
                                   required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="size" class="form-label">Ukuran</label>
                            <select class="form-select @error('size') is-invalid @enderror" 
                                    id="size" 
                                    name="size">
                                <option value="">Pilih Ukuran</option>
                                <option value="XS" {{ old('size') == 'XS' ? 'selected' : '' }}>XS</option>
                                <option value="S" {{ old('size') == 'S' ? 'selected' : '' }}>S</option>
                                <option value="M" {{ old('size') == 'M' ? 'selected' : '' }}>M</option>
                                <option value="L" {{ old('size') == 'L' ? 'selected' : '' }}>L</option>
                                <option value="XL" {{ old('size') == 'XL' ? 'selected' : '' }}>XL</option>
                                <option value="XXL" {{ old('size') == 'XXL' ? 'selected' : '' }}>XXL</option>
                                <option value="Free Size" {{ old('size') == 'Free Size' ? 'selected' : '' }}>Free Size</option>
                            </select>
                            @error('size')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label">Warna (Pilih lebih dari satu)</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(['Pink', 'Putih', 'Hitam', 'Cream', 'Lilac', 'Sage Green', 'Biru', 'Merah', 'Kuning', 'Abu-abu', 'Coklat'] as $color)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $color }}" id="color_{{ $color }}" {{ is_array(old('colors')) && in_array($color, old('colors')) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="color_{{ $color }}">
                                            {{ $color }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('colors')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="material" class="form-label">Bahan</label>
                            <input type="text" 
                                   class="form-control @error('material') is-invalid @enderror" 
                                   id="material" 
                                   name="material" 
                                   value="{{ old('material') }}">
                            @error('material')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="image" class="form-label">Gambar Produk</label>
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        <small class="text-muted">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="mt-3 text-center">
                            <img id="imagePreview" 
                                 src="https://via.placeholder.com/300x200/ffcce6/ff66b2?text=Pratinjau+Gambar" 
                                 alt="Pratinjau Gambar" 
                                 class="img-fluid rounded" 
                                 style="max-height: 200px; display: none;">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-pink-outline">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-pink">
                            <i class="fas fa-save me-2"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview image before upload
    document.getElementById('image').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });

    // Dynamic Size Options based on Category
    document.getElementById('category').addEventListener('change', function() {
        const category = this.value;
        const sizeSelect = document.getElementById('size');
        
        // Clear current options
        sizeSelect.innerHTML = '<option value="">Pilih Ukuran</option>';
        
        let sizes = [];
        
        if (category === 'Sepatu') {
            sizes = ['36', '37', '38', '39', '40'];
        } else {
            sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Free Size'];
        }
        
        // Populate options
        sizes.forEach(function(size) {
            const option = document.createElement('option');
            option.value = size;
            option.text = size;
            sizeSelect.appendChild(option);
        });
    });
</script>
@endpush
@endsection