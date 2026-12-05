<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = [
        'pesanan_id', 'courier', 'service', 'service_description', 'tracking_number',
        'estimated_days', 'cost', 'status', 'tracking_history',
        'shipped_at', 'estimated_arrival', 'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'cost'             => 'decimal:2',
            'tracking_history' => 'array',
            'shipped_at'       => 'datetime',
            'estimated_arrival' => 'datetime',
            'delivered_at'     => 'datetime',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'preparing'        => 'Mempersiapkan Paket',
            'picked_up'        => 'Paket Diambil Kurir',
            'in_transit'       => 'Dalam Perjalanan',
            'out_for_delivery' => 'Sedang Diantar',
            'delivered'        => 'Paket Diterima',
            'failed'           => 'Pengiriman Gagal',
            'returned'         => 'Paket Dikembalikan',
            default            => ucfirst($this->status),
        };
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'pesanan_id');
    }
}
