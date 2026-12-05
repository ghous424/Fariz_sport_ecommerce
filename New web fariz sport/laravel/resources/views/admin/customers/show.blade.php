@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('header', 'Detail Pelanggan')

@section('content')
<div class="max-w-5xl">
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Pelanggan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Info Profil --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="card p-6 text-center">
                <img src="{{ $customer->avatar_url }}" alt="" class="w-24 h-24 rounded-full mx-auto mb-4 bg-white object-cover border-4 border-fs-black-900 shadow-xl">
                <h2 class="text-xl font-bold text-slate-900 mb-1">{{ $customer->name }}</h2>
                <p class="text-sm text-slate-500 mb-4">{{ $customer->email }}</p>
                
                @if($customer->is_active)
                <span class="badge-green px-3 py-1">Akun Aktif</span>
                @else
                <span class="badge-red px-3 py-1">Akun Diblokir</span>
                @endif
                
                <div class="mt-6 pt-6 border-t border-slate-200 text-left space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nomor HP</span>
                        <span class="text-slate-900 font-medium">{{ $customer->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Gender</span>
                        <span class="text-slate-900 font-medium capitalize">{{ $customer->gender ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tgl Lahir</span>
                        <span class="text-slate-900 font-medium">{{ $customer->birthdate ? $customer->birthdate->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Terdaftar Sejak</span>
                        <span class="text-slate-900 font-medium">{{ $customer->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-slate-200">
                    <form action="{{ route('admin.customers.toggle', $customer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin {{ $customer->is_active ? 'memblokir' : 'mengaktifkan' }} pelanggan ini?');">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-sm w-full {{ $customer->is_active ? 'bg-red-500/10 text-red-500 hover:bg-red-500/20' : 'bg-green-500/10 text-green-500 hover:bg-green-500/20' }}">
                            {{ $customer->is_active ? 'Blokir Pengguna Ini' : 'Aktifkan Pengguna Ini' }}
                        </button>
                    </form>
                </div>
            </div>
            
            {{-- Statistik Pembelian --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4">Statistik Belanja</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 text-center">
                        <p class="text-[10px] text-slate-500 uppercase mb-1">Total Pesanan</p>
                        <p class="text-xl font-bold text-slate-900">{{ $customer->orders_count }}</p>
                    </div>
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 text-center">
                        <p class="text-[10px] text-slate-500 uppercase mb-1">Total Belanja</p>
                        <p class="text-sm font-bold text-blue-600 mt-2">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Alamat & Pesanan --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Buku Alamat --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4 border-b border-slate-200 pb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Buku Alamat
                </h3>
                
                @if($customer->addresses->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($customer->addresses as $address)
                    <div class="p-4 border border-slate-200 rounded-xl bg-slate-100 {{ $address->is_default ? 'border-blue-600/50 bg-blue-600/5' : '' }}">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="font-bold text-slate-900 text-sm">{{ $address->recipient_name }}</span>
                            @if($address->is_default)
                            <span class="badge-blue text-[10px]">Utama</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 font-medium mb-1">{{ $address->phone }}</p>
                        <p class="text-xs text-slate-500">{{ $address->full_address }}</p>
                        <p class="text-xs text-slate-500">{{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-slate-500">Pengguna belum menambahkan alamat pengiriman.</p>
                @endif
            </div>

            {{-- Riwayat Pesanan Terbaru --}}
            <div class="card p-6">
                <div class="flex justify-between items-center mb-4 border-b border-slate-200 pb-2">
                    <h3 class="font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        5 Pesanan Terakhir
                    </h3>
                    <a href="{{ route('admin.orders.index', ['search' => $customer->name]) }}" class="text-xs text-blue-600 hover:text-blue-500">Lihat Semua</a>
                </div>

                @if($customer->orders->count() > 0)
                <div class="space-y-3">
                    @foreach($customer->orders as $order)
                    <div class="flex items-center justify-between p-3 border border-slate-200 rounded-lg bg-slate-100 hover:bg-white transition-colors">
                        <div>
                            <p class="font-bold text-blue-600 text-sm mb-1">{{ $order->order_number }}</p>
                            <p class="text-[10px] text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="text-center hidden sm:block">
                            <p class="text-xs text-slate-900 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="badge-{{ $order->status === 'completed' || $order->status === 'delivered' ? 'green' : ($order->status === 'cancelled' ? 'red' : 'yellow') }} text-[10px]">
                                {{ strtoupper($order->status) }}
                            </span>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-slate-500 hover:text-slate-900" title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-slate-500">Pengguna belum pernah melakukan pemesanan.</p>
                @endif
            </div>

        </div>

    </div>
</div>
@endsection
