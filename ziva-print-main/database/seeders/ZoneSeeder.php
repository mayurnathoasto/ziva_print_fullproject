<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            'North Zone',
            'South Zone',
            'East Zone',
            'West Zone',
        ];

        foreach ($zones as $zoneName) {
            Zone::updateOrCreate(
                ['slug' => Str::slug($zoneName)],
                [
                    'name' => $zoneName,
                    'is_active' => true,
                ]
            );
        }
    }
}