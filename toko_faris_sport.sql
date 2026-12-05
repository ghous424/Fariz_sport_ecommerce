-- =====================================================================
-- DATABASE: Farriz Sport (15 Tabel - 2 Aktor: Admin & Customer)
-- File SQL tunggal untuk Lokal (Laragon / XAMPP) maupun Hosting (phpMyAdmin)
--
-- Cara Pakai:
-- 1. Buat database kosong terlebih dahulu (mis. `toko_faris_sport` di Laragon/XAMPP
--    atau melalui menu Databases di panel Hosting), lalu klik/pilih database tersebut.
-- 2. Klik Import / Load SQL file, pilih file `toko_faris_sport.sql` ini, lalu jalankan.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. Tabel `pengguna` (2 Aktor pada kolom `role`: 'admin' dan 'user')
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pengguna`;
CREATE TABLE `pengguna` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Tabel `password_reset_tokens`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Tabel `alamat_pengiriman`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `alamat_pengiriman`;
CREATE TABLE `alamat_pengiriman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint unsigned NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Rumah' COMMENT 'e.g. Rumah, Kantor',
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alamat_pengiriman_pengguna_id_foreign` (`pengguna_id`),
  CONSTRAINT `alamat_pengiriman_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. Tabel `kategori_produk`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `kategori_produk`;
CREATE TABLE `kategori_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `induk_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_produk_slug_unique` (`slug`),
  KEY `kategori_produk_induk_id_foreign` (`induk_id`),
  CONSTRAINT `kategori_produk_induk_id_foreign` FOREIGN KEY (`induk_id`) REFERENCES `kategori_produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. Tabel `produk`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kategori_produk_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `price` decimal(15,2) NOT NULL,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` decimal(8,2) NOT NULL DEFAULT '0.00' COMMENT 'in grams',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `sold_count` int unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flash_sale_price` decimal(15,2) DEFAULT NULL,
  `flash_sale_start` timestamp NULL DEFAULT NULL,
  `flash_sale_end` timestamp NULL DEFAULT NULL,
  `meta` json DEFAULT NULL COMMENT 'SEO meta tags',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_slug_unique` (`slug`),
  UNIQUE KEY `produk_sku_unique` (`sku`),
  KEY `produk_kategori_produk_id_is_active_is_featured_index` (`kategori_produk_id`,`is_active`,`is_featured`),
  KEY `produk_slug_index` (`slug`),
  CONSTRAINT `produk_kategori_produk_id_foreign` FOREIGN KEY (`kategori_produk_id`) REFERENCES `kategori_produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. Tabel `foto_produk`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `foto_produk`;
CREATE TABLE `foto_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `foto_produk_produk_id_foreign` (`produk_id`),
  CONSTRAINT `foto_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. Tabel `varian_produk`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `varian_produk`;
CREATE TABLE `varian_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. Size, Color',
  `attributes` json NOT NULL COMMENT 'e.g. {"size":"L","color":"Red"}',
  `price_modifier` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `sku_suffix` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `varian_produk_produk_id_foreign` (`produk_id`),
  CONSTRAINT `varian_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. Tabel `kupon`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `kupon`;
CREATE TABLE `kupon` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('percent','fixed','free_shipping') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `min_purchase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(15,2) DEFAULT NULL COMMENT 'Max discount for percent type',
  `usage_limit` int unsigned DEFAULT NULL COMMENT 'null = unlimited',
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kupon_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. Tabel `penggunaan_kupon`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `penggunaan_kupon`;
CREATE TABLE `penggunaan_kupon` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint unsigned NOT NULL,
  `kupon_id` bigint unsigned NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penggunaan_kupon_pengguna_id_kupon_id_unique` (`pengguna_id`,`kupon_id`),
  KEY `penggunaan_kupon_kupon_id_foreign` (`kupon_id`),
  CONSTRAINT `penggunaan_kupon_kupon_id_foreign` FOREIGN KEY (`kupon_id`) REFERENCES `kupon` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penggunaan_kupon_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. Tabel `item_keranjang`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `item_keranjang`;
