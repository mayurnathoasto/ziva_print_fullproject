<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PricingSetting;
use App\Models\ProductPaperSpec;
use Illuminate\Support\Facades\Cache;

/**
 * ZivaPrint Pricing Engine
 *
 * Implements the full formula from ZivaPrint Pricing Engine.xlsx:
 *
 * PAPER PRODUCTS:
 *   1. Imposition  → sheets_needed = ceil(pages / imposition)
 *   2. Raw sheets  → raw = qty × sheets_needed
 *   3. Wastage     → total = raw × (1 + wastage%)   [5/3/2% slabs]
 *   4. Paper cost  → (total_sheets × paper_cost_per_sheet) / qty
 *   5. Print rate  → (total_sheets × print_rate) / qty   [tiered]
 *   6. Finishing   → finishing_cost_per_pc (flat per piece)
 *   7. Setup       → setup_cost / qty   [tiered by qty]
 *   8. Margin      → total_cost × (1 + margin%)
 *
 * FIXED PRODUCTS:
 *   selling_price = vendor_cost × (1 + margin%)
 */
class PricingEngine
{
    /** All pricing settings loaded once per request (cached 60 min). */
    private array $settings = [];

    public function __construct()
    {
        $this->settings = Cache::remember('pricing_engine_settings', 3600, function () {
            return PricingSetting::pluck('value', 'key')->toArray();
        });
    }

    // ─────────────────────────────────────────────────────────────────────
    // PUBLIC API
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Calculate price per piece for a product at a given quantity.
     *
     * @param  int|Product $product   Product model or ID
     * @param  int         $quantity  Number of pieces ordered
     * @return array  [
     *   'price_per_unit'   => float,
     *   'total_price'      => float,
     *   'gst_amount'       => float,
     *   'total_with_gst'   => float,
     *   'delivery_charge'  => float,
     *   'grand_total'      => float,
     *   'breakdown'        => [...],
     *   'quantity'         => int,
     *   'pricing_type'     => string,
     * ]
     */
    public function calculate($product, int $quantity, string $deliveryType = 'local'): array
    {
        if (is_int($product) || is_string($product)) {
            $product = Product::with('paperSpec')->findOrFail($product);
        }

        if ($product->pricing_type === 'fixed') {
            $result = $this->calculateFixed($product, $quantity);
        } else {
            $result = $this->calculatePaper($product, $quantity);
        }

        // Add GST & delivery
        $gst      = round($result['price_per_unit'] * $quantity * ($this->s('gst_percent') / 100), 2);
        $total    = round($result['price_per_unit'] * $quantity, 2);
        $delivery = $this->deliveryCharge($total, $deliveryType);

        return array_merge($result, [
            'quantity'        => $quantity,
            'pricing_type'    => $product->pricing_type,
            'total_price'     => $total,
            'gst_amount'      => $gst,
            'total_with_gst'  => $total + $gst,
            'delivery_charge' => $delivery,
            'grand_total'     => $total + $gst + $delivery,
        ]);
    }

    /**
     * Get all quantity-tier prices for a product (for the price table).
     *
     * @param  int[]   $quantities  Array of quantities to calculate for
     */
    public function priceTable($product, array $quantities): array
    {
        if (is_int($product) || is_string($product)) {
            $product = Product::with('paperSpec')->findOrFail($product);
        }

        $table = [];
        foreach ($quantities as $qty) {
            $result = $this->calculate($product, $qty);
            $table[] = [
                'qty'            => $qty,
                'price_per_unit' => $result['price_per_unit'],
                'total'          => $result['total_price'],
            ];
        }

        return $table;
    }

    // ─────────────────────────────────────────────────────────────────────
    // PAPER PRODUCT CALCULATION
    // ─────────────────────────────────────────────────────────────────────

