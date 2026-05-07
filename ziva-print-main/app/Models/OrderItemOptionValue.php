<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemOptionValue extends Model
{
    protected $fillable = [
        'order_item_id',
        'product_option_group_id',
        'product_option_value_id',
        'group_name_snapshot',
        'value_label_snapshot',
        'price_modifier_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'price_modifier_snapshot' => 'decimal:2',
        ];
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}