CREATE TABLE `item_keranjang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `varian_id` bigint unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_keranjang_pengguna_id_produk_id_varian_id_unique` (`pengguna_id`,`produk_id`,`varian_id`),
  KEY `item_keranjang_produk_id_foreign` (`produk_id`),
  KEY `item_keranjang_varian_id_foreign` (`varian_id`),
  CONSTRAINT `item_keranjang_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_keranjang_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_keranjang_varian_id_foreign` FOREIGN KEY (`varian_id`) REFERENCES `varian_produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. Tabel `pesanan`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE `pesanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengguna_id` bigint unsigned NOT NULL,
  `alamat_pengiriman_id` bigint unsigned DEFAULT NULL,
  `kupon_id` bigint unsigned DEFAULT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','paid','processing','shipped','delivered','completed','cancelled','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `shipping_address` json DEFAULT NULL,
  `shipping_courier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_service` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_order_number_unique` (`order_number`),
  KEY `pesanan_alamat_pengiriman_id_foreign` (`alamat_pengiriman_id`),
  KEY `pesanan_kupon_id_foreign` (`kupon_id`),
  KEY `pesanan_pengguna_id_status_index` (`pengguna_id`,`status`),
  KEY `pesanan_order_number_index` (`order_number`),
  CONSTRAINT `pesanan_alamat_pengiriman_id_foreign` FOREIGN KEY (`alamat_pengiriman_id`) REFERENCES `alamat_pengiriman` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_kupon_id_foreign` FOREIGN KEY (`kupon_id`) REFERENCES `kupon` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. Tabel `rincian_pesanan`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `rincian_pesanan`;
CREATE TABLE `rincian_pesanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned DEFAULT NULL,
  `varian_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Snapshot at order time',
  `product_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Snapshot at order time',
  `variant_info` json DEFAULT NULL COMMENT 'Snapshot of variant attributes',
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rincian_pesanan_pesanan_id_foreign` (`pesanan_id`),
  KEY `rincian_pesanan_produk_id_foreign` (`produk_id`),
  KEY `rincian_pesanan_varian_id_foreign` (`varian_id`),
  CONSTRAINT `rincian_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rincian_pesanan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rincian_pesanan_varian_id_foreign` FOREIGN KEY (`varian_id`) REFERENCES `varian_produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. Tabel `pembayaran`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint unsigned NOT NULL,
  `method` enum('bank_transfer','ewallet_gopay','ewallet_ovo','ewallet_dana','credit_card','cod','midtrans') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'midtrans',
  `status` enum('pending','paid','failed','expired','refunded','challenge') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount` decimal(15,2) NOT NULL,
  `proof_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'For manual bank transfer',
  `gateway_ref` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Midtrans order ID / transaction ID',
  `gateway_response` json DEFAULT NULL COMMENT 'Raw Midtrans response',
  `va_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Virtual Account number',
  `payment_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'QRIS or payment code',
  `paid_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_pesanan_id_unique` (`pesanan_id`),
  KEY `pembayaran_gateway_ref_index` (`gateway_ref`),
  CONSTRAINT `pembayaran_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 14. Tabel `pengiriman`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `pengiriman`;
CREATE TABLE `pengiriman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint unsigned NOT NULL,
  `courier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. JNE, TIKI, SiCepat',
  `service` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. REG, YES, OKE',
  `service_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_days` int unsigned DEFAULT NULL,
  `cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('preparing','picked_up','in_transit','out_for_delivery','delivered','failed','returned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'preparing',
  `tracking_history` json DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `estimated_arrival` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengiriman_pesanan_id_unique` (`pesanan_id`),
  UNIQUE KEY `pengiriman_tracking_number_unique` (`tracking_number`),
  CONSTRAINT `pengiriman_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 15. Tabel `migrations`
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- DATA AWAL (Riwayat Migration, 2 Akun Aktor, Kategori & Produk Contoh)
-- =====================================================================

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('2026_07_21_080000_create_categories_table', 1),
('2026_07_21_080001_create_products_table', 1),
('2026_07_21_080002_create_addresses_table', 1),
('2026_07_21_080003_create_coupons_table', 1),
('2026_07_21_080004_create_cart_items_table', 1),
('2026_07_21_080005_create_orders_table', 1),
('2026_07_21_080006_create_payments_shipments_table', 1);

-- Akun Default:
-- 1) Admin    : superadmin@farrizsport.com | Password: admin123
-- 2) Customer : customer@example.com       | Password: user1234
INSERT INTO `pengguna` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin Farriz Sport', 'superadmin@farrizsport.com', NOW(), '$2y$12$buevzIRV/AfxPZijI.MWZecRbsKbD5HHkFTV1OqT2f1CJK3HY6WSu', '081234567890', 'admin', 1, NOW(), NOW()),
(2, 'Budi Santoso', 'customer@example.com', NOW(), '$2y$12$6eRqkRUUHf6r3rA8Vs2M9Ou5IHD5NxKvHmOSbYrciMOja17PwwYva', '089876543210', 'user', 1, NOW(), NOW());

