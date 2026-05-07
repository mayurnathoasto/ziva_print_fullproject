<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorMachine extends Model
{
    protected $fillable = [
        'vendor_id',
        'name',
        'type',
        'capacity_per_day',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'capacity_per_day' => 'integer',
        ];
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
