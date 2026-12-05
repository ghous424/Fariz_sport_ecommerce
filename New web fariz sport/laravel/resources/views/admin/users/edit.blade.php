@extends('layouts.admin')

@section('title', 'Edit Staf Admin')
@section('header', 'Edit Akun Staf')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Staf
        </a>
    </div>

    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="card p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="form-group mb-0">
            <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
            @error('phone')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        
        <div class="form-group mb-0">
            <label class="form-label">Role / Hak Akses <span class="text-red-500">*</span></label>
            <select name="role" class="form-select bg-slate-100 border-slate-200" required>
                @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ (old('role') ?? $user->role) == $role->name ? 'selected' : '' }}>
                    {{ $role->label ?? ucfirst($role->name) }}
                </option>
                @endforeach
            </select>
            @error('role')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="mt-8 pt-4 border-t border-slate-200">
            <h3 class="text-slate-900 font-bold mb-4">Ganti Password (Opsional)</h3>
            <p class="text-xs text-slate-500 mb-4">Biarkan kosong jika tidak ingin mengubah password.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="form-group mb-0">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input">
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                
                <div class="form-group mb-0">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 mt-4">
            <a href="{{ route('admin.users.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
