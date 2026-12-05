@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex text-sm text-slate-500 mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:text-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Beranda
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-slate-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 md:ml-2 text-slate-700">Katalog Produk</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- ════ SIDEBAR FILTER ════════════════════════════════════════════ --}}
        <aside class="w-full lg:w-64 flex-shrink-0" x-data="{ filterOpen: window.innerWidth >= 1024 }">
            <div class="flex items-center justify-between lg:hidden mb-4">
                <h2 class="font-bold text-slate-900 text-lg">Filter</h2>
                <button @click="filterOpen = !filterOpen" class="btn-dark btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Tampilkan Filter
                </button>
            </div>

            <form action="{{ route('products.index') }}" method="GET" x-show="filterOpen" x-collapse class="space-y-6 lg:block">
                @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">

                {{-- Kategori --}}
                <div class="card p-5">
                    <h3 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        Kategori
                    </h3>
                    <div class="space-y-2.5 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded-full border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600"
                                   onchange="this.form.submit()">
                            <span class="text-sm text-slate-600 group-hover:text-blue-500 transition-colors">Semua Kategori</span>
                        </label>
                        @foreach($categories as $cat)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }}
                                   class="w-4 h-4 rounded-full border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600"
                                   onchange="this.form.submit()">
                            <span class="text-sm text-slate-600 group-hover:text-blue-500 transition-colors flex-1">{{ $cat->name }}</span>
                            <span class="text-[10px] text-slate-9000 bg-slate-100 px-1.5 py-0.5 rounded">{{ $cat->products_count }}</span>

                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Harga --}}
                <div class="card p-5">
                    <h3 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Harga (Rp)
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Harga Minimum" class="form-input text-xs py-2">
                        </div>
                        <div>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Harga Maksimum" class="form-input text-xs py-2">
                        </div>
                        <button type="submit" class="btn-dark w-full btn-sm">Terapkan Harga</button>
                    </div>
                </div>

                {{-- Merek --}}
                @if($brands->count() > 0)
                <div class="card p-5">
                    <h3 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Merek
                    </h3>
                    <div class="space-y-2.5 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="brand" value="" {{ !request('brand') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded-full border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600"
                                   onchange="this.form.submit()">
                            <span class="text-sm text-slate-600 group-hover:text-blue-500 transition-colors">Semua Merek</span>
                        </label>
                        @foreach($brands as $brand)
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="radio" name="brand" value="{{ $brand }}" {{ request('brand') == $brand ? 'checked' : '' }}
                                   class="w-4 h-4 rounded-full border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600"
                                   onchange="this.form.submit()">
                            <span class="text-sm text-slate-600 group-hover:text-blue-500 transition-colors flex-1">{{ $brand }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif
                
                {{-- Ketersediaan Stok --}}
                <div class="card p-5">
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-200 bg-slate-100 text-blue-600 focus:ring-blue-600"
                               onchange="this.form.submit()">
                        <span class="text-sm text-slate-600 group-hover:text-blue-500 transition-colors">Hanya Tampilkan Stok Tersedia</span>
                    </label>
                </div>
            </form>
        </aside>

        {{-- ════ MAIN CONTENT ══════════════════════════════════════════════ --}}
        <div class="flex-1 min-w-0">
            
            {{-- Header & Sorting --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
                <div>
                    @if(request('q'))
                        <h1 class="text-xl font-bold text-slate-900">Hasil pencarian: "{{ request('q') }}"</h1>
                    @elseif(request('category'))
                        @php $currentCat = $categories->firstWhere('slug', request('category')) @endphp
                        <h1 class="text-xl font-bold text-slate-900">{{ $currentCat ? $currentCat->name : 'Semua Kategori' }}</h1>
                    @else
                        <h1 class="text-xl font-bold text-slate-900">Semua Produk</h1>
                    @endif
                    <p class="text-sm text-slate-500 mt-1">Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <label for="sort" class="text-sm text-slate-500 whitespace-nowrap">Urutkan:</label>
                    <select id="sort" class="form-select text-sm py-2 bg-slate-100" onchange="window.location.href = updateQueryStringParameter(window.location.href, 'sort', this.value)">
                        <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="popular" {{ $sort == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                        <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                        <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                    </select>
                </div>
            </div>

            {{-- Product Grid --}}
            @if($products->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                
                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-20 px-4">
                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-5 text-4xl text-slate-300">
                        🔍
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-slate-500 max-w-md mx-auto mb-6">Maaf, kami tidak dapat menemukan produk yang sesuai dengan filter pencarian Anda. Silakan coba dengan kata kunci atau filter lain.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary-outline">Hapus Semua Filter</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateQueryStringParameter(uri, key, value) {
  var re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
  var separator = uri.indexOf('?') !== -1 ? "&" : "?";
  if (uri.match(re)) {
    return uri.replace(re, '$1' + key + "=" + value + '$2');
  }
  else {
    return uri + separator + key + "=" + value;
  }
}
</script>
<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 2px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #EAB308; }
</style>
@endpush
