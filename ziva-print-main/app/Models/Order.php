<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'current_vendor_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_email',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'pincode',
        'country',
        'subtotal',
        'shipping_amount',
        'tax_amount',
        'grand_total',
        'status',
        'payment_status',
        'vendor_assignment_status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function currentVendor()
    {
        return $this->belongsTo(Vendor::class, 'current_vendor_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function vendorAssignments()
    {
        return $this->hasMany(VendorAssignment::class)->latest();
    }

    public function latestVendorAssignment()
    {
        return $this->hasOne(VendorAssignment::class)->latestOfMany();
    }
}