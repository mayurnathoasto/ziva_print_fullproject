<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'visiting-cards')->first();

        if (!$category) {
            return;
        }

        $product = Product::updateOrCreate(
            ['slug' => 'premium-matte-business-cards'],
            [
                'category_id' => $category->id,
                'name' => 'Premium Matte Business Cards',
                'short_description' => 'Professional matte visiting cards',
                'description' => 'High quality matte visiting cards.',
                'base_price' => 250,
                'starting_price' => 250,
                'requires_design_upload' => true,
                'is_featured' => true,
                'is_trending' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        // Clear old seeded pricing/options so reruns stay clean
        $product->quantityPrices()->delete();

        $groupIds = $product->optionGroups()->pluck('id');
        ProductOptionValue::whereIn('product_option_group_id', $groupIds)->delete();
        $product->optionGroups()->delete();

        // Quantity Pricing
        $product->quantityPrices()->createMany([
            ['quantity' => 100, 'price' => 250, 'compare_price' => null, 'is_active' => true],
            ['quantity' => 250, 'price' => 450, 'compare_price' => null, 'is_active' => true],
            ['quantity' => 500, 'price' => 799, 'compare_price' => null, 'is_active' => true],
        ]);

        // Option Group: Paper Thickness
        $paper = ProductOptionGroup::create([
            'product_id' => $product->id,
            'name' => 'Paper Thickness',
            'code' => 'paper_thickness',
            'display_type' => 'button',
            'is_required' => true,
            'sort_order' => 1,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $paper->id,
            'label' => '300 GSM',
            'value' => '300-gsm',
            'price_modifier' => 0,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $paper->id,
            'label' => '350 GSM',
            'value' => '350-gsm',
            'price_modifier' => 40,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Option Group: Finish
        $finish = ProductOptionGroup::create([
            'product_id' => $product->id,
            'name' => 'Finish',
            'code' => 'finish',
            'display_type' => 'button',
            'is_required' => true,
            'sort_order' => 2,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $finish->id,
            'label' => 'Matte',
            'value' => 'matte',
            'price_modifier' => 20,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $finish->id,
            'label' => 'Glossy',
            'value' => 'glossy',
            'price_modifier' => 30,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Option Group: Shape
        $shape = ProductOptionGroup::create([
            'product_id' => $product->id,
            'name' => 'Shape',
            'code' => 'shape',
            'display_type' => 'button',
            'is_required' => true,
            'sort_order' => 3,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $shape->id,
            'label' => 'Standard',
            'value' => 'standard',
            'price_modifier' => 0,
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductOptionValue::create([
            'product_option_group_id' => $shape->id,
            'label' => 'Rounded',
            'value' => 'rounded',
            'price_modifier' => 10,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}