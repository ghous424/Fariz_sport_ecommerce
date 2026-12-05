@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('header', 'Edit Kategori')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Kategori
        </a>
    </div>

    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="card p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="form-group mb-0">
            <label class="form-label">Nama Kategori <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-input" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Induk Kategori (Opsional)</label>
            <select name="parent_id" class="form-select bg-slate-100 border-slate-200">
                <option value="">-- Tidak ada (Sebagai Kategori Utama) --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('parent_id', $category->induk_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('parent_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Ikon Kategori Saat Ini</label>
            @if($category->image)
            <div class="mb-3">
                <img src="{{ Storage::url($category->image) }}" alt="" class="w-20 h-20 rounded bg-slate-100 border border-slate-200 object-cover">
            </div>
            @else
            <p class="text-sm text-slate-500 mb-3">Tidak ada ikon.</p>
            @endif
            
            <label class="form-label">Ganti Ikon Baru</label>
            <input type="file" name="icon" class="form-input py-2 bg-slate-100 border-slate-200" accept="image/*">
            <p class="text-[10px] text-slate-500 mt-1">Format: JPG, PNG, SVG. Maks 1MB.</p>
            @error('icon')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
