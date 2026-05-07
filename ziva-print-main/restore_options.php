<?php

use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;

$products = Product::where('name', 'like', '%Visiting Card%')->get();

foreach ($products as $product) {
    echo "Processing product: " . $product->name . "\n";
    
    // Clear existing options to reset to defaults
    $product->optionGroups()->delete();

    // 1. Paper Type Group
    $paperGroup = ProductOptionGroup::create([
        'product_id' => $product->id,
        'name' => 'Paper Type',
        'code' => 'paper_type',
        'display_type' => 'button',
        'is_required' => true,
        'sort_order' => 1,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $paperGroup->id,
        'label' => '300 GSM Matte',
        'price_modifier' => 0,
        'is_default' => true,
        'sort_order' => 1,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $paperGroup->id,
        'label' => '350 GSM Matte',
        'price_modifier' => 150,
        'is_default' => false,
        'sort_order' => 2,
    ]);

    // 2. Finish Group
    $finishGroup = ProductOptionGroup::create([
        'product_id' => $product->id,
        'name' => 'Finish',
        'code' => 'finish',
        'display_type' => 'button',
        'is_required' => true,
        'sort_order' => 2,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $finishGroup->id,
        'label' => 'No Lamination',
        'price_modifier' => 0,
        'is_default' => true,
        'sort_order' => 1,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $finishGroup->id,
        'label' => 'Matte Lamination',
        'price_modifier' => 100,
        'is_default' => false,
        'sort_order' => 2,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $finishGroup->id,
        'label' => 'Gloss Lamination',
        'price_modifier' => 100,
        'is_default' => false,
        'sort_order' => 3,
    ]);

    // 3. Corner Style Group
    $cornerGroup = ProductOptionGroup::create([
        'product_id' => $product->id,
        'name' => 'Corner Style',
        'code' => 'corner_style',
        'display_type' => 'button',
        'is_required' => true,
        'sort_order' => 3,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $cornerGroup->id,
        'label' => 'Standard Square',
        'price_modifier' => 0,
        'is_default' => true,
        'sort_order' => 1,
    ]);

    ProductOptionValue::create([
        'product_option_group_id' => $cornerGroup->id,
        'label' => 'Rounded Corners',
        'price_modifier' => 150,
        'is_default' => false,
        'sort_order' => 2,
    ]);

    echo "  Created default options.\n";
}

echo "Seeding complete!\n";
