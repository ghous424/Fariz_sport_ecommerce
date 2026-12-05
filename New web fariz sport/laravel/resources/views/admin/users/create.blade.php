@extends('layouts.admin')

@section('title', 'Tambah Staf Admin')
@section('header', 'Tambah Staf Baru')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Staf
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="card p-6 space-y-5">
        @csrf

        <div class="form-group mb-0">
            <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-input" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
            @error('phone')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        
        <div class="form-group mb-0">
            <label class="form-label">Role / Hak Akses <span class="text-red-500">*</span></label>
            <select name="role" class="form-select bg-slate-100 border-slate-200" required>
                @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ old('role', 'admin') == $role->name ? 'selected' : '' }}>
                    {{ $role->label ?? ucfirst($role->name) }}
                </option>
                @endforeach
            </select>
            @error('role')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="form-group mb-0">
                <label class="form-label">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" class="form-input" required>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            
            <div class="form-group mb-0">
                <label class="form-label">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" class="form-input" required>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Staf</button>
        </div>
    </form>
</div>
@endsection
