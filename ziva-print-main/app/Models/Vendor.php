<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Vendor extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'vendor_code',
        'business_name',
        'contact_person_name',
        'email',
        'phone',
        'password',
        'zone_id',
        'city_id',
        'address_line_1',
        'address_line_2',
        'area_name',
        'pincode',
        'formatted_address',
        'google_place_id',
        'latitude',
        'longitude',
        'service_radius_km',
        'is_online',
        'is_active',
        'approval_status',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'service_radius_km' => 'decimal:2',
            'is_online' => 'boolean',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Vendor $vendor) {
            if (empty($vendor->vendor_code)) {
                $lastId = static::max('id') ?? 0;
                $nextNumber = $lastId + 1;
                $vendor->vendor_code = 'ZIVAPRINT' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function assignments()
    {
        return $this->hasMany(VendorAssignment::class);
    }

    public function machines()
    {
        return $this->hasMany(VendorMachine::class);
    }

    public function currentOrders()
    {
        return $this->hasMany(Order::class, 'current_vendor_id');
    }
}
