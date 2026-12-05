@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    {{-- Mobile Sidebar Toggle --}}
    <div class="lg:hidden mb-6 flex justify-between items-center bg-slate-100 p-4 rounded-xl border border-slate-200" x-data="{ menuOpen: false }">
        <div class="flex items-center gap-3">
            <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full object-cover border border-blue-600" alt="">
            <div>
                <p class="font-bold text-slate-900 text-sm">{{ auth()->user()->name }}</p>
                <p class="text-xs text-blue-600">User</p>
            </div>
        </div>
        <button @click="menuOpen = !menuOpen" class="btn-dark btn-sm">Menu</button>
        
        {{-- Mobile Dropdown Menu --}}
        <div x-show="menuOpen" @click.away="menuOpen = false" style="display:none"
             class="absolute top-24 left-4 right-4 bg-slate-100 border border-slate-200 rounded-xl shadow-xl z-50 overflow-hidden divide-y divide-fs-gray-border">
            <a href="{{ route('account.profile') }}" class="block p-4 text-sm {{ request()->routeIs('account.profile') ? 'text-blue-600 bg-blue-600/10' : 'text-slate-900' }}">Profil Saya</a>
            <a href="{{ route('account.addresses') }}" class="block p-4 text-sm {{ request()->routeIs('account.addresses') ? 'text-blue-600 bg-blue-600/10' : 'text-slate-900' }}">Buku Alamat</a>
            <a href="{{ route('account.orders') }}" class="block p-4 text-sm {{ request()->routeIs('account.orders') ? 'text-blue-600 bg-blue-600/10' : 'text-slate-900' }}">Pesanan Saya</a>
            <form method="POST" action="{{ route('logout') }}" class="block border-t border-slate-200">
                @csrf
                <button type="submit" class="w-full text-left p-4 text-sm text-red-500">Keluar</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        {{-- ════ SIDEBAR ═══════════════════════════════════════════════════ --}}
        <div class="hidden lg:block lg:col-span-1">
            <div class="card p-6 sticky top-24">
                <div class="flex items-center gap-4 pb-6 mb-6 border-b border-slate-200">
                    <img src="{{ auth()->user()->avatar_url }}" class="w-14 h-14 rounded-full object-cover border-2 border-blue-600" alt="">
                    <div>
                        <p class="font-bold text-slate-900 text-lg">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-blue-600 mt-0.5">User</p>
                    </div>
                </div>

                <nav class="space-y-1">
                    @php
                    $navs = [
                        ['route' => 'account.profile', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'label' => 'Profil Saya'],
                        ['route' => 'account.addresses', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Buku Alamat'],
                        ['route' => 'account.orders', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'label' => 'Pesanan Saya'],
                    ];
                    @endphp

                    @foreach($navs as $nav)
                    <a href="{{ route($nav['route']) }}" 
                       class="flex items-center justify-between px-4 py-3 rounded-xl transition-all {{ request()->routeIs($nav['route']) ? 'bg-blue-600/10 text-blue-500 font-bold' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $nav['icon'] }}"/></svg>
                            {{ $nav['label'] }}
                        </div>
                        @if(isset($nav['badge']) && $nav['badge'] > 0)
                        <span class="bg-blue-600 text-fs-black-950 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $nav['badge'] }}</span>
                        @endif
                    </a>
                    @endforeach
                    
                    <div class="pt-6 mt-6 border-t border-slate-200">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </div>

        {{-- ════ MAIN CONTENT ══════════════════════════════════════════════ --}}
        <div class="lg:col-span-3">
            
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert-success mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert-error mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif

            @yield('account_content')
        </div>

    </div>
</div>
@endsection
