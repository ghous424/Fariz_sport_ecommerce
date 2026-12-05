<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->onDelete('cascade');
            $table->enum('method', [
                'bank_transfer',
                'ewallet_gopay',
                'ewallet_ovo',
                'ewallet_dana',
                'credit_card',
                'cod',
                'midtrans',
            ])->default('midtrans');
            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'expired',
                'refunded',
                'challenge',
            ])->default('pending');
            $table->decimal('amount', 15, 2);
            $table->string('proof_image')->nullable()->comment('For manual bank transfer');
            $table->string('gateway_ref')->nullable()->comment('Midtrans order ID / transaction ID');
            $table->json('gateway_response')->nullable()->comment('Raw Midtrans response');
            $table->string('va_number')->nullable()->comment('Virtual Account number');
            $table->string('payment_code')->nullable()->comment('QRIS or payment code');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            $table->index('gateway_ref');
        });

        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->onDelete('cascade');
            $table->string('courier')->comment('e.g. JNE, TIKI, SiCepat');
            $table->string('service')->comment('e.g. REG, YES, OKE');
            $table->string('service_description')->nullable();
            $table->string('tracking_number')->nullable()->unique();
            $table->unsignedInteger('estimated_days')->nullable();
            $table->decimal('cost', 15, 2)->default(0);
            $table->enum('status', [
                'preparing',
                'picked_up',
                'in_transit',
                'out_for_delivery',
                'delivered',
                'failed',
                'returned',
            ])->default('preparing');
            $table->json('tracking_history')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('estimated_arrival')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
        Schema::dropIfExists('pembayaran');
    }
};
