@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('header', 'Pesanan')

@section('content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Daftar Pesanan</h2>
        <form action="{{ route('admin.orders.index') }}" method="GET" class="w-full sm:w-1/3 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Order ID atau Nama..." class="form-input pl-10 text-sm">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <svg class="w-4 h-4 text-slate-500 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>
    </div>

    {{-- Filters --}}
    <div class="flex gap-2 overflow-x-auto pb-4 mb-2 custom-scrollbar">
        @php
        $filters = [
            ['val' => '', 'label' => 'Semua', 'count' => $counts['all']],
            ['val' => 'pending', 'label' => 'Menunggu Pembayaran', 'count' => $counts['pending']],
            ['val' => 'paid', 'label' => 'Perlu Dikirim', 'count' => $counts['paid']],
            ['val' => 'processing', 'label' => 'Diproses', 'count' => $counts['processing']],
            ['val' => 'shipped', 'label' => 'Dikirim', 'count' => $counts['shipped']],
            ['val' => 'delivered', 'label' => 'Selesai', 'count' => $counts['delivered']],
        ];
        @endphp
        
        @foreach($filters as $f)
        <a href="{{ route('admin.orders.index', ['status' => $f['val'], 'search' => request('search')]) }}" 
           class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors flex items-center gap-2 border {{ request('status') === $f['val'] || (empty(request('status')) && empty($f['val'])) ? 'bg-blue-600 text-fs-black-950 border-blue-600' : 'bg-slate-100 text-slate-600 border-slate-200 hover:text-blue-500 hover:border-blue-600/50' }}">
            {{ $f['label'] }}
            @if($f['count'] > 0)
            <span class="{{ request('status') === $f['val'] || (empty(request('status')) && empty($f['val'])) ? 'bg-slate-50 text-blue-600' : 'bg-white text-slate-600' }} text-[10px] px-2 py-0.5 rounded-full">{{ $f['count'] }}</span>
            @endif
        </a>
        @endforeach
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto custom-scrollbar pb-2">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-100 text-xs uppercase text-slate-500">
                    <th class="p-3 font-semibold">Order ID</th>
                    <th class="p-3 font-semibold">Pelanggan</th>
                    <th class="p-3 font-semibold">Total</th>
                    <th class="p-3 font-semibold">Status</th>
                    <th class="p-3 font-semibold">Waktu Pesan</th>
                    <th class="p-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-fs-gray-border">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-100/50 transition-colors">
                    <td class="p-3">
                        <div class="font-bold text-blue-600 text-sm">{{ $order->order_number }}</div>
                    </td>
                    <td class="p-3">
                        <div class="font-bold text-slate-900 text-sm">{{ $order->user->name ?? ($order->address ? $order->address->recipient_name : '-') }}</div>
                        <div class="text-[10px] text-slate-500 mt-0.5">{{ $order->address ? $order->address->city : '-' }}</div>
                    </td>
                    <td class="p-3 text-sm font-semibold text-slate-900">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </td>
                    <td class="p-3">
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
                        <span class="badge-{{ $color }} px-2 py-0.5 text-xs">{{ $order->status_label }}</span>
                    </td>
                    <td class="p-3 text-sm text-slate-600">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="p-3 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-dark btn-sm">Proses / Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-500">Belum ada data pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</div>
@endsection
