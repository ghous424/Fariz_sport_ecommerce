<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Farriz Sport - Toko alat olahraga terlengkap dan terpercaya. Temukan produk olahraga berkualitas premium dengan harga terbaik.')">
    <title>@yield('title', 'Farriz Sport') | Toko Alat Olahraga Terpercaya</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased animate-fade-in-fast" 
      x-data="{ 
          mobileMenu: false, 
          searchOpen: false, 
          scrolled: false,
          cartCount: {{ auth()->check() ? auth()->user()->cartItems()->sum('quantity') : 0 }},
          toast: null,
          showToast(message) {
              this.toast = message;
              setTimeout(() => { this.toast = null }, 3000);
          }
      }" 
      @scroll.window="scrolled = (window.pageYOffset > 20)"
      @cart-updated.window="cartCount++; showToast('Produk ditambahkan ke keranjang')">

{{-- ════ ANIMATED BACKGROUND ═══════════════════════════════════════════════ --}}
<div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
    <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-white blur-[100px] animate-[float_15s_ease-in-out_infinite] opacity-60"></div>
    <div class="absolute top-[30%] right-[-20%] w-[60vw] h-[60vw] rounded-full bg-white blur-[120px] animate-[float_20s_ease-in-out_infinite_reverse] opacity-60"></div>
    <div class="absolute bottom-[-20%] left-[10%] w-[70vw] h-[70vw] rounded-full bg-white blur-[120px] animate-[float_18s_ease-in-out_infinite] opacity-60"></div>
</div>

{{-- ════ NAVBAR ════════════════════════════════════════════════════════════ --}}
<nav :class="{'shadow-md py-0': scrolled, 'shadow-sm py-1': !scrolled}" class="bg-blue-600/95 backdrop-blur-md sticky top-0 z-nav border-b border-blue-700 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 transition-all duration-300">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.png') }}" alt="Farriz Sport Logo" class="h-10 w-auto group-hover:-translate-y-0.5 transition-all">
                <div class="hidden sm:block">
                    <span style="font-family: 'Rubik Burn', system-ui;" class="font-bold text-3xl tracking-wider text-white">FARIZ <span class="text-yellow-400">SPORT</span></span>
                </div>
            </a>

            {{-- Desktop Nav Links --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('help') }}" class="nav-link {{ request()->routeIs('help*') ? 'active' : '' }}">Bantuan</a>
            </div>

            {{-- Right Side Actions --}}
            <div class="flex items-center gap-3">
                {{-- Search --}}
                <button @click="searchOpen = !searchOpen" class="w-9 h-9 flex items-center justify-center rounded-full text-blue-100 hover:bg-blue-700 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>

                @auth


                
                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="relative w-9 h-9 flex items-center justify-center rounded-full text-blue-100 hover:bg-blue-700 hover:text-white transition-colors" id="cart-icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span x-cloak x-show="cartCount > 0" x-text="cartCount" x-transition:enter="animate-pop-scale" class="absolute -top-1 -right-1 w-4 h-4 bg-white text-blue-600 text-[10px] font-bold rounded-full flex items-center justify-center" id="cart-badge"></span>
                </a>

                {{-- User Menu --}}
                <div class="relative ml-1" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-blue-400 hover:border-blue-300 hover:bg-blue-700 transition-colors">
                        <img src="{{ auth()->user()->avatar_url }}" class="w-6 h-6 rounded-full object-cover" alt="avatar">
                        <span class="hidden sm:block text-xs font-semibold text-white">{{ Str::limit(auth()->user()->name, 12) }}</span>
                        <svg class="w-3 h-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-hover border border-slate-100 py-2 z-50" style="display:none">
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-brand-primary hover:bg-brand-light font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Admin Panel
                        </a>
                        <div class="h-px bg-slate-100 my-2"></div>
                        @endif
                        <a href="{{ route('account.profile') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-600 hover:text-brand-primary hover:bg-slate-50">Profil Saya</a>
                        <a href="{{ route('account.orders') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-600 hover:text-brand-primary hover:bg-slate-50">Pesanan Saya</a>
                        <div class="h-px bg-slate-100 my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-500 hover:bg-red-50 text-left">Keluar</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-semibold text-blue-100 hover:text-white px-3 py-2">Masuk</a>
                <a href="{{ route('register') }}" class="hidden sm:inline-flex bg-white text-blue-600 hover:bg-blue-50 px-4 py-1.5 rounded-full text-sm font-semibold shadow-sm transition-colors">Daftar</a>
                @endauth

                {{-- Mobile toggle --}}
                <button @click="mobileMenu = !mobileMenu" class="md:hidden w-9 h-9 flex items-center justify-center text-white">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Search Dropdown --}}
    <div x-show="searchOpen" x-transition class="border-t border-slate-100 bg-white px-4 py-4 absolute w-full shadow-lg" style="display:none">
        <form action="{{ route('products.search') }}" method="GET">
            <div class="max-w-3xl mx-auto flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk, kategori..." class="form-input flex-1 bg-slate-50 border-transparent focus:bg-white" autofocus>
                <button type="submit" class="btn-primary px-6">Cari</button>
            </div>
        </form>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileMenu" x-transition class="md:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-2 shadow-lg absolute w-full" style="display:none">
        <a href="{{ route('home') }}" class="block text-slate-700 font-medium py-2">Beranda</a>
        <a href="{{ route('products.index') }}" class="block text-slate-700 font-medium py-2">Semua Produk</a>
        <a href="{{ route('help') }}" class="block text-slate-700 font-medium py-2">Bantuan</a>
        @guest
        <div class="pt-4 mt-2 border-t border-slate-100 flex flex-col gap-2">
            <a href="{{ route('login') }}" class="btn-dark w-full justify-center">Masuk</a>
            <a href="{{ route('register') }}" class="btn-primary w-full justify-center">Daftar</a>
        </div>
        @endguest
    </div>
