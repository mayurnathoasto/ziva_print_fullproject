<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Load all active categories for filter sidebar
        $categories = Category::where('is_active', true)
            ->whereHas('products', fn($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = Product::where('is_active', true)
            ->with([
                'category',
                'images' => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')->limit(1),
            ]);

        // ── Search filter ─────────────────────────────────
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // ── Category filter ───────────────────────────────
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // ── Featured / Trending filter ────────────────────
        if ($request->filled('filter')) {
            if ($request->filter === 'featured')  $query->where('is_featured', true);
            if ($request->filter === 'trending')  $query->where('is_trending', true);
        }

        // ── Sort ──────────────────────────────────────────
        match ($request->get('sort', 'default')) {
            'price_asc'  => $query->orderBy('starting_price'),
            'price_desc' => $query->orderByDesc('starting_price'),
            'name_asc'   => $query->orderBy('name'),
            'name_desc'  => $query->orderByDesc('name'),
            default      => $query->orderBy('sort_order')->orderBy('name'),
        };

        $products = $query->paginate(16)->appends($request->query());

        // Active category name (for display)
        $activeCategory = null;
        if ($request->filled('category') && $request->category !== 'all') {
            $activeCategory = $categories->firstWhere('slug', $request->category);
        }

        return view('product.listing', compact('products', 'categories', 'activeCategory'));
    }

    public function show($slug)
    {
        $product = Product::with([
            'category',
            'images',
            'paperSpec',
            'optionGroups.values',
            'quantityPrices' => fn($q) => $q->where('is_active', true)->orderBy('quantity'),
        ])->where('slug', $slug)
          ->where('is_active', true)
          ->firstOrFail();

        // Related products from same category
        $relatedProducts = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['images' => fn($q) => $q->orderByDesc('is_primary')->limit(1)])
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
