@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="mb-7 text-center">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Selamat Datang Kembali!</h1>
    <p class="text-sm text-slate-500">Masuk ke akun Farriz Sport Anda</p>
</div>

{{-- Session Status --}}
@if (session('status'))
<div class="alert-success mb-5">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('status') }}
</div>
@endif

@if (session('error'))
<div class="alert-error mb-5">
    {{ session('error') }}
</div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    {{-- Email --}}
    <div class="form-group mb-0">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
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
                   placeholder="••••••••">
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

    {{-- Remember & Forgot --}}
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600 focus:ring-offset-fs-black-950">
            <span class="text-sm text-slate-600">Ingat saya</span>
        </label>
        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-500 transition-colors">
            Lupa password?
        </a>
        @endif
    </div>

    {{-- Submit --}}
    <button type="submit" id="login-btn" class="btn-primary w-full py-3 text-base font-semibold mt-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
        Masuk
    </button>
</form>

<div class="relative my-6">
    <div class="absolute inset-0 flex items-center"><div class="w-full h-px bg-fs-gray-border"></div></div>
    <div class="relative flex justify-center">
        <span class="bg-white px-4 text-xs text-slate-500">atau</span>
    </div>
</div>

<p class="text-center text-sm text-slate-500">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500 font-semibold transition-colors">
        Daftar sekarang →
    </a>
</p>


@endsection