    private function calculatePaper(Product $product, int $quantity): array
    {
        /** @var ProductPaperSpec|null $spec */
        $spec = $product->paperSpec;

        if (!$spec) {
            // Fallback: no paper spec found — use stored quantity prices
            return $this->fallbackFromQuantityPrices($product, $quantity);
        }

        // ── 1. Imposition: sheets needed per product ─────────────────────
        $sheetsPerProduct = (int) ceil($spec->pages_or_sides / $spec->imposition);

        // ── 2. Raw sheets ─────────────────────────────────────────────────
        $rawSheets = $quantity * $sheetsPerProduct;

        // ── 3. Wastage ────────────────────────────────────────────────────
        $wastagePct    = $this->wastageFactor($rawSheets);
        $totalSheets   = (int) ceil($rawSheets * (1 + $wastagePct / 100));
        $wastageSheets = $totalSheets - $rawSheets;

        // ── 4. Paper cost ─────────────────────────────────────────────────
        $paperCostPerSheet = $this->s("paper_cost_{$spec->gsm}gsm");
        $paperCostTotal    = $totalSheets * $paperCostPerSheet;
        $paperCostPerPc    = $paperCostTotal / $quantity;

        // ── 5. Print rate ─────────────────────────────────────────────────
        $printRate      = $this->printRate($totalSheets);
        $printCostTotal = $totalSheets * $printRate;
        $printCostPerPc = $printCostTotal / $quantity;

        // ── 6. Finishing cost ─────────────────────────────────────────────
        $finishingPerPc = (float) $spec->finishing_cost_per_pc;

        // ── 7. Setup cost ─────────────────────────────────────────────────
        $setupCost  = $this->setupCost($quantity);
        $setupPerPc = $setupCost / $quantity;

        // ── 8. Total cost per piece ───────────────────────────────────────
        $totalCostPerPc = $paperCostPerPc + $printCostPerPc + $finishingPerPc + $setupPerPc;

        // ── 9. Apply margin ───────────────────────────────────────────────
        $margin       = $this->s('margin_percent') / 100;
        $pricePerUnit = round($totalCostPerPc * (1 + $margin), 2);

        return [
            'price_per_unit' => $pricePerUnit,
            'breakdown' => [
                'sheets_per_product'    => $sheetsPerProduct,
                'raw_sheets'            => $rawSheets,
                'wastage_pct'           => $wastagePct,
                'wastage_sheets'        => $wastageSheets,
                'total_sheets'          => $totalSheets,
                'paper_cost_per_sheet'  => $paperCostPerSheet,
                'paper_cost_per_pc'     => round($paperCostPerPc, 4),
                'print_rate'            => $printRate,
                'print_cost_per_pc'     => round($printCostPerPc, 4),
                'finishing_cost_per_pc' => $finishingPerPc,
                'setup_cost'            => $setupCost,
                'setup_cost_per_pc'     => round($setupPerPc, 4),
                'total_cost_before_margin' => round($totalCostPerPc, 4),
                'margin_pct'            => $this->s('margin_percent'),
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // FIXED PRODUCT CALCULATION
    // ─────────────────────────────────────────────────────────────────────

    private function calculateFixed(Product $product, int $quantity): array
    {
        $vendorCost = (float) ($product->vendor_cost ?? $product->base_price ?? 0);
        $margin     = $this->s('margin_percent') / 100;
        $pricePerUnit = round($vendorCost * (1 + $margin), 2);

        return [
            'price_per_unit' => $pricePerUnit,
            'breakdown' => [
                'vendor_cost'  => $vendorCost,
                'margin_pct'   => $this->s('margin_percent'),
                'note'         => 'Fixed price product — no wastage/imposition calculation.',
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // FALLBACK (no paper spec — use stored quantity prices)
    // ─────────────────────────────────────────────────────────────────────

    private function fallbackFromQuantityPrices(Product $product, int $quantity): array
    {
        $prices = $product->quantityPrices()
            ->where('is_active', true)
            ->orderBy('quantity')
            ->get();

        $pricePerUnit = (float) ($product->base_price ?? 0);

        // Find closest tier at or below the quantity
        foreach ($prices as $tier) {
            if ($quantity >= $tier->quantity) {
                $pricePerUnit = (float) $tier->price;
            }
        }

        return [
            'price_per_unit' => $pricePerUnit,
            'breakdown'      => ['note' => 'Fetched from stored quantity price tiers.'],
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // HELPER: WASTAGE FACTOR
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Returns wastage percentage (not decimal) based on total raw sheets.
     * Slab 1: 0–499   → 5%
     * Slab 2: 500–2000 → 3%
     * Slab 3: 2001+   → 2%
     */
    public function wastageFactor(int $rawSheets): float
    {
        $slab1Max = (int) $this->s('wastage_slab1_max_sheets', 499);
        $slab2Max = (int) $this->s('wastage_slab2_max_sheets', 2000);

        if ($rawSheets <= $slab1Max) {
            return $this->s('wastage_slab1_percent', 5);
        }
        if ($rawSheets <= $slab2Max) {
            return $this->s('wastage_slab2_percent', 3);
        }
        return $this->s('wastage_slab3_percent', 2);
    }

    // ─────────────────────────────────────────────────────────────────────
    // HELPER: PRINT RATE
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Returns print rate per sheet based on total sheets.
     * XS (<50)     → ₹5.50
     * SM (50–200)  → ₹5.00
     * MD (200–500) → ₹4.50
     * LG (500–2000)→ ₹4.00
     * XL (2000+)   → ₹3.00
     */
    public function printRate(int $totalSheets): float
    {
        $xsMax = (int) $this->s('print_rate_xs_max_sheets', 49);
        $smMax = (int) $this->s('print_rate_sm_max_sheets', 200);
        $mdMax = (int) $this->s('print_rate_md_max_sheets', 500);
        $lgMax = (int) $this->s('print_rate_lg_max_sheets', 2000);

        if ($totalSheets <= $xsMax) return $this->s('print_rate_xs', 5.5);
        if ($totalSheets <= $smMax) return $this->s('print_rate_sm', 5.0);
        if ($totalSheets <= $mdMax) return $this->s('print_rate_md', 4.5);
        if ($totalSheets <= $lgMax) return $this->s('print_rate_lg', 4.0);
        return $this->s('print_rate_xl', 3.0);
    }

    // ─────────────────────────────────────────────────────────────────────
    // HELPER: SETUP COST
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Returns fixed setup cost for a job based on piece count.
     * ≤100  → ₹100
     * ≤500  → ₹150
     * ≤2000 → ₹200
     * 2001+ → ₹250
     */
    public function setupCost(int $quantity): float
    {
        $smMax = (int) $this->s('setup_sm_max_qty', 100);
        $mdMax = (int) $this->s('setup_md_max_qty', 500);
        $lgMax = (int) $this->s('setup_lg_max_qty', 2000);

        if ($quantity <= $smMax) return $this->s('setup_sm_cost', 100);
        if ($quantity <= $mdMax) return $this->s('setup_md_cost', 150);
        if ($quantity <= $lgMax) return $this->s('setup_lg_cost', 200);
        return $this->s('setup_bulk_cost', 250);
    }

    // ─────────────────────────────────────────────────────────────────────
    // HELPER: DELIVERY CHARGE
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Returns delivery charge based on order total and delivery type.
     */
    public function deliveryCharge(float $orderTotal, string $type = 'local'): float
    {
        if ($type === 'local') {
            $freeAbove = $this->s('delivery_local_free_threshold', 500);
            return $orderTotal >= $freeAbove ? 0 : $this->s('delivery_local_fee', 60);
        }

        // Pan India
        $tier1Max  = $this->s('delivery_india_tier1_max', 1000);
        $tier2Max  = $this->s('delivery_india_tier2_max', 3000);
        $freeAbove = $this->s('delivery_india_free_above', 3000);

        if ($orderTotal > $freeAbove) return 0;
        if ($orderTotal > $tier2Max)  return 0; // free
        if ($orderTotal > $tier1Max)  return $this->s('delivery_india_tier2_fee', 80);
        return $this->s('delivery_india_tier1_fee', 120);
    }

    // ─────────────────────────────────────────────────────────────────────
    // INTERNAL: Get setting value with fallback
    // ─────────────────────────────────────────────────────────────────────

    private function s(string $key, float $fallback = 0): float
    {
        return (float) ($this->settings[$key] ?? $fallback);
    }

    /**
     * Flush the engine settings cache (call after admin updates).
     */
    public static function flushCache(): void
    {
        Cache::forget('pricing_engine_settings');
    }
}
