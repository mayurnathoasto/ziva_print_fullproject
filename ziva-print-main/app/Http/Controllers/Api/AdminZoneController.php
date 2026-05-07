<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Vendor;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::query()
            ->with(['cities.vendors'])
            ->withCount(['cities'])
            ->orderBy('name')
            ->get()
            ->map(function (Zone $zone) {
                $vendors = $zone->cities
                    ->flatMap(fn (City $city) => $city->vendors)
                    ->unique('id')
                    ->values();

                return [
                    'id' => $zone->id,
                    'name' => $zone->name,
                    'slug' => $zone->slug,
                    'is_active' => (bool) $zone->is_active,
                    'cities_count' => $zone->cities_count,
                    'vendors_count' => $vendors->count(),
                    'vendors' => $vendors->map(fn (Vendor $vendor) => [
                        'id' => $vendor->id,
                        'name' => $vendor->business_name,
                        'email' => $vendor->email,
                        'status' => $vendor->is_active ? 'active' : 'inactive',
                        'approval_status' => $vendor->approval_status,
                        'is_online' => (bool) $vendor->is_online,
                    ])->values(),
                ];
            });

        return response()->json([
            'zones' => $zones,
            'summary' => [
                'zones' => $zones->count(),
                'cities' => City::count(),
                'vendors' => Vendor::count(),
                'active_vendors' => Vendor::where('is_active', true)->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:zones,name'],
            'is_active' => ['boolean'],
        ]);

        $zone = Zone::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Zone created successfully.',
            'zone' => $zone,
        ], 201);
    }

    public function update(Request $request, Zone $zone)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('zones', 'name')->ignore($zone->id),
            ],
            'is_active' => ['boolean'],
        ]);

        $zone->update([
            'name' => $validated['name'],
            'slug' => $zone->name !== $validated['name']
                ? $this->uniqueSlug($validated['name'], $zone->id)
                : $zone->slug,
            'is_active' => $validated['is_active'] ?? $zone->is_active,
        ]);

        return response()->json([
            'message' => 'Zone updated successfully.',
            'zone' => $zone->fresh(),
        ]);
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();

        return response()->json([
            'message' => 'Zone deleted successfully.',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (Zone::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
