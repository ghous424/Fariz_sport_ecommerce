<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'varian_produk';

    protected $fillable = [
        'produk_id', 'name', 'attributes', 'price_modifier', 'stock', 'sku_suffix', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'attributes'     => 'array',
            'price_modifier' => 'decimal:2',
            'is_active'      => 'boolean',
        ];
    }

    public function getFinalPriceAttribute(): float
    {
        return (float) ($this->product->effective_price + $this->price_modifier);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }
}
