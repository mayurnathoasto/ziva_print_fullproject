<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductOptionValue;
use App\Models\ProductQuantityPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'selected_options' => 'sometimes|array',
            'selected_options.*' => 'integer|exists:product_option_values,id',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $product = Product::with([
            'optionGroups.values',
            'quantityPrices',
        ])->where('id', $request->product_id)
            ->where('is_active', true)
            ->firstOrFail();

        $quantityPrice = ProductQuantityPrice::where('product_id', $product->id)
            ->where('quantity', $request->quantity)
            ->where('is_active', true)
            ->first();

        if (!$quantityPrice && !$product->isPaperProduct()) {
            return back()->withErrors([
                'quantity' => 'Selected quantity is not available for this product.'
            ])->withInput();
        }

        $baseQuantityPrice = 0;
        if ($quantityPrice) {
            $baseQuantityPrice = (float) $quantityPrice->price;
        } elseif ($product->isPaperProduct()) {
            // Calculate base price dynamically using PricingEngine
            $calc = app(\App\Services\PricingEngine::class)->calculate($product, $request->quantity);
            $baseQuantityPrice = (float) $calc['price_per_unit'];
        }

        $selectedValueIds = collect($request->selected_options)->map(fn($id) => (int) $id)->values();

        $optionValues = ProductOptionValue::with('group')
            ->whereIn('id', $selectedValueIds)
            ->get();

        if ($optionValues->count() !== $selectedValueIds->count()) {
            return back()->withErrors([
                'options' => 'One or more selected options are invalid.'
            ])->withInput();
        }

        $productGroupIds = $product->optionGroups->pluck('id')->sort()->values();
        $selectedGroupIds = $optionValues->pluck('product_option_group_id')->sort()->values();

        if ($productGroupIds->count() !== $selectedGroupIds->count() || $productGroupIds->toArray() !== $selectedGroupIds->toArray()) {
            return back()->withErrors([
                'options' => 'Please select one valid option from each required group.'
            ])->withInput();
        }

        $optionModifierTotal = $optionValues->sum(fn($value) => (float) $value->price_modifier);
        // $baseQuantityPrice is already set above
        $finalUnitPrice = $baseQuantityPrice + $optionModifierTotal;
        $lineTotal = $finalUnitPrice * $request->quantity;

        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['session_id' => session()->getId()]
        );

        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'base_quantity_price' => $baseQuantityPrice,
            'option_modifier_total' => $optionModifierTotal,
            'final_unit_price' => $finalUnitPrice,
            'line_total' => $lineTotal,
            'product_name_snapshot' => $product->name,
            'product_slug_snapshot' => $product->slug,
        ]);

        foreach ($optionValues as $value) {
            $cartItem->selectedOptions()->create([
                'product_option_group_id' => $value->product_option_group_id,
                'product_option_value_id' => $value->id,
                'group_name_snapshot' => $value->group?->name ?? 'Option',
                'value_label_snapshot' => $value->label,
                'price_modifier_snapshot' => $value->price_modifier,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully.');
    }

    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $cart = Cart::with([
            'items.selectedOptions',
            'items.uploads',
        ])->where('user_id', $user->id)->first();

        return view('cart.index', compact('cart'));
    }


    public function destroy(CartItem $item)
    {
        $user = auth()->user();

        if ($item->cart->user_id !== $user->id) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}