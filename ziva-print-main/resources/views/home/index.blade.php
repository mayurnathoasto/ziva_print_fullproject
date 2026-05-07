@extends('layouts.app')

@section('content')

<div class="bg-gray-50">

    {{-- ============================================================ --}}
    {{-- HERO SECTION --}}
    {{-- ============================================================ --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-teal-50/60 to-gray-50">
        <div class="absolute -left-20 top-10 h-56 w-56 rounded-full bg-teal-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute right-0 top-0 h-full w-[22%] bg-teal-100/30 hidden lg:block rounded-bl-[80px]"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

            {{-- DESKTOP HERO --}}
            <div class="hidden md:block py-20 lg:py-28 max-w-3xl mx-auto text-center">

                {{-- Desktop Search Bar --}}
                <div class="mx-auto mb-10 max-w-2xl">
                    <form action="{{ route('products.index') }}" method="GET" class="flex items-center rounded-2xl bg-white shadow-md ring-1 ring-gray-100 overflow-hidden transition hover:shadow-lg">
                        <div class="flex items-center gap-2 pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q" placeholder="Search for business cards, flyers, and more..." 
                               class="flex-1 px-3 py-3.5 text-sm text-gray-700 outline-none placeholder-gray-400">
                        <button type="submit" class="bg-teal-400 hover:bg-teal-500 text-white px-6 py-3.5 text-sm font-bold transition-colors">
                            Search
                        </button>
                        <div class="hidden sm:flex items-center gap-2 border-l border-gray-100 px-4 py-3.5 text-sm text-gray-600 bg-gray-50/80">
                            <span class="inline-block h-2 w-2 rounded-full bg-teal-400 animate-pulse"></span>
                            Karol Bagh, ND
                        </div>
                    </form>
                </div>

                <h1 class="text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-[1.15]">
                    Premium Printing for<br>
                    <span class="text-teal-400">Your Business</span>
                </h1>

                <p class="mt-4 text-base lg:text-lg text-gray-500 max-w-xl mx-auto leading-relaxed">
                    High-quality marketing materials, stationery, and apparel delivered to your door step.
                </p>
            </div>

            {{-- MOBILE HERO --}}
            <div class="md:hidden py-8 max-w-3xl mx-auto text-center">
                <h1 class="text-[30px] font-extrabold tracking-tight text-gray-900 leading-[1.2]">
                    Premium Printing for<br>
                    <span class="text-teal-400">Your Business</span>
                </h1>

                <p class="mt-3 text-[13px] text-gray-500 max-w-xs mx-auto leading-relaxed px-4">
                    Fast turnaround, high-quality prints, and custom designs tailored to your brand.
                </p>

                <div class="mt-5">
                    <a href="#" class="inline-flex items-center justify-center px-10 py-3 rounded-full bg-teal-400 hover:bg-teal-500 text-white font-semibold text-sm transition-colors shadow-sm">
                        Get Started
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- CATEGORIES --}}
    {{-- ============================================================ --}}
    <section class="py-10 md:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8 md:mb-10">
                <h2 class="text-lg md:text-2xl font-bold text-gray-900">
                    <span class="hidden md:inline">Explore all categories</span>
                    <span class="md:hidden">Categories</span>
                </h2>
                <a href="{{ route('categories.index') }}" class="md:hidden text-[13px] font-semibold text-teal-400 hover:text-teal-500 transition-colors">
                    View All
                </a>
            </div>

            {{-- Mobile: horizontal scroll | Desktop: evenly spaced --}}
            <div class="flex overflow-x-auto md:overflow-visible pb-3 -mx-4 px-4 sm:mx-0 sm:px-0 gap-5 md:gap-0 justify-start md:justify-between snap-x hide-scrollbar">
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="group text-center cursor-pointer shrink-0 snap-start block">

                        @php
                            $catName = $category->name;
                            $catImgSrc = null;

                            $catFirstProductImage = $category->products->first()?->primary_image_url;
                            if ($category->image_url) {
                                $catImgSrc = $category->image_url;
                            } elseif ($catFirstProductImage) {
                                $catImgSrc = $catFirstProductImage;
                            }
                        @endphp

                        {{-- Desktop: Large circle with real image --}}
                        <div class="hidden md:flex mx-auto h-[104px] w-[104px] rounded-full bg-gray-50/80 items-center justify-center overflow-hidden transition-transform duration-200 group-hover:scale-105">
                            @if($catImgSrc)
                                <img src="{{ $catImgSrc }}" alt="{{ $catName }}" class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>

                        {{-- Mobile: Small rounded tab icon --}}
                        <div class="md:hidden flex flex-col items-center">
                            <div class="h-12 w-12 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center overflow-hidden group-hover:border-teal-300 transition-all">
                                @if($catImgSrc)
                                    <img src="{{ $catImgSrc }}" alt="{{ $catName }}" class="w-full h-full object-cover">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                @endif
                            </div>
                        </div>

                        <p class="mt-3 text-[11px] md:text-[13px] font-medium text-gray-800 leading-tight group-hover:text-teal-600 transition-colors max-w-[72px] md:max-w-[100px] mx-auto">
                            {{ $catName }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
        <style>
            .hide-scrollbar::-webkit-scrollbar { display: none; }
            .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </section>

    {{-- ============================================================ --}}
    {{-- MOST POPULAR PRODUCTS --}}
    {{-- ============================================================ --}}
    <section class="py-10 md:py-14 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-6 md:mb-8">
                <h2 class="text-xl md:text-2xl font-semibold text-gray-900 flex items-center gap-2">
                    Most Popular Products
                    <span class="md:hidden inline-block h-2.5 w-2.5 rounded-full bg-teal-400"></span>
                </h2>
                <a href="{{ route('products.index') }}" class="hidden md:inline-flex items-center gap-1 text-sm font-medium text-teal-500 hover:text-teal-600 transition-colors">
                    View All
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            {{-- Mobile: 2-column | Desktop: 4-column --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">
                @foreach($popularProducts as $product)
                    <a href="{{ route('product.show', $product->slug) }}"
                        class="group block bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

                        {{-- Product Image Area --}}
                        <div class="relative h-36 md:h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
                            @if($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @endif
                            {{-- "New" Badge (top-right) --}}
                            <span class="absolute top-2 right-2 rounded-full bg-teal-500 px-2 py-0.5 text-[9px] md:text-[10px] font-bold text-white shadow-sm">
                                New
                            </span>
                        </div>

                        <div class="p-3 md:p-4">
                            <h3 class="text-xs md:text-sm font-semibold text-gray-900 mb-1 group-hover:text-teal-600 transition-colors leading-snug">
                                {{ $product->name }}
                            </h3>
                            <p class="text-[11px] md:text-xs text-gray-400 mb-2.5 font-medium">
                                Starting from <span class="text-teal-500 font-semibold">₹{{ $product->starting_price }}</span>
                            </p>
                            <button class="w-full rounded-xl border border-gray-200 bg-white py-1.5 md:py-2 text-[11px] md:text-xs font-medium text-gray-600 hover:border-teal-300 hover:text-teal-600 hover:bg-teal-50 transition-all flex items-center justify-center gap-1">
                                Customize
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- PROMO BANNERS - DESKTOP (full color with badge & CTA) --}}
    {{-- ============================================================ --}}
    <section class="hidden md:block py-10 md:py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-5">

                {{-- Banner 1: Eco-Friendly Packaging --}}
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-purple-200/80 via-purple-100 to-purple-50 min-h-[180px] flex items-center">
                    <div class="p-7 md:p-8 flex-1">
                        <span class="inline-flex w-fit rounded-full bg-purple-500 px-3 py-1 text-[11px] font-bold text-white mb-3 uppercase tracking-wide">
                            New Arrivals
                        </span>
                        <h3 class="text-xl md:text-2xl font-bold text-purple-900 mb-2">
                            Eco-Friendly Packaging
                        </h3>
                        <p class="text-purple-700/80 mb-5 text-sm max-w-[200px]">
                            Sustainable solutions for the conscious brand.
                        </p>
                        <button class="rounded-lg bg-purple-600 hover:bg-purple-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors shadow-sm">
                            Shop Now →
                        </button>
                    </div>
                    <div class="flex items-end justify-end h-full min-w-[140px] overflow-hidden">
                        <div class="w-32 h-32 mb-4 mr-4 rounded-2xl bg-white/40 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Banner 2: Bulk Order Discount --}}
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-amber-200/80 via-amber-100 to-yellow-50 min-h-[180px] flex items-center">
                    <div class="p-7 md:p-8 flex-1">
                        <span class="inline-flex w-fit rounded-full bg-amber-500 px-3 py-1 text-[11px] font-bold text-white mb-3 uppercase tracking-wide">
                            Save Big
                        </span>
                        <h3 class="text-xl md:text-2xl font-bold text-amber-900 mb-2">
                            Bulk Order Discount
                        </h3>
                        <p class="text-amber-800/80 mb-5 text-sm max-w-[200px]">
                            Get 25% off on all orders of 500+ units.
                        </p>
                        <a href="{{ route('bulk-orders.index') }}" class="inline-flex rounded-lg bg-amber-500 hover:bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors shadow-sm">
                            Claim Discount →
                        </a>
                    </div>
                    <div class="flex items-end justify-end h-full min-w-[140px] overflow-hidden">
                        <div class="w-32 h-32 mb-4 mr-4 rounded-2xl bg-white/40 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- PROMO BANNERS - MOBILE (flat cards stacked vertically) --}}
    {{-- ============================================================ --}}
    <section class="md:hidden py-4 bg-white px-4 space-y-3">

        {{-- Mobile Banner 1: Eco-Friendly --}}
        <div class="rounded-2xl bg-gradient-to-r from-green-50 to-teal-50 border border-green-100 flex items-center px-5 py-5 gap-4">
            <div class="flex-1">
                <h3 class="text-[15px] font-bold text-gray-800 mb-1">Eco-Friendly Printing</h3>
                <p class="text-gray-500 text-xs mb-3 leading-relaxed max-w-[180px]">
                    Sustainable paper and soy-based inks for a greener future.
                </p>
                <a href="#" class="text-[11px] font-bold text-teal-600 uppercase tracking-widest flex items-center gap-1 hover:text-teal-700">
                    EXPLORE NOW
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
            <div class="shrink-0 h-12 w-12 rounded-full bg-teal-100/60 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        {{-- Mobile Banner 2: Bulk Orders --}}
        <div class="rounded-2xl bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-100 flex items-center px-5 py-5 gap-4">
            <div class="flex-1">
                <h3 class="text-[15px] font-bold text-gray-800 mb-1">Bulk Orders Discount</h3>
                <p class="text-gray-500 text-xs mb-3 leading-relaxed max-w-[180px]">
                    Save up to 35% on orders over 500 units. Best for corporate needs.
                </p>
                <a href="{{ route('bulk-orders.index') }}" class="text-[11px] font-bold text-amber-600 uppercase tracking-widest flex items-center gap-1 hover:text-amber-700">
                    EXPLORE NOW
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
            <div class="shrink-0 h-12 w-12 rounded-full bg-amber-100/60 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>

    </section>

    {{-- ============================================================ --}}
    {{-- TRENDING THIS WEEK (Desktop only) --}}
    {{-- ============================================================ --}}
    <section class="hidden md:block py-12 md:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl md:text-2xl font-semibold text-gray-900">Trending This Week</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-5">
                @foreach($trendingProducts as $product)
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <div class="relative h-36 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
                            @if($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            @endif
                            <span class="absolute left-2.5 top-2.5 rounded-full bg-fuchsia-500 px-2.5 py-0.5 text-[10px] font-semibold text-white shadow-sm">
                                Trending
                            </span>
                        </div>
                        <div class="p-3.5">
                            <h3 class="text-xs md:text-sm font-semibold text-gray-900 leading-snug mb-1 group-hover:text-teal-600 transition-colors">
                                {{ $product->name ?? $product['name'] }}
                            </h3>
                            <p class="text-[11px] md:text-xs text-gray-400 font-medium">
                                Starting ₹{{ $product->starting_price ?? $product['price'] }}
                            </p>
                            <button class="mt-3 w-full rounded-xl border border-gray-200 bg-white py-2 text-xs font-medium text-gray-600 hover:border-teal-300 hover:text-teal-600 hover:bg-teal-50 transition-all">
                                Customize
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================ --}}
    {{-- TRUST SECTION (Desktop only) --}}
    {{-- ============================================================ --}}
    <section class="hidden md:block py-14 md:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-8 text-center">

                <div class="group flex flex-col items-center">
                    <div class="mb-5 h-16 w-16 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center transition-all group-hover:bg-teal-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Premium Quality</h4>
                    <p class="text-sm text-gray-500 max-w-[220px] mx-auto leading-relaxed">
                        Sharp prints, durable materials, and professional finishes every single time.
                    </p>
                </div>

                <div class="group flex flex-col items-center">
                    <div class="mb-5 h-16 w-16 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center transition-all group-hover:bg-teal-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">Fast Delivery</h4>
                    <p class="text-sm text-gray-500 max-w-[220px] mx-auto leading-relaxed">
                        Most orders are printed and shipped quickly so you never miss a deadline.
                    </p>
                </div>

                <div class="group flex flex-col items-center">
                    <div class="mb-5 h-16 w-16 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center transition-all group-hover:bg-teal-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h4 class="text-base font-semibold text-gray-900 mb-2">24/7 Support</h4>
                    <p class="text-sm text-gray-500 max-w-[220px] mx-auto leading-relaxed">
                        Our support team is available around the clock to help with designs or orders.
                    </p>
                </div>

            </div>
        </div>
    </section>

</div>


@endsection
