<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCoupon extends Model
{
    protected $table = 'penggunaan_kupon';

    protected $fillable = ['pengguna_id', 'kupon_id', 'used_at'];

    protected function casts(): array
    {
        return ['used_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class, 'pengguna_id'); }
    public function coupon(): BelongsTo { return $this->belongsTo(Coupon::class, 'kupon_id'); }
}
