<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'business_name',
        'gst_number',
        'city',
        'state',
        'pincode',
        'country',
        'address_line_1',
        'address_line_2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}