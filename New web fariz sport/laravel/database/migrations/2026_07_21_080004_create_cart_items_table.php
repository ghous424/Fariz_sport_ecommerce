<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_keranjang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->foreignId('varian_id')->nullable()->constrained('varian_produk')->onDelete('set null');
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['pengguna_id', 'produk_id', 'varian_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_keranjang');
    }
};
