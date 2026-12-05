<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Farriz Sport Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased"
      x-data="{ sidebarOpen: window.innerWidth >= 1024, sidebarCollapsed: false, notifEnabled: localStorage.getItem('admin_notif_enabled') !== 'false' }"
      x-init="$watch('notifEnabled', value => localStorage.setItem('admin_notif_enabled', value))">

<div class="flex h-screen overflow-hidden">

    {{-- ════ SIDEBAR ════════════════════════════════════════════════════════ --}}
    <aside class="flex-shrink-0 z-50 flex flex-col bg-slate-100 border-r border-slate-200 transition-all duration-300"
           :class="sidebarOpen ? (sidebarCollapsed ? 'w-16' : 'w-64') : 'w-0 overflow-hidden'">

        {{-- Logo --}}
        <div class="flex items-center justify-between h-16 px-4 border-b border-slate-200 flex-shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" x-show="!sidebarCollapsed">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
                <div>
                    <span style="font-family: 'Rubik Burn', system-ui;" class="font-bold text-2xl tracking-wider"><span class="text-purple-700">FARIZ</span> <span class="text-yellow-400">SPORT</span></span>
                </div>
            </a>
            <div x-show="sidebarCollapsed" class="flex justify-center w-full">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-8 object-contain">
            </div>
            <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:flex text-slate-500 hover:text-blue-500 transition-colors" x-show="!sidebarCollapsed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
            </button>
        </div>

        {{-- Admin Info --}}
        <div class="p-3 border-b border-slate-200 flex-shrink-0" x-show="!sidebarCollapsed">
            <div class="flex items-center gap-2.5 p-2.5 rounded-xl bg-white">
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0" alt="">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-blue-600">Admin</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 scrollbar-hide">
            @php
            $navItems = [
                ['route' => 'admin.dashboard',        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Dashboard'],
                ['route' => 'admin.products.index',   'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Produk'],
                ['route' => 'admin.categories.index', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', 'label' => 'Kategori'],
                ['route' => 'admin.orders.index',     'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Pesanan'],
                ['route' => 'admin.customers.index',  'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Pelanggan'],
                ['route' => 'admin.payments.index',   'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'label' => 'Pembayaran'],
                ['route' => 'admin.promotions.index', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z', 'label' => 'Promosi'],
                ['route' => 'admin.reports.index',    'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Laporan'],
                ['route' => 'admin.users.index',      'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'User Admin'],
            ];
            @endphp

            @foreach($navItems as $item)
            @if(Route::has($item['route']))
            <a href="{{ route($item['route']) }}"
               class="sidebar-link flex items-center gap-3 p-2.5 rounded-xl text-slate-600 hover:text-blue-600 hover:shadow-md hover:bg-white hover:-translate-y-0.5 transition-all duration-200 {{ request()->routeIs($item['route']) || (str_contains($item['route'], '.index') && request()->routeIs(str_replace('.index', '.*', $item['route']))) ? 'active bg-white shadow-sm text-blue-600 font-medium' : '' }}"
               :class="sidebarCollapsed ? 'justify-center px-2' : ''"
               title="{{ $item['label'] }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
            </a>
            @endif
            @endforeach
        </nav>

        {{-- Bottom: Store link & Logout --}}
        <div class="p-3 border-t border-slate-200 flex-shrink-0 space-y-1">
            <a href="{{ route('home') }}" class="sidebar-link flex items-center gap-3 p-2.5 rounded-xl text-slate-600 hover:text-blue-600 hover:shadow-md hover:bg-white hover:-translate-y-0.5 transition-all duration-200" :class="sidebarCollapsed ? 'justify-center px-2' : ''" title="Lihat Toko">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span x-show="!sidebarCollapsed">Lihat Toko</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link flex items-center gap-3 w-full text-red-500 p-2.5 rounded-xl hover:shadow-md hover:bg-white hover:-translate-y-0.5 transition-all duration-200" :class="sidebarCollapsed ? 'justify-center px-2' : ''" title="Keluar">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span x-show="!sidebarCollapsed">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Sidebar overlay (mobile) --}}
    <div x-show="sidebarOpen && window.innerWidth < 1024" @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/50 z-40 lg:hidden" style="display:none"></div>

    {{-- ════ MAIN CONTENT ══════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden transition-all duration-300">

        {{-- Topbar --}}
        <header class="bg-blue-600 text-white sticky top-0 z-nav border-b border-blue-700 h-14 flex items-center justify-between px-4 flex-shrink-0">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-white hover:bg-blue-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                {{-- Breadcrumb --}}
                <div class="hidden sm:flex items-center gap-2 text-sm text-blue-100">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
                    @hasSection('breadcrumb')
                        <span class="text-blue-300">/</span>
                        <span class="text-white font-medium">@yield('breadcrumb')</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Notification Toggle --}}
                <button @click="notifEnabled = !notifEnabled" class="p-2 rounded-full hover:bg-white/10 transition-colors text-white" :title="notifEnabled ? 'Matikan Notifikasi' : 'Aktifkan Notifikasi'">
                    {{-- Bell Icon (Active) --}}
                    <svg x-show="notifEnabled" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    {{-- Bell Slash Icon (Muted) --}}
                    <svg x-show="!notifEnabled" style="display: none;" class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.51l15.75 15.75"/></svg>
                </button>
                
                {{-- Quick stats pill --}}
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/20 border border-white/30 text-xs backdrop-blur-sm" title="Pesanan Lunas yang Perlu Diproses">
                    <span class="text-blue-50">Pesanan Perlu Diproses:</span>
                    <span class="text-white font-bold">{{ \App\Models\Order::where('status', 'processing')->count() }}</span>
                </div>
                {{-- Admin avatar --}}
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover border-2 border-white/50" alt="">
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto relative z-0 bg-cover bg-center bg-no-repeat bg-fixed" style="background-image: url('{{ asset('images/store-bg.jpg') }}');">
            <!-- Dark & Blur Overlay -->
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm -z-10 fixed"></div>

            <div class="p-6 md:p-8 relative z-10">
                {{-- Flash messages --}}
                @if(session()->hasAny(['success','error','warning']))
                <div class="mb-5" x-data="{show:true}" x-init="setTimeout(()=>show=false,5000)" x-show="show" x-transition>
                    @if(session('success'))
                    <div class="alert-success">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert-error">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('error') }}
                    </div>
                    @endif
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
