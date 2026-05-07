<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class VendorAuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $vendor = Vendor::query()
            ->where(function ($query) use ($validated) {
                $query->where('email', $validated['login'])
                    ->orWhere('phone', $validated['login'])
                    ->orWhere('vendor_code', $validated['login']);
            })
            ->first();

        if (!$vendor || !Hash::check($validated['password'], $vendor->password)) {
            return response()->json([
                'message' => 'Invalid vendor credentials.',
            ], 422);
        }

        if (!$vendor->is_active) {
            return response()->json([
                'message' => 'Your vendor account is inactive. Please contact admin.',
            ], 403);
        }

        if ($vendor->approval_status !== 'approved') {
            return response()->json([
                'message' => 'Your vendor account is not approved yet.',
            ], 403);
        }

        $token = $vendor->createToken('vendor-panel')->plainTextToken;

        $vendor->update([
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'message' => 'Vendor login successful.',
            'token' => $token,
            'vendor' => $this->vendorPayload($vendor->fresh(['zone', 'city'])),
        ]);
    }

    public function me(Request $request)
    {
        /** @var Vendor $vendor */
        $vendor = $request->user();

        return response()->json([
            'vendor' => $this->vendorPayload($vendor->load(['zone', 'city'])),
        ]);
    }

    public function logout(Request $request)
    {
        /** @var Vendor $vendor */
        $vendor = $request->user();

        $vendor->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Vendor logout successful.',
        ]);
    }

    public function profile(Request $request)
    {
        /** @var Vendor $vendor */
        $vendor = $request->user();

        return response()->json([
            'vendor' => $this->vendorPayload($vendor->load(['zone', 'city'])),
        ]);
    }

    public function updateProfile(Request $request)
    {
        /** @var Vendor $vendor */
        $vendor = $request->user();

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('vendors', 'email')->ignore($vendor->id),
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vendors', 'phone')->ignore($vendor->id),
            ],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'area_name' => ['nullable', 'string', 'max:150'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'formatted_address' => ['nullable', 'string'],
            'google_place_id' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'service_radius_km' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $zoneId = null;

        if (!empty($validated['city_id'])) {
            $city = City::with('zone')->find($validated['city_id']);
            $zoneId = $city?->zone_id;
        }

        $vendor->update([
            'business_name' => $validated['business_name'],
            'contact_person_name' => $validated['contact_person_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city_id' => $validated['city_id'] ?? null,
            'zone_id' => $zoneId,
            'address_line_1' => $validated['address_line_1'] ?? null,
            'address_line_2' => $validated['address_line_2'] ?? null,
            'area_name' => $validated['area_name'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
            'formatted_address' => $validated['formatted_address'] ?? null,
            'google_place_id' => $validated['google_place_id'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'service_radius_km' => $validated['service_radius_km'],
        ]);

        return response()->json([
            'message' => 'Vendor profile updated successfully.',
            'vendor' => $this->vendorPayload($vendor->fresh(['zone', 'city'])),
        ]);
    }

    public function toggleOnline(Request $request)
    {
        /** @var Vendor $vendor */
        $vendor = $request->user();

        $validated = $request->validate([
            'is_online' => ['required', 'boolean'],
        ]);

        $vendor->update([
            'is_online' => $validated['is_online'],
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'message' => $validated['is_online']
                ? 'Vendor is now online.'
                : 'Vendor is now offline.',
            'vendor' => $this->vendorPayload($vendor->fresh(['zone', 'city'])),
        ]);
    }

    private function vendorPayload(Vendor $vendor): array
    {
        return [
            'id' => $vendor->id,
            'vendor_code' => $vendor->vendor_code,
            'business_name' => $vendor->business_name,
            'contact_person_name' => $vendor->contact_person_name,
            'email' => $vendor->email,
            'phone' => $vendor->phone,
            'zone_id' => $vendor->zone_id,
            'zone_name' => $vendor->zone?->name,
            'city_id' => $vendor->city_id,
            'city_name' => $vendor->city?->name,
            'address_line_1' => $vendor->address_line_1,
            'address_line_2' => $vendor->address_line_2,
            'area_name' => $vendor->area_name,
            'pincode' => $vendor->pincode,
            'formatted_address' => $vendor->formatted_address,
            'google_place_id' => $vendor->google_place_id,
            'latitude' => $vendor->latitude,
            'longitude' => $vendor->longitude,
            'service_radius_km' => $vendor->service_radius_km,
            'is_online' => (bool) $vendor->is_online,
            'is_active' => (bool) $vendor->is_active,
            'approval_status' => $vendor->approval_status,
            'last_seen_at' => optional($vendor->last_seen_at)?->toDateTimeString(),
            'created_at' => optional($vendor->created_at)?->toDateTimeString(),
        ];
    }
}