<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['currentVendor'])
            ->withCount('items')
            ->latest()
            ->paginate(15);

        $orders->getCollection()->transform(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'customer_email' => $order->customer_email,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'vendor_assignment_status' => $order->vendor_assignment_status,
                'current_vendor_id' => $order->current_vendor_id,
                'current_vendor_name' => $order->currentVendor?->business_name,
                'current_vendor_code' => $order->currentVendor?->vendor_code,
                'items_count' => $order->items_count,
                'grand_total' => (float) $order->grand_total,
                'created_at' => $order->created_at?->toDateTimeString(),
            ];
        });

        return response()->json($orders);
    }

    public function show(Order $order)
    {
        $order->load([
            'items.selectedOptions',
            'items.uploads',
            'user',
            'currentVendor',
            'vendorAssignments.vendor',
        ]);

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
            'created_at' => $order->created_at?->toDateTimeString(),

            'current_vendor' => $order->currentVendor ? [
                'id' => $order->currentVendor->id,
                'vendor_code' => $order->currentVendor->vendor_code,
                'business_name' => $order->currentVendor->business_name,
                'phone' => $order->currentVendor->phone,
                'email' => $order->currentVendor->email,
                'service_radius_km' => (float) $order->currentVendor->service_radius_km,
            ] : null,

            'vendor_assignments' => $order->vendorAssignments->map(function ($assignment) {
                return [
                    'id' => $assignment->id,
                    'vendor_id' => $assignment->vendor_id,
                    'vendor_code' => $assignment->vendor?->vendor_code,
                    'vendor_name' => $assignment->vendor?->business_name,
                    'assignment_type' => $assignment->assignment_type,
                    'assignment_status' => $assignment->assignment_status,
                    'distance_km' => (float) $assignment->distance_km,
                    'rejection_reason' => $assignment->rejection_reason,
                    'assigned_at' => optional($assignment->assigned_at)?->toDateTimeString(),
                    'accepted_at' => optional($assignment->accepted_at)?->toDateTimeString(),
                    'rejected_at' => optional($assignment->rejected_at)?->toDateTimeString(),
                ];
            })->values(),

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
}