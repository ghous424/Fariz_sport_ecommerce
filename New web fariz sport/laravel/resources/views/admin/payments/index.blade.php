@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran')
@section('breadcrumb', 'Pembayaran')

@section('content')
<div class="card p-6 border-0 shadow-sm">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Daftar Pembayaran</h2>
    </div>

    {{-- Filter & Search --}}
    <div class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-200">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor pesanan..." class="form-input bg-white w-full">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="form-select bg-white w-full" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Dibayar (Lunas)</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refund</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">
                Cari
            </button>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-sm font-semibold text-slate-600">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">No. Pesanan</th>
                    <th class="p-4">Metode</th>
                    <th class="p-4">Total Nominal</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @forelse($payments as $payment)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="p-4 text-slate-500 whitespace-nowrap">
                        {{ $payment->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="p-4">
                        @if($payment->order)
                            <a href="{{ route('admin.orders.show', $payment->order->id) }}" class="font-bold text-blue-600 hover:underline">
                                {{ $payment->order->order_number }}
                            </a>
                            <p class="text-xs text-slate-500 mt-1">{{ $payment->order->user->name ?? 'Guest' }}</p>
                        @else
                            <span class="text-slate-400 italic">Pesanan dihapus</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <span class="font-medium text-slate-700">{{ $payment->method_label }}</span>
                        @if($payment->method !== 'cod' && $payment->method !== 'midtrans')
                            @if($payment->proof_image)
                                <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="block text-xs text-blue-500 mt-1 hover:underline">Lihat Bukti</a>
                            @else
                                <span class="block text-xs text-red-400 mt-1">Belum ada bukti</span>
                            @endif
                        @endif
                    </td>
                    <td class="p-4 font-bold text-slate-900">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                    <td class="p-4">
                        @if($payment->status === 'paid')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                Lunas
                            </span>
                        @elseif($payment->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200">
                                Pending
                            </span>
                        @elseif($payment->status === 'failed')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 border border-red-200">
                                Gagal
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ ucfirst($payment->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            @if($payment->status === 'pending' && $payment->method !== 'cod' && $payment->method !== 'midtrans')
                                <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" onsubmit="return confirm('Verifikasi pembayaran ini sebagai lunas?');">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-sm text-xs py-1 px-3">Verifikasi</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p>Belum ada data pembayaran ditemukan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $payments->links() }}
    </div>
</div>
@endsection
