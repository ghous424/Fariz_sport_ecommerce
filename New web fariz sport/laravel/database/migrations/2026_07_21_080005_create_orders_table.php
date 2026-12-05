<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('alamat_pengiriman_id')->nullable()->constrained('alamat_pengiriman')->onDelete('set null');
            $table->foreignId('kupon_id')->nullable()->constrained('kupon')->onDelete('set null');
            $table->string('order_number')->unique();
            $table->enum('status', [
                'pending',       // Menunggu pembayaran
                'paid',          // Sudah dibayar
                'processing',    // Sedang diproses
                'shipped',       // Dikirim
                'delivered',     // Diterima
                'completed',     // Selesai (after review period)
                'cancelled',     // Dibatalkan
                'refunded',      // Dikembalikan
            ])->default('pending');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->json('shipping_address')->nullable();
            $table->string('shipping_courier')->nullable();
            $table->string('shipping_service')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['pengguna_id', 'status']);
            $table->index('order_number');
        });

        Schema::create('rincian_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('produk_id')->nullable()->constrained('produk')->onDelete('set null');
            $table->foreignId('varian_id')->nullable()->constrained('varian_produk')->onDelete('set null');
            $table->string('product_name')->comment('Snapshot at order time');
            $table->string('product_image')->nullable()->comment('Snapshot at order time');
            $table->json('variant_info')->nullable()->comment('Snapshot of variant attributes');
            $table->string('sku')->nullable();
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rincian_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
