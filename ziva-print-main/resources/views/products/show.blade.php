@extends('layouts.app')

@section('content')
<div class="bg-[#fafafa] min-h-screen pb-24 md:pb-10 font-sans">
    
    {{-- Breadcrumbs (Desktop only) --}}
    <div class="hidden md:block max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex text-[11px] text-gray-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Home</a>
            <span class="mx-2">›</span>
            <a href="#" class="hover:text-teal-600 transition">{{ $product->category->name ?? 'Business Essentials' }}</a>
            <span class="mx-2">›</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </nav>
    </div>

    {{-- Main Product Area --}}
    <div class="max-w-[1200px] mx-auto bg-white md:mt-2 md:rounded-2xl md:shadow-sm overflow-hidden border-b md:border border-gray-100">
        @php
            $productImageUrls = $product->images
                ->map(fn ($image) => $image->image_url ? (str_starts_with($image->image_url, 'http') ? $image->image_url : asset('storage/' . $image->image_url)) : null)
                ->filter()
                ->values();

            if ($productImageUrls->isEmpty() && $product->primary_image_url) {
                $productImageUrls = collect([$product->primary_image_url]);
            }
        @endphp

        <div class="grid md:grid-cols-[55%_45%] lg:grid-cols-[60%_40%]">
            
            {{-- LEFT: IMAGES & BADGES --}}
            <div class="relative bg-[#f8f9fa] md:border-r border-gray-100 p-0 md:p-6 lg:p-8 flex flex-col h-full">
                
                {{-- Mobile BACK & BESTSELLER Header --}}
                <div class="md:hidden absolute top-0 left-0 right-0 z-10 flex justify-between items-center p-4">
                    <button onclick="history.back()" class="h-8 w-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <button class="h-8 w-8 rounded-full bg-white/80 backdrop-blur shadow-sm flex items-center justify-center text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6.632l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" /></svg>
                    </button>
                </div>
                
                {{-- Mobile Bestseller Badge --}}
                <div class="md:hidden absolute top-4 left-4 z-10">
                    <span class="bg-[#00e5ff] text-black font-bold text-[10px] tracking-wider px-3 py-1 rounded-sm uppercase">BESTSELLER</span>
                </div>

                {{-- Main Image Area --}}
                <div class="relative aspect-[4/3] md:aspect-square lg:aspect-[4/3] w-full bg-gray-200 overflow-hidden md:rounded-xl">
                    @if($productImageUrls->isNotEmpty())
                        <img src="{{ $productImageUrls->first() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                            <span class="text-sm">Image Placeholder</span>
                        </div>
                    @endif
                    
                    {{-- Mobile Dots --}}
                    <div class="md:hidden absolute bottom-3 left-0 right-0 flex justify-center gap-1.5">
                        <span class="h-1 w-5 rounded-full bg-[#00e5ff]"></span>
                        <span class="h-1 w-1.5 rounded-full bg-white/60"></span>
                        <span class="h-1 w-1.5 rounded-full bg-white/60"></span>
                    </div>
                </div>

                {{-- Desktop Thumbnails --}}
                <div class="hidden md:grid grid-cols-4 gap-3 mt-4">
                    @for($i = 0; $i < 4; $i++)
                        @php $imgSrc = $productImageUrls[$i] ?? null; @endphp
                        <div class="aspect-square rounded-lg overflow-hidden border-2 cursor-pointer transition-all {{ $i === 0 ? 'border-orange-400' : 'border-transparent hover:border-gray-200' }} bg-gray-200">
                            @if($imgSrc)
                                <img src="{{ $imgSrc }}" class="w-full h-full object-cover" alt="Thumbnail {{ $i+1 }}">
                            @endif
                        </div>
                    @endfor
                </div>

                {{-- Desktop Features --}}
                <div class="hidden md:grid grid-cols-2 gap-4 mt-8 pt-8 border-t border-gray-200/60">
                    <div class="flex items-start gap-3">
                        <div class="h-10 w-10 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] font-bold text-gray-900 uppercase tracking-wide">FAST TURNAROUND</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">Ships within 24-48 hours</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="h-10 w-10 rounded-full bg-teal-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] font-bold text-gray-900 uppercase tracking-wide">FREE TEMPLATES</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">1000+ professional designs</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: PRODUCT CONFIGURATION --}}
            <div class="p-5 md:p-8 lg:p-10 flex flex-col h-full bg-white relative">
                
                {{-- Desktop Bestseller & Title --}}
                <div class="mb-5 md:mb-6">
                    <span class="hidden md:inline-block border border-[#00e5ff] text-teal-600 font-bold text-[9px] tracking-wider px-2 py-0.5 rounded-sm uppercase mb-3">Best Seller</span>
                    
                    {{-- Mobile Review Stars & Headers --}}
                    <div class="md:hidden flex items-center gap-1.5 mb-2 mt-1">
                        <div class="flex text-orange-400">
                            @for($i=0; $i<5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            @endfor
                        </div>
                        <span class="text-[11px] text-gray-500">(482 reviews)</span>
                    </div>

                    <h1 class="text-2xl md:text-[28px] lg:text-[32px] font-bold text-gray-900 leading-tight mb-2 md:mb-3">
                        {{ $product->name }}
                    </h1>

                    {{-- Desktop Review & Starting Price --}}
                    <div class="hidden md:flex items-center justify-between pb-4 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="flex text-orange-400">
                                @for($i=0; $i<5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                @endfor
                            </div>
                            <span class="text-xs font-bold text-gray-700">4.8</span>
                            <a href="#" class="text-xs text-gray-500 underline decoration-gray-300 underline-offset-2">1,204 Reviews</a>
                        </div>
                        <div class="text-[11px] font-semibold text-gray-900">
                            Starting at ₹{{ number_format($product->starting_price ?? 250, 0) }}
                        </div>
                    </div>

                    {{-- Mobile Pricing --}}
                    <div class="md:hidden flex items-end gap-2 mb-4">
                        <span class="text-2xl font-bold text-[#44e5cc]">₹<span id="mobileBasePrice">--</span></span>
                        <span class="text-sm text-gray-400 line-through mb-1">₹<span id="mobileCrossPrice">--</span></span>
                        <span class="border border-gray-200 text-gray-500 text-[9px] font-bold px-2 py-0.5 rounded-full ml-auto mb-1">SAVE 30%</span>
                    </div>
                </div>

                {{-- Status Alerts --}}
                @if(session('success'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('cart.store') }}" enctype="multipart/form-data" id="productConfigForm" class="flex-1 flex flex-col">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex-1 space-y-5 md:space-y-6">
                        
                        {{-- DYNAMIC OPTION GROUPS (Shape, Finish, Paper, etc) --}}
                        @foreach($product->optionGroups as $group)
                            <div class="option-group" data-group-id="{{ $group->id }}">
                                
                                <div class="flex items-center justify-between mb-2.5">
                                    <label class="text-[10px] md:text-[11px] font-bold text-gray-800 uppercase tracking-widest flex items-center gap-1.5">
                                        {{ str_replace('Select ', '', $group->name) }}
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-400 cursor-help" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </label>
                                    @if($loop->first && preg_match('/size|shape/i', $group->name))
                                        <a href="#" class="text-[10px] md:text-[11px] font-medium text-[#44e5cc] flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>
                                            Size Guide
                                        </a>
                                    @endif
                                </div>

                                {{-- If group requires dropdown style (like Finish on Desktop) --}}
                                @if(count($group->values) > 4 && false) {{-- Disabled dropdown for now, buttons look better --}}
                                    <div class="relative">
                                        <select class="w-full appearance-none bg-white border border-gray-200 text-gray-700 py-2.5 px-4 pr-8 rounded-lg text-xs font-medium focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500">
                                            @foreach($group->values as $value)
                                                <option value="{{ $value->id }}">{{ $value->label }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                        </div>
                                    </div>
                                @else
                                    {{-- Buttons Style --}}
                                    <div class="flex flex-wrap gap-2 md:gap-3">
                                        @foreach($group->values as $value)
                                            <button
                                                type="button"
                                                class="option-btn flex-1 md:flex-none border border-gray-200 px-3 py-2 md:px-5 md:py-2.5 rounded-lg text-[11px] md:text-xs font-semibold transition-all flex items-center justify-center gap-2 whitespace-nowrap
                                                    {{ $value->is_default ? 'bg-[#4cebc8] text-teal-900 border-[#4cebc8] shadow-sm' : 'bg-white text-gray-700 hover:border-teal-300' }}"
                                                data-group-id="{{ $group->id }}"
                                                data-value-id="{{ $value->id }}"
                                                data-price="{{ (float) $value->price_modifier }}"
                                                data-default="{{ $value->is_default ? '1' : '0' }}"
                                            >
                                                {{-- Optional Icons based on keyword --}}
                                                @if($value->is_default)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 hidden md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                @elseif(preg_match('/square|rounded|standard/i', $value->label))
                                                    <div class="w-3 h-3 border-2 border-current rounded-sm opacity-50 {{ preg_match('/rounded/i', $value->label) ? '!rounded-full' : '' }}"></div>
                                                @endif
                                                
                                                {{ $value->label }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <input type="hidden" name="selected_options[{{ $group->id }}]" class="selected-option-input" data-group-id="{{ $group->id }}" value="">
                            </div>
                        @endforeach

                        {{-- Desktop Quantity Selection --}}
                        <div class="hidden md:block">
                            <label class="text-[11px] font-bold text-gray-800 uppercase tracking-widest flex items-center gap-1.5 mb-2.5">
                                Quantity
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-400 cursor-help" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </label>
                            
                            <div class="grid grid-cols-3 gap-3">
                                @php
                                    $displayQuantities = $product->quantityPrices->count() > 0 
                                        ? $product->quantityPrices 
                                        : collect([100, 200, 500, 1000, 2000, 5000])
                                            ->filter(fn($q) => $q >= ($product->moq ?? 1))
                                            ->map(fn($q) => (object)['quantity' => $q, 'price' => 0]);
                                @endphp

                                @foreach($displayQuantities as $price)
                                    <button type="button" class="quantity-btn border {{ $loop->first ? 'border-[#4cebc8] bg-teal-50/30' : 'border-gray-200 hover:border-teal-300' }} rounded-lg py-3 flex flex-col items-center justify-center transition" data-qty="{{ $price->quantity }}" data-price="{{ (float) $price->price }}">
                                        <span class="text-sm font-bold text-gray-900">{{ $price->quantity }}</span>
                                        <span class="text-[10px] text-gray-500 uppercase tracking-wide">Units</span>
                                    </button>
                                @endforeach
                            </div>

                            {{-- Hidden select for compatibility with JS --}}
                            <select id="quantitySelect" name="quantity" class="hidden">
                                @foreach($displayQuantities as $price)
                                    <option value="{{ $price->quantity }}" {{ $loop->first ? 'selected' : '' }}>{{ $price->quantity }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Design Upload Box --}}
                        <div class="mt-2 md:mt-4">
                            <label class="hidden md:flex text-[11px] font-bold text-gray-800 uppercase tracking-widest items-center gap-1.5 mb-2.5">
                                Design Upload
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </label>

                            <div id="uploadDropzone"
                                 onclick="document.getElementById('designFileInput').click()"
                                 class="border-2 border-dashed border-orange-200/60 bg-gradient-to-br from-orange-50/30 to-rose-50/20 rounded-xl p-6 md:p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:border-teal-300 hover:bg-teal-50/20 transition-all">
                                <div class="h-10 w-10 md:h-12 md:w-12 bg-orange-100/50 rounded-full flex items-center justify-center mb-3 text-[#4cebc8]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900 mb-1">Drop your design here</h4>
                                <p class="text-[11px] text-gray-500 mb-1">or <span class="text-[#4cebc8] font-medium">browse files</span> (PDF, AI, PNG, JPG)</p>
                                <p id="uploadFileName" class="text-[11px] font-semibold text-teal-600 hidden"></p>
                                <p class="text-[10px] text-gray-400 mt-1">Optional — you can also upload from the cart</p>
                                <input type="file" id="designFileInput" name="design_file" accept=".pdf,.ai,.png,.jpg,.jpeg,.psd" class="hidden">
                            </div>

                            <a href="#" class="hidden md:flex items-center gap-1 mt-3 text-[11px] text-gray-500 font-medium hover:text-[#4cebc8]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Need a template? <span class="text-[#4cebc8]">Download our template</span>
                            </a>
                        </div>
                        
                        {{-- Mobile Info Card --}}
                        <div class="md:hidden border border-gray-100 rounded-xl p-4 flex items-start gap-3 mt-4 bg-white shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                            <div class="h-7 w-7 rounded-full bg-teal-50 flex items-center justify-center shrink-0 border border-teal-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-900 leading-tight">Guaranteed Print Quality</h4>
                                <p class="text-[10px] text-gray-500 mt-0.5">High-definition CMYK printing process.</p>
                            </div>
                        </div>

                        {{-- Mobile Product Details Overview --}}
                        <div class="md:hidden mt-6">
                            <h3 class="text-xs font-bold text-gray-900 flex items-center gap-1.5 mb-2.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Product Details
                            </h3>
                            <p class="text-[11px] text-gray-600 leading-relaxed mb-3">
                                Our Premium Matte cards offer a smooth, shine-free finish that's sophisticated and easy to write on. Perfect for minimalist designs and luxury branding.
                            </p>
                            <div class="grid grid-cols-2 gap-y-2">
                                @if($product->paperSpec)
                                    <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> {{ $product->paperSpec->gsm }} GSM Paper</div>
                                    <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> {{ $product->paperSpec->paper_type }}</div>
                                    <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> {{ $product->paperSpec->pages_or_sides == 2 ? 'Double-Sided' : 'Single-Sided' }}</div>
                                @else
                                    <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> Standard Paper</div>
                                    <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> Premium Finish</div>
                                @endif
                                <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> Eco-Friendly</div>
                                <div class="flex items-center gap-1.5 text-[10px] text-gray-600"><div class="h-1 w-1 bg-[#4cebc8] rounded-full"></div> Bulk Discounts</div>
                            </div>
                        </div>

                    </div>

                    {{-- Desktop Action Box (Price + Add to Cart) --}}
                    <div class="hidden md:block mt-8 border border-gray-100 rounded-xl p-5 md:p-6 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] bg-white relative overflow-hidden">
                        {{-- Little top highlight line --}}
                        <div class="absolute top-0 left-0 right-0 h-1 bg-[#4cebc8]"></div>
                        
                        <div class="flex items-center justify-between mb-5">
                            <div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">TOTAL EST. PRICE</p>
                                <p class="text-3xl font-extrabold text-gray-900 tracking-tight" id="finalPrice">
                                    <span style="font-size:.85rem;opacity:.5;">Calculating…</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-bold text-gray-800 flex items-center justify-end gap-1.5 mb-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>
                                    <span id="deliveryInfo">Calculating delivery…</span>
                                </p>
                                <p class="text-[10px] text-gray-500">Ships in {{ $product->turnaround_days ?? 3 }}–{{ ($product->turnaround_days ?? 3) + 2 }} days</p>
                            </div>
                        </div>

                        {{-- Price Breakdown (shown after AJAX) --}}
                        <div id="priceBreakdown" style="display:none;background:#f9fafb;border:1px solid #f3f4f6;border-radius:10px;padding:.75rem 1rem;margin-bottom:1rem;"></div>


                        <button type="submit" class="w-full bg-[#9edfd1] hover:bg-[#8dceco] hover:opacity-90 transition-all text-teal-900 px-6 py-3.5 rounded-lg text-sm font-bold shadow-sm flex justify-center items-center gap-2">
                            Add to Cart
                        </button>

                        <div class="mt-4 flex items-center justify-center gap-4 text-[9px] font-medium text-gray-500 uppercase tracking-wide">
                            <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg> SECURE PAYMENT</span>
                            <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg> QUALITY GUARANTEED</span>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Bottom Content (Desktop Only - Specs, FQA, Reviews Tabs) --}}
    <div class="hidden md:block max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-20">
        
        {{-- Tabs --}}
        <div class="border-b border-gray-200 flex space-x-8 mb-8">
            <button class="border-b-2 border-gray-900 py-3 text-sm font-bold text-gray-900">Product Specifications</button>
            <button class="border-b-2 border-transparent py-3 text-sm font-bold text-gray-400 hover:text-gray-600 transition">Artwork Guidelines</button>
            <button class="border-b-2 border-transparent py-3 text-sm font-bold text-gray-400 hover:text-gray-600 transition">Customer Reviews</button>
        </div>

        {{-- Specs Content --}}
        <div class="grid grid-cols-[45%_55%] gap-16">
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-3">Quality that speaks volumes</h3>
                <p class="text-xs text-gray-600 leading-relaxed mb-6">
                    Our Premium Matte Business Cards are crafted with the highest attention to detail. Using state-of-the-art offset printing technology, we ensure consistent color reproduction and sharp text every time.
                </p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 text-xs text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> FSC Certified paper stock</li>
                    <li class="flex items-center gap-2 text-xs text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> Acid-free for long-lasting durability</li>
                    <li class="flex items-center gap-2 text-xs text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> Available in multiple paper weights</li>
                </ul>
            </div>

            <div class="bg-[#f9fafc] border border-gray-100 rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-5 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#4cebc8]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Technical Details
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-gray-200 pb-2"><span class="text-xs text-gray-500">Standard Size</span><span class="text-xs font-bold text-gray-900">89 x 51 mm</span></div>
                    <div class="flex justify-between border-b border-gray-200 pb-2"><span class="text-xs text-gray-500">Safe Zone</span><span class="text-xs font-bold text-gray-900">85 x 47 mm</span></div>
                    <div class="flex justify-between border-b border-gray-200 pb-2"><span class="text-xs text-gray-500">Bleed Margin</span><span class="text-xs font-bold text-gray-900">2 mm all sides</span></div>
                    <div class="flex justify-between"><span class="text-xs text-gray-500">Resolution</span><span class="text-xs font-bold text-gray-900">300 DPI (Minimum)</span></div>
                </div>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="mt-12 bg-gradient-to-r from-teal-400 to-[#9edfd1] rounded-2xl p-8 lg:p-12 text-white">
            <h2 class="text-2xl font-bold text-center mb-8">Frequently Asked Questions</h2>
            <div class="max-w-3xl mx-auto space-y-4">
                <div class="border-b border-white/20 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-bold text-sm">
                        What is the difference between Matte and Glossy?
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                    </button>
                    <p class="text-xs text-teal-50 leading-relaxed mt-2 opacity-90">
                        Matte finish offers a smooth, non-shiny surface that is excellent for readability and provides a more sophisticated, understated look. Glossy finish has a high shine that makes colors appear more vibrant and saturated, but it can reflect light and show fingerprints more easily.
                    </p>
                </div>
                <div class="border-b border-white/20 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-bold text-sm">
                        Can I print on both sides?
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                </div>
                <div>
                    <button class="flex justify-between items-center w-full text-left font-bold text-sm">
                        What if I am not happy with the quality?
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- STICKY MOBILE BOTTOM BAR --}}
    <div class="md:hidden fixed bottom-[64px] left-0 right-0 bg-white border-t border-gray-100 shadow-[0_-4px_20px_rgba(0,0,0,0.07)] z-40 px-4 py-3 pb-safe">
        <div class="flex items-center gap-3">

            {{-- Quantity Stepper --}}
            <div class="flex items-center border border-gray-200 rounded-[40px] bg-white overflow-hidden h-12 shrink-0">
                <button type="button" id="mobileQtyMinus" onclick="changeMobileQty(-1)"
                    class="h-full w-11 flex items-center justify-center text-gray-500 hover:bg-gray-50 active:bg-gray-100 transition text-xl font-light select-none">
                    −
                </button>
                <span id="mobileQtyDisplay" class="min-w-[36px] text-center text-sm font-bold text-gray-900 select-none">{{ $displayQuantities->first()->quantity ?? 100 }}</span>
                <button type="button" id="mobileQtyPlus" onclick="changeMobileQty(1)"
                    class="h-full w-11 flex items-center justify-center text-gray-500 hover:bg-gray-50 active:bg-gray-100 transition text-xl font-light select-none">
                    +
                </button>
                {{-- Hidden input to carry qty value in form --}}
                <input type="hidden" name="quantity" id="mobileQtyInput" value="{{ $displayQuantities->first()->quantity ?? 100 }}">
            </div>

            {{-- Add to Cart Button --}}
            <button type="button" onclick="submitProductForm()"
                class="flex-1 h-12 bg-[#3ecfba] hover:bg-[#36bba7] active:bg-[#2fa898] text-white rounded-[40px] font-bold text-[14px] flex items-center justify-center gap-2.5 shadow-sm transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 shrink-0 h-[1.1rem] w-[1.1rem]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Add to Cart
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>


        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const desktopQuantitySelect = document.getElementById('quantitySelect');
        const desktopQuantityBtns  = document.querySelectorAll('.quantity-btn');
        const finalPriceEl  = document.getElementById('finalPrice');
        const mobileBasePrice  = document.getElementById('mobileBasePrice');
        const mobileCrossPrice = document.getElementById('mobileCrossPrice');
        const optionButtons = document.querySelectorAll('.option-btn');
        let selectedOptions = {};
        let priceDebounce   = null;

        function setHiddenInput(groupId, valueId) {
            const input = document.querySelector(`.selected-option-input[data-group-id="${groupId}"]`);
            if (input) input.value = valueId;
        }

        // ── Design File Upload Wiring ────────────────────────────────────
        const designInput    = document.getElementById('designFileInput');
        const uploadFileName = document.getElementById('uploadFileName');
        const uploadDropzone = document.getElementById('uploadDropzone');

        if (designInput) {
            designInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const name = this.files[0].name;
                    if (uploadFileName) {
                        uploadFileName.textContent = '✅ ' + name;
                        uploadFileName.classList.remove('hidden');
                    }
                    if (uploadDropzone) {
                        uploadDropzone.style.borderColor = '#14b8a6';
                        uploadDropzone.style.background  = 'rgba(20,184,166,.05)';
                    }
                }
            });
        }

        // Drag & drop
        if (uploadDropzone) {
            uploadDropzone.addEventListener('dragover', e => { e.preventDefault(); uploadDropzone.style.borderColor = '#14b8a6'; });
            uploadDropzone.addEventListener('dragleave', () => { uploadDropzone.style.borderColor = ''; });
            uploadDropzone.addEventListener('drop', e => {
                e.preventDefault();
                if (e.dataTransfer.files.length > 0 && designInput) {
                    designInput.files = e.dataTransfer.files;
                    designInput.dispatchEvent(new Event('change'));
                }
            });
        }

        // ── AJAX price fetch ────────────────────────────────────────────
        function fetchPrice(quantity) {
            clearTimeout(priceDebounce);
            priceDebounce = setTimeout(() => {
                if (finalPriceEl) {
                    finalPriceEl.innerHTML = '<span style="font-size:.85rem;opacity:.5;">Calculating…</span>';
                }
                fetch('/api/calculate-price', {
                    method : 'POST',
                    headers: { 'Content-Type':'application/json', 'Accept':'application/json',
                               'X-CSRF-TOKEN': window.ZIVA_CSRF_TOKEN || '' },
                    body   : JSON.stringify({ product_id: {{ $product->id }}, quantity: parseInt(quantity), delivery_type:'local' })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.success) return;

                    // Desktop
                    if (finalPriceEl) {
                        finalPriceEl.innerHTML =
                            '<span>' + data.formatted.total_price + '</span>' +
                            '<span style="font-size:.75rem;color:#6b7280;font-weight:500;margin-left:.5rem;">' +
                            data.formatted.price_per_unit + '/pc</span>';
                    }

                    // Mobile
                    if (mobileBasePrice)  mobileBasePrice.innerText  = data.formatted.total_price;
                    if (mobileCrossPrice) mobileCrossPrice.innerText = '₹' + (data.total_price * 1.3).toFixed(0);

                    // Delivery badge
                    const deliveryEl = document.getElementById('deliveryInfo');
                    if (deliveryEl) deliveryEl.innerText = data.delivery_charge == 0
                        ? '🚚 Free Delivery' : '🚚 ' + data.formatted.delivery_charge;

                    // Breakdown box
                    const bdEl = document.getElementById('priceBreakdown');
                    if (bdEl && data.breakdown) {
                        const bd = data.breakdown;
                        bdEl.innerHTML = `
                            <div style="font-size:.72rem;color:#374151;line-height:2;">
                                ${bd.total_sheets    ? `<div>📄 Total sheets: <b>${bd.total_sheets}</b> (wastage ${bd.wastage_pct}%)</div>` : ''}
                                ${bd.paper_cost_per_pc  ? `<div>🗞️ Paper/pc: <b>₹${(+bd.paper_cost_per_pc).toFixed(2)}</b></div>` : ''}
                                ${bd.print_cost_per_pc  ? `<div>🖨️ Print/pc: <b>₹${(+bd.print_cost_per_pc).toFixed(2)}</b></div>` : ''}
                                ${bd.finishing_cost_per_pc ? `<div>✂️ Finishing/pc: <b>₹${bd.finishing_cost_per_pc}</b></div>` : ''}
                                ${bd.setup_cost      ? `<div>⚙️ Setup: <b>₹${bd.setup_cost}</b> ÷ ${data.quantity} pcs</div>` : ''}
                                <div style="border-top:1px solid #e5e7eb;margin-top:.3rem;padding-top:.3rem;">
                                    💰 Margin <b>${bd.margin_pct}%</b> | GST <b>12%</b> separate
                                </div>
                            </div>`;
                        bdEl.style.display = 'block';
                    }
                })
                .catch(() => {
                    if (finalPriceEl) finalPriceEl.innerText = '—';
                });
            }, 280);
        }

        // ── Init selections ─────────────────────────────────────────────
        function initializeDefaultSelections() {
            optionButtons.forEach(btn => {
                const groupId  = btn.dataset.groupId;
                const isDefault = btn.dataset.default === '1';
                if (isDefault) {
                    selectedOptions[groupId] = { valueId: btn.dataset.valueId, price: parseFloat(btn.dataset.price || 0) };
                    setHiddenInput(groupId, btn.dataset.valueId);
                }
            });

            document.querySelectorAll('.option-group').forEach(groupEl => {
                const groupId = groupEl.dataset.groupId;
                if (!selectedOptions[groupId]) {
                    const firstBtn = groupEl.querySelector('.option-btn');
                    if (firstBtn) {
                        selectedOptions[groupId] = { valueId: firstBtn.dataset.valueId, price: parseFloat(firstBtn.dataset.price || 0) };
                        setHiddenInput(groupId, firstBtn.dataset.valueId);
                        firstBtn.classList.remove('bg-white','text-gray-700','border-gray-200','hover:border-teal-300');
                        firstBtn.classList.add('bg-[#4cebc8]','text-teal-900','border-[#4cebc8]','shadow-sm');
                    }
                }
            });
        }

        // ── Option button clicks ────────────────────────────────────────
        optionButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const groupId = this.dataset.groupId;
                document.querySelectorAll(`.option-btn[data-group-id="${groupId}"]`).forEach(b => {
                    b.classList.remove('bg-[#4cebc8]','text-teal-900','border-[#4cebc8]','shadow-sm');
                    b.classList.add('bg-white','text-gray-700','border-gray-200','hover:border-teal-300');
                    const s = b.querySelector('svg'); if(s) s.classList.add('hidden');
                });
                this.classList.remove('bg-white','text-gray-700','border-gray-200','hover:border-teal-300');
                this.classList.add('bg-[#4cebc8]','text-teal-900','border-[#4cebc8]','shadow-sm');
                const mySvg = this.querySelector('svg');
                if(mySvg && !this.querySelector('div.rounded-sm')) mySvg.classList.remove('hidden');

                selectedOptions[groupId] = { valueId: this.dataset.valueId, price: parseFloat(this.dataset.price||0) };
                setHiddenInput(groupId, this.dataset.valueId);
                fetchPrice(desktopQuantitySelect?.value || {{ $displayQuantities->first()->quantity ?? 100 }});
            });
        });

        // ── Desktop quantity buttons ────────────────────────────────────
        desktopQuantityBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                desktopQuantityBtns.forEach(b => {
                    b.classList.remove('border-[#4cebc8]','bg-teal-50/30');
                    b.classList.add('border-gray-200','hover:border-teal-300');
                });
                this.classList.remove('border-gray-200','hover:border-teal-300');
                this.classList.add('border-[#4cebc8]','bg-teal-50/30');
                if (desktopQuantitySelect) desktopQuantitySelect.value = this.dataset.qty;
                fetchPrice(this.dataset.qty);
            });
        });

        initializeDefaultSelections();
        fetchPrice(desktopQuantitySelect?.value || {{ $displayQuantities->first()->quantity ?? 100 }});
    });

    // ── Mobile qty stepper ──────────────────────────────────────────────
    @php
        $jsQuantities = $product->quantityPrices->count() > 0 
            ? $product->quantityPrices->pluck('quantity')->values()
            : collect([100, 200, 500, 1000, 2000, 5000])->filter(fn($q) => $q >= ($product->moq ?? 1))->values();
    @endphp
    const mobileQtyValues = @json($jsQuantities);
    let mobileQtyIndex = 0;

    function changeMobileQty(delta) {
        const newIndex = mobileQtyIndex + delta;
        if (newIndex < 0 || newIndex >= mobileQtyValues.length) return;
        mobileQtyIndex = newIndex;
        const qty = mobileQtyValues[mobileQtyIndex];
        document.getElementById('mobileQtyDisplay').innerText = qty;
        document.getElementById('mobileQtyInput').value = qty;
        const desktopSel = document.getElementById('quantitySelect');
        if (desktopSel) desktopSel.value = qty;

        fetch('/api/calculate-price', {
            method : 'POST',
            headers: { 'Content-Type':'application/json', 'Accept':'application/json' },
            body   : JSON.stringify({ product_id: {{ $product->id }}, quantity: parseInt(qty), delivery_type:'local' })
        }).then(r => r.json()).then(data => {
            if (!data.success) return;
            const mp = document.getElementById('mobileBasePrice');
            if (mp) mp.innerText = data.formatted.total_price;
        }).catch(()=>{});
    }

    function submitProductForm() {
        const mobileQty = document.getElementById('mobileQtyInput').value;
        const desktopSel = document.getElementById('quantitySelect');
        if (desktopSel) desktopSel.value = mobileQty;
        document.getElementById('productConfigForm').submit();
    }
</script>
<style>
.pb-safe { padding-bottom: env(safe-area-inset-bottom, 1rem); }
</style>
@endpush

@endsection
