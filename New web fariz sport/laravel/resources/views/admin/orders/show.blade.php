@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('header', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Pesanan
        </a>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn-dark btn-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Invoice
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Info Utama --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Header Order --}}
            <div class="card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ $order->order_number }}</h2>
                    <p class="text-sm text-slate-500">{{ $order->created_at->format('d F Y, H:i') }}</p>
                </div>
                <div class="text-right">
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
                    <span class="badge-{{ $color }} px-3 py-1 text-sm">{{ $order->status_label }}</span>
                </div>
            </div>

            {{-- Produk --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Produk Dipesan</h3>
                <div class="divide-y divide-fs-gray-border">
                    @foreach($order->items as $item)
                    <div class="py-4 flex gap-4">
                        <div class="w-16 h-16 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                            <img src="{{ $item->product->primary_image_url ?? 'https://placehold.co/64' }}" alt="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-slate-900 text-sm line-clamp-2">{{ $item->product_name }}</h4>
                            @if($item->variant_name)
                            <p class="text-xs text-slate-500 mt-0.5">Varian: {{ $item->variant_name }}</p>
                            @endif
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-sm text-slate-600">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Summary Harga --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Rincian Pembayaran</h3>
                <div class="space-y-3 mb-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Harga Barang</span>
                        <span class="text-slate-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-red-400">
                        <span>Diskon (Kupon)</span>
                        <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-slate-500">Ongkos Kirim</span>
                        <span class="text-slate-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                    <span class="font-bold text-slate-900">Total Tagihan</span>
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                
                @if($order->payment)
                <div class="mt-6 p-4 bg-slate-100 rounded-xl border border-slate-200">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-500 text-xs mb-1">Metode Pembayaran</p>
                            <p class="text-slate-900 font-medium capitalize">{{ str_replace('_', ' ', $order->payment->payment_method) }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs mb-1">Status Pembayaran</p>
                            <span class="badge-green text-[10px]">PAID</span>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs mb-1">Waktu Bayar</p>
                            <p class="text-slate-900 font-medium">{{ \Carbon\Carbon::parse($order->payment->payment_date)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

        </div>

        {{-- Kolom Kanan: Aksi & Info --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- Update Status --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Ubah Status</h3>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="form-group mb-4">
                        <select name="status" class="form-select bg-slate-100 border-slate-200">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Sudah Dibayar (Perlu Diproses)</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Sedang Diproses (Kemas)</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Selesai / Diterima</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full">Update Status</button>
                </form>
            </div>

            {{-- Resi Pengiriman --}}
            @if(in_array($order->status, ['processing', 'shipped', 'delivered', 'completed']) && ($order->tracking_number || in_array($order->status, ['processing', 'shipped'])))
            <div class="card p-6 border-blue-600/30">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    Informasi Pengiriman
                </h3>
                
                @if(in_array($order->status, ['processing', 'shipped']))
                <form action="{{ route('admin.orders.shipment', $order->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-4">
                        <label class="form-label text-xs">Kurir</label>
                        <input type="text" value="{{ strtoupper($order->shipping_courier) }} - {{ strtoupper($order->shipping_service) }}" class="form-input bg-slate-100 border-none text-slate-500" disabled>
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label text-xs">Nomor Resi</label>
                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" class="form-input" placeholder="Masukkan resi..." required>
                    </div>
                    <button type="submit" class="btn-dark w-full">{{ $order->status === 'processing' ? 'Simpan & Kirim Pesanan' : 'Update / Koreksi Resi' }}</button>
                </form>
                @else
                <div class="space-y-4">
                    <div>
                        <label class="form-label text-xs text-slate-500 block mb-1">Kurir</label>
                        <p class="font-medium text-slate-900">{{ strtoupper($order->shipping_courier) }} - {{ strtoupper($order->shipping_service) }}</p>
                    </div>
                    <div>
                        <label class="form-label text-xs text-slate-500 block mb-1">Nomor Resi</label>
                        <p class="font-medium text-slate-900 bg-slate-100 px-3 py-2 rounded-lg border border-slate-200">{{ $order->tracking_number ?? 'Belum ada resi' }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- Pelanggan & Pengiriman --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2">Informasi Pembeli</h3>
                <div class="mb-4">
                    <p class="text-sm font-bold text-slate-900">{{ $order->user->name ?? ($order->address ? $order->address->recipient_name : '-') }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $order->user->email ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $order->address ? $order->address->phone : '-' }}</p>
                </div>
                
                <h3 class="font-bold text-slate-900 mb-2 border-t border-slate-200 pt-4">Alamat Pengiriman</h3>
                <div class="text-sm text-slate-600 space-y-1">
                    @if($order->address)
                    <p class="font-medium text-slate-900">{{ $order->address->recipient_name }}</p>
                    <p>{{ $order->address->phone }}</p>
                    <p class="mt-2">{{ $order->address->full_address }}</p>
                    <p>{{ $order->address->city }}, {{ $order->address->province }} {{ $order->address->postal_code }}</p>
                    @else
                    <p>-</p>
                    @endif
                </div>
                
                @if($order->notes)
                <h3 class="font-bold text-slate-900 mb-2 border-t border-slate-200 pt-4">Catatan Pembeli</h3>
                <p class="text-sm text-slate-600 italic">"{{ $order->notes }}"</p>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection
