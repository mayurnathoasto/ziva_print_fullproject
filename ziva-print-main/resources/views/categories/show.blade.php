@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <nav class="flex mb-6 text-sm text-gray-500 font-medium whitespace-nowrap overflow-x-auto hide-scrollbar">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-teal-600 transition-colors">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        <a href="{{ route('categories.index') }}" class="hover:text-teal-600 transition-colors">Categories</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        <span class="text-gray-900 border-b border-gray-900">{{ $category->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        {{-- Category Header --}}
        <div class="mb-8 md:mb-12 bg-white rounded-3xl p-6 md:p-10 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6 md:gap-10">
            @php
                $catImgSrc = null;
                $catFirstProductImage = $category->products->first()?->primary_image_url;
                if ($category->image_url) {
                    $catImgSrc = $category->image_url;
                } elseif ($catFirstProductImage) {
                    $catImgSrc = $catFirstProductImage;
                }
            @endphp

            @if($catImgSrc)
                <div class="w-24 h-24 md:w-32 md:h-32 shrink-0 rounded-full bg-gray-50 flex items-center justify-center overflow-hidden border-4 border-teal-50">
                    <img src="{{ $catImgSrc }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                </div>
            @endif
            
            <div class="text-center md:text-left flex-1">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="mt-3 text-gray-500 text-sm md:text-base leading-relaxed">{{ $category->description }}</p>
                @endif
            </div>
        </div>

        {{-- Subcategories pills (Optional) --}}
        @if($subcategories->isNotEmpty())
            <div class="mb-8">
                <h3 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wider">Subcategories</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($subcategories as $sub)
                        <a href="{{ route('category.show', $sub->slug) }}" class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-gray-200 text-sm font-medium text-gray-700 hover:bg-teal-50 hover:text-teal-600 hover:border-teal-200 transition-colors shadow-sm">
                            {{ $sub->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Products Header + Search/Sort --}}
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-3">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 flex-1">Products <span class="text-gray-400 font-normal text-[15px]">({{ $products->total() }})</span></h2>

            <form method="GET" action="{{ route('category.show', $category->slug) }}" class="flex items-center gap-2">
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..."
                           class="pl-9 pr-3 py-2 border border-gray-200 rounded-xl bg-gray-50 text-[12px] focus:ring-2 focus:ring-teal-400 focus:border-transparent outline-none transition w-36 md:w-48">
                </div>
                <select name="sort" onchange="this.form.submit()"
                        class="border border-gray-200 rounded-xl bg-gray-50 px-3 py-2 text-[12px] font-medium text-gray-700 outline-none focus:ring-2 focus:ring-teal-400 cursor-pointer">
                    <option value="default"    {{ request('sort','default')==='default'   ?'selected':'' }}>Featured</option>
                    <option value="price_asc"  {{ request('sort')==='price_asc'  ?'selected':'' }}>Price: Low–High</option>
                    <option value="price_desc" {{ request('sort')==='price_desc' ?'selected':'' }}>Price: High–Low</option>
                    <option value="name_asc"   {{ request('sort')==='name_asc'   ?'selected':'' }}>Name: A–Z</option>
                </select>
                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-xl text-[12px] font-semibold transition">Go</button>
            </form>
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-3xl p-10 text-center shadow-sm border border-gray-100 flex flex-col items-center justify-center py-20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3 class="text-lg font-bold text-gray-900 mb-1">No products found</h3>
                <p class="text-gray-500 text-sm">Try adjusting your search or browse other categories.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
                @foreach($products as $product)
                    <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col transition-all hover:shadow-lg hover:-translate-y-0.5">
                        {{-- Image --}}
                        <div class="relative aspect-[4/3] bg-gray-50 overflow-hidden border-b border-gray-100">
                            @if($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-200">
                                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                                </div>
                            @endif
                            @if($product->is_featured)
                                <span class="absolute top-2.5 left-2.5 bg-white/95 border border-gray-100 text-[9px] font-bold text-gray-700 px-2 py-0.5 rounded-md shadow-sm tracking-wide uppercase">Featured</span>
                            @endif
                            @if($product->is_trending)
                                <span class="absolute top-2.5 right-2.5 bg-orange-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-md shadow-sm tracking-wide uppercase">Trending</span>
                            @endif
                        </div>

                        {{-- Content --}}
                        <div class="p-3.5 flex flex-col flex-1">
                            <h3 class="text-[13px] font-bold text-gray-900 line-clamp-2 leading-snug group-hover:text-teal-600 transition-colors flex-1">
                                {{ $product->name }}
                            </h3>
                            <div class="mt-3 pt-2.5 border-t border-gray-50 flex items-center justify-between">
                                <span class="text-[10px] text-gray-400">Starting at</span>
                                <span class="text-[14px] font-extrabold text-teal-600">₹{{ number_format((float)($product->starting_price ?? $product->base_price), 0) }}</span>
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
