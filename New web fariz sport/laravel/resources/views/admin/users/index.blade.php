@extends('layouts.admin')

@section('title', 'Manajemen User Admin')
@section('header', 'User Admin')

@section('content')
<div class="card p-6">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-900">Daftar Akun Staf & Admin</h2>
        <a href="{{ route('admin.users.create') }}" class="btn-primary flex items-center gap-2 text-sm whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Staf
        </a>
    </div>

    @if(session('success'))
    <div class="alert-success mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error mb-6">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto custom-scrollbar pb-2">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-100 text-xs uppercase text-slate-500">
                    <th class="p-3 font-semibold">Nama / Email</th>
                    <th class="p-3 font-semibold text-center">Role / Hak Akses</th>
                    <th class="p-3 font-semibold text-center">Status</th>
                    <th class="p-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-fs-gray-border">
                @foreach($users as $user)
                <tr class="hover:bg-slate-100/50 transition-colors">
                    <td class="p-3">
                        <div class="font-bold text-slate-900 text-sm">{{ $user->name }}
                            @if(auth()->id() === $user->id)
                            <span class="ml-2 badge-blue text-[10px]">Anda</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</div>
                    </td>
                    <td class="p-3 text-center">
                        <span class="badge-purple px-2 py-0.5 text-xs">Admin</span>
                    </td>
                    <td class="p-3 text-center">
                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-10 h-5 inline-block flex-shrink-0 rounded-full relative transition-colors focus:outline-none {{ $user->is_active ? 'bg-blue-600' : 'bg-slate-100' }}" {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                                <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-slate-50 rounded-full transition-transform {{ $user->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                        </form>
                    </td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-block text-slate-500 hover:text-blue-600" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus admin ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-500 hover:text-red-500" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
