<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'base_quantity_price',
        'option_modifier_total',
        'final_unit_price',
        'line_total',
        'product_name_snapshot',
        'product_slug_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'base_quantity_price' => 'decimal:2',
            'option_modifier_total' => 'decimal:2',
            'final_unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function selectedOptions()
    {
        return $this->hasMany(CartItemOptionValue::class);
    }

    public function uploads()
    {
        return $this->hasMany(CartItemUpload::class);
    }
}