<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingSetting;

class PricingSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            // ─────────────────────────────────────────────
            // MARGIN & GST
            // ─────────────────────────────────────────────
            [
                'key'         => 'margin_percent',
                'value'       => 15,
                'label'       => 'Profit Margin',
                'category'    => 'margin',
                'unit'        => '%',
                'description' => 'Applied to ALL products (paper + fixed). E.g. 15 = 15%.',
            ],
            [
                'key'         => 'gst_percent',
                'value'       => 12,
                'label'       => 'GST on Printing',
                'category'    => 'margin',
                'unit'        => '%',
                'description' => '12% GST if charging to client. Added separately on invoice.',
            ],
            [
                'key'         => 'min_order_value',
                'value'       => 200,
                'label'       => 'Minimum Order Value (₹)',
                'category'    => 'margin',
                'unit'        => '₹',
                'description' => 'Below this value, flag for manual review.',
            ],

            // ─────────────────────────────────────────────
            // WASTAGE SLABS (Paper products only)
            // ─────────────────────────────────────────────
            [
                'key'         => 'wastage_slab1_max_sheets',
                'value'       => 499,
                'label'       => 'Wastage Slab 1 — Max Sheets',
                'category'    => 'wastage',
                'unit'        => 'sheets',
                'description' => 'Sheet count up to which Slab 1 (5%) applies. 0 – this value.',
            ],
            [
                'key'         => 'wastage_slab1_percent',
                'value'       => 5,
                'label'       => 'Wastage Slab 1 — Percent (Low Volume)',
                'category'    => 'wastage',
                'unit'        => '%',
                'description' => 'Low volume (0–499 sheets). Extra sheets for machine startup + calibration.',
            ],
            [
                'key'         => 'wastage_slab2_max_sheets',
                'value'       => 2000,
                'label'       => 'Wastage Slab 2 — Max Sheets',
                'category'    => 'wastage',
                'unit'        => 'sheets',
                'description' => 'Sheet count up to which Slab 2 (3%) applies. 500 – this value.',
            ],
            [
                'key'         => 'wastage_slab2_percent',
                'value'       => 3,
                'label'       => 'Wastage Slab 2 — Percent (Mid Volume)',
                'category'    => 'wastage',
                'unit'        => '%',
                'description' => 'Mid volume (500–2000 sheets). Standard digital press.',
            ],
            [
                'key'         => 'wastage_slab3_percent',
                'value'       => 2,
                'label'       => 'Wastage Slab 3 — Percent (High Volume)',
                'category'    => 'wastage',
                'unit'        => '%',
                'description' => 'High volume (2001+ sheets). Optimal offset run.',
            ],

            // ─────────────────────────────────────────────
            // PAPER COSTS — per A4 sheet (wholesale rates)
            // ─────────────────────────────────────────────
            [
                'key'         => 'paper_cost_70gsm',
                'value'       => 0.90,
                'label'       => 'Paper Cost — 70 gsm (NCR/Carbonless)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Bill books, invoice books — carbon copy paper.',
            ],
            [
                'key'         => 'paper_cost_80gsm',
                'value'       => 2.80,
                'label'       => 'Paper Cost — 80 gsm (Sticker Paper)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Sticker sheets, labels — self-adhesive.',
            ],
            [
                'key'         => 'paper_cost_90gsm',
                'value'       => 1.40,
                'label'       => 'Paper Cost — 90 gsm (Offset White)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Letterheads, envelopes, basic stationery.',
            ],
            [
                'key'         => 'paper_cost_100gsm',
                'value'       => 4.00,
                'label'       => 'Paper Cost — 100 gsm (Sticker/Vinyl)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Transparent labels, vinyl stickers.',
            ],
            [
                'key'         => 'paper_cost_130gsm',
                'value'       => 2.20,
                'label'       => 'Paper Cost — 130 gsm (Glossy Flyers)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Flyers, leaflets — most common flyer stock.',
            ],
            [
                'key'         => 'paper_cost_148gsm',
                'value'       => 3.50,
                'label'       => 'Paper Cost — 148 gsm (Glossy Brochures)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Brochures — standard recommended stock.',
            ],
            [
                'key'         => 'paper_cost_150gsm',
                'value'       => 8.00,
                'label'       => 'Paper Cost — 150 gsm (Kraft Paper)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Paper bags, kraft carry bags.',
            ],
            [
                'key'         => 'paper_cost_170gsm',
                'value'       => 5.00,
                'label'       => 'Paper Cost — 170 gsm (Glossy Posters)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Posters, premium brochures, calendars.',
            ],
            [
                'key'         => 'paper_cost_250gsm',
                'value'       => 6.50,
                'label'       => 'Paper Cost — 250 gsm (Gloss Art Card)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Heavy brochures, premium flyers.',
            ],
            [
                'key'         => 'paper_cost_300gsm',
                'value'       => 7.00,
                'label'       => 'Paper Cost — 300 gsm (Art Card)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Standard visiting cards, invitations.',
            ],
            [
                'key'         => 'paper_cost_350gsm',
                'value'       => 9.00,
                'label'       => 'Paper Cost — 350 gsm (Premium Art Card)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Spot UV, velvet, premium visiting cards.',
            ],
            [
                'key'         => 'paper_cost_400gsm',
                'value'       => 15.00,
                'label'       => 'Paper Cost — 400 gsm (Synthetic BOPP)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Non-tearable waterproof cards.',
            ],
            [
                'key'         => 'paper_cost_500gsm',
                'value'       => 22.00,
                'label'       => 'Paper Cost — 500 gsm (PVC/Plastic)',
                'category'    => 'paper_cost',
                'unit'        => '₹/sheet',
                'description' => 'Transparent PVC cards — per card blank.',
            ],

            // ─────────────────────────────────────────────
            // PRINT RATES — per A4 impression (digital)
            // ─────────────────────────────────────────────
            [
                'key'         => 'print_rate_xs_max_sheets',
                'value'       => 49,
                'label'       => 'Print Rate XS — Max Sheets (threshold)',
                'category'    => 'print_rate',
                'unit'        => 'sheets',
                'description' => 'Very short run: up to this sheet count.',
            ],
            [
                'key'         => 'print_rate_xs',
                'value'       => 5.50,
                'label'       => 'Print Rate XS — Very Short Run (<50 sheets)',
                'category'    => 'print_rate',
                'unit'        => '₹/impression',
                'description' => 'Premium digital short run rate.',
            ],
            [
                'key'         => 'print_rate_sm_max_sheets',
                'value'       => 200,
                'label'       => 'Print Rate SM — Max Sheets',
                'category'    => 'print_rate',
                'unit'        => 'sheets',
                'description' => 'Short run: 50–200 sheets.',
            ],
            [
                'key'         => 'print_rate_sm',
                'value'       => 5.00,
                'label'       => 'Print Rate SM — Short Run (50–200)',
                'category'    => 'print_rate',
                'unit'        => '₹/impression',
                'description' => 'Standard digital print.',
            ],
            [
                'key'         => 'print_rate_md_max_sheets',
                'value'       => 500,
                'label'       => 'Print Rate MD — Max Sheets',
                'category'    => 'print_rate',
                'unit'        => 'sheets',
                'description' => 'Medium run: 200–500 sheets.',
            ],
            [
                'key'         => 'print_rate_md',
                'value'       => 4.50,
                'label'       => 'Print Rate MD — Medium Run (200–500)',
                'category'    => 'print_rate',
                'unit'        => '₹/impression',
                'description' => 'Standard medium digital run.',
            ],
            [
                'key'         => 'print_rate_lg_max_sheets',
                'value'       => 2000,
                'label'       => 'Print Rate LG — Max Sheets',
                'category'    => 'print_rate',
                'unit'        => 'sheets',
                'description' => 'Long run: 500–2000 sheets.',
            ],
            [
                'key'         => 'print_rate_lg',
                'value'       => 4.00,
                'label'       => 'Print Rate LG — Long Run (500–2000)',
                'category'    => 'print_rate',
                'unit'        => '₹/impression',
                'description' => 'Digital offset crossover.',
            ],
            [
                'key'         => 'print_rate_xl',
                'value'       => 3.00,
                'label'       => 'Print Rate XL — High Volume (2000+)',
                'category'    => 'print_rate',
                'unit'        => '₹/impression',
                'description' => 'Offset press advantage.',
            ],

            // ─────────────────────────────────────────────
            // SETUP / JOB COSTS (fixed per job)
            // ─────────────────────────────────────────────
            [
                'key'         => 'setup_sm_max_qty',
                'value'       => 100,
                'label'       => 'Setup Cost SM — Max Qty',
                'category'    => 'setup',
                'unit'        => 'pcs',
                'description' => 'Small job: up to this piece count.',
            ],
            [
                'key'         => 'setup_sm_cost',
                'value'       => 100,
                'label'       => 'Setup Cost SM — Small Job (≤100 pcs)',
                'category'    => 'setup',
                'unit'        => '₹',
                'description' => 'File check, color profile, press calibration.',
            ],
            [
                'key'         => 'setup_md_max_qty',
                'value'       => 500,
                'label'       => 'Setup Cost MD — Max Qty',
                'category'    => 'setup',
                'unit'        => 'pcs',
                'description' => 'Medium job: 100–500 pieces.',
            ],
            [
                'key'         => 'setup_md_cost',
                'value'       => 150,
                'label'       => 'Setup Cost MD — Medium Job (100–500)',
                'category'    => 'setup',
                'unit'        => '₹',
                'description' => 'Standard setup for medium run.',
            ],
            [
                'key'         => 'setup_lg_max_qty',
                'value'       => 2000,
                'label'       => 'Setup Cost LG — Max Qty',
                'category'    => 'setup',
                'unit'        => 'pcs',
                'description' => 'Large job: 500–2000 pieces.',
            ],
            [
                'key'         => 'setup_lg_cost',
                'value'       => 200,
                'label'       => 'Setup Cost LG — Large Job (500–2000)',
                'category'    => 'setup',
                'unit'        => '₹',
                'description' => 'Plate/setup for large run.',
            ],
            [
                'key'         => 'setup_bulk_cost',
                'value'       => 250,
                'label'       => 'Setup Cost BULK — Bulk Job (2000+)',
                'category'    => 'setup',
                'unit'        => '₹',
                'description' => 'Full offset setup for bulk run.',
            ],

            // ─────────────────────────────────────────────
            // DELIVERY CHARGES
            // ─────────────────────────────────────────────
            [
                'key'         => 'delivery_local_free_threshold',
                'value'       => 500,
                'label'       => 'Local Delivery — Free Above (₹)',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Orders at or above this value get free local delivery.',
            ],
            [
                'key'         => 'delivery_local_fee',
                'value'       => 60,
                'label'       => 'Local Delivery — Fee (below threshold)',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Local delivery charge for small orders below free threshold.',
            ],
            [
                'key'         => 'delivery_india_tier1_max',
                'value'       => 1000,
                'label'       => 'Pan India Delivery — Tier 1 Max (₹)',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Orders below this value — standard courier fee applies.',
            ],
            [
                'key'         => 'delivery_india_tier1_fee',
                'value'       => 120,
                'label'       => 'Pan India Delivery — Tier 1 Fee',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Standard courier for orders below Tier 1 max.',
            ],
            [
                'key'         => 'delivery_india_tier2_max',
                'value'       => 3000,
                'label'       => 'Pan India Delivery — Tier 2 Max (₹)',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Orders between Tier 1 and this value — discounted shipping.',
            ],
            [
                'key'         => 'delivery_india_tier2_fee',
                'value'       => 80,
                'label'       => 'Pan India Delivery — Tier 2 Fee',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Discounted shipping for medium-value orders.',
            ],
            [
                'key'         => 'delivery_india_free_above',
                'value'       => 3000,
                'label'       => 'Pan India Delivery — Free Above (₹)',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Pan India orders above this get free shipping.',
            ],
            [
                'key'         => 'delivery_express_surcharge',
                'value'       => 200,
                'label'       => 'Express / Same-Day Surcharge',
                'category'    => 'delivery',
                'unit'        => '₹',
                'description' => 'Added on top of regular delivery cost for express orders.',
            ],

        ];

        foreach ($settings as $setting) {
            PricingSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('✅ Pricing settings seeded — ' . count($settings) . ' settings from Excel ASSUMPTIONS sheet.');
    }
}
