<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $table = 'kupon';

    protected $fillable = [
        'code', 'type', 'value', 'min_purchase', 'max_discount',
        'usage_limit', 'used_count', 
        'valid_from', 'valid_until', 'is_active', 'description',
    ];

    protected function casts(): array
    {
        return [
            'value'        => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'is_active'    => 'boolean',
            'valid_from'   => 'datetime',
            'valid_until'  => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->valid_from && now()->lt($this->valid_from)) return false;
        if ($this->valid_until && now()->gt($this->valid_until)) return false;
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) return false;
        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal < $this->min_purchase) return 0;

        $discount = match ($this->type) {
            'percent'      => $subtotal * ($this->value / 100),
            'fixed'        => min($this->value, $subtotal),
            'free_shipping' => 0, // Handled separately in checkout
            default        => 0,
        };

        if ($this->type === 'percent' && $this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        return round($discount, 2);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'kupon_id');
    }

    public function userCoupons(): HasMany
    {
        return $this->hasMany(UserCoupon::class, 'kupon_id');
    }
}
