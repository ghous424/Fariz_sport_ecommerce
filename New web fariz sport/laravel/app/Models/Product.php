<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    protected $table = 'produk';

    use SoftDeletes;

    protected $fillable = [
        'kategori_produk_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'sale_price',
        'sku',
        'weight',
        'stock',
        'sold_count',
        
        
        'is_featured',
        'is_active',
        'brand',
        'flash_sale_price',
        'flash_sale_start',
        'flash_sale_end',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'price'            => 'decimal:2',
            'sale_price'       => 'decimal:2',
            'flash_sale_price' => 'decimal:2',
            'weight'           => 'decimal:2',
            
            'is_featured'      => 'boolean',
            'is_active'        => 'boolean',
            'flash_sale_start' => 'datetime',
            'flash_sale_end'   => 'datetime',
            'meta'             => 'array',
        ];
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeFlashSale($query)
    {
        return $query->whereNotNull('flash_sale_price')
            ->where('flash_sale_start', '<=', now())
            ->where('flash_sale_end', '>=', now());
    }

    // ─── Computed Attributes ──────────────────────────────────────────────────

    public function getEffectivePriceAttribute(): float
    {
        // Flash sale has priority
        if ($this->isFlashSaleActive()) {
            return (float) $this->flash_sale_price;
        }
        return (float) ($this->sale_price ?? $this->price);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->effective_price < $this->price) {
            return (int) round((($this->price - $this->effective_price) / $this->price) * 100);
        }
        return 0;
    }

    public function isFlashSaleActive(): bool
    {
        return $this->flash_sale_price !== null
            && $this->flash_sale_start
            && $this->flash_sale_end
            && now()->between($this->flash_sale_start, $this->flash_sale_end);
    }

    public function isOnSale(): bool
    {
        return $this->effective_price < $this->price;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images()->where('is_primary', true)->first();
        if ($primary) {
            return asset('storage/' . $primary->image_path);
        }
        $first = $this->images()->first();
        if ($first) {
            return asset('storage/' . $first->image_path);
        }
        return 'https://placehold.co/600x600/1A1A1A/EAB308?text=' . urlencode($this->name);
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_produk_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'produk_id')->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'produk_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'produk_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'produk_id');
    }

    }
