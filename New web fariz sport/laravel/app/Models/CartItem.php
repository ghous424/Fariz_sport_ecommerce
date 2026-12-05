<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $table = 'item_keranjang';

    protected $fillable = ['pengguna_id', 'produk_id', 'varian_id', 'quantity'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'varian_id');
    }

    public function getSubtotalAttribute(): float
    {
        $price = $this->variant
            ? $this->variant->final_price
            : $this->product->effective_price;

        return $price * $this->quantity;
    }
}
