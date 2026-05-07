<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function save(Request $request)
    {
        $validated = $request->validate([
            'source' => ['required', 'in:current_location,google_places'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'formatted_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'place_id' => ['nullable', 'string', 'max:255'],
        ]);

        $normalizedCity = $this->normalizeCityName($validated['city']);

        $city = City::query()
            ->where('is_active', true)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($normalizedCity)])
            ->first();

        if (!$city) {
            return response()->json([
                'ok' => false,
                'message' => 'Sorry, service is not available in this city yet.',
            ], 422);
        }

        $request->session()->put('customer_location', [
            'source' => $validated['source'],
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'formatted_address' => $validated['formatted_address'] ?? null,
            'city' => $city->name,
            'state' => $validated['state'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'place_id' => $validated['place_id'] ?? null,
            'city_id' => $city->id,
            'zone_id' => $city->zone_id,
            'saved_at' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Location saved successfully.',
            'location' => $request->session()->get('customer_location'),
        ]);
    }

    public function clear(Request $request)
    {
        $request->session()->forget('customer_location');

        return response()->json([
            'ok' => true,
            'message' => 'Location cleared successfully.',
        ]);
    }

    public function current(Request $request)
    {
        return response()->json([
            'ok' => true,
            'location' => $request->session()->get('customer_location'),
        ]);
    }

    private function normalizeCityName(string $city): string
    {
        $city = trim($city);
        $lower = mb_strtolower($city);

        $aliases = [
            'new delhi' => 'Delhi',
            'delhi' => 'Delhi',
            'gurgaon' => 'Gurugram',
            'gurugram' => 'Gurugram',
            'greater noida' => 'Greater Noida',
            'noida' => 'Noida',
            'ghaziabad' => 'Ghaziabad',
            'lucknow' => 'Lucknow',
            'bangalore' => 'Bengaluru',
            'bengaluru' => 'Bengaluru',
            'bangaluru' => 'Bengaluru',
        ];

        return $aliases[$lower] ?? $city;
    }
}