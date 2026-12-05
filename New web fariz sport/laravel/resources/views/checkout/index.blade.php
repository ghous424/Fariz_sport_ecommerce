@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="checkoutPage()">
    
    <div class="flex items-center gap-3 mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Checkout</h1>
    </div>

    @if(session('error'))
    <div class="alert-error mb-6">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('error') }}
    </div>
    @endif
    @if(session('success'))
    <div class="alert-success mb-6">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- ════ MAIN FORM ════════════════════════════════════════════════ --}}
        <div class="lg:col-span-8 space-y-6">
            
            <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="shipping_courier" x-model="selectedCourier">
                <input type="hidden" name="shipping_service" x-model="selectedService">
                <input type="hidden" name="shipping_cost" x-model="shippingCost">

                {{-- 1. Alamat Pengiriman --}}
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Alamat Pengiriman
                        </h3>
                        <button type="button" @click="addAddressModalOpen = true" class="text-sm text-blue-600 hover:text-blue-500 font-medium">Tambah Alamat</button>
                    </div>
                    
                    @if($addresses->count() > 0)
                        <div class="space-y-3">
                            @foreach($addresses as $addr)
                            <label class="block cursor-pointer relative">
                                <input type="radio" name="address_id" value="{{ $addr->id }}" class="peer sr-only" 
                                       @change="selectAddress({{ $addr->city_id }})"
                                       {{ $defaultAddress && $defaultAddress->id == $addr->id ? 'checked' : '' }}>
                                <div class="p-4 border border-slate-200 rounded-xl bg-slate-100 transition-all peer-checked:border-blue-600 peer-checked:bg-blue-600/5">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-900">{{ $addr->recipient_name }}</span>
                                            @if($addr->label)
                                            <span class="badge-gray text-[10px]">{{ $addr->label }}</span>
                                            @endif
                                            @if($addr->is_default)
                                            <span class="badge-blue text-[10px]">Utama</span>
                                            @endif
                                        </div>
                                        <span class="text-sm font-medium text-blue-600 peer-checked:block hidden">✓ Terpilih</span>
                                    </div>
                                    <p class="text-sm text-slate-600">{{ $addr->phone }}</p>
                                    <p class="text-sm text-slate-500 mt-2">{{ $addr->address_line1 }}, {{ $addr->address_line2 }}</p>
                                    <p class="text-sm text-slate-500">{{ $addr->city_name }}, {{ $addr->province_name }} {{ $addr->postal_code }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 bg-slate-100 rounded-xl border border-slate-200 border-dashed">
                            <p class="text-slate-500 mb-3 text-sm">Anda belum memiliki alamat pengiriman.</p>
                            <button type="button" @click="addAddressModalOpen = true" class="btn-primary btn-sm">Tambah Alamat Sekarang</button>
                        </div>
                    @endif
                </div>

                {{-- 2. Daftar Produk --}}
                <div class="card p-6 mt-6">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Produk Dibeli
                    </h3>
                    <div class="divide-y divide-fs-gray-border">
                        @foreach($cartItems as $item)
                        <div class="py-4 flex gap-4">
                            <div class="w-16 h-16 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                                <img src="{{ $item->product->primary_image_url }}" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-slate-900 text-sm line-clamp-2">{{ $item->product->name }}</h4>
                                @if($item->variant)
                                <p class="text-xs text-slate-500 mt-0.5">Varian: {{ $item->variant->name }}</p>
                                @endif
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-xs text-slate-500">{{ $item->quantity }} x Rp {{ number_format($item->product->effective_price, 0, ',', '.') }}</span>
                                    <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- 3. Pengiriman --}}
                <div class="card p-6 mt-6">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Pilih Pengiriman
                    </h3>
                    
                    <div x-show="!cityId" class="text-sm text-slate-500 p-4 bg-slate-100 rounded-xl border border-slate-200 text-center">
                        Silakan pilih alamat pengiriman terlebih dahulu.
                    </div>

                    <div x-show="cityId && loadingShipping" class="flex justify-center p-6">
                        <svg class="animate-spin w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </div>

                    <div x-show="cityId && !loadingShipping" class="space-y-3">
                        <template x-for="courier in shippingOptions" :key="courier.code">
                            <div>
                                <h4 class="text-sm font-bold text-slate-700 mb-2 uppercase" x-text="courier.name"></h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template x-for="service in courier.costs" :key="service.service">
                                        <label class="block cursor-pointer relative">
                                            <input type="radio" name="shipping_option" class="peer sr-only" 
                                                   @change="selectShipping(courier.code, service.service, service.cost[0].value)">
                                            <div class="p-3 border border-slate-200 rounded-xl bg-slate-100 transition-all peer-checked:border-blue-600 peer-checked:bg-blue-600/5">
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="font-bold text-slate-900 text-sm" x-text="service.service"></span>
                                                    <span class="font-bold text-blue-600 text-sm" x-text="'Rp ' + service.cost[0].value.toLocaleString('id-ID')"></span>
                                                </div>
                                                <p class="text-xs text-slate-500" x-text="service.description"></p>
                                                <p class="text-[10px] text-green-400 mt-1" x-text="'Estimasi: ' + service.cost[0].etd"></p>
                                            </div>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                {{-- 4. Catatan --}}
                <div class="card p-6 mt-6">
                    <label for="notes" class="text-sm font-bold text-slate-900 block mb-2">Catatan Pesanan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="2" class="form-input text-sm" placeholder="Tinggalkan pesan untuk penjual..."></textarea>
                </div>

            </form>
        </div>

        {{-- ════ ORDER SUMMARY ═════════════════════════════════════════════ --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Kupon --}}
            <div class="card p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Makin Hemat Pakai Promo
                </h3>
                @if(session()->has('coupon'))
                    <div class="flex items-center justify-between p-3 bg-green-500/10 border border-green-500/30 rounded-xl">
                        <div>
                            <p class="text-sm font-bold text-green-400">{{ session('coupon')['code'] }}</p>
                            <p class="text-xs text-green-500/70">Potongan {{ session('coupon')['discount_text'] }}</p>
                        </div>
                        <form action="{{ route('checkout.coupon.remove') }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300">Batalkan</button>
                        </form>
                    </div>
                @else
                    <form action="{{ route('checkout.coupon.apply') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="code" class="form-input text-sm uppercase py-2" placeholder="Kode Promo" required>
                        <button type="submit" class="btn-dark btn-sm whitespace-nowrap">Pakai</button>
                    </form>
                @endif
            </div>

            {{-- Ringkasan --}}
            <div class="card p-6 sticky top-24">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Ringkasan Belanja</h3>
                
                <div class="space-y-3 mb-6 pb-6 border-b border-slate-200 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total Harga ({{ $cartItems->sum('quantity') }} barang)</span>
                        <span class="text-slate-900 font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($discount > 0)
                    <div class="flex justify-between text-green-400">
                        <span>Total Diskon Barang</span>
                        <span class="font-medium">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total Ongkos Kirim</span>
                        <span class="text-slate-900 font-medium" x-text="shippingCost > 0 ? 'Rp ' + shippingCost.toLocaleString('id-ID') : '-'"></span>
                    </div>
                </div>

                <div class="flex justify-between items-end mb-6">
                    <span class="font-bold text-slate-900">Total Tagihan</span>
                    <span class="text-2xl font-bold text-blue-600" x-text="'Rp ' + ({{ $total }} + shippingCost).toLocaleString('id-ID')"></span>
                </div>

                <button type="button" @click="submitOrder" class="btn-primary w-full py-3.5 text-base" :disabled="!isReady">
                    Buat Pesanan
                </button>
            </div>
        </div>

    </div>

    {{-- MODAL TAMBAH ALAMAT --}}
    <div x-show="addAddressModalOpen" class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="addAddressModalOpen = false" x-transition.opacity></div>
        
        <div class="relative bg-slate-50 border border-slate-200 rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4"
             x-transition.scale.origin.bottom>
            
            <div class="flex items-center justify-between p-5 border-b border-slate-200 sticky top-0 bg-slate-50 z-10">
                <h3 class="text-lg font-bold text-slate-900">Tambah Alamat Baru</h3>
                <button type="button" @click="addAddressModalOpen = false" class="text-slate-500 hover:text-slate-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('account.addresses.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                @if ($errors->any())
                <div class="p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label">Label Alamat</label>
                        <input type="text" name="label" class="form-input" placeholder="Misal: Rumah, Kantor" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="recipient_name" class="form-input" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Nomor HP</label>
                        <input type="tel" name="phone" class="form-input" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="postal_code" class="form-input" required>
                    </div>
                </div>

                {{-- API Mock Data For Province & City --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label">Provinsi</label>
                        <select name="province" class="form-select bg-slate-100 border-slate-200" onchange="document.getElementById('checkout_province_id').value = this.selectedIndex">
                            <option value="DKI Jakarta">DKI Jakarta</option>
                            <option value="Jawa Barat">Jawa Barat</option>
                            <option value="Banten">Banten</option>
                        </select>
                        <input type="hidden" name="province_id" id="checkout_province_id" value="1">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Kota / Kabupaten</label>
                        <select name="city" class="form-select bg-slate-100 border-slate-200" onchange="document.getElementById('checkout_city_id').value = this.selectedIndex">
                            <option value="Jakarta Selatan">Jakarta Selatan</option>
                            <option value="Jakarta Pusat">Jakarta Pusat</option>
                            <option value="Tangerang">Tangerang</option>
                            <option value="Bandung">Bandung</option>
                        </select>
                        <input type="hidden" name="city_id" id="checkout_city_id" value="1">
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="full_address" rows="3" class="form-input" placeholder="Nama jalan, nomor rumah, RT/RW, dsb" required></textarea>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-3 mt-6">
                    <button type="button" @click="addAddressModalOpen = false" class="btn-dark">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutPage', () => ({
        addAddressModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        cityId: {{ $defaultAddress ? $defaultAddress->city_id : 'null' }},
        shippingOptions: [],
        loadingShipping: false,
        selectedCourier: '',
        selectedService: '',
        shippingCost: 0,
        
        get isReady() {
            return this.cityId && this.selectedCourier && this.selectedService && this.shippingCost > 0;
        },

        init() {
            if(this.cityId) {
                this.loadShipping();
            }
        },

        selectAddress(id) {
            this.cityId = id;
            this.selectedCourier = '';
            this.selectedService = '';
            this.shippingCost = 0;
            // Clear checked radios
            document.querySelectorAll('input[name="shipping_option"]').forEach(r => r.checked = false);
            this.loadShipping();
        },

        async loadShipping() {
            this.loadingShipping = true;
            try {
                // Total weight (mock 1000g for now, should calculate from cart)
                const res = await fetch(`{{ route('checkout.shipping.cost') }}?destination=${this.cityId}&weight=1000`);
                const data = await res.json();
                this.shippingOptions = data.results;
            } catch(e) {
                console.error('Failed to load shipping costs');
            } finally {
                this.loadingShipping = false;
            }
        },

        selectShipping(courier, service, cost) {
            this.selectedCourier = courier;
            this.selectedService = service;
            this.shippingCost = cost;
        },

        submitOrder() {
            if(this.isReady) {
                document.getElementById('checkoutForm').submit();
            }
        }
    }));
});
</script>
@endpush
