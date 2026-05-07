<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'base_price',
        'starting_price',
        'moq',
        'turnaround_days',
        'requires_design_upload',
        'is_featured',
        'is_trending',
        'is_active',
        'sort_order',
        // Pricing engine fields
        'pricing_type',   // 'paper' | 'fixed'
        'vendor_cost',    // for fixed-price products only
    ];

    protected function casts(): array
    {
        return [
            'base_price'             => 'decimal:2',
            'starting_price'         => 'decimal:2',
            'vendor_cost'            => 'decimal:2',
            'requires_design_upload' => 'boolean',
            'is_featured'            => 'boolean',
            'is_trending'            => 'boolean',
            'is_active'              => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function optionGroups()
    {
        return $this->hasMany(ProductOptionGroup::class);
    }

    public function quantityPrices()
    {
        return $this->hasMany(ProductQuantityPrice::class);
    }

    /**
     * Paper specs for formula-based pricing (imposition, GSM, pages etc.)
     */
    public function paperSpec()
    {
        return $this->hasOne(ProductPaperSpec::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $imageUrl = $this->images->first()?->image_url;

        if ($imageUrl) {
            return str_starts_with($imageUrl, 'http') ? $imageUrl : asset('storage/' . $imageUrl);
        }

        return $this->category?->image_url;
    }

    /**
     * Returns true if this product uses formula-based pricing.
     */
    public function isPaperProduct(): bool
    {
        return $this->pricing_type === 'paper';
    }

    /**
     * Returns true if this product uses fixed vendor cost pricing.
     */
    public function isFixedProduct(): bool
    {
        return $this->pricing_type === 'fixed';
    }
}
