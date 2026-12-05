@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('header', 'Detail Produk')

@section('content')
<div class="max-w-5xl">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Produk
        </a>
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-primary btn-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit Produk
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Gambar --}}
        <div class="md:col-span-1 space-y-4">
            <div class="card p-4">
                <img src="{{ $product->primary_image_url }}" alt="" class="w-full h-auto rounded-xl object-cover border border-slate-200 mb-4">
                
                @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $image)
                    <img src="{{ Storage::url($image->image_path) }}" alt="" class="w-full h-16 rounded-lg object-cover border {{ $image->is_primary ? 'border-blue-600' : 'border-slate-200' }}">
                    @endforeach
                </div>
                @endif
            </div>
            
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4">Status & Visibilitas</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                        <span class="text-slate-500">Status</span>
                        @if($product->is_active)
                        <span class="badge-green px-2 py-0.5">Aktif</span>
                        @else
                        <span class="badge-red px-2 py-0.5">Nonaktif</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                        <span class="text-slate-500">Unggulan</span>
                        @if($product->is_featured)
                        <span class="badge-blue px-2 py-0.5">Ya</span>
                        @else
                        <span class="badge-gray px-2 py-0.5">Tidak</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Dilihat</span>
                        <span class="text-slate-900 font-medium">{{ $product->views_count ?? 0 }} kali</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail --}}
        <div class="md:col-span-2 space-y-6">
            <div class="card p-6">
                <div class="mb-4">
                    <span class="text-xs text-blue-600 uppercase tracking-wider font-bold">{{ $product->category->name }}</span>
                    <h2 class="text-2xl font-bold text-slate-900 mt-1 mb-2">{{ $product->name }}</h2>
                    <div class="flex items-center gap-4 text-sm text-slate-500">
                        <span>SKU: {{ $product->sku ?? '-' }}</span>
                        <span>•</span>
                        <span>Brand: {{ $product->brand ?? '-' }}</span>
                    </div>
                </div>

                <div class="flex items-end gap-3 mb-6 pb-6 border-b border-slate-200">
                    <div class="text-3xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 text-center">
                        <p class="text-[10px] text-slate-500 uppercase mb-1">Stok Total</p>
                        <p class="text-lg font-bold text-slate-900">{{ $product->total_stock }}</p>
                    </div>
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 text-center">
                        <p class="text-[10px] text-slate-500 uppercase mb-1">Berat</p>
                        <p class="text-lg font-bold text-slate-900">{{ $product->weight }} gr</p>
                    </div>
                    <div class="bg-slate-100 p-4 rounded-xl border border-slate-200 text-center">
                        <p class="text-[10px] text-slate-500 uppercase mb-1">Terjual</p>
                        <p class="text-lg font-bold text-slate-900">{{ $product->sold_count ?? 0 }}</p>
                    </div>
                </div>

                <h3 class="font-bold text-slate-900 mb-2">Deskripsi Produk</h3>
                <div class="prose prose-invert prose-sm max-w-none text-slate-600">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            @if($product->variants->count() > 0)
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4">Varian Produk</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-100 text-slate-500">
                                <th class="p-3 font-medium">Nama Varian</th>
                                <th class="p-3 font-medium">SKU</th>
                                <th class="p-3 font-medium text-right">Harga Tambahan</th>
                                <th class="p-3 font-medium text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-fs-gray-border">
                            @foreach($product->variants as $variant)
                            <tr>
                                <td class="p-3 font-medium text-slate-900">{{ $variant->name }}</td>
                                <td class="p-3 text-slate-500">{{ $variant->sku_suffix ?? '-' }}</td>
                                <td class="p-3 text-right text-slate-900">
                                    {{ $variant->price_modifier > 0 ? '+ Rp ' . number_format($variant->price_modifier, 0, ',', '.') : '-' }}
                                </td>
                                <td class="p-3 text-center">
                                    <span class="{{ $variant->stock > 0 ? 'text-slate-900' : 'text-red-400 font-bold' }}">
                                        {{ $variant->stock }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
