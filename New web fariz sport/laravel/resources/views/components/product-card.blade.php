{{--
    Product Card Component
    Props:
      - $product  : Product model
      - $compact  : bool (optional) - smaller card for flash sale grid
--}}
@php
    $compact = $compact ?? false;
    $price    = $product->effective_price;
    $origPrice = $product->price;
    $discount  = $product->discount_percent;
    $isOnSale  = $product->isOnSale();
    $isFlash   = $product->isFlashSaleActive();
    $imgUrl    = $product->primary_image_url;
@endphp

<article class="group bg-white rounded-[1.25rem] border border-brand-border hover:border-brand-primary/30 shadow-sm hover:shadow-hover hover:-translate-y-[4px] transition-all duration-300 flex flex-col h-full p-3 sm:p-4 animate-fade-in relative">
    <a href="{{ route('products.show', $product->slug) }}" class="flex-1 flex flex-col">
        
        {{-- Product Image Container --}}
        <div class="relative w-full aspect-square bg-brand-gray rounded-xl sm:rounded-2xl overflow-hidden flex items-center justify-center mb-4">
            
            @if($product->primary_image_url)
                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-contain p-6 sm:p-8 transition-transform duration-500 group-hover:scale-105">
            @else
                <div class="flex flex-col items-center justify-center text-slate-400">
                    <span class="font-extrabold text-2xl mb-1 opacity-50">FS</span>
                    <span class="text-[10px] font-medium uppercase tracking-wider">Image Unavailable</span>
                </div>
            @endif

            {{-- Badges (Top Left) --}}
            <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10">
                @if($isFlash)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-brand-accent/20 text-amber-700 text-[10px] font-bold uppercase tracking-wider">
                    SALE
                </span>
                @elseif($isOnSale)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-500/10 text-red-600 text-[10px] font-bold uppercase tracking-wider">
                    -{{ $discount }}%
                </span>
                @endif
                @if($product->is_featured)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase tracking-wider">
                    FAVORIT
                </span>
                @endif
                @if(!$product->isInStock())
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold uppercase tracking-wider">
                    HABIS
                </span>
                @endif
            </div>

            {{-- Wishlist Button (Top Right) --}}
            @auth
            <button onclick="event.preventDefault(); toggleWishlist(event, {{ $product->id }}, this)"
                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm border border-slate-200 shadow-sm
                           flex items-center justify-center text-slate-400 hover:text-red-500 hover:border-red-200 active:scale-90 transition-all duration-200 z-10"
                    title="Tambah ke Wishlist">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
            @else
            <a href="{{ route('login') }}" onclick="event.stopPropagation();"
               class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm border border-slate-200 shadow-sm
                      flex items-center justify-center text-slate-400 hover:text-red-500 hover:border-red-200 transition-all z-10"
               title="Masuk untuk Wishlist">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </a>
            @endauth
        </div>

        {{-- Product Info --}}
        <div class="flex-1 flex flex-col">
            {{-- Category / Brand --}}
            <p class="text-[11px] font-semibold text-brand-primary uppercase tracking-widest mb-1.5">
                {{ $product->brand ?? $product->category->name }}
            </p>
            
            {{-- Product Name --}}
            <h3 class="font-bold text-[15px] sm:text-[17px] text-brand-dark leading-snug mb-2 line-clamp-2 group-hover:text-brand-primary transition-colors">
                {{ $product->name }}
            </h3>

            {{-- Rating --}}
            @if($product->rating_count > 0)
            <div class="flex items-center gap-1.5 mb-3">
                <div class="flex items-center text-amber-400">
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3.5 h-3.5 {{ $i <= round(5) ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <span class="text-xs text-slate-500 font-medium">({{ number_format($product->rating_count) }})</span>
            </div>
            @endif

            {{-- Pricing --}}
            <div class="mt-auto pt-2 flex flex-col gap-0.5">
                @if($isOnSale)
                <span class="text-[13px] text-slate-400 line-through font-medium">
                    Rp {{ number_format($origPrice, 0, ',', '.') }}
                </span>
                @endif
                <span class="text-[17px] sm:text-lg font-extrabold text-brand-dark">
                    Rp {{ number_format($price, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </a>

    {{-- Action Button --}}
    <div class="mt-4 pt-4 border-t border-brand-border/50">
        @if($product->isInStock())
            @auth
            <form x-data="{ adding: false }"
                  @submit.prevent="
                      adding = true;
                      fetch('{{ route('cart.add') }}', {
                          method: 'POST',
                          body: new FormData($event.target),
                          headers: { 'X-Requested-With': 'XMLHttpRequest' }
                      }).then(res => {
                          if (res.ok) window.dispatchEvent(new CustomEvent('cart-updated'));
                      }).finally(() => adding = false)
                  " 
                  method="POST" class="add-to-cart-form" onclick="event.stopPropagation();">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" :class="{'opacity-75 cursor-wait': adding}" :disabled="adding" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-white border border-brand-primary text-brand-primary text-sm font-bold hover:bg-brand-primary hover:text-white hover:shadow-glow active:scale-95 transition-all duration-200">
                    <svg x-show="!adding" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <svg x-cloak x-show="adding" class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="adding ? 'Menambahkan...' : 'Keranjang'"></span>
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-brand-light text-brand-primary text-sm font-bold hover:bg-brand-primary hover:text-white transition-colors text-center" onclick="event.stopPropagation();">
                Masuk untuk Belanja
            </a>
            @endauth
        @else
        <button disabled class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-400 text-sm font-bold cursor-not-allowed text-center">
            Stok Habis
        </button>
        @endif
    </div>
</article>
