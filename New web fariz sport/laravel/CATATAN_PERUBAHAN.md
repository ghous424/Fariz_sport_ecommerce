# Catatan Perubahan: Perbaikan Kode Versi 20 Tabel

Tanggal: 29 September 2026
Dasar: ZIP `New-web-fariz-sport.zip` (commit `2bc3935` ditambah 10 file yang belum di-commit dari Antigravity)

## Ringkasan

Database 20 tabel sudah benar, tetapi sebagian kode masih memakai nama tabel/kolom lama (Inggris) dan fitur yang sudah dihapus. Test bawaan (18 test) tidak menjangkau halaman-halaman ini, sehingga laporan "18 test lulus" tidak menangkap masalahnya. Uji halaman satu per satu pada salinan lokal menemukan 13 halaman/aksi yang error 500, 1 skrip publik berbahaya, dan 2 celah hak akses.

## A. Halaman dan aksi yang sebelumnya error (500), sekarang sudah berfungsi

| Halaman/aksi | Penyebab | Perbaikan |
|---|---|---|
| Detail produk `/products/{slug}` (publik) | Relasi `approvedReviews`, wishlist, dan route `products.record_view` sudah tidak ada | Bagian ulasan, wishlist, dan pencatat kunjungan dihapus dari controller dan view |
| Keranjang `/cart` | Query `user_id` | Diganti `pengguna_id` |
| Detail pesanan, invoice, batal, dan konfirmasi terima (pelanggan) | Query `user_id` dan `product_variant_id` | Diganti `pengguna_id` dan `varian_id` |
| Wishlist `/wishlist` | `WishlistController` tidak ada | Route dan ikon wishlist di header dihapus |
| Filter kategori `/products?category=...` | Kolom `category_id` | Diganti `kategori_produk_id` |
| Admin: detail produk | Relasi `reviews` | Dihapus, termasuk kartu rating |
| Admin: tambah/edit produk | `unique:products`, `category_id`, `product_id`, serta kolom varian `sku`/`price_adjustment` | Dipetakan ke `produk`, `kategori_produk_id`, `produk_id`, `sku_suffix`, `price_modifier`, dan `attributes` |
| Admin: tambah/edit kategori | Kolom `parent_id` dan `icon` | Diganti `induk_id` dan `image` |
| Admin: tambah/edit kupon | `unique:coupons` dan tipe `percentage` (enum DB: `percent`) | Diganti `kupon` dan `percent`; kode kupon disimpan dalam huruf besar |
| Admin: tambah/edit user staf | `unique:users` | Diganti `pengguna` |
| Admin: laporan dan cetak laporan | Kolom `product_id` | Diganti `produk_id` |
| Admin: pengaturan `/admin/settings` | Controller kosong | Route dihapus |
| Halaman verifikasi email/konfirmasi password | Route `dashboard` tidak ada | Diarahkan ke `home` |

## B. Keamanan

1. `public_html/reset.php` dihapus. Siapa pun yang membuka file ini bisa menjadikan akun `superadmin@farrizsport.com` superadmin tanpa login. Laporan Antigravity menyatakan file ini tidak ada karena yang dicek hanya folder `public/`, padahal file ini berada di `public_html/`.
2. Jalur pintas email dihapus dari `AdminMiddleware`. Sebelumnya, akun apa pun dengan email `admin@farrizsport.com` langsung lolos ke panel admin tanpa pengecekan peran. Karena email itu belum dipakai, siapa pun dapat mendaftar dengan email tersebut dan masuk ke panel admin.
3. Hak akses per peran sekarang diterapkan di route. Sebelumnya CS dan Staff Gudang bisa membuka halaman user admin, bahkan membuat akun superadmin baru. Sekarang produk, kategori, pelanggan, promo, laporan, dan user admin dilindungi `permission:*` sesuai `PeranIzinSeeder`. Menu sidebar juga hanya menampilkan halaman yang diizinkan.
4. Checkout hanya menerima alamat milik pengguna yang login. Sebelumnya ID alamat milik orang lain bisa dipakai, sehingga data alamatnya bocor ke pesanan.
5. Ongkir dihitung ulang di server. Sebelumnya nilai `shipping_cost` dari browser langsung dipercaya, sehingga bisa diubah menjadi 0.
6. Staf baru dari menu User Admin sekarang otomatis bisa login ke panel. Sebelumnya kolom `role` tetap `user` sehingga staf tersebut selalu ditolak.

