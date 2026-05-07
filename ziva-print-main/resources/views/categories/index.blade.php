@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header --}}
        <div class="mb-8 md:mb-10 text-center md:text-left">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">All Categories</h1>
            <p class="mt-3 text-gray-500 text-sm md:text-base max-w-2xl">Browse our complete collection of printing and design categories tailored perfectly to your business needs.</p>
        </div>

        {{-- Categories Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
            @foreach($categories as $category)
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

                <a href="{{ route('category.show', $category->slug) }}" class="group bg-white rounded-2xl p-4 md:p-6 shadow-sm border border-gray-100 flex flex-col items-center text-center transition-all hover:shadow-md hover:border-teal-200 hover:-translate-y-1">
                    
                    <div class="h-20 w-20 md:h-24 md:w-24 rounded-full bg-gray-50 flex items-center justify-center overflow-hidden mb-4 group-hover:scale-105 transition-transform duration-300">
                        @if($catImgSrc)
                            <img src="{{ $catImgSrc }}" alt="{{ $catName }}" class="w-full h-full object-cover">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-teal-400 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        @endif
                    </div>
                    
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 group-hover:text-teal-600 transition-colors">{{ $catName }}</h3>
                    @if($category->products_count)
                        <span class="mt-1 text-xs text-gray-400">{{ $category->products_count }} Products</span>
                    @endif
                </a>
            @endforeach
        </div>

    </div>
</div>

@endsection
