@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('header', 'Tambah Produk Baru')

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Produk
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="productForm()">
        @csrf

        {{-- Info Dasar --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Informasi Dasar</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group mb-0 md:col-span-2">
                    <label class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" class="form-select bg-slate-100 border-slate-200" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" class="form-input">
                    @error('brand')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="form-group mt-4 mb-0">
                <label class="form-label">Deskripsi Lengkap <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" class="form-input" required>{{ old('description') }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Harga & Stok --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Harga & Inventori</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group mb-0">
                    <label class="form-label">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" class="form-input" min="0" required>
                    @error('price')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-input" min="0" required>
                    <p class="text-[10px] text-slate-500 mt-1">Stok ini digunakan jika produk tidak memiliki varian.</p>
                    @error('stock')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" class="form-input">
                    @error('sku')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Berat (gram) <span class="text-red-500">*</span></label>
                    <input type="number" name="weight" value="{{ old('weight') }}" class="form-input" min="0" required>
                    @error('weight')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Gambar --}}
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Foto Produk</h3>
            
            <div class="form-group mb-0">
                <label class="form-label">Upload Foto (Bisa lebih dari 1)</label>
                <input type="file" name="images[]" class="form-input py-2 bg-slate-100 border-slate-200" accept="image/*" multiple>
                <p class="text-[10px] text-slate-500 mt-1">Format: JPG, PNG. Foto pertama akan menjadi foto utama.</p>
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
                    <input type="checkbox" name="is_active" value="1" class="form-checkbox text-blue-600 bg-slate-100 border-slate-200 focus:ring-blue-600 rounded" checked>
                    <span class="text-sm text-slate-900">Aktif (Ditampilkan di Toko)</span>
                </label>
                
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="form-checkbox text-blue-600 bg-slate-100 border-slate-200 focus:ring-blue-600 rounded">
                    <span class="text-sm text-slate-900">Produk Unggulan</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Produk</button>
        </div>

    </form>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productForm', () => ({
        variants: [],
        addVariant() {
            this.variants.push({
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
