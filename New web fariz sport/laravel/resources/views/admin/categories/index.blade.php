@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('header', 'Kategori')

@section('content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Daftar Kategori</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary flex items-center gap-2 text-sm whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </a>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto custom-scrollbar pb-2">
        <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-100 text-xs uppercase text-slate-500">
                    <th class="p-3 font-semibold w-16">Ikon</th>
                    <th class="p-3 font-semibold">Nama Kategori</th>
                    <th class="p-3 font-semibold">Induk Kategori</th>
                    <th class="p-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-fs-gray-border">
                @forelse($categories as $category)
                <tr class="hover:bg-slate-100/50 transition-colors">
                    <td class="p-3">
                        @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" alt="" class="w-10 h-10 rounded bg-white object-cover border border-slate-200">
                        @else
                        <div class="w-10 h-10 rounded bg-white border border-slate-200 flex items-center justify-center text-slate-9000 text-xs">No Icon</div>
                        @endif
                    </td>
                    <td class="p-3">
                        <div class="font-bold text-slate-900 text-sm">{{ $category->name }}</div>
                        <div class="text-[10px] text-slate-500 mt-0.5">Slug: {{ $category->slug }}</div>
                    </td>
                    <td class="p-3 text-sm text-slate-600">
                        @if($category->parent)
                        <span class="badge-gray px-2 py-0.5">{{ $category->parent->name }}</span>
                        @else
                        <span class="text-slate-9000">-</span>
                        @endif
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="inline-block text-slate-500 hover:text-blue-600" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-500 hover:text-red-500" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-slate-500">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</div>
@endsection
