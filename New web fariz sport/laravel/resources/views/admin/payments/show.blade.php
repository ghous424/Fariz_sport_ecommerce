@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('breadcrumb')
    <a href="{{ route('admin.payments.index') }}" class="hover:text-white transition-colors">Pembayaran</a>
    <span class="text-blue-300">/</span>
    <span class="text-white font-medium">Detail</span>
@endsection

@section('content')
<div class="card p-6 border-0 shadow-sm max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6 pb-6 border-b border-slate-200">
        <h2 class="text-xl font-bold text-slate-900">Detail Pembayaran</h2>
        <a href="{{ route('admin.payments.index') }}" class="btn-dark btn-sm">Kembali</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- Payment Info --}}
        <div>
            <h3 class="font-bold text-slate-700 mb-4 pb-2 border-b border-slate-100">Informasi Pembayaran</h3>
            <div class="space-y-4 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <div class="text-slate-500">Status</div>
                    <div class="col-span-2 font-medium">
                        @if($payment->status === 'paid')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Lunas</span>
                        @elseif($payment->status === 'pending')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Pending</span>
                        @elseif($payment->status === 'failed')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Gagal</span>
                        @elseif($payment->status === 'refunded')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Refund</span>
                        @endif
                    </div>
                </div>
                
                <div class="grid grid-cols-3 gap-2">
                    <div class="text-slate-500">Nominal</div>
                    <div class="col-span-2 font-bold text-lg text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="text-slate-500">Metode</div>
                    <div class="col-span-2 font-medium">{{ $payment->method_label }}</div>
                </div>
                
                <div class="grid grid-cols-3 gap-2">
                    <div class="text-slate-500">Dibuat Pada</div>
                    <div class="col-span-2 font-medium">{{ $payment->created_at->format('d M Y, H:i') }}</div>
                </div>

                @if($payment->paid_at)
                <div class="grid grid-cols-3 gap-2">
                    <div class="text-slate-500">Dibayar Pada</div>
                    <div class="col-span-2 font-medium">{{ $payment->paid_at->format('d M Y, H:i') }}</div>
                </div>
                @endif
            </div>

            @if($payment->status === 'pending' && $payment->method !== 'cod' && $payment->method !== 'midtrans')
            <div class="mt-8 pt-6 border-t border-slate-100">
                <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin pembayaran ini valid dan LUNAS?');">
                    @csrf
                    <button type="submit" class="btn-primary w-full justify-center">Verifikasi Pembayaran (Lunas)</button>
                </form>
            </div>
            @endif

            @if($payment->status === 'paid')
            <div class="mt-8 pt-6 border-t border-slate-100">
                <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" onsubmit="return confirm('Tindakan ini akan mengembalikan status dana (refund) dan membatalkan pesanan. Lanjutkan?');">
                    @csrf
                    <button type="submit" class="w-full text-red-500 hover:text-red-700 text-sm font-medium py-2 hover:bg-red-50 rounded-lg transition-colors">
                        Refund Dana & Batalkan Pesanan
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- Order & Proof Info --}}
        <div>
            <h3 class="font-bold text-slate-700 mb-4 pb-2 border-b border-slate-100">Informasi Pesanan</h3>
            @if($payment->order)
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mb-6">
                <a href="{{ route('admin.orders.show', $payment->order->id) }}" class="text-blue-600 font-bold hover:underline mb-2 block text-lg">
                    {{ $payment->order->order_number }}
                </a>
                <div class="space-y-1 text-sm text-slate-600">
                    <p><span class="font-medium text-slate-700">Pelanggan:</span> {{ $payment->order->user->name ?? 'Guest' }}</p>
                    <p><span class="font-medium text-slate-700">Status Pesanan:</span> {{ ucfirst($payment->order->status) }}</p>
                </div>
            </div>
            @else
            <div class="p-4 bg-red-50 text-red-500 rounded-xl text-sm mb-6">
                Pesanan terkait telah dihapus dari sistem.
            </div>
            @endif

            <h3 class="font-bold text-slate-700 mb-4 pb-2 border-b border-slate-100">Bukti Pembayaran</h3>
            @if($payment->proof_image)
                <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="block border border-slate-200 rounded-xl overflow-hidden hover:opacity-90 transition-opacity">
                    <img src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti Pembayaran" class="w-full h-auto object-cover max-h-64">
                    <div class="bg-slate-50 p-3 text-center text-sm font-medium text-blue-600 border-t border-slate-200">
                        Klik untuk perbesar
                    </div>
                </a>
            @else
                <div class="flex flex-col items-center justify-center p-8 bg-slate-50 border border-slate-200 border-dashed rounded-xl">
                    <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm text-slate-500 text-center">Belum ada bukti pembayaran yang diunggah.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
