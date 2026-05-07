<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItemOptionValue extends Model
{
    protected $fillable = [
        'cart_item_id',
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

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function optionGroup()
    {
        return $this->belongsTo(ProductOptionGroup::class, 'product_option_group_id');
    }

    public function optionValue()
    {
        return $this->belongsTo(ProductOptionValue::class, 'product_option_value_id');
    }
}