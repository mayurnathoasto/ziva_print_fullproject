<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItemUpload extends Model
{
    protected $fillable = [
        'cart_item_id',
        'file_url',
        'cloudinary_public_id',
        'original_name',
        'file_type',
        'design_type',
        'design_preview_url',
        'render_pdf_url',
    ];

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }
}