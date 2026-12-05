@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('header', 'Laporan')

@section('content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Laporan Penjualan</h2>
        
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex gap-2 items-center w-full sm:w-auto">
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-input text-sm px-2 py-1 bg-slate-100 border-slate-200 h-9" required>
            <span class="text-slate-500">-</span>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-input text-sm px-2 py-1 bg-slate-100 border-slate-200 h-9" required>
            <button type="submit" class="btn-dark btn-sm h-9">Filter</button>
            <a href="{{ route('admin.reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn-primary btn-sm h-9 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / PDF
            </a>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-slate-100 p-6 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500 mb-1">Total Pendapatan</p>
            <h3 class="text-2xl font-bold text-blue-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-slate-100 p-6 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500 mb-1">Pesanan Berhasil</p>
            <h3 class="text-2xl font-bold text-slate-900">{{ number_format($totalOrders, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-slate-100 p-6 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500 mb-1">Total Diskon Diberikan</p>
            <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</h3>
        </div>
    </div>

    <h3 class="text-lg font-bold text-slate-900 mb-4">Top 10 Produk Terlaris</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-100 text-xs uppercase text-slate-500">
                    <th class="p-3 font-semibold">Peringkat</th>
                    <th class="p-3 font-semibold">Nama Produk</th>
                    <th class="p-3 font-semibold text-center">Terjual</th>
                    <th class="p-3 font-semibold text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-fs-gray-border">
                @forelse($topProducts as $index => $item)
                <tr class="hover:bg-slate-100/50 transition-colors">
                    <td class="p-3 text-center">
                        <span class="w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold {{ $index < 3 ? 'bg-blue-600 text-fs-black-950' : 'bg-white text-slate-900' }}">
                            {{ $index + 1 }}
                        </span>
                    </td>
                    <td class="p-3 font-medium text-slate-900 text-sm">
                        {{ $item->product_name }}
                    </td>
                    <td class="p-3 text-center text-slate-900">
                        {{ $item->total_sold }}
                    </td>
                    <td class="p-3 text-right font-medium text-slate-900">
                        Rp {{ number_format($item->revenue, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-slate-500">Belum ada data penjualan pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
