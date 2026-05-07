<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Load categories with their first product's primary image
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->with(['products' => function($q) {
                $q->where('is_active', true)
                  ->orderBy('sort_order')
                  ->limit(1)
                  ->with(['images' => function($qi) {
                      $qi->orderByDesc('is_primary')->orderBy('sort_order')->limit(1);
                  }]);
            }])
            ->get();

        $popularProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with('category')
            ->with(['images' => function($q) {
                $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1);
            }])
            ->limit(8)
            ->get();

        $trendingProducts = Product::where('is_trending', true)
            ->where('is_active', true)
            ->with('category')
            ->with(['images' => function($q) {
                $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1);
            }])

            ->limit(5)
            ->get();

        return view('home.index', compact(
            'categories',
            'popularProducts',
            'trendingProducts'
        ));
    }
}
