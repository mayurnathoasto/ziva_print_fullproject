<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPaperSpec;
use App\Models\ProductQuantityPrice;

class ProductPaperSpecsSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────────────────────────
        // Products with paper specs — directly from ZivaPrint Pricing Engine.xlsx
        // Format: [category_slug, product_name, gsm, paper_type, imposition,
        //          pages_or_sides, finishing_cost, pricing_type,
        //          tiers: [[qty, price_per_pc], ...], turnaround_days, moq]
        // ─────────────────────────────────────────────────────────────────
        $paperProducts = [

            // ── VISITING CARDS ──────────────────────────────────────────
            ['visiting-cards', 'Standard Business Card (300 gsm)', 300, 'Art Card Glossy', 24, 1, 1.5, 'paper',
                [[100,4.79],[250,3.19],[500,2.29],[1000,1.74],[2500,1.44],[5000,1.32]], 3, 100],

            ['visiting-cards', 'Premium Matte Business Cards', 350, 'Premium Art Card', 24, 1, 2.0, 'paper',
                [[100,6.49],[250,4.29],[500,3.09],[1000,2.39],[2500,1.99],[5000,1.82]], 3, 100],

            ['visiting-cards', 'Spot UV Business Card', 350, 'Premium Art Card', 24, 1, 4.5, 'paper',
                [[100,11.99],[250,8.29],[500,6.39],[1000,5.09],[2500,4.39],[5000,4.09]], 4, 100],

            ['visiting-cards', 'Velvet Laminated Business Card', 350, 'Premium Art Card', 24, 1, 5.5, 'paper',
                [[100,13.99],[250,9.49],[500,7.29],[1000,5.89],[2500,4.99],[5000,4.69]], 4, 100],

            ['visiting-cards', 'Transparent PVC Card', 500, 'PVC/Plastic', 1, 1, 8.0, 'paper',
                [[100,29.99],[250,21.99],[500,17.99],[1000,14.99],[2500,12.99]], 5, 50],

            ['visiting-cards', 'Synthetic/BOPP Waterproof Card', 400, 'Synthetic BOPP', 24, 1, 3.0, 'paper',
                [[100,18.99],[250,13.49],[500,10.29],[1000,8.09],[2500,6.79]], 4, 100],

            // ── FLYERS ──────────────────────────────────────────────────
            ['flyers', 'Flyer A4 (130 gsm Glossy)', 130, 'Glossy 130 gsm', 1, 2, 0.5, 'paper',
                [[100,9.49],[250,6.99],[500,5.69],[1000,4.99],[2500,4.49],[5000,4.19]], 3, 100],

            ['flyers', 'Flyer A5 (130 gsm Glossy)', 130, 'Glossy 130 gsm', 2, 2, 0.3, 'paper',
                [[100,5.49],[250,3.99],[500,3.19],[1000,2.79],[2500,2.49],[5000,2.29]], 3, 100],

            ['flyers', 'Flyer DL (1/3 A4)', 130, 'Glossy 130 gsm', 3, 1, 0.1, 'paper',
                [[100,4.77],[250,3.62],[500,2.91],[1000,2.65],[2500,2.42],[5000,2.39]], 3, 100],

            ['flyers', 'Premium Flyer A4 (170 gsm)', 170, 'Glossy 170 gsm', 1, 2, 0.2, 'paper',
                [[100,15.18],[250,13.69],[500,12.88],[1000,12.35],[2500,12.02],[5000,11.99]], 3, 100],

            ['flyers', 'Flyer A6 (Postcard size, 130 gsm)', 130, 'Glossy 130 gsm', 4, 2, 0.2, 'paper',
                [[100,3.99],[250,2.99],[500,2.49],[1000,2.19],[2500,1.99],[5000,1.89]], 3, 100],

            // ── BROCHURES ───────────────────────────────────────────────
            ['brochures', 'Brochure A4 Tri-fold (148 gsm)', 148, 'Glossy 148 gsm', 1, 2, 3.0, 'paper',
                [[100,19.49],[250,16.49],[500,14.69],[1000,13.49],[2500,12.69],[5000,12.49]], 4, 100],

            ['brochures', 'Brochure A5 (148 gsm, 4-page)', 148, 'Glossy 148 gsm', 2, 4, 2.0, 'paper',
                [[100,14.99],[250,12.49],[500,10.99],[1000,9.99],[2500,9.49],[5000,9.29]], 4, 100],

            ['brochures', 'Brochure A4 (250 gsm, 4-page)', 250, 'Gloss 250 gsm', 1, 4, 5.0, 'paper',
                [[100,28.99],[250,24.49],[500,21.99],[1000,20.49],[2500,19.49],[5000,19.29]], 5, 100],

            ['brochures', 'Brochure DL Tri-fold (148 gsm)', 148, 'Glossy 148 gsm', 3, 2, 2.5, 'paper',
                [[100,14.19],[250,11.99],[500,10.49],[1000,9.69],[2500,9.19],[5000,8.99]], 4, 100],

            // ── POSTERS ─────────────────────────────────────────────────
            ['posters', 'Poster A4 (170 gsm Glossy)', 170, 'Glossy 170 gsm', 1, 1, 0.3, 'paper',
                [[25,17.99],[50,15.44],[100,14.17],[250,13.51],[500,13.01],[1000,12.71]], 3, 25],

            ['posters', 'Poster A3 (170 gsm Glossy)', 170, 'Glossy 170 gsm', 1, 1, 0.5, 'paper',
                [[25,27.21],[50,24.06],[100,22.48],[250,21.69],[500,20.99],[1000,20.57]], 3, 25],

            ['posters', 'Poster A2 (170 gsm Glossy)', 170, 'Glossy 170 gsm', 1, 1, 1.0, 'paper',
                [[25,47.93],[50,43.08],[100,40.65],[250,39.48],[500,38.28],[1000,37.60]], 4, 25],

            ['posters', 'Poster A1 (170 gsm Glossy)', 170, 'Glossy 170 gsm', 1, 1, 2.0, 'paper',
                [[25,83.35],[50,76.31],[100,72.80],[250,71.20],[500,69.21],[1000,68.10]], 4, 10],

            ['posters', 'Poster A0 (170 gsm Glossy)', 170, 'Glossy 170 gsm', 1, 1, 3.0, 'paper',
                [[25,147.66],[50,138.35],[100,133.69],[250,131.86],[500,128.51],[1000,126.75]], 5, 10],

            ['posters', 'Poster A3 Matte (170 gsm)', 170, 'Matte 170 gsm', 1, 1, 0.5, 'paper',
                [[25,27.21],[50,24.06],[100,22.48],[250,21.69],[500,20.99],[1000,20.57]], 3, 25],

            // ── LABELS & STICKERS ────────────────────────────────────────
            ['labels-stickers', 'Sticker Sheet A4 (Gloss)', 80, 'Gloss Sticker', 1, 1, 1.0, 'paper',
                [[50,13.50],[100,11.69],[250,10.67],[500,10.14],[1000,9.97],[2500,9.78]], 3, 50],

            ['labels-stickers', 'Sticker Sheet A4 (Matte)', 80, 'Matte Sticker', 1, 1, 1.2, 'paper',
                [[50,13.73],[100,11.92],[250,10.90],[500,10.37],[1000,10.20],[2500,10.01]], 3, 50],

            ['labels-stickers', 'Custom Shape Sticker A4', 80, 'Gloss Sticker', 1, 1, 3.0, 'paper',
                [[50,16.49],[100,14.33],[250,13.11],[500,12.51],[1000,12.30],[2500,12.10]], 4, 50],

            ['labels-stickers', 'Transparent Label A4', 100, 'Clear Sticker', 1, 1, 1.0, 'paper',
                [[50,16.18],[100,14.35],[250,13.33],[500,12.75],[1000,12.58],[2500,12.36]], 4, 50],

            ['labels-stickers', 'Holographic Sticker A4', 100, 'Holographic', 1, 1, 3.0, 'paper',
                [[50,25.12],[100,22.66],[250,21.31],[500,20.49],[1000,20.26],[2500,19.96]], 5, 50],

            // ── STATIONERY ───────────────────────────────────────────────
            ['stationery', 'Letterhead A4 (90 gsm)', 90, 'Offset 90 gsm', 1, 1, 0.5, 'paper',
                [[100,5.49],[250,4.19],[500,3.49],[1000,3.09],[2500,2.79],[5000,2.69]], 3, 100],

            ['stationery', 'Bill Book 2-Ply 50+50 Sets (A5)', 70, 'NCR Paper 2-ply', 1, 100, 15.0, 'paper',
                [[25,25.99],[50,23.66],[100,22.28],[250,21.74],[500,21.51],[1000,21.33]], 5, 25],

            ['stationery', 'Custom Certificate A4 (300 gsm)', 300, 'Art Card Glossy', 2, 1, 3.0, 'paper',
                [[50,14.35],[100,12.49],[250,11.43],[500,11.05],[1000,10.73],[2500,10.63]], 4, 50],

            ['stationery', 'Envelope DL Printed (90 gsm)', 90, 'Offset 90 gsm', 4, 1, 2.0, 'paper',
                [[100,6.54],[250,5.11],[500,4.27],[1000,3.97],[2500,3.83],[5000,3.72]], 3, 100],

            // ── INVITATIONS ─────────────────────────────────────────────
            ['invitations', 'Wedding Invitation 5×7 inch (300 gsm)', 300, 'Art Card Glossy', 4, 2, 2.5, 'paper',
                [[25,16.49],[50,11.34],[100,8.90],[250,7.49],[500,6.98],[1000,6.73]], 4, 25],

            ['invitations', 'Invitation Card A5 (300 gsm)', 300, 'Art Card Glossy', 4, 2, 2.0, 'paper',
                [[25,15.00],[50,10.30],[100,8.10],[250,6.83],[500,6.36],[1000,6.14]], 4, 25],

            ['invitations', 'Birthday Invitation A6 (300 gsm)', 300, 'Art Card Glossy', 8, 2, 1.5, 'paper',
                [[25,11.39],[50,7.38],[100,5.38],[250,4.29],[500,3.92],[1000,3.72]], 4, 25],

            ['invitations', 'Wedding Invitation Gold Foil (350 gsm)', 350, 'Premium Art Card', 4, 2, 9.0, 'paper',
                [[25,31.60],[50,22.91],[100,18.72],[250,16.27],[500,15.41],[1000,14.99]], 6, 25],

            // ── PACKAGING ────────────────────────────────────────────────
            ['packaging', 'Paper Bag Small (Custom Print)', 150, 'Kraft/White', 1, 1, 10.0, 'paper',
                [[25,39.19],[50,36.11],[100,34.43],[250,33.40],[500,33.11],[1000,32.73]], 5, 25],

            ['packaging', 'Paper Bag Medium (Custom Print)', 150, 'Kraft/White', 1, 1, 14.0, 'paper',
                [[25,54.23],[50,50.72],[100,48.84],[250,47.54],[500,47.22],[1000,46.73]], 5, 25],

            ['packaging', 'Paper Bag Large (Custom Print)', 150, 'Kraft/White', 1, 1, 18.0, 'paper',
                [[25,70.27],[50,66.41],[100,64.42],[250,62.85],[500,62.50],[1000,61.89]], 5, 25],

            ['packaging', 'Soap / Product Box Custom (350 gsm)', 350, 'Art Card Glossy', 1, 1, 16.0, 'paper',
                [[25,60.65],[50,56.87],[100,54.86],[250,53.44],[500,53.10],[1000,52.56]], 6, 25],

        ];

        $created = 0;
        $skipped = 0;

        foreach ($paperProducts as $data) {
            [$catSlug, $productName, $gsm, $paperType, $imposition,
             $pagesOrSides, $finishingCost, $pricingType, $tiers, $turnaroundDays, $moq] = $data;

            // Get or create category
            $category = Category::where('slug', $catSlug)->first();
            if (!$category) {
                // Auto-create missing category
                $category = Category::create([
                    'name'      => Str::title(str_replace('-', ' ', $catSlug)),
                    'slug'      => $catSlug,
                    'is_active' => true,
                    'sort_order'=> 0,
                ]);
                $this->command->info("  Created category: {$catSlug}");
            }

            // Get or create product
            $slug = Str::slug($productName);
            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id'   => $category->id,
                    'name'          => $productName,
                    'slug'          => $slug,
                    'short_description' => "{$gsm} gsm {$paperType}. Starting from ₹" . number_format($tiers[0][1], 2),
                    'base_price'    => $tiers[0][1],
                    'starting_price'=> $tiers[count($tiers)-1][1],
                    'moq'           => $moq,
                    'turnaround_days' => $turnaroundDays,
                    'pricing_type'  => $pricingType,
                    'is_active'     => true,
                    'is_featured'   => false,
                    'sort_order'    => 0,
                ]
            );

            // Upsert paper spec
            ProductPaperSpec::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'gsm'                   => $gsm,
                    'paper_type'            => $paperType,
                    'imposition'            => $imposition,
                    'pages_or_sides'        => $pagesOrSides,
                    'finishing_cost_per_pc' => $finishingCost,
                ]
            );

            // Seed quantity price tiers
            foreach ($tiers as [$qty, $price]) {
                ProductQuantityPrice::updateOrCreate(
                    ['product_id' => $product->id, 'quantity' => $qty],
                    ['price' => $price, 'is_active' => true]
                );
            }

            $created++;
        }

        $this->command->info("✅ ProductPaperSpecsSeeder: {$created} products seeded with paper specs and price tiers.");
    }
}
