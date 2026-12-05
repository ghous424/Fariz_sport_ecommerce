@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
<span class="sep">/</span>
<span class="current">Dashboard</span>
@endsection

@section('content')

{{-- Page header --}}
<div class="flex items-center justify-between mb-8 bg-black/60 backdrop-blur-sm p-6 rounded-2xl border border-white/10 shadow-lg">
    <div>
        <h1 class="text-2xl font-bold text-white drop-shadow-sm">Dashboard</h1>
        <p class="text-slate-300 text-sm mt-1 drop-shadow-sm">Selamat datang kembali, <span class="text-blue-400 font-semibold">{{ auth()->user()->name }}</span> 👋</p>
    </div>
    <div class="flex items-center gap-2 text-sm text-slate-300 font-medium drop-shadow-sm bg-black/30 px-4 py-2 rounded-xl border border-white/5">
        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- ── STAT CARDS ─────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    {{-- Revenue --}}
    <div class="card p-5 relative overflow-hidden group hover:border-blue-600/30 transition-all">
        <div class="absolute top-0 right-0 w-20 h-20 bg-blue-600/5 rounded-full -translate-y-4 translate-x-4 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-600/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="badge-green text-[10px]">+12%</span>
        </div>
        <p class="text-xs text-slate-500 mb-1">Total Pendapatan</p>
        <p class="text-2xl font-bold text-slate-900">Rp {{ number_format($stats['total_revenue'] / 1000000, 1) }}Jt</p>
        <p class="text-xs text-slate-9000 mt-1">Hari ini: Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</p>
    </div>

    {{-- Orders --}}
    <div class="card p-5 relative overflow-hidden group hover:border-blue-500/30 transition-all">
        <div class="absolute top-0 right-0 w-20 h-20 bg-blue-500/5 rounded-full -translate-y-4 translate-x-4 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            @if($stats['pending_orders'] > 0)
            <span class="badge-blue text-[10px]">{{ $stats['pending_orders'] }} pending</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mb-1">Total Pesanan</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($stats['total_orders']) }}</p>
        <p class="text-xs text-slate-9000 mt-1">Diproses: {{ $stats['processing_orders'] }}</p>
    </div>

    {{-- Customers --}}
    <div class="card p-5 relative overflow-hidden group hover:border-green-500/30 transition-all">
        <div class="absolute top-0 right-0 w-20 h-20 bg-green-500/5 rounded-full -translate-y-4 translate-x-4 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-500/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            @if($stats['new_customers'] > 0)
            <span class="badge-green text-[10px]">+{{ $stats['new_customers'] }} hari ini</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mb-1">Total Pelanggan</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($stats['total_customers']) }}</p>
        <p class="text-xs text-slate-9000 mt-1">Baru bulan ini: {{ $stats['new_customers'] }}</p>
    </div>

    {{-- Products --}}
    <div class="card p-5 relative overflow-hidden group hover:border-purple-500/30 transition-all">
        <div class="absolute top-0 right-0 w-20 h-20 bg-purple-500/5 rounded-full -translate-y-4 translate-x-4 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-purple-500/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            @if($stats['out_of_stock'] > 0)
            <span class="badge-red text-[10px]">{{ $stats['out_of_stock'] }} habis</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mb-1">Total Produk Aktif</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($stats['total_products']) }}</p>
        <p class="text-xs text-slate-9000 mt-1">Stok menipis: {{ $stats['low_stock'] }}</p>
    </div>
</div>

