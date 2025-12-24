@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-white border-0 pt-4 pb-3">
                <h2 class="card-title mb-0">
                    <i class="fas fa-edit me-2" style="color: var(--pink-dark);"></i>
                    Edit Produk Fashion
                </h2>
                <p class="text-muted">Perbarui informasi produk fashion Anda</p>
            </div>
            
            <div class="card-body">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $product->name) }}" 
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
                                <option value="Dress" {{ old('category', $product->category) == 'Dress' ? 'selected' : '' }}>Dress</option>
                                <option value="Sepatu" {{ old('category', $product->category) == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                                <option value="Aksesoris" {{ old('category', $product->category) == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                                <option value="Baju" {{ old('category', $product->category) == 'Baju' ? 'selected' : '' }}>Baju</option>
                                <option value="Celana" {{ old('category', $product->category) == 'Celana' ? 'selected' : '' }}>Celana</option>
                                <option value="Rok" {{ old('category', $product->category) == 'Rok' ? 'selected' : '' }}>Rok</option>
                                <option value="Lainnya" {{ old('category', $product->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                  required>{{ old('description', $product->description) }}</textarea>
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
                                   value="{{ old('price', $product->price) }}" 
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
                                   value="{{ old('stock', $product->stock) }}" 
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
                                <option value="XS" {{ old('size', $product->size) == 'XS' ? 'selected' : '' }}>XS</option>
                                <option value="S" {{ old('size', $product->size) == 'S' ? 'selected' : '' }}>S</option>
                                <option value="M" {{ old('size', $product->size) == 'M' ? 'selected' : '' }}>M</option>
                                <option value="L" {{ old('size', $product->size) == 'L' ? 'selected' : '' }}>L</option>
                                <option value="XL" {{ old('size', $product->size) == 'XL' ? 'selected' : '' }}>XL</option>
                                <option value="XXL" {{ old('size', $product->size) == 'XXL' ? 'selected' : '' }}>XXL</option>
                                <option value="Free Size" {{ old('size', $product->size) == 'Free Size' ? 'selected' : '' }}>Free Size</option>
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
                                @php
                                    $savedColors = $product->color ? array_map('trim', explode(',', $product->color)) : [];
                                @endphp
                                @foreach(['Pink', 'Putih', 'Hitam', 'Cream', 'Lilac', 'Sage Green', 'Biru', 'Merah', 'Kuning', 'Abu-abu', 'Coklat'] as $colorOption)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $colorOption }}" id="color_{{ $colorOption }}" 
                                            {{ (is_array(old('colors')) && in_array($colorOption, old('colors'))) || in_array($colorOption, $savedColors) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="color_{{ $colorOption }}">
                                            {{ $colorOption }}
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
                                   value="{{ old('material', $product->material) }}">
                            @error('material')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="image" class="form-label">Gambar Produk</label>
                        
                        @if($product->image)
                            <div class="mb-3">
                                <p class="mb-1">Gambar Saat Ini:</p>
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded mb-2" 
                                     style="max-height: 150px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="removeImage" name="remove_image">
                                    <label class="form-check-label" for="removeImage">
                                        Hapus gambar saat ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        
                        <input type="file" 
                               class="form-control @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="mt-3 text-center">
                            <img id="imagePreview" 
                                 src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200/ffcce6/ff66b2?text=Pratinjau+Gambar' }}" 
                                 alt="Pratinjau Gambar" 
                                 class="img-fluid rounded" 
                                 style="max-height: 200px;">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-pink-outline">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <div>
                            <button type="submit" class="btn btn-pink">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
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
            }
            
            reader.readAsDataURL(file);
        }
    });
    
    // Handle remove image checkbox
    document.getElementById('removeImage')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        if (this.checked) {
            preview.src = 'https://via.placeholder.com/300x200/ffcce6/ff66b2?text=Gambar+Akan+Dihapus';
            preview.style.opacity = '0.5';
        } else {
            preview.src = '{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200/ffcce6/ff66b2?text=Pratinjau+Gambar' }}';
            preview.style.opacity = '1';
        }
    });

    // Dynamic Size Options based on Category
    function updateSizeOptions(category, selectedSize = null) {
        const sizeSelect = document.getElementById('size');
        
        // Save current selection if not provided
        if (!selectedSize) {
            selectedSize = sizeSelect.value;
        }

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
            if (size === selectedSize) {
                option.selected = true;
            }
            sizeSelect.appendChild(option);
        });
    }

    // Init on load
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('category');
        updateSizeOptions(categorySelect.value, '{{ $product->size }}');
    });

    // On change
    document.getElementById('category').addEventListener('change', function() {
        updateSizeOptions(this.value);
    });
</script>
@endpush
@endsection