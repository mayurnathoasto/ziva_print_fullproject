<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductQuantityPrice extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'price',
        'compare_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}