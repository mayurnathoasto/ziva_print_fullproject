<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\VendorAssignment;
use Illuminate\Http\Request;

class VendorOrderController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user();

        $query = Order::query()
            ->with([
                'vendorAssignments' => function ($q) use ($vendor) {
                    $q->where('vendor_id', $vendor->id);
                },
            ])
            ->where('current_vendor_id', $vendor->id)
            ->latest();

        if ($request->filled('assignment_status')) {
            $query->where('vendor_assignment_status', $request->assignment_status);
        }

        if ($request->filled('order_status')) {
            $query->where('status', $request->order_status);
        }

        $orders = $query->paginate(15);

        $orders->getCollection()->transform(function ($order) use ($vendor) {
            $assignment = $order->vendorAssignments
                ->where('vendor_id', $vendor->id)
                ->sortByDesc('id')
                ->first();

            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'customer_email' => $order->customer_email,
                'city' => $order->city,
                'state' => $order->state,
                'pincode' => $order->pincode,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'vendor_assignment_status' => $order->vendor_assignment_status,
                'grand_total' => (float) $order->grand_total,
                'created_at' => optional($order->created_at)?->toDateTimeString(),
                'assignment' => $assignment ? [
                    'id' => $assignment->id,
                    'assignment_type' => $assignment->assignment_type,
                    'assignment_status' => $assignment->assignment_status,
                    'distance_km' => (float) $assignment->distance_km,
                    'rejection_reason' => $assignment->rejection_reason,
                    'assigned_at' => optional($assignment->assigned_at)?->toDateTimeString(),
                    'accepted_at' => optional($assignment->accepted_at)?->toDateTimeString(),
                    'rejected_at' => optional($assignment->rejected_at)?->toDateTimeString(),
                ] : null,
            ];
        });

        return response()->json($orders);
    }

    public function show(Request $request, Order $order)
    {
        $vendor = $request->user();

        if ((int) $order->current_vendor_id !== (int) $vendor->id) {
            return response()->json([
                'message' => 'This order is not assigned to you.',
            ], 403);
        }

        $order->load([
            'items.selectedOptions',
            'items.uploads',
            'vendorAssignments.vendor',
        ]);

        $currentAssignment = $order->vendorAssignments
            ->where('vendor_id', $vendor->id)
            ->sortByDesc('id')
            ->first();

        return response()->json([
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_phone' => $order->customer_phone,
            'customer_email' => $order->customer_email,
            'address_line_1' => $order->address_line_1,
            'address_line_2' => $order->address_line_2,
            'city' => $order->city,
            'state' => $order->state,
            'pincode' => $order->pincode,
            'country' => $order->country,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'vendor_assignment_status' => $order->vendor_assignment_status,
            'subtotal' => (float) $order->subtotal,
            'shipping_amount' => (float) $order->shipping_amount,
            'tax_amount' => (float) $order->tax_amount,
            'grand_total' => (float) $order->grand_total,
            'created_at' => optional($order->created_at)?->toDateTimeString(),

            'current_assignment' => $currentAssignment ? [
                'id' => $currentAssignment->id,
                'assignment_type' => $currentAssignment->assignment_type,
                'assignment_status' => $currentAssignment->assignment_status,
                'distance_km' => (float) $currentAssignment->distance_km,
                'rejection_reason' => $currentAssignment->rejection_reason,
                'assigned_at' => optional($currentAssignment->assigned_at)?->toDateTimeString(),
                'accepted_at' => optional($currentAssignment->accepted_at)?->toDateTimeString(),
                'rejected_at' => optional($currentAssignment->rejected_at)?->toDateTimeString(),
            ] : null,

            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name_snapshot' => $item->product_name_snapshot,
                    'product_slug_snapshot' => $item->product_slug_snapshot,
                    'quantity' => $item->quantity,
                    'base_quantity_price' => (float) $item->base_quantity_price,
                    'option_modifier_total' => (float) $item->option_modifier_total,
                    'final_unit_price' => (float) $item->final_unit_price,
                    'line_total' => (float) $item->line_total,
                    'selected_options' => $item->selectedOptions->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'group_name_snapshot' => $option->group_name_snapshot,
                            'value_label_snapshot' => $option->value_label_snapshot,
                            'price_modifier_snapshot' => (float) $option->price_modifier_snapshot,
                        ];
                    })->values(),
                    'uploads' => $item->uploads->map(function ($upload) {
                        return [
                            'id' => $upload->id,
                            'file_url' => $upload->file_url,
                            'cloudinary_public_id' => $upload->cloudinary_public_id,
                            'original_name' => $upload->original_name,
                            'file_type' => $upload->file_type,
                            'design_type' => $upload->design_type,
                            'design_preview_url' => $upload->design_preview_url,
                            'render_pdf_url' => $upload->render_pdf_url,
                        ];
                    })->values(),
                ];
            })->values(),
        ]);
    }

    public function accept(Request $request, Order $order)
    {
        $vendor = $request->user();

        if ((int) $order->current_vendor_id !== (int) $vendor->id) {
            return response()->json([
                'message' => 'This order is not assigned to you.',
            ], 403);
        }

        $assignment = $this->latestAssignmentForVendor($order, $vendor->id);

        if (!$assignment) {
            return response()->json([
                'message' => 'No assignment record found for this vendor.',
            ], 422);
        }

        if ($assignment->assignment_status !== 'pending') {
            return response()->json([
                'message' => 'Only pending assignments can be accepted.',
            ], 422);
        }

        $assignment->update([
            'assignment_status' => 'accepted',
            'responded_at' => now(),
            'accepted_at' => now(),
        ]);

        $order->update([
            'vendor_assignment_status' => 'accepted',
        ]);

        return response()->json([
            'message' => 'Order accepted successfully.',
        ]);
    }

    public function reject(Request $request, Order $order)
    {
        $vendor = $request->user();

        if ((int) $order->current_vendor_id !== (int) $vendor->id) {
            return response()->json([
                'message' => 'This order is not assigned to you.',
            ], 403);
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $assignment = $this->latestAssignmentForVendor($order, $vendor->id);

        if (!$assignment) {
            return response()->json([
                'message' => 'No assignment record found for this vendor.',
            ], 422);
        }

        if ($assignment->assignment_status !== 'pending') {
            return response()->json([
                'message' => 'Only pending assignments can be rejected.',
            ], 422);
        }

        $assignment->update([
            'assignment_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'responded_at' => now(),
            'rejected_at' => now(),
        ]);

        $order->update([
            'vendor_assignment_status' => 'rejected',
        ]);

        return response()->json([
            'message' => 'Order rejected successfully.',
        ]);
    }

    public function markProcessing(Request $request, Order $order)
    {
        $vendor = $request->user();

        if ((int) $order->current_vendor_id !== (int) $vendor->id) {
            return response()->json([
                'message' => 'This order is not assigned to you.',
            ], 403);
        }

        if ($order->vendor_assignment_status !== 'accepted') {
            return response()->json([
                'message' => 'Order must be accepted before marking it processing.',
            ], 422);
        }

        $order->update([
            'status' => 'processing',
        ]);

        return response()->json([
            'message' => 'Order marked as processing.',
        ]);
    }

    public function markDispatched(Request $request, Order $order)
    {
        $vendor = $request->user();

        if ((int) $order->current_vendor_id !== (int) $vendor->id) {
            return response()->json([
                'message' => 'This order is not assigned to you.',
            ], 403);
        }

        if ($order->vendor_assignment_status !== 'accepted') {
            return response()->json([
                'message' => 'Order must be accepted before dispatch.',
            ], 422);
        }

        if ($order->status !== 'processing') {
            return response()->json([
                'message' => 'Order must be in processing state before dispatch.',
            ], 422);
        }

        $order->update([
            'status' => 'dispatched',
        ]);

        return response()->json([
            'message' => 'Order marked as dispatched.',
        ]);
    }

    private function latestAssignmentForVendor(Order $order, int $vendorId): ?VendorAssignment
    {
        return VendorAssignment::query()
            ->where('order_id', $order->id)
            ->where('vendor_id', $vendorId)
            ->latest('id')
            ->first();
    }
}