<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_produk_id')->constrained('kategori_produk')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('sale_price', 15, 2)->nullable();
            $table->string('sku')->unique()->nullable();
            $table->decimal('weight', 8, 2)->default(0)->comment('in grams');
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sold_count')->default(0);
                                    $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('brand')->nullable();
            // Flash sale fields
            $table->decimal('flash_sale_price', 15, 2)->nullable();
            $table->timestamp('flash_sale_start')->nullable();
            $table->timestamp('flash_sale_end')->nullable();
            $table->json('meta')->nullable()->comment('SEO meta tags');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kategori_produk_id', 'is_active', 'is_featured']);
            $table->index('slug');
        });

        Schema::create('foto_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('alt_text')->nullable();
            $table->timestamps();
        });

        Schema::create('varian_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
            $table->string('name')->comment('e.g. Size, Color');
            $table->json('attributes')->comment('e.g. {"size":"L","color":"Red"}');
            $table->decimal('price_modifier', 10, 2)->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->string('sku_suffix')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_produk');
        Schema::dropIfExists('foto_produk');
        Schema::dropIfExists('produk');
    }
};
