<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Vendor;
use App\Models\VendorAssignment;

class VendorAssignmentService
{
    public function assignOrder(Order $order, ?array $customerLocation): ?VendorAssignment
    {
        if (
            !$customerLocation ||
            empty($customerLocation['latitude']) ||
            empty($customerLocation['longitude'])
        ) {
            $order->update([
                'vendor_assignment_status' => 'unassigned',
            ]);

            return null;
        }

        $customerLat = (float) $customerLocation['latitude'];
        $customerLng = (float) $customerLocation['longitude'];
        $customerCityId = $customerLocation['city_id'] ?? null;

        $vendorsQuery = Vendor::query()
            ->where('is_active', true)
            ->where('is_online', true)
            ->where('approval_status', 'approved')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if (!empty($customerCityId)) {
            $vendorsQuery->where('city_id', $customerCityId);
        }

        $vendors = $vendorsQuery->get();

        $eligibleVendors = [];

        foreach ($vendors as $vendor) {
            $distance = $this->distanceKm(
                $customerLat,
                $customerLng,
                (float) $vendor->latitude,
                (float) $vendor->longitude
            );

            if ($distance <= (float) $vendor->service_radius_km) {
                $eligibleVendors[] = [
                    'vendor' => $vendor,
                    'distance_km' => round($distance, 2),
                ];
            }
        }

        if (empty($eligibleVendors)) {
            $order->update([
                'current_vendor_id' => null,
                'vendor_assignment_status' => 'unassigned',
            ]);

            return null;
        }

        usort($eligibleVendors, function ($a, $b) {
            return $a['distance_km'] <=> $b['distance_km'];
        });

        $selected = $eligibleVendors[0];
        $vendor = $selected['vendor'];
        $distanceKm = $selected['distance_km'];

        $assignment = VendorAssignment::create([
            'order_id' => $order->id,
            'vendor_id' => $vendor->id,
            'assignment_type' => 'auto',
            'assignment_status' => 'pending',
            'distance_km' => $distanceKm,
            'assigned_at' => now(),
        ]);

        $order->update([
            'current_vendor_id' => $vendor->id,
            'vendor_assignment_status' => 'pending',
        ]);

        return $assignment;
    }

    private function distanceKm(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2
    ): float {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}