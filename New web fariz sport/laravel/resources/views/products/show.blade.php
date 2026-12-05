@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit(strip_tags($product->description), 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="productDetail({{ $product->id }})">

    {{-- Breadcrumb --}}
    <nav class="flex text-sm text-slate-500 mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:text-blue-500 transition-colors">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="mx-2">/</span>
                    <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-blue-500 transition-colors">{{ $product->category->name }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="mx-2">/</span>
                    <span class="text-slate-700 line-clamp-1">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        {{-- ════ IMAGE GALLERY ═════════════════════════════════════════════ --}}
        <div class="lg:col-span-5" x-data="{ mainImage: '{{ $product->primary_image_url }}' }">
            {{-- Main Image --}}
            <div class="card overflow-hidden bg-slate-100 aspect-square mb-4 relative group">
                <img :src="mainImage" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                
                {{-- Badges --}}
                <div class="absolute top-4 left-4 flex flex-col gap-2">
                    @if($product->isFlashSaleActive())
                        <span class="badge-hot px-3 py-1 text-sm">⚡ Flash Sale</span>
                    @elseif($product->isOnSale())
                        <span class="badge-red px-3 py-1 text-sm">-{{ $product->discount_percent }}%</span>
                    @endif
                    @if(!$product->isInStock())
                        <span class="badge-gray px-3 py-1 text-sm">Stok Habis</span>
                    @endif
                </div>
            </div>

            {{-- Thumbnails --}}
            @if($product->images->count() > 1)
            <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                @foreach($product->images as $image)
                <button @click="mainImage = '{{ asset('storage/' . $image->image_path) }}'"
                        class="card aspect-square overflow-hidden bg-slate-100 border-2 transition-colors focus:outline-none"
                        :class="mainImage === '{{ asset('storage/' . $image->image_path) }}' ? 'border-blue-600' : 'border-transparent hover:border-blue-600/50'">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Thumbnail" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- ════ PRODUCT INFO ══════════════════════════════════════════════ --}}
        <div class="lg:col-span-7">
            <div class="mb-6">
                @if($product->brand)
                <p class="text-sm text-slate-500 font-semibold uppercase tracking-wider mb-2">{{ $product->brand }}</p>
                @endif
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4 leading-tight">{{ $product->name }}</h1>
                
                {{-- Rating & Sold --}}
                <div class="flex items-center gap-4 text-sm text-slate-500 mb-6 pb-6 border-b border-slate-200">
                    <span>Terjual <strong>{{ number_format($product->sold_count) }}</strong></span>
                </div>

                {{-- Price --}}
                <div class="mb-8">
                    <div class="flex items-end gap-3 flex-wrap">
                        <span class="text-4xl font-bold text-blue-600">
                            Rp {{ number_format($product->effective_price, 0, ',', '.') }}
                        </span>
                        @if($product->isOnSale())
                        <span class="text-lg text-slate-9000 line-through mb-1">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Form Add to Cart --}}
                @auth
                <form @submit.prevent="addToCart" class="space-y-6">
                    @csrf
                    
                    {{-- Variants --}}
                    @if($product->variants->count() > 0)
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="font-medium text-slate-900">Varian / Ukuran:</label>
                            <span class="text-sm" :class="selectedVariant ? 'text-blue-500' : 'text-slate-9000'" x-text="selectedVariantName || 'Pilih varian'"></span>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product->variants as $variant)
                            <label class="cursor-pointer relative">
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" class="peer sr-only" 
                                       @change="selectVariant({{ $variant->id }}, '{{ $variant->name }}', {{ $variant->stock }})"
                                       {{ $variant->stock < 1 ? 'disabled' : '' }}>
                                <div class="px-4 py-2 border rounded-xl text-sm font-medium transition-all duration-200 select-none
                                            {{ $variant->stock < 1 ? 'border-slate-200 bg-slate-100 text-slate-300 opacity-50 cursor-not-allowed' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-600/50 peer-checked:border-blue-600 peer-checked:bg-blue-600/10 peer-checked:text-blue-500' }}">
                                    {{ $variant->name }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-slate-200">
                        {{-- Quantity --}}
                        <div class="w-full sm:w-auto">
                            <label class="block text-sm font-medium text-slate-600 mb-2">Jumlah</label>
                            <div class="flex items-center">
                                <button type="button" @click="if(qty > 1) qty--" class="qty-btn" :disabled="!isAvailable">-</button>
                                <input type="number" name="quantity" x-model="qty" min="1" :max="maxStock" 
                                       class="qty-input mx-2 border-transparent bg-slate-100 focus:bg-white" readonly>
                                <button type="button" @click="if(qty < maxStock) qty++" class="qty-btn" :disabled="!isAvailable">+</button>
                            </div>
                            <p class="text-[10px] text-orange-400 mt-2 min-h-[15px]" x-show="maxStock > 0 && maxStock <= 10">Stok tersisa: <span x-text="maxStock"></span></p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex-1 flex gap-3 sm:mt-7">
                            <button type="submit" class="btn-primary flex-1 btn-lg" :disabled="!isAvailable || loading">
                                <span x-show="!loading" class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Tambah ke Keranjang
                                </span>
                                <span x-show="loading" class="flex items-center gap-2">
                                    <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Memproses...
                                </span>
                            </button>
                            
                        </div>
                    </div>
                </form>
                @else
                {{-- Guest: redirect to login --}}
                <div class="space-y-6">
                    @if($product->variants->count() > 0)
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="font-medium text-slate-900">Varian / Ukuran:</label>
                            <span class="text-sm text-slate-9000">Pilih varian</span>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product->variants as $variant)
                            <div class="px-4 py-2 border rounded-xl text-sm font-medium select-none border-slate-200 bg-white text-slate-700">
                                {{ $variant->name }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-slate-200">
                        <div class="flex-1 flex gap-3">
                            <a href="{{ route('login') }}" class="btn-primary flex-1 btn-lg text-center">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Masuk untuk Belanja
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                @endauth

                {{-- Highlights --}}
                <div class="mt-8 pt-6 border-t border-slate-200 grid grid-cols-2 gap-4 text-sm text-slate-600">
                    <div class="flex items-center gap-2"><span class="text-lg">✔️</span> 100% Original</div>
                    <div class="flex items-center gap-2"><span class="text-lg">🛡️</span> Garansi Resmi</div>
                    <div class="flex items-center gap-2"><span class="text-lg">↩️</span> Retur 7 Hari</div>
                    <div class="flex items-center gap-2"><span class="text-lg">📦</span> Packing Aman</div>
                </div>

            </div>
        </div>
    </div>

    {{-- ════ TAB: DESCRIPTION ═════════════════════════════════ --}}
    <div class="mt-16" x-data="{ tab: 'desc' }">
        <div class="flex border-b border-slate-200">
            <button @click="tab = 'desc'" class="px-6 py-4 text-lg font-medium transition-colors relative"
                    :class="tab === 'desc' ? 'text-blue-500' : 'text-slate-500 hover:text-slate-900'">
                Deskripsi Produk
                <span x-show="tab === 'desc'" class="absolute bottom-0 left-0 w-full h-0.5 bg-blue-600"></span>
            </button>
        </div>

        <div class="py-8">
            {{-- Tab Description --}}
            <div x-show="tab === 'desc'" class="prose prose-invert prose-yellow max-w-none text-slate-600 leading-relaxed">
                {!! nl2br(e($product->description)) !!}
            </div>

        </div>
    </div>

    {{-- ════ RELATED PRODUCTS ════════════════════════════════════════════ --}}
    @if($relatedProducts->count() > 0)
    <div class="mt-16 pt-16 border-t border-slate-200">
        <h2 class="section-title mb-8">PRODUK <span>TERKAIT</span></h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach($relatedProducts as $relProduct)
                @include('components.product-card', ['product' => $relProduct])
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productDetail', (productId) => ({
        hasVariants: {{ $product->variants->count() > 0 ? 'true' : 'false' }},
        selectedVariant: null,
        selectedVariantName: '',
        qty: 1,
        maxStock: {{ $product->stock }},
        isAvailable: {{ $product->isInStock() ? 'true' : 'false' }},
        loading: false,

        selectVariant(id, name, stock) {
            this.selectedVariant = id;
            this.selectedVariantName = name;
            this.maxStock = stock;
            this.qty = 1;
            this.isAvailable = stock > 0;
        },

        async addToCart() {
            if (this.hasVariants && !this.selectedVariant) {
                alert('Silakan pilih varian terlebih dahulu.');
                return;
            }

            this.loading = true;
            try {
                const res = await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        variant_id: this.selectedVariant,
                        quantity: this.qty
                    })
                });
                
                const data = await res.json();
                if(data.success) {
                    // Update cart badge
                    document.getElementById('cart-badge').innerText = data.cart_count;
                    document.getElementById('cart-badge').style.display = 'flex';
                    
                    // Show success visually
                    const btn = this.$el.querySelector('button[type="submit"]');
                    const origHtml = btn.innerHTML;
                    btn.innerHTML = 'Berhasil Ditambahkan! ✓';
                    btn.classList.add('bg-green-500', 'text-slate-900', 'border-green-500');
                    setTimeout(() => {
                        btn.innerHTML = origHtml;
                        btn.classList.remove('bg-green-500', 'text-slate-900', 'border-green-500');
                    }, 2000);
                } else if(data.error || data.warning) {
                    alert(data.error || data.warning);
                }
            } catch(e) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                this.loading = false;
            }
        }
    }));
});
</script>
@endpush
