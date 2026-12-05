<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Auth') | Farriz Sport</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex items-center justify-center relative bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/bg-login.jpg') }}');">

    {{-- Overlay and Blur Effect --}}
    <div class="fixed inset-0 pointer-events-none bg-black/65 backdrop-blur-md"></div>

    <div class="relative w-full max-w-md mx-auto px-4 py-12">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-3 mb-8 group">
            <img src="{{ asset('images/logo.png') }}" alt="Farriz Sport Logo" class="h-14 w-auto group-hover:-translate-y-1 transition-transform">
            <div>
                <div>
                    <span style="font-family: 'Rubik Burn', system-ui;" class="font-bold text-4xl tracking-wider"><span class="text-purple-700">FARIZ</span> <span class="text-yellow-400">SPORT</span></span>
                </div>
                <p class="text-xs text-slate-300 text-left">Toko Alat Olahraga Terpercaya</p>
            </div>
        </a>

        {{-- Flash Messages --}}
        @if(session()->hasAny(['success','error']))
        <div class="mb-5">
            @if(session('success'))
            <div class="alert-success">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert-error">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif
        </div>
        @endif

        {{-- Card --}}
        <div class="card p-8 border-blue-600/10 shadow-blue/5">
            @yield('content')
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-slate-300 mt-6">
            © {{ date('Y') }} Farriz Sport. Semua hak dilindungi.
        </p>
    </div>

</body>
</html>
