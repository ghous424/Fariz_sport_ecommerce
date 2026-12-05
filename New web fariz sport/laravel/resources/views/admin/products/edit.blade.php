@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('header', 'Edit Produk')

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Produk
        </a>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="productForm()">
        @csrf
        @method('PUT')

        {{-- Info Dasar --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Informasi Dasar</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group mb-0 md:col-span-2">
                    <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-input" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" class="form-select bg-slate-100 border-slate-200" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->kategori_produk_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="form-input">
                    @error('brand')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="form-group mt-4 mb-0">
                <label class="form-label">Deskripsi Lengkap <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" class="form-input" required>{{ old('description', $product->description) }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Harga & Stok --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Harga & Inventori</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group mb-0">
                    <label class="form-label">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-input" min="0" required>
                    @error('price')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-input" min="0" required>
                    <p class="text-[10px] text-slate-500 mt-1">Stok ini digunakan jika produk tidak memiliki varian.</p>
                    @error('stock')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-input">
                    @error('sku')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Berat (gram) <span class="text-red-500">*</span></label>
                    <input type="number" name="weight" value="{{ old('weight', $product->weight) }}" class="form-input" min="0" required>
                    @error('weight')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Gambar Aktif --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Foto Saat Ini</h3>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                @foreach($product->images as $image)
                <div class="relative group rounded-xl overflow-hidden border {{ $image->is_primary ? 'border-blue-600' : 'border-slate-200' }}">
                    <img src="{{ Storage::url($image->image_path) }}" class="w-full h-32 object-cover" alt="">
                    @if($image->is_primary)
                    <span class="absolute top-2 left-2 bg-blue-600 text-fs-black-950 text-[10px] font-bold px-2 py-1 rounded">Utama</span>
                    @endif
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button type="button" onclick="deleteImage('{{ route('admin.products.images.delete', [$product->id, $image->id]) }}')" class="btn-dark btn-sm text-red-400 hover:text-red-300">
                            Hapus
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="form-group mb-0 border-t border-slate-200 pt-4">
                <label class="form-label">Upload Foto Tambahan / Baru</label>
                <input type="file" name="images[]" class="form-input py-2 bg-slate-100 border-slate-200" accept="image/*" multiple>
                @error('images.*')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Varian --}}
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4 border-b border-slate-200 pb-2">
                <h3 class="text-lg font-bold text-slate-900">Varian Produk (Opsional)</h3>
                <button type="button" @click="addVariant" class="btn-dark btn-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Varian
                </button>
            </div>
            
            <div class="space-y-4">
                <template x-for="(variant, index) in variants" :key="index">
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-100 flex flex-wrap gap-4 items-start">
                        <input type="hidden" :name="`variants[${index}][id]`" x-model="variant.id">
                        
                        <div class="flex-1 min-w-[150px]">
                            <label class="form-label text-xs">Nama Varian (Misal: Merah, Size 42)</label>
                            <input type="text" :name="`variants[${index}][name]`" x-model="variant.name" class="form-input text-sm">
                        </div>
                        <div class="w-24">
                            <label class="form-label text-xs">Stok</label>
                            <input type="number" :name="`variants[${index}][stock]`" x-model="variant.stock" class="form-input text-sm" min="0">
                        </div>
                        <div class="w-32">
                            <label class="form-label text-xs">Harga (+/-)</label>
                            <input type="number" :name="`variants[${index}][price_adjustment]`" x-model="variant.price_adjustment" class="form-input text-sm">
                        </div>
                        <div class="w-32">
                            <label class="form-label text-xs">SKU Varian</label>
                            <input type="text" :name="`variants[${index}][sku]`" x-model="variant.sku" class="form-input text-sm">
                        </div>
                        <div class="pt-6">
                            <button type="button" @click="removeVariant(index)" class="text-red-500 hover:text-red-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
                <div x-show="variants.length === 0" class="text-center py-4 text-sm text-slate-500">
                    Belum ada varian. Klik "Tambah Varian" untuk menambahkan.
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Status Produk</h3>
            
            <div class="flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="form-checkbox text-blue-600 bg-slate-100 border-slate-200 focus:ring-blue-600 rounded" {{ $product->is_active ? 'checked' : '' }}>
                    <span class="text-sm text-slate-900">Aktif (Ditampilkan di Toko)</span>
                </label>
                
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="form-checkbox text-blue-600 bg-slate-100 border-slate-200 focus:ring-blue-600 rounded" {{ $product->is_featured ? 'checked' : '' }}>
                    <span class="text-sm text-slate-900">Produk Unggulan</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>

    </form>
    
    {{-- Hidden form for deleting images --}}
    <form id="delete-image-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function deleteImage(url) {
    if(confirm('Hapus foto ini?')) {
        const form = document.getElementById('delete-image-form');
        form.action = url;
        form.submit();
    }
}

@php
    $variantRows = $product->variants->map(function ($v) {
        return ['id' => $v->id, 'name' => $v->name, 'stock' => $v->stock, 'price_adjustment' => (float) $v->price_modifier, 'sku' => $v->sku_suffix];
    })->values();
@endphp
document.addEventListener('alpine:init', () => {
    Alpine.data('productForm', () => ({
        variants: {!! json_encode($variantRows) !!},
        
        addVariant() {
            this.variants.push({
                id: null,
                name: '',
                stock: 0,
                price_adjustment: 0,
                sku: ''
            });
        },
        removeVariant(index) {
            this.variants.splice(index, 1);
        }
    }));
});
</script>
@endsection