INSERT INTO `kategori_produk` (`id`, `induk_id`, `name`, `slug`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Sepatu Olahraga', 'sepatu-olahraga', 1, 0, NOW(), NOW()),
(2, NULL, 'Pakaian Olahraga', 'pakaian-olahraga', 1, 0, NOW(), NOW()),
(3, NULL, 'Peralatan Gym', 'peralatan-gym', 1, 0, NOW(), NOW()),
(4, NULL, 'Aksesori Olahraga', 'aksesori-olahraga', 1, 0, NOW(), NOW()),
(5, NULL, 'Alat Outdoor', 'alat-outdoor', 1, 0, NOW(), NOW()),
(6, NULL, 'Perlengkapan Renang', 'perlengkapan-renang', 1, 0, NOW(), NOW());

INSERT INTO `produk` (`id`, `kategori_produk_id`, `name`, `slug`, `short_description`, `description`, `price`, `sale_price`, `sku`, `weight`, `stock`, `sold_count`, `is_featured`, `is_active`, `brand`, `created_at`, `updated_at`) VALUES
(1, 1, 'Running Shoes Pro X1', 'running-shoes-pro-x1', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 899000.00, 749000.00, 'FS-RUN001', 800.00, 50, 120, 1, 1, 'SpeedRun', NOW(), NOW()),
(2, 1, 'Basketball Shoe Air Force', 'basketball-shoe-air-force', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 1250000.00, NULL, 'FS-BSK002', 950.00, 30, 85, 1, 1, 'JumpHigh', NOW(), NOW()),
(3, 2, 'Jersey Badminton DryFit', 'jersey-badminton-dryfit', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 185000.00, 150000.00, 'FS-JRS003', 300.00, 100, 210, 0, 1, 'SportWear', NOW(), NOW()),
(4, 3, 'Barbel Set 20kg', 'barbel-set-20kg', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 650000.00, NULL, 'FS-GYM004', 2000.00, 20, 45, 1, 1, 'IronFit', NOW(), NOW()),
(5, 3, 'Resistance Band Premium', 'resistance-band-premium', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 125000.00, NULL, 'FS-GYM005', 350.00, 200, 310, 0, 1, 'FlexPro', NOW(), NOW()),
(6, 4, 'Smartwatch Sport Tracker', 'smartwatch-sport-tracker', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 850000.00, 699000.00, 'FS-ACC006', 400.00, 15, 65, 1, 1, 'TechFit', NOW(), NOW()),
(7, 6, 'Kacamata Renang Professional', 'kacamata-renang-professional', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 275000.00, NULL, 'FS-SWM007', 300.00, 40, 90, 0, 1, 'AquaVision', NOW(), NOW()),
(8, 5, 'Sepatu Hiking Trail Blazer', 'sepatu-hiking-trail-blazer', 'Produk olahraga berkualitas tinggi dari Farriz Sport.', '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda.</p>', 1100000.00, 950000.00, 'FS-OUT008', 1100.00, 25, 70, 1, 1, 'MountainKing', NOW(), NOW());

INSERT INTO `foto_produk` (`id`, `produk_id`, `image_path`, `is_primary`, `sort_order`, `alt_text`, `created_at`, `updated_at`) VALUES
(1, 1, 'placeholder', 1, 0, 'Running Shoes Pro X1', NOW(), NOW()),
(2, 2, 'placeholder', 1, 0, 'Basketball Shoe Air Force', NOW(), NOW()),
(3, 3, 'placeholder', 1, 0, 'Jersey Badminton DryFit', NOW(), NOW()),
(4, 4, 'placeholder', 1, 0, 'Barbel Set 20kg', NOW(), NOW()),
(5, 5, 'placeholder', 1, 0, 'Resistance Band Premium', NOW(), NOW()),
(6, 6, 'placeholder', 1, 0, 'Smartwatch Sport Tracker', NOW(), NOW()),
(7, 7, 'placeholder', 1, 0, 'Kacamata Renang Professional', NOW(), NOW()),
(8, 8, 'placeholder', 1, 0, 'Sepatu Hiking Trail Blazer', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- CONTOH QUERY SQL UNTUK MENAMBAH AKUN ADMIN BARU DARI LARAGON:
-- (Catatan: kolom `password` wajib berupa hash bcrypt, atau buat via
--  perintah: php artisan farriz:buat-superadmin email@anda.com)
--
-- INSERT INTO `pengguna` (`name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `created_at`, `updated_at`)
-- VALUES ('Admin Baru', 'adminbaru@farrizsport.com', NOW(), '$2y$12$buevzIRV/AfxPZijI.MWZecRbsKbD5HHkFTV1OqT2f1CJK3HY6WSu', 'admin', 1, NOW(), NOW());
-- =====================================================================

