<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $table = 'alamat_pengiriman';

    protected $fillable = [
        'pengguna_id', 'label', 'recipient_name', 'phone',
        'province', 'province_id', 'city', 'city_id',
        'district', 'postal_code', 'full_address', 'is_default',
    ];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
