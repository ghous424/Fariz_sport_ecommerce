<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id', 'method', 'status', 'amount', 'proof_image',
        'gateway_ref', 'gateway_response', 'va_number', 'payment_code',
        'paid_at', 'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'           => 'decimal:2',
            'gateway_response' => 'array',
            'paid_at'          => 'datetime',
            'expired_at'       => 'datetime',
        ];
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->method) {
            'bank_transfer'  => 'Transfer Bank',
            'ewallet_gopay'  => 'GoPay',
            'ewallet_ovo'    => 'OVO',
            'ewallet_dana'   => 'DANA',
            'credit_card'    => 'Kartu Kredit',
            'cod'            => 'Bayar di Tempat (COD)',
            'midtrans'       => 'Midtrans',
            default          => ucfirst($this->method),
        };
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'pesanan_id');
    }
}
