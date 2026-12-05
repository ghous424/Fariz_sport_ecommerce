<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kupon', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['percent', 'fixed', 'free_shipping'])->default('fixed');
            $table->decimal('value', 15, 2)->default(0);
            $table->decimal('min_purchase', 15, 2)->default(0);
            $table->decimal('max_discount', 15, 2)->nullable()->comment('Max discount for percent type');
            $table->unsignedInteger('usage_limit')->nullable()->comment('null = unlimited');
            $table->unsignedInteger('used_count')->default(0);
                        $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('penggunaan_kupon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->onDelete('cascade');
            $table->foreignId('kupon_id')->constrained('kupon')->onDelete('cascade');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            $table->unique(['pengguna_id', 'kupon_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_kupon');
        Schema::dropIfExists('kupon');
    }
};
