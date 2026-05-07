<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'image',

        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image ?: $this->icon;

        if (!$image || str_starts_with($image, '<')) {
            return null;
        }

        return str_starts_with($image, 'http') ? $image : asset('storage/' . $image);
    }
}
