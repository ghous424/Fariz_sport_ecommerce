@extends('layouts.account')

@section('account_content')
<div class="card p-6" x-data="{ addModalOpen: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-6 border-b border-slate-200">
        <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Buku Alamat
        </h2>
        <button @click="addModalOpen = true" class="btn-primary btn-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Alamat Baru
        </button>
    </div>

    @if($addresses->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($addresses as $address)
        <div class="p-5 border border-slate-200 rounded-xl bg-slate-100 {{ $address->is_default ? 'border-blue-600 ring-1 ring-blue-600/50 bg-blue-600/5' : '' }}">
            <div class="flex justify-between items-start mb-2">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-slate-900">{{ $address->recipient_name }}</span>
                    @if($address->label)
                    <span class="badge-gray text-[10px]">{{ $address->label }}</span>
                    @endif
                    @if($address->is_default)
                    <span class="badge-blue text-[10px]">Utama</span>
                    @endif
                </div>
            </div>
            
            <p class="text-sm text-slate-600 font-medium mb-1">{{ $address->phone }}</p>
            <p class="text-sm text-slate-500 line-clamp-2 mb-1">{{ $address->full_address }}</p>
            <p class="text-sm text-slate-500">{{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</p>

            <div class="mt-4 pt-4 border-t border-slate-200 flex items-center gap-3">
                @if(!$address->is_default)
                <form action="{{ route('account.addresses.default', $address->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-blue-600 hover:text-blue-500">Jadikan Utama</button>
                </form>
                <span class="text-slate-300">|</span>
                @endif
                
                {{-- Edit Button (Simplified - could open an edit modal) --}}
                <button class="text-xs font-medium text-slate-600 hover:text-slate-900 transition-colors" onclick="alert('Fitur edit alamat akan segera hadir!')">Ubah</button>
                
                @if(!$address->is_default)
                <span class="text-slate-300">|</span>
                <form action="{{ route('account.addresses.delete', $address->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-red-400 hover:text-red-300">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-10 border border-slate-200 border-dashed rounded-xl bg-slate-100/50">
        <p class="text-slate-500 mb-4 text-sm">Anda belum memiliki alamat tersimpan.</p>
        <button @click="addModalOpen = true" class="btn-primary-outline btn-sm">Tambah Alamat</button>
    </div>
    @endif

    {{-- MODAL TAMBAH ALAMAT --}}
    <div x-show="addModalOpen" class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="addModalOpen = false" x-transition.opacity></div>
        
        <div class="relative bg-slate-50 border border-slate-200 rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4"
             x-transition.scale.origin.bottom>
            
            <div class="flex items-center justify-between p-5 border-b border-slate-200 sticky top-0 bg-slate-50 z-10">
                <h3 class="text-lg font-bold text-slate-900">Tambah Alamat Baru</h3>
                <button @click="addModalOpen = false" class="text-slate-500 hover:text-slate-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('account.addresses.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label">Label Alamat</label>
                        <input type="text" name="label" class="form-input" placeholder="Misal: Rumah, Kantor" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="recipient_name" class="form-input" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Nomor HP</label>
                        <input type="tel" name="phone" class="form-input" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="postal_code" class="form-input" required>
                    </div>
                </div>

                {{-- API Mock Data For Province & City --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-group mb-0">
                        <label class="form-label">Provinsi</label>
                        <select name="province" class="form-select bg-slate-100 border-slate-200" onchange="document.getElementById('province_id').value = this.selectedIndex">
                            <option value="DKI Jakarta">DKI Jakarta</option>
                            <option value="Jawa Barat">Jawa Barat</option>
                            <option value="Banten">Banten</option>
                        </select>
                        <input type="hidden" name="province_id" id="province_id" value="1">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Kota / Kabupaten</label>
                        <select name="city" class="form-select bg-slate-100 border-slate-200" onchange="document.getElementById('city_id').value = this.selectedIndex">
                            <option value="Jakarta Selatan">Jakarta Selatan</option>
                            <option value="Jakarta Pusat">Jakarta Pusat</option>
                            <option value="Tangerang">Tangerang</option>
                            <option value="Bandung">Bandung</option>
                        </select>
                        <input type="hidden" name="city_id" id="city_id" value="1">
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="full_address" rows="3" class="form-input" placeholder="Nama jalan, nomor rumah, RT/RW, dsb" required></textarea>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-3 mt-6">
                    <button type="button" @click="addModalOpen = false" class="btn-dark">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
