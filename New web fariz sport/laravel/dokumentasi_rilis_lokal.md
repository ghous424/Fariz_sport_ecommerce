# Dokumentasi Rilis Farriz Sport (Versi 20 Tabel)

Dokumen ini berisi panduan pemasangan dan daftar periksa untuk website Farriz Sport versi database 20 tabel. Rincian perbaikan kode ada di `CATATAN_PERUBAHAN.md`.

Status: kandidat rilis lokal. Belum ada tindakan apa pun pada server produksi.

## 1. Isi paket

| Bagian | Keterangan |
|---|---|
| `laravel/app`, `routes`, `resources`, `config` | Kode aplikasi |
| `laravel/database/migrations` | 9 file migration yang membentuk 19 tabel, ditambah tabel `migrations` sehingga totalnya 20 |
| `laravel/database/seeders/PeranIzinSeeder.php` | Membuat peran dan izin saja. Aman untuk produksi karena tidak membuat akun |
| `laravel/database/seeders/DatabaseSeeder.php` | Membuat data demo (akun contoh dan produk contoh). Hanya untuk lokal/testing, dan otomatis dibatasi saat `APP_ENV=production` |
| `laravel/database/rilis/skema_farriz_20_tabel.sql` | Skema 20 tabel dalam format SQL, termasuk isi tabel `migrations` |
| `laravel/database/rilis/data_awal_peran_izin.sql` | Alternatif SQL untuk data peran dan izin, tanpa akun |
| `laravel/tests` | 24 test, 325 assertion |
| `laravel/vendor` | Dependensi Composer, disertakan untuk hosting tanpa Composer |
| `public_html` | Isi folder publik untuk Hostinger (`index.php`, `build/`, `images/`) |

Yang sengaja tidak disertakan:
- `.env` lokal, kredensial, dan `APP_KEY` lokal
- `dummy_backup.sql`, `dump.sql`, `test.dump`, file `*.sqlite` (berisi data uji dan hash password)
- `public_html/reset.php`, yaitu skrip publik yang dapat mengubah akun menjadi superadmin tanpa login
- `node_modules` (aset sudah dibangun di `public_html/build`; jalankan `npm install && npm run build` hanya jika CSS/JS diubah)
- log, sesi, dan cache di `storage/`

## 2. Daftar 20 tabel

| No | Tabel | Kelompok | Fungsi |
|---|---|---|---|
| 1 | `pengguna` | Bisnis | Akun pelanggan dan staf |
| 2 | `alamat_pengiriman` | Bisnis | Alamat milik pelanggan |
| 3 | `kategori_produk` | Bisnis | Kategori dan subkategori (`induk_id`) |
| 4 | `produk` | Bisnis | Data produk |
| 5 | `foto_produk` | Bisnis | Foto produk |
| 6 | `varian_produk` | Bisnis | Varian/ukuran produk |
| 7 | `kupon` | Bisnis | Kupon promo |
| 8 | `penggunaan_kupon` | Bisnis | Riwayat pemakaian kupon per pengguna |
| 9 | `item_keranjang` | Bisnis | Isi keranjang |
| 10 | `pesanan` | Bisnis | Header pesanan |
| 11 | `rincian_pesanan` | Bisnis | Item per pesanan |
| 12 | `pembayaran` | Bisnis | Data pembayaran |
| 13 | `pengiriman` | Bisnis | Kurir dan nomor resi |
| 14 | `izin_akses` | Hak akses | Daftar izin (Spatie) |
| 15 | `peran` | Hak akses | Daftar peran |
| 16 | `model_memiliki_izin` | Hak akses | Izin langsung ke pengguna |
| 17 | `model_memiliki_peran` | Hak akses | Peran milik pengguna |
| 18 | `peran_memiliki_izin` | Hak akses | Izin milik peran |
| 19 | `password_reset_tokens` | Sistem | Token lupa password |
| 20 | `migrations` | Sistem | Riwayat migration Laravel |

