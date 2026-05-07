<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $city = City::where('name', 'Gurugram')->first() ?? City::first();

        Vendor::updateOrCreate(
            ['email' => 'vendor1@zivaprint.com'],
            [
                'business_name' => 'Ziva Print Partner Gurugram',
                'contact_person_name' => 'Vendor One',
                'phone' => '9999990001',
                'password' => Hash::make('password123'),
                'zone_id' => $city?->zone_id,
                'city_id' => $city?->id,
                'address_line_1' => 'Sector 44',
                'address_line_2' => null,
                'area_name' => 'Sector 44',
                'pincode' => '122003',
                'formatted_address' => 'Sector 44, Gurugram, Haryana, India',
                'google_place_id' => null,
                'latitude' => 28.4595,
                'longitude' => 77.0266,
                'service_radius_km' => 10,
                'is_online' => true,
                'is_active' => true,
                'approval_status' => 'approved',
            ]
        );
    }
}