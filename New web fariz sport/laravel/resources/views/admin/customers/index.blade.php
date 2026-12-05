@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan')
@section('header', 'Pelanggan')

@section('content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Daftar Pelanggan</h2>
        <form action="{{ route('admin.customers.index') }}" method="GET" class="w-full sm:w-1/3 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, nomor HP..." class="form-input pl-10 text-sm">
            <svg class="w-4 h-4 text-slate-500 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto custom-scrollbar pb-2">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-100 text-xs uppercase text-slate-500">
                    <th class="p-3 font-semibold">Pelanggan</th>
                    <th class="p-3 font-semibold">Kontak</th>
                    <th class="p-3 font-semibold text-center">Status Akun</th>
                    <th class="p-3 font-semibold">Terdaftar Pada</th>
                    <th class="p-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-fs-gray-border">
                @forelse($customers as $customer)
                <tr class="hover:bg-slate-100/50 transition-colors">
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $customer->avatar_url }}" alt="" class="w-10 h-10 rounded-full bg-white object-cover border border-slate-200">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $customer->name }}</div>
                                @if($customer->gender)
                                <div class="text-[10px] text-slate-500 mt-0.5 capitalize">{{ $customer->gender }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="p-3">
                        <div class="text-sm text-slate-600">{{ $customer->email }}</div>
                        <div class="text-xs text-slate-500">{{ $customer->phone ?? '-' }}</div>
                    </td>
                    <td class="p-3 text-center">
                        @if($customer->is_active)
                        <span class="badge-green px-2 py-0.5 text-xs">Aktif</span>
                        @else
                        <span class="badge-red px-2 py-0.5 text-xs">Diblokir</span>
                        @endif
                    </td>
                    <td class="p-3 text-sm text-slate-500">
                        {{ $customer->created_at->format('d M Y') }}
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn-dark btn-sm inline-block">Detail</a>
                        <form action="{{ route('admin.customers.toggle', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin {{ $customer->is_active ? 'memblokir' : 'mengaktifkan' }} pelanggan ini?');">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-sm {{ $customer->is_active ? 'bg-red-500/10 text-red-500 hover:bg-red-500/20' : 'bg-green-500/10 text-green-500 hover:bg-green-500/20' }}">
                                {{ $customer->is_active ? 'Blokir' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-slate-500">Belum ada data pelanggan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
</div>
@endsection
