@extends('layouts.admin')

@section('title', 'Edit Kupon')
@section('header', 'Edit Kupon Diskon')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.promotions.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Kupon
        </a>
    </div>

    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.promotions.update', $coupon->id) }}" method="POST" class="card p-6 space-y-5" x-data="{ couponType: '{{ old('type', $coupon->type) }}' }">
        @csrf
        @method('PUT')

        <div class="form-group mb-0">
            <label class="form-label">Kode Kupon <span class="text-red-500">*</span></label>
            <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="form-input uppercase" placeholder="Misal: MERDEKA24" required style="text-transform: uppercase">
            <p class="text-[10px] text-slate-500 mt-1">Harus unik dan tanpa spasi.</p>
            @error('code')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group mb-0">
                <label class="form-label">Tipe Diskon <span class="text-red-500">*</span></label>
                <select name="type" x-model="couponType" class="form-select bg-slate-100 border-slate-200" required>
                    <option value="percent">Persentase (%)</option>
                    <option value="fixed">Nominal Tetap (Rp)</option>
                </select>
                @error('type')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            
            <div class="form-group mb-0">
                <label class="form-label">Nilai Diskon <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500 font-bold" x-show="couponType === 'fixed'">Rp</span>
                    <input type="number" name="value" value="{{ old('value', $coupon->value) }}" class="form-input" :class="couponType === 'fixed' ? 'pl-9' : ''" min="0" step="0.01" required>
                    <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-500 font-bold" x-show="couponType === 'percent'">%</span>
                </div>
                @error('value')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group mb-0">
                <label class="form-label">Minimal Belanja (Opsional)</label>
                <input type="number" name="min_purchase" value="{{ old('min_purchase', $coupon->min_purchase) }}" class="form-input" min="0" placeholder="Misal: 100000">
                <p class="text-[10px] text-slate-500 mt-1">Biarkan kosong jika tanpa minimum.</p>
                @error('min_purchase')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            
            <div class="form-group mb-0" x-show="couponType === 'percent'">
                <label class="form-label">Maksimal Diskon (Opsional)</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $coupon->max_discount) }}" class="form-input" min="0" placeholder="Misal: 50000">
                <p class="text-[10px] text-slate-500 mt-1">Batas maksimal potongan untuk tipe %.</p>
                @error('max_discount')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group mb-0">
                <label class="form-label">Berlaku Dari (Opsional)</label>
                <input type="datetime-local" name="valid_from" value="{{ old('valid_from', $coupon->valid_from ? \Carbon\Carbon::parse($coupon->valid_from)->format('Y-m-d\TH:i') : '') }}" class="form-input text-sm bg-slate-100 border-slate-200">
                @error('valid_from')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group mb-0">
                <label class="form-label">Berlaku Sampai (Opsional)</label>
                <input type="datetime-local" name="valid_until" value="{{ old('valid_until', $coupon->valid_until ? \Carbon\Carbon::parse($coupon->valid_until)->format('Y-m-d\TH:i') : '') }}" class="form-input text-sm bg-slate-100 border-slate-200">
                @error('valid_until')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="form-group mb-0 w-1/2">
            <label class="form-label">Batas Penggunaan Total (Opsional)</label>
            <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" class="form-input" min="1" placeholder="Misal: 100">
            <p class="text-[10px] text-slate-500 mt-1">Berapa kali kupon bisa digunakan (oleh siapa saja).</p>
            @error('usage_limit')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group mb-0 mt-4 border-t border-slate-200 pt-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="form-checkbox text-blue-600 bg-slate-100 border-slate-200 focus:ring-blue-600 rounded" {{ $coupon->is_active ? 'checked' : '' }}>
                <span class="text-sm text-slate-900 font-medium">Aktifkan Kupon Ini</span>
            </label>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.promotions.index') }}" class="btn-dark">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
