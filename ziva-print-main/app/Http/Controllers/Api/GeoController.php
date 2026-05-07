<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Zone;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function zones()
    {
        return response()->json([
            'zones' => Zone::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function cities(Request $request)
    {
        $query = City::query()
            ->where('is_active', true)
            ->orderBy('name');

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->integer('zone_id'));
        }

        return response()->json([
            'cities' => $query->get(['id', 'zone_id', 'name', 'slug', 'state_name', 'country_code']),
        ]);
    }
}