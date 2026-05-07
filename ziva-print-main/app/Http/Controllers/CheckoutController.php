<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Services\VendorAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $cart = Cart::with([
            'items.selectedOptions',
            'items.uploads',
        ])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => 'Your cart is empty.'
            ]);
        }

        foreach ($cart->items as $item) {
            if ($item->uploads->isEmpty()) {
                return redirect()->route('cart.index')->withErrors([
                    'cart' => 'Please upload design for all cart items before checkout.'
                ]);
            }
        }

        $subtotal = $cart->items->sum(function($item) {
            return $item->final_unit_price * $item->quantity;
        });
        $shipping = 0;
        $tax = $subtotal * 0.0825; // 8.25% mock tax
        $grandTotal = $subtotal + $shipping + $tax;

        return view('checkout.index', compact(
            'cart',
            'subtotal',
            'shipping',
            'tax',
            'grandTotal'
        ));
    }

    public function placeOrder(Request $request, VendorAssignmentService $vendorAssignmentService)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:120',
            'state' => 'required|string|max:120',
            'pincode' => 'required|string|max:20',
        ]);

        $user = Auth::user();

        $cart = Cart::with([
            'items.selectedOptions',
            'items.uploads',
        ])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => 'Your cart is empty.'
            ]);
        }

        foreach ($cart->items as $item) {
            if ($item->uploads->isEmpty()) {
                return redirect()->route('cart.index')->withErrors([
                    'cart' => 'Please upload design for all cart items before checkout.'
                ]);
            }
        }

        $subtotal = $cart->items->sum(function($item) {
            return $item->final_unit_price * $item->quantity;
        });
        $shipping = 0;
        $tax = $subtotal * 0.0825; // 8.25% mock tax
        $grandTotal = $subtotal + $shipping + $tax;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ZP' . now()->format('YmdHis') . rand(100, 999),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'country' => 'India',
                'subtotal' => $subtotal,
                'shipping_amount' => $shipping,
                'tax_amount' => $tax,
                'grand_total' => $grandTotal,
                'status' => 'pending',
                'payment_status' => 'pending',
                'vendor_assignment_status' => null,
            ]);

            foreach ($cart->items as $cartItem) {
                $orderItem = $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'base_quantity_price' => $cartItem->base_quantity_price,
                    'option_modifier_total' => $cartItem->option_modifier_total,
                    'final_unit_price' => $cartItem->final_unit_price,
                    'line_total' => $cartItem->line_total,
                    'product_name_snapshot' => $cartItem->product_name_snapshot,
                    'product_slug_snapshot' => $cartItem->product_slug_snapshot,
                ]);

                foreach ($cartItem->selectedOptions as $selectedOption) {
                    $orderItem->selectedOptions()->create([
                        'product_option_group_id' => $selectedOption->product_option_group_id,
                        'product_option_value_id' => $selectedOption->product_option_value_id,
                        'group_name_snapshot' => $selectedOption->group_name_snapshot,
                        'value_label_snapshot' => $selectedOption->value_label_snapshot,
                        'price_modifier_snapshot' => $selectedOption->price_modifier_snapshot,
                    ]);
                }

                foreach ($cartItem->uploads as $upload) {
                    $orderItem->uploads()->create([
                        'file_url' => $upload->file_url,
                        'cloudinary_public_id' => $upload->cloudinary_public_id,
                        'original_name' => $upload->original_name,
                        'file_type' => $upload->file_type,
                        'design_type' => $upload->design_type,
                        'design_preview_url' => $upload->design_preview_url,
                        'render_pdf_url' => $upload->render_pdf_url,
                    ]);
                }
            }

            $customerLocation = session('customer_location');
            $vendorAssignmentService->assignOrder($order, $customerLocation);

            $cart->items()->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order->id);

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'checkout' => 'Order creation failed: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }
}