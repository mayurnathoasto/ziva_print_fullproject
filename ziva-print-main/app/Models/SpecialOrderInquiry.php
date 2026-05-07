<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialOrderInquiry extends Model
{
    protected $fillable = [
        'type',
        'company_name',
        'contact_name',
        'business_email',
        'phone',
        'monthly_volume',
        'product_id',
        'quantity',
        'billing_address',
        'project_description',
        'status',
    ];
}
