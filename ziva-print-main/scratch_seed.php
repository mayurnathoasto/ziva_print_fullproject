<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

$categories = Category::all();

foreach ($categories as $category) {
    echo "Processing category: " . $category->name . "\n";
    
    for ($i = 1; $i <= 2; $i++) {
        $name = $category->name . " Option " . $i;
        $slug = Str::slug($name);
        
        // Check if exists
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . rand(100, 999);
        }

        Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'short_description' => "High quality " . strtolower($name) . " for your business needs.",
            'description' => "This is a premium quality " . strtolower($name) . " that offers a professional look and feel. Perfect for marketing and networking.",
            'base_price' => 500,
            'starting_price' => 450,
            'moq' => 50,
            'turnaround_days' => 3,
            'requires_design_upload' => true,
            'is_featured' => ($i == 1),
            'is_trending' => ($i == 2),
            'is_active' => true,
            'pricing_type' => 'paper',
        ]);
        
        echo "  Created product: " . $name . "\n";
    }
}
echo "Seeding complete!\n";
