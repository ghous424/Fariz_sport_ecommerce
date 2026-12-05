@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<div class="mb-7 text-center">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Buat Akun Baru</h1>
    <p class="text-sm text-slate-500">Bergabung dengan ribuan pelanggan Farriz Sport</p>
</div>

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    {{-- Name --}}
    <div class="form-group mb-0">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
               class="form-input @error('name') ring-1 ring-red-500 @enderror"
               placeholder="Nama lengkap Anda">
        @error('name')
        <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Phone --}}
    <div class="form-group mb-0">
        <label for="phone" class="form-label">Nomor HP <span class="text-slate-9000">(opsional)</span></label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
               class="form-input @error('phone') ring-1 ring-red-500 @enderror"
               placeholder="08xxxxxxxxxx">
        @error('phone')
        <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div class="form-group mb-0">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required
               class="form-input @error('email') ring-1 ring-red-500 @enderror"
               placeholder="nama@email.com">
        @error('email')
        <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="form-group mb-0" x-data="{ show: false }">
        <label for="password" class="form-label">Password</label>
        <div class="relative">
            <input id="password" :type="show ? 'text' : 'password'" name="password" required
                   class="form-input pr-12 @error('password') ring-1 ring-red-500 @enderror"
                   placeholder="Min. 8 karakter">
            <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-500 transition-colors">
                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
            </button>
        </div>
        @error('password')
        <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Confirm Password --}}
    <div class="form-group mb-0">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
               class="form-input"
               placeholder="Ulangi password">
    </div>

    {{-- Terms --}}
    <div class="flex items-start gap-2.5 pt-1">
        <input type="checkbox" id="terms" required
               class="mt-0.5 w-4 h-4 rounded border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600 flex-shrink-0">
        <label for="terms" class="text-xs text-slate-500 leading-relaxed cursor-pointer">
            Saya menyetujui <a href="#" class="text-blue-600 hover:underline">Syarat & Ketentuan</a>
            dan <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a> Farriz Sport.
        </label>
    </div>

    {{-- Submit --}}
    <button type="submit" id="register-btn" class="btn-primary w-full py-3 text-base font-semibold mt-1">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        Buat Akun Sekarang
    </button>
</form>

<div class="relative my-5">
    <div class="absolute inset-0 flex items-center"><div class="w-full h-px bg-fs-gray-border"></div></div>
    <div class="relative flex justify-center">
        <span class="bg-white px-4 text-xs text-slate-500">atau</span>
    </div>
</div>

<p class="text-center text-sm text-slate-500">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 font-semibold transition-colors">
        Masuk sekarang →
    </a>
</p>

{{-- Benefit badge --}}
<div class="mt-5 p-3 rounded-xl bg-slate-100 border border-slate-200">
    <div class="grid grid-cols-3 gap-2 text-center text-[10px] text-slate-500">
        <div><span class="block text-lg mb-0.5">🎁</span>Voucher Rp50K</div>
        <div><span class="block text-lg mb-0.5">📦</span>Gratis Ongkir</div>
        <div><span class="block text-lg mb-0.5">⭐</span>Reward Points</div>
    </div>
</div>
@endsection