Sesi, cache, dan antrean memakai file/sync, sehingga tabel `sessions`, `cache`, `jobs`, dan sejenisnya tidak diperlukan. Nilai default di `config/` dan `.env.example` sudah disesuaikan.

## 3. Konfigurasi `.env` produksi

Salin `.env.example` menjadi `.env`, lalu isi nilai sesuai hosting. Jangan menyalin `.env` lokal.

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://farizsport.shop
DB_CONNECTION=mysql
DB_HOST=...  DB_PORT=3306  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Setelah itu buat kunci aplikasi baru dengan `php artisan key:generate --force`.

## 4. Pemasangan pada database baru yang kosong

Pilih SATU cara, jangan keduanya.

### Cara A: melalui migration (jika ada akses SSH)

```
cd laravel
php artisan migrate --force
php artisan db:seed --class=PeranIzinSeeder --force
php artisan farriz:buat-superadmin email-anda@domain.com
php artisan storage:link   # atau buat link public_html/storage -> laravel/storage/app/public
php artisan optimize
```

### Cara B: impor SQL melalui phpMyAdmin

1. Buat database baru yang kosong.
2. Impor `laravel/database/rilis/skema_farriz_20_tabel.sql`. File ini sudah mengisi tabel `migrations`, sehingga `php artisan migrate` sesudahnya hanya menampilkan "Nothing to migrate" dan tidak membuat ulang tabel.
3. Isi peran dan izin: jalankan `php artisan db:seed --class=PeranIzinSeeder --force`, atau impor `data_awal_peran_izin.sql` jika tidak ada SSH.
4. Buat superadmin dengan `php artisan farriz:buat-superadmin email-anda@domain.com`. Password diketik saat perintah berjalan dan tidak tersimpan di kode.

Jangan menjalankan `migrate:fresh` di server produksi karena perintah itu menghapus seluruh tabel.

### Verifikasi 20 tabel

```sql
SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE();  -- hasil: 20
```

## 5. Pencadangan dan pemulihan

- Sebelum mengganti situs live: ekspor database lama melalui phpMyAdmin dan unduh salinan folder `laravel/` serta `public_html/`.
- Untuk memulihkan: kembalikan kedua folder tersebut, lalu impor file ekspor database lama ke database kosong.

## 6. Hasil verifikasi lokal (29 September 2026)

- `php artisan test`: 24 test lulus, 325 assertion. Test membutuhkan database testing yang sudah di-migrate dan di-seed (lihat `phpunit.xml`).
- `RilisHalamanTest` (test baru) gagal 6 dari 6 pada kode sebelum perbaikan dan lulus 6 dari 6 setelah perbaikan.
- Impor `skema_farriz_20_tabel.sql` ke database kosong menghasilkan 20 tabel. Struktur kolomnya identik dengan hasil `php artisan migrate`, dan `migrate` setelah impor menampilkan "Nothing to migrate".
- `php artisan route:cache` dan `view:cache` berhasil.

## 7. Batasan yang masih berlaku

- Pembayaran Midtrans otomatis belum aktif. Route callback dinonaktifkan dan fungsinya mengembalikan 503 sampai verifikasi signature dibuat. Pembayaran diverifikasi manual oleh admin/CS. Ini bukan bloker untuk situs demo skripsi, tetapi menjadi bloker jika toko akan menerima pembayaran Midtrans sungguhan.
- Ongkir masih memakai tarif simulasi (JNE REG/YES, J&T EZ), dan dihitung ulang di server saat checkout.
- Fitur ulasan, wishlist, notifikasi, riwayat lihat produk, dan pengaturan toko sudah dikeluarkan dari versi 20 tabel ini.

## 8. Dokumen skripsi

ERD dan daftar 30 tabel versi lama tidak berlaku untuk rilis ini. Gunakan daftar 20 tabel di bagian 2. Nama kolom kunci tamu mengikuti nama tabel Indonesia (misalnya `pengguna_id`, `produk_id`, `kategori_produk_id`, `pesanan_id`, `varian_id`, `kupon_id`, `induk_id`), sedangkan kolom data lainnya masih berbahasa Inggris (misalnya `name`, `price`, `status`).
