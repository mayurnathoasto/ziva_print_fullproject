<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    /**
     * Display a listing of all active categories.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->withCount(['products' => function ($q) {
                $q->where('is_active', true);
            }])
            ->with(['products' => function($q) {
                $q->where('is_active', true)
                  ->orderBy('sort_order')
                  ->limit(1)
                  ->with(['images' => function($qi) {
                      $qi->orderByDesc('is_primary')->orderBy('sort_order')->limit(1);
                  }]);
            }])
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display the specified category and its products.
     */
    public function show(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $subcategories = collect();
        if (Schema::hasColumn('categories', 'parent_id')) {
            $subcategories = Category::where('parent_id', $category->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $query = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['images' => fn($q) => $q->orderByDesc('is_primary')->orderBy('sort_order'), 'category']);

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Sort
        match ($request->get('sort', 'default')) {
            'price_asc'  => $query->orderBy('starting_price'),
            'price_desc' => $query->orderByDesc('starting_price'),
            'name_asc'   => $query->orderBy('name'),
            'name_desc'  => $query->orderByDesc('name'),
            default      => $query->orderBy('sort_order'),
        };

        $products = $query->paginate(16)->appends($request->query());

        return view('categories.show', compact('category', 'subcategories', 'products'));
    }
}
