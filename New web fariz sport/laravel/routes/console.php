<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Membuat akun admin secara aman (password diketik saat perintah dijalankan,
| tidak disimpan di kode) langsung ke tabel `pengguna`.
*/
Artisan::command('farriz:buat-superadmin {email} {--name=Admin}', function (string $email) {
    $password = $this->secret('Password (min. 8 karakter)');
    if (strlen((string) $password) < 8 || $password !== $this->secret('Ulangi password')) {
        $this->error('Password kurang dari 8 karakter atau tidak sama.');
        return 1;
    }
    $user = \App\Models\User::firstOrNew(['email' => strtolower(trim($email))]);
    $user->name = $user->name ?: $this->option('name');
    $user->password = \Illuminate\Support\Facades\Hash::make($password);
    $user->forceFill(['role' => 'admin', 'is_active' => true, 'email_verified_at' => now()])->save();
    $this->info("Akun Admin {$user->email} siap digunakan.");
    return 0;
})->purpose('Membuat/memperbarui akun admin Farriz Sport');
