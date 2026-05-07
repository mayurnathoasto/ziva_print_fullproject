<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            [
                'zone' => 'North Zone',
                'name' => 'Delhi',
                'state_name' => 'Delhi',
            ],
            [
                'zone' => 'North Zone',
                'name' => 'Ghaziabad',
                'state_name' => 'Uttar Pradesh',
            ],
            [
                'zone' => 'North Zone',
                'name' => 'Noida',
                'state_name' => 'Uttar Pradesh',
            ],
            [
                'zone' => 'North Zone',
                'name' => 'Greater Noida',
                'state_name' => 'Uttar Pradesh',
            ],
            [
                'zone' => 'North Zone',
                'name' => 'Gurugram',
                'state_name' => 'Haryana',
            ],
            [
                'zone' => 'North Zone',
                'name' => 'Lucknow',
                'state_name' => 'Uttar Pradesh',
            ],
            [
                'zone' => 'South Zone',
                'name' => 'Bengaluru',
                'state_name' => 'Karnataka',
            ],
        ];

        foreach ($cities as $row) {
            $zone = Zone::where('name', $row['zone'])->first();

            if (!$zone) {
                continue;
            }

            City::updateOrCreate(
                ['slug' => Str::slug($row['name'])],
                [
                    'zone_id' => $zone->id,
                    'name' => $row['name'],
                    'state_name' => $row['state_name'],
                    'country_code' => 'IN',
                    'is_active' => true,
                ]
            );
        }
    }
}