<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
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

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function selectedOptions()
    {
        return $this->hasMany(OrderItemOptionValue::class);
    }

    public function uploads()
    {
        return $this->hasMany(OrderItemUpload::class);
    }
}