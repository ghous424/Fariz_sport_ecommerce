@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="cartPage()">
    
    <div class="flex items-center gap-3 mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Keranjang Belanja</h1>
        <span class="badge-blue text-xs">{{ $cartItems->count() }} item</span>
    </div>

    @if($cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- ════ CART ITEMS LIST ══════════════════════════════════════════ --}}
        <div class="lg:col-span-8">
            <div class="card p-0 overflow-hidden">
                {{-- Header --}}
                <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-4 bg-slate-100 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                    <div class="col-span-6">Produk</div>
                    <div class="col-span-3 text-center">Harga & Jumlah</div>
                    <div class="col-span-3 text-right">Subtotal</div>
                </div>

                {{-- Items --}}
                <div class="divide-y divide-fs-gray-border">
                    @foreach($cartItems as $item)
                    <div class="p-6 cart-item-row" id="item-{{ $item->id }}">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                            
                            {{-- Product Info --}}
                            <div class="md:col-span-6 flex gap-4">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0 border border-slate-200">
                                    <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </a>
                                <div class="flex flex-col justify-center min-w-0">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-slate-900 hover:text-blue-500 transition-colors line-clamp-2 leading-snug mb-1">
                                        {{ $item->product->name }}
                                    </a>
                                    @if($item->variant)
                                    <p class="text-xs text-slate-500 mb-1">Varian: <span class="text-slate-700">{{ $item->variant->name }}</span></p>
                                    @endif
                                </div>
                            </div>

                            {{-- Price & Qty --}}
                            <div class="md:col-span-3 flex md:flex-col items-center justify-between md:justify-center gap-2">
                                <div class="text-sm font-semibold text-slate-700">
                                    Rp {{ number_format($item->product->effective_price, 0, ',', '.') }}
                                </div>
                                
                                <div class="flex items-center">
                                    <button type="button" @click="updateQty({{ $item->id }}, -1, {{ $item->quantity }})" class="qty-btn !w-7 !h-7 !text-sm border-slate-200 bg-slate-100">-</button>
                                    <input type="text" id="qty-{{ $item->id }}" value="{{ $item->quantity }}" readonly class="w-10 h-7 text-center bg-transparent border-none text-slate-900 text-xs font-bold p-0 focus:ring-0">
                                    <button type="button" @click="updateQty({{ $item->id }}, 1, {{ $item->quantity }})" class="qty-btn !w-7 !h-7 !text-sm border-slate-200 bg-slate-100">+</button>
                                </div>
                            </div>

                            {{-- Subtotal --}}
                            <div class="md:col-span-3 flex items-center justify-end gap-4">
                                <div class="text-right">
                                    <span class="md:hidden text-xs text-slate-500 mr-2">Subtotal:</span>
                                    <span class="font-bold text-blue-600" id="subtotal-{{ $item->id }}">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <button @click="removeItem({{ $item->id }})" class="text-slate-400 hover:text-red-500 transition-colors p-1.5 rounded-full hover:bg-red-50 shrink-0" title="Hapus Produk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Action Footer --}}
                <div class="px-6 py-4 bg-slate-100 border-t border-slate-200 flex justify-between items-center">
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-slate-500 hover:text-red-400 flex items-center gap-1 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Kosongkan Keranjang
                        </button>
                    </form>
                    <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:text-blue-500 font-medium">Lanjut Belanja →</a>
                </div>
            </div>
        </div>

        {{-- ════ ORDER SUMMARY ═════════════════════════════════════════════ --}}
        <div class="lg:col-span-4">
            <div class="card p-6 sticky top-24">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Ringkasan Belanja</h3>
                
                <div class="space-y-3 mb-6 pb-6 border-b border-slate-200">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-600">Total Harga (<span id="summary-count">{{ $cartItems->sum('quantity') }}</span> barang)</span>
                        <span class="text-slate-900 font-medium" id="summary-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-600">Total Diskon Barang</span>
                        <span class="text-green-400 font-medium">-</span>
                    </div>
                </div>

                <div class="flex justify-between items-end mb-6">
                    <span class="font-bold text-slate-900">Total Belanja</span>
                    <span class="text-2xl font-bold text-blue-600" id="final-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary w-full py-3.5 text-base">
                    Lanjut ke Checkout
                </a>

                <div class="mt-4 flex items-center justify-center gap-2 text-[10px] text-slate-9000">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Transaksi dijamin aman & terenkripsi
                </div>
            </div>
        </div>

    </div>
    @else
    
    {{-- Empty Cart --}}
    <div class="card p-12 text-center max-w-2xl mx-auto mt-10">
        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl text-slate-300 border border-slate-200 shadow-inner-blue">
            🛒
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Keranjang Belanja Kosong</h2>
        <p class="text-slate-500 mb-8 max-w-sm mx-auto">Yuk, isi keranjangmu dengan alat olahraga impian untuk mulai meningkatkan performamu!</p>
        <a href="{{ route('products.index') }}" class="btn-primary btn-lg inline-flex">
            Mulai Belanja Sekarang
        </a>
    </div>

    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cartPage', () => ({
        loading: false,
        
        async updateQty(itemId, change, currentQty) {
            const input = document.getElementById('qty-' + itemId);
            const newQty = parseInt(input.value) + change;
            
            if(newQty < 1) return;
            if(this.loading) return;
            
            this.loading = true;
            try {
                const res = await fetch(`/cart/${itemId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: newQty })
                });
                
                const data = await res.json();
                
                if(res.ok && data.success) {
                    input.value = newQty;
                    document.getElementById('subtotal-' + itemId).innerText = 'Rp ' + data.subtotal;
                    document.getElementById('summary-total').innerText = 'Rp ' + data.cart_total;
                    document.getElementById('final-total').innerText = 'Rp ' + data.cart_total;
                    document.getElementById('summary-count').innerText = data.cart_count;
                    
                    // Update header badge
                    const badge = document.getElementById('cart-badge');
                    if(badge) {
                        badge.innerText = data.cart_count;
                    }
                } else {
                    alert(data.error || 'Gagal mengubah jumlah.');
                }
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan jaringan.');
            } finally {
                this.loading = false;
            }
        },
        
        async removeItem(itemId) {
            if(!confirm('Hapus produk ini dari keranjang?')) return;
            if(this.loading) return;
            
            this.loading = true;
            try {
                const res = await fetch(`/cart/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await res.json();
                
                if(res.ok && data.success) {
                    const row = document.getElementById('item-' + itemId);
                    row.style.transition = 'all 0.3s';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    
                    setTimeout(() => {
                        row.remove();
                        if(data.cart_count === 0) {
                            window.location.reload(); // Reload to show empty state
                        } else {
                            document.getElementById('summary-total').innerText = 'Rp ' + data.cart_total;
                            document.getElementById('final-total').innerText = 'Rp ' + data.cart_total;
                            document.getElementById('summary-count').innerText = data.cart_count;
                            
                            const badge = document.getElementById('cart-badge');
                            if(badge) badge.innerText = data.cart_count;
                        }
                    }, 300);
                }
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan jaringan.');
            } finally {
                this.loading = false;
            }
        }
    }));
});
</script>
@endpush
