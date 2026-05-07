@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10 lg:py-12 pb-32 md:pb-14">

    {{-- ─── Flash Messages ──────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700 text-[13px] font-medium flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-[13px] font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ─── Mobile Header ───────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-5 md:hidden">
        <a href="javascript:history.back()" class="text-gray-900 hover:text-gray-600 transition p-2 -ml-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-[17px] font-bold text-gray-900 tracking-tight">Customize Orders</h1>
        <div class="w-9"></div>
    </div>

    {{-- ─── Desktop Header ──────────────────────────────────────────────── --}}
    <div class="mb-7 hidden md:block">
        <h1 class="text-3xl sm:text-[34px] font-extrabold text-gray-900 tracking-tight mb-2">Customize Orders</h1>
        <p class="text-gray-500 text-sm sm:text-base font-medium max-w-xl">Transform high-quality essentials into unique brand assets. Our intuitive editor handles the design while we ensure production perfection.</p>
    </div>

    {{-- ─── Search + Category Filters ──────────────────────────────────── --}}
    <div class="mb-8">

        {{-- Search Bar --}}
        <div class="relative mb-4 max-w-sm">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </span>
            <input type="text" id="productSearch" placeholder="Search by product type or material..."
                   onkeyup="filterCustomizeProducts()"
                   class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-[13px] text-gray-700 focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition placeholder-gray-400 shadow-sm">
        </div>

        {{-- Category Filter Pills --}}
        <div class="flex flex-wrap gap-2" id="categoryFilters">
            <button onclick="filterCategory('all', this)"
                    class="cat-btn active-cat px-4 py-1.5 rounded-full text-[12px] font-semibold transition bg-teal-500 text-white shadow-sm">
                All Products
            </button>
            @foreach($categories as $cat)
            <button onclick="filterCategory('{{ $cat->slug }}', this)"
                    class="cat-btn px-4 py-1.5 rounded-full text-[12px] font-semibold transition bg-white border border-gray-200 text-gray-600 hover:border-teal-400 hover:text-teal-600">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

    </div>

    {{-- ─── Main Two-Column Layout ──────────────────────────────────────── --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start">

        {{-- ── Left Column: Products Grid ────────────────────────────── --}}
        <div class="w-full lg:w-[68%]">

            {{-- Section Header --}}
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <h2 class="text-[15px] font-bold text-gray-900">Featured Products</h2>
                    <span class="text-[12px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full font-medium">{{ $products->count() }} items</span>
                </div>
                <div class="flex items-center gap-1.5 text-[12px] text-gray-500">
                    <span class="font-medium">Sort by:</span>
                    <select onchange="sortCustomizeProducts(this.value)"
                            class="border-0 bg-transparent text-[12px] font-semibold text-gray-700 focus:ring-0 outline-none cursor-pointer">
                        <option value="default">Featured</option>
                        <option value="price_asc">Price: Low–High</option>
                        <option value="price_desc">Price: High–Low</option>
                        <option value="name_asc">Name: A–Z</option>
                    </select>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 md:gap-5" id="customizeProductsGrid">

                @forelse($products as $product)
                <div class="customize-card bg-white border border-gray-100 rounded-2xl overflow-hidden flex flex-col shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
                     data-name="{{ strtolower($product->name) }}"
                     data-category="{{ $product->category?->slug }}"
                     data-price="{{ $product->starting_price ?? $product->base_price }}">

                    <div class="relative bg-gray-50 aspect-square overflow-hidden">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-14 h-14 text-gray-200" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Premium Quality Badge --}}
                        <span class="absolute top-2.5 left-2.5 bg-white/95 border border-gray-100 rounded-md text-[9px] font-bold px-2 py-0.5 text-gray-600 shadow-sm tracking-wide">
                            Premium Quality
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-3.5 flex-1 flex flex-col">
                        <h3 class="text-[13px] font-bold text-gray-900 mb-1 leading-snug">{{ $product->name }}</h3>
                        <p class="text-[11px] text-gray-500 leading-relaxed mb-3 line-clamp-2 flex-1">{{ $product->short_description ?? $product->description }}</p>

                        <div class="mt-auto">
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Starting From</p>
                            <p class="text-[15px] font-extrabold text-gray-900 mb-2.5">₹{{ number_format($product->starting_price ?? $product->base_price, 2) }}</p>

                            <a href="{{ route('product.show', $product->slug) }}"
                               class="w-full flex items-center justify-center gap-1.5 bg-teal-500 hover:bg-teal-600 text-white rounded-lg py-2 text-[12px] font-bold transition">
                                Customize
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                @empty
                <div class="col-span-full text-center py-16 text-gray-400">
                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                    </svg>
                    <p class="text-[13px] font-medium">No products available at the moment.</p>
                </div>
                @endforelse

            </div>

            {{-- Load More / Pagination --}}
            @if($products->count() > 0)
            <div class="mt-8 text-center">
                <p class="text-[12px] text-gray-400 mb-3">Viewing {{ $products->count() }} of {{ $totalProducts ?? $products->count() }} premium products</p>
                @if(isset($hasMoreProducts) && $hasMoreProducts)
                <button onclick="loadMoreProducts()"
                        class="border border-gray-200 text-gray-700 hover:border-teal-400 hover:text-teal-600 px-6 py-2.5 rounded-xl font-semibold text-[13px] transition">
                    Load More Products
                </button>
                @endif
            </div>
            @endif

        </div>

        {{-- ── Right Column: Sidebar ──────────────────────────────────── --}}
        <div class="w-full lg:w-[32%] hidden md:block">
            <div class="sticky top-24 space-y-4">

                {{-- Quick Pro Tips Card --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-teal-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                        <h3 class="text-[13px] font-bold text-gray-900 uppercase tracking-wide">Quick Pro Tips</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['icon' => 'file', 'tip' => 'Use vector PDF or AI files for the sharpest results.'],
                            ['icon' => 'crop', 'tip' => 'Maintain a 3mm bleed area on all design edges.'],
                            ['icon' => 'type', 'tip' => 'Convert all text to outlines before exporting.'],
                            ['icon' => 'image', 'tip' => 'Ensure images are at least 300 DPI for clarity.'],
                        ] as $item)
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-teal-50 text-teal-500 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <p class="text-[11px] text-gray-500 leading-relaxed">{{ $item['tip'] }}</p>
                        </div>
                        @endforeach
                    </div>
                    <a href="#"
                       class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-500 hover:text-teal-600 mt-4">
                        View full design guide
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                {{-- Need a Custom Size Card --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 text-center">
                    <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                        </svg>
                    </div>
                    <h3 class="text-[13px] font-bold text-gray-900 mb-1.5">Need a custom size?</h3>
                    <p class="text-[11px] text-gray-500 leading-relaxed mb-4">We handle bespoke dimensions for large projects.</p>
                    <a href="{{ route('corporate.index') }}"
                       class="w-full flex items-center justify-center border border-gray-200 text-gray-700 hover:border-teal-400 hover:text-teal-600 px-4 py-2.5 rounded-xl font-semibold text-[12px] transition">
                        Request Quote
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- ─── Why Choose Us Banner ─────────────────────────────────────────────── --}}
<div class="bg-gray-50 border-t border-gray-100 mt-8 md:mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">

            <div class="flex flex-col items-center gap-3">
                <span class="text-teal-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                    </svg>
                </span>
                <div>
                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">Premium Finishing</h4>
                    <p class="text-[12px] text-gray-500 leading-relaxed max-w-xs mx-auto">From soft-touch laminates to metallic foils, we offer top-tier finishes that set your brand apart.</p>
                </div>
            </div>

            <div class="flex flex-col items-center gap-3">
                <span class="text-teal-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                    </svg>
                </span>
                <div>
                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">Rapid Turnaround</h4>
                    <p class="text-[12px] text-gray-500 leading-relaxed max-w-xs mx-auto">Most customized orders ship within 3–5 business days without compromising on craftsmanship.</p>
                </div>
            </div>

            <div class="flex flex-col items-center gap-3">
                <span class="text-teal-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div>
                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">Expert Review</h4>
                    <p class="text-[12px] text-gray-500 leading-relaxed max-w-xs mx-auto">Every design is reviewed by our prepress specialists to ensure it meets our rigorous print standards.</p>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ─── Mobile Sticky Bottom Bar ────────────────────────────────────────── --}}
<div class="fixed bottom-16 left-0 right-0 bg-white border-t border-gray-100 px-4 py-3 md:hidden flex justify-between items-center z-50 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
    <div>
        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wide">Products</p>
        <p class="text-[15px] font-extrabold text-gray-900 leading-tight">{{ $products->count() }} Available</p>
    </div>
    <a href="#customizeProductsGrid"
       class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-xl font-bold text-[13px] shadow-sm transition">
        Browse All
    </a>
</div>

<script>
// ─── CATEGORY FILTER ──────────────────────────────────────────────────────
let activeCat = 'all';

function filterCategory(cat, btn) {
    activeCat = cat;
    document.querySelectorAll('.cat-btn').forEach(b => {
        b.classList.remove('bg-teal-500', 'text-white', 'active-cat', 'shadow-sm');
        b.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-600');
    });
    btn.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-600');
    btn.classList.add('bg-teal-500', 'text-white', 'active-cat', 'shadow-sm');
    filterCustomizeProducts();
}

// ─── SEARCH + FILTER ──────────────────────────────────────────────────────
function filterCustomizeProducts() {
    const query = (document.getElementById('productSearch').value || '').toLowerCase().trim();

    document.querySelectorAll('.customize-card').forEach(card => {
        const name     = (card.dataset.name     || '').toLowerCase();
        const category = (card.dataset.category || '').toLowerCase();

        const matchQ = !query || name.includes(query);
        const matchC = activeCat === 'all' || category === activeCat;

        card.style.display = (matchQ && matchC) ? '' : 'none';
    });
}

// ─── SORT ─────────────────────────────────────────────────────────────────
function sortCustomizeProducts(value) {
    const grid  = document.getElementById('customizeProductsGrid');
    const cards = Array.from(grid.querySelectorAll('.customize-card'));

    cards.sort((a, b) => {
        if (value === 'price_asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (value === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (value === 'name_asc')   return (a.dataset.name || '').localeCompare(b.dataset.name || '');
        return 0;
    });

    cards.forEach(c => grid.appendChild(c));
}

// ─── LOAD MORE (hook up to your AJAX endpoint) ────────────────────────────
function loadMoreProducts() {
    // TODO: implement AJAX pagination
    // fetch('/customize/products?page=2').then(...)
}
</script>

@endsection