@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pesanan {{ $order->order_number }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $order->created_at->translatedFormat('l, d F Y H:i') }}</p>
        </div>
        
        <div class="flex items-center gap-3">
            @php
            $statusColors = [
                'pending' => 'yellow',
                'paid' => 'blue',
                'processing' => 'purple',
                'shipped' => 'blue',
                'delivered' => 'green',
                'completed' => 'green',
                'cancelled' => 'red'
            ];
            $color = $statusColors[$order->status] ?? 'gray';
            @endphp
            <span class="badge-{{ $color }} px-3 py-1.5 text-sm">{{ $order->status_label }}</span>
            
            <a href="{{ route('orders.invoice', $order->order_number) }}" target="_blank" class="btn-dark btn-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Invoice
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- ════ MAIN DETAILS ═════════════════════════════════════════════ --}}
        <div class="lg:col-span-8 space-y-6">
            


            {{-- Products --}}
            <div class="card p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Produk Dibeli</h3>
                <div class="divide-y divide-fs-gray-border">
                    @foreach($order->items as $item)
                    <div class="py-4 flex gap-4">
                        <div class="w-16 h-16 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                            <img src="{{ $item->product->primary_image_url }}" alt="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-center">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium text-slate-900 hover:text-blue-500 text-sm line-clamp-1 transition-colors">{{ $item->product_name }}</a>
                            @if($item->variant_name)
                            <p class="text-xs text-slate-500 mt-0.5">Varian: {{ $item->variant_name }}</p>
                            @endif
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-xs text-slate-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="card p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Info Pengiriman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xs text-slate-500 font-medium uppercase mb-2">Kurir</h4>
                        <p class="text-sm text-slate-900 font-semibold uppercase">{{ $order->shipping_courier }} - {{ $order->shipping_service }}</p>
                        @if($order->tracking_number)
                        <div class="mt-3 p-3 bg-slate-100 rounded-lg border border-slate-200">
                            <p class="text-xs text-slate-500 mb-1">Nomor Resi:</p>
                            <div class="flex items-center justify-between">
                                <span class="text-blue-500 font-mono font-bold">{{ $order->tracking_number }}</span>
                                <button onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); alert('Resi disalin!')" class="text-xs text-slate-900 hover:text-blue-500">Salin</button>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-xs text-slate-500 font-medium uppercase mb-2">Alamat Tujuan</h4>
                        @php($addr = $order->shipping_address ?? ($order->address ? $order->address->toArray() : []))
                        <p class="text-sm text-slate-900 font-bold">{{ $addr['recipient_name'] ?? '-' }}</p>
                        <p class="text-sm text-slate-600">{{ $addr['phone'] ?? '-' }}</p>
                        <p class="text-sm text-slate-500 mt-1">{{ $addr['full_address'] ?? '-' }}</p>
                        <p class="text-sm text-slate-500">{{ $addr['city'] ?? '-' }}, {{ $addr['province'] ?? '-' }} {{ $addr['postal_code'] ?? '' }}</p>
                    </div>
                </div>
            </div>
            
            {{-- Order Actions (Cancel / Confirm Delivery) --}}
            @if($order->status === 'pending')
            <div class="flex justify-end">
                <form action="{{ route('orders.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-400">Batalkan Pesanan</button>
                </form>
            </div>
            @endif

            @if($order->status === 'shipped')
            <div class="card p-6 border-blue-600/50 bg-blue-600/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-900">Pesanan Sudah Diterima?</h3>
                    <p class="text-sm text-slate-600">Mohon konfirmasi jika barang sudah sampai dan sesuai.</p>
                </div>
                <form action="{{ route('orders.confirm.delivery', $order->order_number) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary">Ya, Pesanan Diterima</button>
                </form>
            </div>
            @endif

        </div>

        {{-- ════ SUMMARY SIDEBAR ══════════════════════════════════════════ --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Rincian Pembayaran --}}
            <div class="card p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Rincian Pembayaran</h3>
                
                <div class="space-y-3 mb-4 pb-4 border-b border-slate-200 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total Harga Barang</span>
                        <span class="text-slate-900 font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-green-400">
                        <span>Total Diskon Barang</span>
                        <span class="font-medium">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total Ongkos Kirim</span>
                        <span class="text-slate-900 font-medium">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-end">
                    <span class="font-bold text-slate-900">Total Tagihan</span>
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Notes --}}
            @if($order->notes)
            <div class="card p-6 bg-slate-100 border-none">
                <h4 class="text-xs text-slate-500 font-medium uppercase mb-2">Catatan Pesanan</h4>
                <p class="text-sm text-slate-600 italic">"{{ $order->notes }}"</p>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection


