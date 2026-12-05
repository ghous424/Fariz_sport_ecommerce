@extends('layouts.account')

@section('account_content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            Pesanan Saya
        </h2>

        {{-- Filter Status --}}
        <div class="flex gap-2 overflow-x-auto pb-2 custom-scrollbar">
            @php
            $statuses = [
                '' => 'Semua',
                'pending' => 'Belum Bayar',
                'paid' => 'Dikemas',
                'shipped' => 'Dikirim',
                'delivered' => 'Selesai',
                'cancelled' => 'Dibatalkan'
            ];
            @endphp
            @foreach($statuses as $val => $label)
            <a href="{{ route('account.orders', $val ? ['status' => $val] : []) }}" 
               class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors border {{ request('status') === $val || (empty(request('status')) && empty($val)) ? 'bg-blue-600 text-fs-black-950 border-blue-600' : 'bg-slate-100 text-slate-600 border-slate-200 hover:text-blue-500 hover:border-blue-600/50' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="border border-slate-200 rounded-xl bg-slate-100 overflow-hidden">
            
            {{-- Header Pesanan --}}
            <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3 text-xs">
                    <span class="font-bold text-slate-900">📦 Belanja</span>
                    <span class="text-slate-500">{{ $order->created_at->translatedFormat('d M Y') }}</span>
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
                    <span class="badge-{{ $color }} px-2 py-0.5">{{ $order->status_label }}</span>
                    <span class="text-slate-9000">{{ $order->order_number }}</span>
                </div>
            </div>

            {{-- Item Pesanan --}}
            <div class="p-5">
                @foreach($order->items as $index => $item)
                    @if($index == 0)
                    <div class="flex gap-4">
                        <div class="w-16 h-16 bg-white rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                            <img src="{{ $item->product->primary_image_url ?? 'https://placehold.co/64x64/1A1A1A/EAB308?text=FS' }}" alt="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-slate-900 text-sm line-clamp-1">{{ $item->product_name }}</h4>
                            @if($item->variant_name)
                            <p class="text-xs text-slate-500 mt-0.5">Varian: {{ $item->variant_name }}</p>
                            @endif
                            <p class="text-xs text-slate-500 mt-1">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right border-l border-slate-200 pl-4 ml-4 hidden sm:block">
                            <p class="text-xs text-slate-500 mb-1">Total Belanja</p>
                            <p class="font-bold text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endif
                @endforeach
                
                @if($order->items->count() > 1)
                <div class="mt-3 text-xs text-slate-500 text-center cursor-pointer hover:text-blue-500" onclick="window.location='{{ route('orders.show', $order->order_number) }}'">
                    + {{ $order->items->count() - 1 }} produk lainnya
                </div>
                @endif
                
                {{-- Total (Mobile Only) --}}
                <div class="mt-4 pt-4 border-t border-slate-200 flex justify-between items-center sm:hidden">
                    <span class="text-xs text-slate-500">Total Belanja</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Footer Pesanan --}}
            <div class="px-5 py-3 border-t border-slate-200 bg-slate-50 flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('orders.show', $order->order_number) }}" class="btn-dark btn-sm">Lihat Detail Pesanan</a>
                
                @if($order->status === 'pending')
                    <a href="{{ route('orders.show', $order->order_number) }}" class="btn-primary btn-sm">Bayar Sekarang</a>
                @elseif($order->status === 'shipped')
                    <form action="{{ route('orders.confirm.delivery', $order->order_number) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Pesanan Diterima</button>
                    </form>
                @endif
            </div>

        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->appends(request()->query())->links() }}
    </div>

    @else
    <div class="text-center py-16">
        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-5 text-3xl text-slate-300">
            📦
        </div>
        <h3 class="text-lg font-bold text-slate-900 mb-2">Belum ada pesanan</h3>
        <p class="text-slate-500 text-sm mb-6 max-w-sm mx-auto">Anda belum pernah melakukan pemesanan. Yuk mulai belanja perlengkapan olahraga Anda!</p>
        <a href="{{ route('products.index') }}" class="btn-primary inline-flex">Mulai Belanja</a>
    </div>
    @endif
</div>
@endsection
