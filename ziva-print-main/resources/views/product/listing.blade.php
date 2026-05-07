@extends('layouts.app')

@section('title', isset($activeCategory) ? $activeCategory->name . ' — Products' : 'All Products')

@section('content')

<div class="bg-gray-50 min-h-screen">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 pb-32 md:pb-14">

    {{-- ─── Page Header ─────────────────────────────────────────────────── --}}
    <div class="mb-7 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                {{ $activeCategory ? $activeCategory->name : 'All Products' }}
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                {{ $products->total() }} product{{ $products->total() !== 1 ? 's' : '' }} found
                @if(request('q')) — for "<strong>{{ request('q') }}</strong>" @endif
            </p>
        </div>
        <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/>
            </svg>
            Browse Categories
        </a>
    </div>

    {{-- ─── Filters Bar ─────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('products.index') }}" id="filterForm">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-4 py-3 mb-6 flex flex-wrap gap-3 items-center">

            {{-- Search --}}
            <div class="relative min-w-[200px] flex-1 max-w-xs">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Search products..."
                       class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-10 pr-4 py-2 text-[13px] focus:bg-white focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition placeholder-gray-400">
            </div>

            {{-- Category dropdown --}}
            <select name="category" onchange="document.getElementById('filterForm').submit()"
                    class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-[13px] font-medium text-gray-700 focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition cursor-pointer">
                <option value="all" {{ !request('category') || request('category') === 'all' ? 'selected' : '' }}>All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>

            {{-- Featured/Trending filter --}}
            <select name="filter" onchange="document.getElementById('filterForm').submit()"
                    class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-[13px] font-medium text-gray-700 focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition cursor-pointer">
                <option value="" {{ !request('filter') ? 'selected' : '' }}>All Items</option>
                <option value="featured" {{ request('filter') === 'featured' ? 'selected' : '' }}>Featured</option>
                <option value="trending" {{ request('filter') === 'trending' ? 'selected' : '' }}>Trending</option>
            </select>

            {{-- Sort --}}
            <select name="sort" onchange="document.getElementById('filterForm').submit()"
                    class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-[13px] font-medium text-gray-700 focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition cursor-pointer">
                <option value="default"    {{ request('sort', 'default') === 'default'    ? 'selected' : '' }}>Sort: Featured</option>
                <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Price: Low–High</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High–Low</option>
                <option value="name_asc"   {{ request('sort') === 'name_asc'   ? 'selected' : '' }}>Name: A–Z</option>
                <option value="name_desc"  {{ request('sort') === 'name_desc'  ? 'selected' : '' }}>Name: Z–A</option>
            </select>

            {{-- Search Submit (mobile) --}}
            <button type="submit"
                    class="bg-teal-500 hover:bg-teal-600 text-white px-5 py-2 rounded-xl text-[13px] font-semibold transition">
                Search
            </button>

            {{-- Clear filters --}}
            @if(request()->hasAny(['q', 'category', 'filter', 'sort']))
            <a href="{{ route('products.index') }}"
               class="text-[13px] text-gray-400 hover:text-red-500 font-semibold transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Clear
            </a>
            @endif

        </div>

        {{-- ─── Category Pills (quick filter) ──────────────────────────────── --}}
        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => 'all'])) }}"
               class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold border transition {{ !request('category') || request('category') === 'all' ? 'bg-teal-500 text-white border-teal-500 shadow-sm' : 'bg-white border-gray-200 text-gray-600 hover:border-teal-400 hover:text-teal-600' }}">
                All
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}"
               class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold border transition {{ request('category') === $cat->slug ? 'bg-teal-500 text-white border-teal-500 shadow-sm' : 'bg-white border-gray-200 text-gray-600 hover:border-teal-400 hover:text-teal-600' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>

    </form>

    {{-- ─── Products Grid ───────────────────────────────────────────────── --}}
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="text-[15px] font-bold text-gray-900 mb-1">No products found</h3>
            <p class="text-gray-400 text-[13px]">Try adjusting your search or filters.</p>
            <a href="{{ route('products.index') }}" class="inline-flex mt-4 items-center gap-1.5 text-teal-600 font-semibold text-[13px] hover:underline">
                View all products
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
            @foreach($products as $product)
            <a href="{{ route('product.show', $product->slug) }}"
               class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

                {{-- Image --}}
                <div class="relative aspect-[4/3] bg-gray-50 overflow-hidden border-b border-gray-100">
                    @if($product->primary_image_url)
                        <img src="{{ $product->primary_image_url }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-200">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                            </svg>
                        </div>
                    @endif

                    @if($product->is_featured)
                        <span class="absolute top-2.5 left-2.5 bg-white/95 border border-gray-100 text-[9px] font-bold text-gray-700 px-2 py-0.5 rounded-md shadow-sm tracking-wide uppercase">
                            Featured
                        </span>
                    @endif
                    @if($product->is_trending)
                        <span class="absolute top-2.5 right-2.5 bg-orange-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-md shadow-sm tracking-wide uppercase">
                            Trending
                        </span>
                    @endif
                </div>

                {{-- Body --}}
                <div class="p-3.5 flex flex-col flex-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-teal-500 mb-1">
                        {{ $product->category?->name }}
                    </p>
                    <h3 class="text-[13px] font-bold text-gray-900 leading-snug line-clamp-2 group-hover:text-teal-600 transition-colors flex-1">
                        {{ $product->name }}
                    </h3>
                    <div class="mt-3 pt-2.5 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-[10px] text-gray-400">Starting at</span>
                        <span class="text-[14px] font-extrabold text-teal-600">
                            ₹{{ number_format((float)($product->starting_price ?? $product->base_price), 0) }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div class="mt-10">
            {{ $products->links() }}
        </div>
        @endif
    @endif

</div>
</div>

@endsection