{{-- ── CHARTS + RECENT ORDERS ─────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Sales Chart --}}
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-semibold text-slate-900">Grafik Penjualan</h3>
                <p class="text-xs text-slate-500 mt-0.5">30 hari terakhir</p>
            </div>
            <span class="badge-blue text-[10px]">Live</span>
        </div>
        <div class="h-56">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    {{-- Order Status Donut --}}
    <div class="card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-semibold text-slate-900">Status Pesanan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Distribusi saat ini</p>
            </div>
        </div>
        <div class="h-40 flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
        <div class="mt-4 space-y-2">
            @php
            $statusColors = ['pending'=>'#EAB308','paid'=>'#3B82F6','processing'=>'#8B5CF6','shipped'=>'#06B6D4','delivered'=>'#10B981','completed'=>'#6EE7B7','cancelled'=>'#EF4444'];
            @endphp
            @foreach($orderStatus as $status => $count)
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1.5">
                    <div class="w-2 h-2 rounded-full" style="background: {{ $statusColors[$status] ?? '#666' }}"></div>
                    <span class="text-slate-600 capitalize">{{ $status }}</span>
                </div>
                <span class="text-slate-900 font-medium">{{ $count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── RECENT ORDERS + TOP PRODUCTS ───────────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Recent Orders --}}
    <div class="lg:col-span-2 card overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-200">
            <h3 class="font-semibold text-slate-900">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="btn-primary-outline btn-sm text-xs">Lihat Semua</a>
        </div>
        <div class="table-wrapper rounded-none border-0">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-500 hover:text-blue-400 font-mono text-xs">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $order->user->avatar_url }}" class="w-7 h-7 rounded-full object-cover" alt="">
                                <span class="text-xs text-slate-700">{{ Str::limit($order->user->name, 18) }}</span>
                            </div>
                        </td>
                        <td class="text-xs font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            @php
                            $colors = ['pending'=>'yellow','paid'=>'blue','processing'=>'purple','shipped'=>'blue','delivered'=>'green','completed'=>'green','cancelled'=>'red'];
                            $color = $colors[$order->status] ?? 'gray';
                            @endphp
                            <span class="badge-{{ $color }} text-[10px]">{{ $order->status_label }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-slate-500 py-8">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Products --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-200">
            <h3 class="font-semibold text-slate-900">Produk Terlaris</h3>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-blue-600 hover:text-blue-500">Semua →</a>
        </div>
        <div class="divide-y divide-fs-gray-border">
            @forelse($topProducts as $i => $product)
            <div class="flex items-center gap-3 p-4">
                <span class="text-xs font-bold {{ $i === 0 ? 'text-blue-600' : 'text-slate-9000' }} w-4 flex-shrink-0">#{{ $i+1 }}</span>
                <div class="w-9 h-9 bg-white rounded-lg overflow-hidden flex-shrink-0">
                    <img src="{{ $product->primary_image_url }}" class="w-full h-full object-cover" alt=""
                         onerror="this.src='https://placehold.co/36x36/1A1A1A/EAB308?text=FS'">
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-slate-800 truncate">{{ $product->name }}</p>
                    <p class="text-[10px] text-slate-9000">{{ number_format($product->sold_count) }} terjual</p>
                </div>
                <p class="text-xs text-blue-600 font-semibold flex-shrink-0">Rp {{ number_format($product->effective_price/1000) }}K</p>
            </div>
            @empty
            <div class="p-8 text-center text-slate-500 text-sm">Belum ada data</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ─── Sales Chart ─────────────────────────────────────────────────────────────
const salesData = @json($salesChart);
const labels = salesData.map(d => {
    const date = new Date(d.date);
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
});
const revenues = salesData.map(d => parseFloat(d.total));

new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenues,
            borderColor: '#EAB308',
            backgroundColor: 'rgba(234, 179, 8, 0.08)',
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: '#EAB308',
            pointBorderColor: '#0A0A0A',
            pointBorderWidth: 2,
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1A1A1A',
                borderColor: '#333',
                borderWidth: 1,
                titleColor: '#A3A3A3',
                bodyColor: '#EAB308',
                callbacks: {
                    label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                }
            }
        },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#737373', font: { size: 10 } } },
            y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#737373', font: { size: 10 }, callback: v => 'Rp' + (v/1000000).toFixed(1) + 'Jt' } }
        }
    }
});

// ─── Status Donut Chart ───────────────────────────────────────────────────────
const statusData = @json($orderStatus);
const statusColors = {
    pending: '#EAB308', paid: '#3B82F6', processing: '#8B5CF6',
    shipped: '#06B6D4', delivered: '#10B981', completed: '#6EE7B7',
    cancelled: '#EF4444', refunded: '#F97316'
};

if (Object.keys(statusData).length) {
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#666'),
                borderColor: '#111111',
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1A1A1A', borderColor: '#333', borderWidth: 1,
                    titleColor: '#A3A3A3', bodyColor: '#fff',
                }
            }
        }
    });
}
</script>
@endpush
