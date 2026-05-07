<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorAssignment extends Model
{
    protected $fillable = [
        'order_id',
        'vendor_id',
        'assignment_type',
        'assignment_status',
        'distance_km',
        'rejection_reason',
        'notes',
        'admin_user_id',
        'reassigned_from_vendor_id',
        'assigned_at',
        'responded_at',
        'accepted_at',
        'rejected_at',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'decimal:2',
            'assigned_at' => 'datetime',
            'responded_at' => 'datetime',
            'accepted_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function adminUser()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function reassignedFromVendor()
    {
        return $this->belongsTo(Vendor::class, 'reassigned_from_vendor_id');
    }
}