</nav>

{{-- Flash Messages --}}
@if(session()->hasAny(['success','error','warning','info']))
<div class="fixed top-20 right-4 z-toast w-80 space-y-2" x-data="{show:true}" x-init="setTimeout(()=>show=false,5000)" x-show="show" x-transition style="display:none">
    @foreach(['success'=>'alert-success','error'=>'alert-error','warning'=>'alert-warning','info'=>'alert-info'] as $type=>$cls)
    @if(session($type))
    <div class="{{ $cls }} shadow-card-hover">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session($type) }}</span>
    </div>
    @endif
    @endforeach
</div>
@endif

{{-- Dynamic Toast for AJAX --}}
<div x-cloak x-show="toast" x-transition:enter="animate-toast-slide-in" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed bottom-6 right-6 z-toast w-80">
    <div class="bg-brand-dark text-white px-4 py-3 rounded-xl shadow-hover flex items-center gap-3">
        <div class="w-8 h-8 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <span class="text-sm font-medium" x-text="toast"></span>
    </div>
</div>

<main>@yield('content')</main>

{{-- Footer --}}
<footer class="bg-brand-dark text-slate-300 mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            
            {{-- Brand Column --}}
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Farriz Sport Logo" class="h-12 w-auto">
                    <div>
                        <span style="font-family: 'Rubik Burn', system-ui;" class="font-bold text-3xl tracking-wider"><span class="text-purple-700">FARIZ</span> <span class="text-yellow-400">SPORT</span></span>
                    </div>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Perlengkapan olahraga berkualitas premium untuk menunjang performa terbaik Anda dalam setiap aktivitas.
                </p>
                <div class="flex gap-4">
                    {{-- Socials Placeholder --}}
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-brand-primary hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-brand-primary hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Products --}}
            <div>
                <h4 class="text-white font-semibold mb-6">Produk</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-primary transition-colors">Semua Produk</a></li>
                    <li><a href="{{ route('products.index', ['sort'=>'latest']) }}" class="hover:text-brand-primary transition-colors">Produk Terbaru</a></li>
                    <li><a href="{{ route('products.index', ['sort'=>'popular']) }}" class="hover:text-brand-primary transition-colors">Produk Terlaris</a></li>
                </ul>
            </div>

            {{-- Help --}}
            <div>
                <h4 class="text-white font-semibold mb-6">Bantuan</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('help.faq') }}" class="hover:text-brand-primary transition-colors">FAQ</a></li>
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Cara Pembelian</a></li>
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Pengiriman</a></li>
                    <li><a href="{{ route('help.return') }}" class="hover:text-brand-primary transition-colors">Pengembalian</a></li>
                </ul>
            </div>

            {{-- About --}}
            <div>
                <h4 class="text-white font-semibold mb-6">Tentang</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Kontak</a></li>
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('help') }}" class="hover:text-brand-primary transition-colors">Syarat & Ketentuan</a></li>
                </ul>
            </div>
            
        </div>
        
        <div class="mt-16 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>© {{ date('Y') }} Farriz Sport. All rights reserved.</p>
            <div class="flex gap-3">
                <span class="px-2 py-1 bg-slate-800 rounded">BCA</span>
                <span class="px-2 py-1 bg-slate-800 rounded">Mandiri</span>
                <span class="px-2 py-1 bg-slate-800 rounded">QRIS</span>
                <span class="px-2 py-1 bg-slate-800 rounded">OVO</span>
                <span class="px-2 py-1 bg-slate-800 rounded">GoPay</span>
            </div>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
