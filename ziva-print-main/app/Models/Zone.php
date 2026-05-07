<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function vendors()
    {
        return $this->hasMany(Vendor::class);
    }
}