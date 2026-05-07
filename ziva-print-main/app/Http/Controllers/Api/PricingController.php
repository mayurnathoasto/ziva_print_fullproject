<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\PricingEngine;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    private PricingEngine $engine;

    public function __construct(PricingEngine $engine)
    {
        $this->engine = $engine;
    }

    /**
     * POST /api/calculate-price
     * Calculate real-time price for a product + quantity.
     *
     * Request body:
     *   { "product_id": 5, "quantity": 250, "delivery_type": "local" }
     *
     * Response:
     *   {
     *     "success": true,
     *     "price_per_unit": 8.50,
     *     "total_price": 2125.00,
     *     "gst_amount": 255.00,
     *     "total_with_gst": 2380.00,
     *     "delivery_charge": 0,
     *     "grand_total": 2380.00,
     *     "breakdown": { ... },
     *     "formatted": { ... }
     *   }
     */
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'product_id'    => 'required|integer|exists:products,id',
            'quantity'      => 'required|integer|min:1|max:100000',
            'delivery_type' => 'sometimes|in:local,india',
        ]);

        $product      = Product::with(['paperSpec', 'quantityPrices'])->findOrFail($validated['product_id']);
        $quantity     = (int) $validated['quantity'];
        $deliveryType = $validated['delivery_type'] ?? 'local';

        // MOQ check
        if ($product->moq && $quantity < $product->moq) {
            return response()->json([
                'success' => false,
                'message' => "Minimum order quantity is {$product->moq} pieces.",
                'moq'     => $product->moq,
            ], 422);
        }

        $result = $this->engine->calculate($product, $quantity, $deliveryType);

        return response()->json([
            'success'        => true,
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'pricing_type'   => $result['pricing_type'],
            'quantity'       => $result['quantity'],
            'price_per_unit' => $result['price_per_unit'],
            'total_price'    => $result['total_price'],
            'gst_amount'     => $result['gst_amount'],
            'total_with_gst' => $result['total_with_gst'],
            'delivery_charge'=> $result['delivery_charge'],
            'grand_total'    => $result['grand_total'],
            'breakdown'      => $result['breakdown'],
            'formatted'      => [
                'price_per_unit' => '₹' . number_format($result['price_per_unit'], 2),
                'total_price'    => '₹' . number_format($result['total_price'], 2),
                'gst_amount'     => '₹' . number_format($result['gst_amount'], 2),
                'total_with_gst' => '₹' . number_format($result['total_with_gst'], 2),
                'delivery_charge'=> $result['delivery_charge'] == 0 ? 'FREE' : '₹' . number_format($result['delivery_charge'], 2),
                'grand_total'    => '₹' . number_format($result['grand_total'], 2),
            ],
        ]);
    }

    /**
     * GET /api/price-table?product_id=5
     * Returns all quantity tier prices for a product.
     */
    public function priceTable(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $product = Product::with(['paperSpec', 'quantityPrices'])->findOrFail($validated['product_id']);

        // Standard quantity tiers
        $quantities = [25, 50, 100, 250, 500, 1000, 2500, 5000];

        // Filter out below MOQ
        if ($product->moq) {
            $quantities = array_filter($quantities, fn($q) => $q >= $product->moq);
            if (empty($quantities)) {
                $quantities = [$product->moq];
            }
        }

        $table = $this->engine->priceTable($product, array_values($quantities));

        return response()->json([
            'success'      => true,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'moq'          => $product->moq,
            'tiers'        => array_map(fn($t) => [
                'qty'            => $t['qty'],
                'price_per_unit' => $t['price_per_unit'],
                'total'          => $t['total'],
                'formatted_unit' => '₹' . number_format($t['price_per_unit'], 2),
                'formatted_total'=> '₹' . number_format($t['total'], 2),
            ], $table),
        ]);
    }
}