## C. Kebenaran data

- Pesanan sekarang menyimpan `alamat_pengiriman_id` dan salinan alamat (`shipping_address`). Sebelumnya admin melihat alamat "-" dan halaman pesanan pelanggan memakai key yang salah.
- Rincian pesanan menyimpan harga varian (bukan harga dasar), nama varian (`variant_info`), SKU, dan foto.
- Diskon kupon memakai `Coupon::calculateDiscount()`, dan kupon gratis ongkir kini dihitung sebagai potongan ongkir. Sebelumnya kupon gratis ongkir dihitung sebagai persentase.
- Nomor resi dibaca dari tabel `pengiriman`, dan tanggal `shipped_at`, `delivered_at`, serta `cancelled_at` sekarang terisi.
- Stok tidak dikembalikan dua kali bila pesanan yang sudah batal dibatalkan lagi.
- Relasi model yang memakai kunci tamu salah sudah diperbaiki: `Product::cartItems`, `Product::orderItems`, `Coupon::orders`, dan `Coupon::userCoupons`.
- Edit varian produk: varian baru tidak lagi hilang, dan data varian lama tampil dengan benar di form.

## D. Database dan instalasi

- `database/rilis/skema_farriz_20_tabel.sql` sekarang mengisi tabel `migrations` dan tidak lagi membawa nilai AUTO_INCREMENT dari database lokal. Impor SQL lalu `php artisan migrate` tidak lagi bentrok ("Nothing to migrate"). Sebelumnya muncul error "Table 'pengguna' already exists".
- `database/rilis/data_awal_peran_izin.sql` (baru) berisi peran dan izin tanpa akun.
- `PeranIzinSeeder` (baru) memisahkan peran/izin dari data demo. `DatabaseSeeder` tidak membuat akun demo berpassword lemah saat `APP_ENV=production`.
- Perintah `php artisan farriz:buat-superadmin {email}` (baru) membuat superadmin dengan password yang diketik saat itu.
- `.gitignore` sekarang mengecualikan `database/rilis/*.sql`, sehingga file SQL rilis ikut tercatat di git.
- Default sesi/cache/antrean diubah ke `file`/`sync` di `config/` dan `.env.example`. Versi 20 tabel tidak memiliki tabel `sessions`, `cache`, dan `jobs`, jadi nilai default `database` akan membuat situs error.
- `.env.example` sudah disiapkan untuk produksi (`APP_ENV=production`, `APP_DEBUG=false`, MySQL).

## E. File yang dihapus (fitur di luar 20 tabel)

`ReviewController.php` (kosong), `Admin/SettingController.php` (kosong), `views/account/reviews.blade.php`, `views/admin/reviews/index.blade.php`, dan `public_html/reset.php`.

## F. Test

- Baru: `tests/Feature/RilisHalamanTest.php` berisi 6 test untuk halaman publik, pelanggan, dan admin, form admin, hak akses per peran, jalur pintas email, serta checkout (alamat dan ongkir).
- Hasil: 24 test lulus, 325 assertion. Keenam test baru gagal pada kode sebelum perbaikan.

## G. Belum dikerjakan (perlu keputusan Anda)

- Verifikasi signature webhook Midtrans. Callback masih dinonaktifkan.
- Integrasi ongkir sungguhan (RajaOngkir). Saat ini tarifnya masih simulasi.
- Perubahan belum di-commit. Tinjau dengan `git status` dan `git diff`, lalu commit setelah Anda setujui.
