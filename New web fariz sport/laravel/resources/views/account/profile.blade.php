@extends('layouts.account')

@section('account_content')
<div class="space-y-6">
    
    {{-- Update Profile Form --}}
    <div class="card p-6">
        <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil Saya
        </h2>
        
        <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-col sm:flex-row gap-8">
                {{-- Avatar --}}
                <div class="sm:w-1/3 flex flex-col items-center gap-4">
                    <div class="relative group">
                        <img src="{{ $user->avatar_url }}" id="avatar-preview" class="w-32 h-32 rounded-full object-cover border-2 border-blue-600/50 group-hover:border-blue-600 transition-colors" alt="">
                        <label for="avatar" class="absolute bottom-0 right-0 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer text-fs-black-950 hover:bg-blue-500 transition-colors shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </label>
                        <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <p class="text-[10px] text-slate-500 text-center max-w-[200px]">Format: JPG, PNG. Ukuran maksimal: 2MB.</p>
                    @error('avatar')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                {{-- Fields --}}
                <div class="sm:w-2/3 space-y-4">
                    <div class="form-group mb-0">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-input">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" class="form-input bg-slate-100 text-slate-9000 cursor-not-allowed border-none" disabled>
                        <p class="text-[10px] text-slate-9000 mt-1">Email tidak dapat diubah.</p>
                    </div>

                    <div class="form-group mb-0">
                        <label for="phone" class="form-label">Nomor HP</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="08xxxxxxxxxx">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group mb-0">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select name="gender" id="gender" class="form-select text-sm py-2 bg-slate-100 border-slate-200 text-slate-900">
                                <option value="">Pilih</option>
                                <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group mb-0">
                            <label for="birthdate" class="form-label">Tanggal Lahir</label>
                            <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate', $user->birthdate ? $user->birthdate->format('Y-m-d') : '') }}" class="form-input text-sm py-2">
                            @error('birthdate')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Update Password Form --}}
    <div class="card p-6">
        <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Ubah Password
        </h2>
        
        <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4 max-w-lg">
            @csrf
            @method('PUT')

            <div class="form-group mb-0">
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" class="form-input" required>
                @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group mb-0">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password" id="password" name="password" class="form-input" required>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group mb-0">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary w-full sm:w-auto">Perbarui Password</button>
            </div>
        </form>
    </div>

</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
