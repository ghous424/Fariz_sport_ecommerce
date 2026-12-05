<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'pengguna_id', 'alamat_pengiriman_id', 'kupon_id', 'order_number', 'status',
        'subtotal', 'discount', 'shipping_cost', 'total', 'notes',
        'shipping_address', 'shipping_courier', 'shipping_service',
        'paid_at', 'shipped_at', 'delivered_at', 'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'      => 'decimal:2',
            'discount'      => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total'         => 'decimal:2',
            'shipping_address' => 'array',
            'paid_at'       => 'datetime',
            'shipped_at'    => 'datetime',
            'delivered_at'  => 'datetime',
            'cancelled_at'  => 'datetime',
        ];
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public static function generateOrderNumber(): string
    {
        return 'FS-' . strtoupper(date('Ymd')) . '-' . strtoupper(substr(uniqid(), -6));
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'Menunggu Pembayaran',
            'paid'       => 'Pembayaran Diterima',
            'processing' => 'Sedang Diproses',
            'shipped'    => 'Sedang Dikirim',
            'delivered'  => 'Telah Diterima',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            'refunded'   => 'Dikembalikan',
            default      => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'yellow',
            'paid'       => 'blue',
            'processing' => 'indigo',
            'shipped'    => 'purple',
            'delivered'  => 'green',
            'completed'  => 'emerald',
            'cancelled'  => 'red',
            'refunded'   => 'orange',
            default      => 'gray',
        };
    }

    /** Nomor resi disimpan di tabel pengiriman. */
    public function getTrackingNumberAttribute(): ?string
    {
        return $this->shipment?->tracking_number;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'paid']);
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'alamat_pengiriman_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'kupon_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'pesanan_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'pesanan_id');
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class, 'pesanan_id');
    }
}
