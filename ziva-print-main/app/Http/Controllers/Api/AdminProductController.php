<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'images'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate((int) $request->query('per_page', 25));

        $products->getCollection()->transform(fn (Product $product) => $this->productPayload($product));

        return response()->json([
            ...$products->toArray(),
            'categories' => $this->categoriesPayload(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedProduct($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['is_active'] = $validated['status'] === 'active';
        unset($validated['status']);

        $product = Product::create($validated);

        if ($request->hasFile('image')) {
            $result = $request->file('image')->storeOnCloudinary('products');
            $product->images()->create([
                'image_url' => $result->getSecurePath(),
                'cloudinary_public_id' => $result->getPublicId(),
                'is_primary' => true,
            ]);
        }

        return response()->json([
            'message' => 'Product created successfully.',
            'product' => $this->productPayload($product->load(['category', 'images'])),
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validatedProduct($request, $product);
        $validated['is_active'] = $validated['status'] === 'active';
        unset($validated['status']);

        if ($product->name !== $validated['name']) {
            $validated['slug'] = $this->uniqueSlug($validated['name'], $product->id);
        }

        $product->update($validated);

        if ($request->hasFile('image')) {
            $result = $request->file('image')->storeOnCloudinary('products');
            
            // If replacing, we might want to delete old primary image from cloudinary.
            $oldImage = $product->images()->where('is_primary', true)->first();
            if ($oldImage && $oldImage->cloudinary_public_id) {
                cloudinary()->destroy($oldImage->cloudinary_public_id);
                $oldImage->delete();
            }

            $product->images()->create([
                'image_url' => $result->getSecurePath(),
                'cloudinary_public_id' => $result->getPublicId(),
                'is_primary' => true,
            ]);
        }

        return response()->json([
            'message' => 'Product updated successfully.',
            'product' => $this->productPayload($product->fresh(['category', 'images'])),
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }

    public function toggleStatus(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return response()->json([
            'message' => 'Product status updated successfully.',
            'product' => $this->productPayload($product->fresh(['category', 'images'])),
        ]);
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'starting_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'requires_design_upload' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_trending' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function categoriesPayload()
    {
        return Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'is_active'])
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'is_active' => (bool) $category->is_active,
            ])
            ->values();
    }

    private function productPayload(Product $product): array
    {
        return [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'category' => $product->category?->name,
            'name' => $product->name,
            'slug' => $product->slug,
            'short_description' => $product->short_description,
            'description' => $product->description,
            'base_price' => (float) $product->base_price,
            'starting_price' => (float) $product->starting_price,
            'status' => $product->is_active ? 'active' : 'inactive',
            'is_active' => (bool) $product->is_active,
            'requires_design_upload' => (bool) $product->requires_design_upload,
            'is_featured' => (bool) $product->is_featured,
            'is_trending' => (bool) $product->is_trending,
            'sort_order' => $product->sort_order,
            'image_url' => $product->primary_image_url,
            'created_at' => optional($product->created_at)?->toDateTimeString(),
        ];
    }
}
