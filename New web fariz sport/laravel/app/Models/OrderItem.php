<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'rincian_pesanan';

    protected $fillable = [
        'pesanan_id', 'produk_id', 'varian_id', 'product_name', 'product_image',
        'variant_info', 'sku', 'price', 'quantity', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'variant_info' => 'array',
            'price'        => 'decimal:2',
            'subtotal'     => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'pesanan_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'varian_id');
    }

    public function getVariantNameAttribute(): ?string
    {
        return $this->variant_info['name'] ?? $this->variant?->name;
    }

    public function getProductImageUrlAttribute(): string
    {
        if ($this->product_image) {
            return asset('storage/' . $this->product_image);
        }
        return 'https://placehold.co/100x100/1A1A1A/EAB308?text=FS';
    }
}
