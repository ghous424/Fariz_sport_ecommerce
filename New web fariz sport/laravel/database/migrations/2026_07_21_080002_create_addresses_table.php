<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat_pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->string('label')->default('Rumah')->comment('e.g. Rumah, Kantor');
            $table->string('recipient_name');
            $table->string('phone', 20);
            $table->string('province');
            $table->string('province_id')->nullable();
            $table->string('city');
            $table->string('city_id')->nullable();
            $table->string('district')->nullable();
            $table->string('postal_code', 10);
            $table->text('full_address');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_pengiriman');
    }
};
