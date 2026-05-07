@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10 lg:py-14 pb-32 md:pb-14">

    {{-- ─── Flash Messages ──────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700 text-[13px] font-medium flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('info'))
        <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-blue-700 text-[13px] font-medium flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('info') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-[13px] font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ─── Desktop Header ──────────────────────────────────────────────── --}}
    <div class="mb-8 hidden md:block">
        <h1 class="text-3xl sm:text-[34px] font-extrabold text-gray-900 tracking-tight mb-2">Bulk Orders</h1>
        <p class="text-gray-500 text-sm sm:text-base font-medium">Save more on high-volume orders. Ideal for retail packaging, events, and distribution. Unlock wholesale rates on our most popular products.</p>
    </div>

    {{-- ─── Mobile Header ───────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-6 md:hidden">
        <a href="javascript:history.back()" class="text-gray-900 hover:text-gray-600 transition p-2 -ml-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-[17px] font-bold text-gray-900 tracking-tight">Bulk Orders</h1>
        <div class="w-9"></div>
    </div>

    {{-- ─── Filters Bar ─────────────────────────────────────────────────── --}}
    <div class="mb-6 flex flex-wrap gap-2 items-center">

        {{-- Search --}}
        <div class="relative min-w-[180px] max-w-[220px]">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
            </span>
            <input type="text" id="bulkSearch" placeholder="Search bulk inventory..."
                   onkeyup="filterProducts()"
                   class="w-full rounded-lg border border-gray-200 bg-white pl-9 pr-3 py-2 text-[12px] focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-400">
        </div>

        {{-- Category Tabs --}}
        <div class="flex gap-1.5 flex-wrap">
            <button onclick="filterCategory('all', this)"
                    class="tab-btn active-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition bg-gray-900 text-white">
                All Items
            </button>
            @foreach($products->pluck('category')->filter()->unique('id') as $cat)
            <button onclick="filterCategory('{{ $cat->slug }}', this)"
                    class="tab-btn px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition bg-white border border-gray-200 text-gray-500 hover:bg-gray-900 hover:text-white">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        {{-- Right: In-stock + sort --}}
        <div class="ml-auto flex items-center gap-3">
            <label class="flex items-center gap-1.5 text-[12px] font-semibold text-gray-500 cursor-pointer">
                <input type="checkbox" id="inStockOnly" onchange="filterProducts()"
                       class="w-3.5 h-3.5 rounded accent-[#9eccb3] cursor-pointer">
                In Stock Only
            </label>
            <div class="flex items-center gap-1.5 text-[12px] text-gray-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                </svg>
                <select onchange="sortProducts(this.value)"
                        class="border-0 bg-transparent text-[12px] font-semibold text-gray-600 focus:ring-0 outline-none cursor-pointer">
                    <option value="popularity">Sort by: Popularity</option>
                    <option value="price_asc">Price: Low–High</option>
                    <option value="price_desc">Price: High–Low</option>
                    <option value="moq_asc">MOQ: Low–High</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ─── Main Two-Column Layout ──────────────────────────────────────── --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start">

        {{-- ── Left Column: Products Grid ────────────────────────────── --}}
        <div class="w-full lg:w-[60%]">

            {{-- Section header --}}
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#9eccb3]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h2 class="text-[15px] font-bold text-gray-900">Available Bulk Products</h2>
                    <span class="text-[12px] text-gray-400">({{ $products->count() }} items)</span>
                </div>
                <div class="hidden md:flex items-center gap-1.5 text-[12px] text-gray-500">
                    <span class="font-medium">Sort by:</span>
                    <span class="font-semibold text-gray-700">Popularity</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5" id="productsGrid">

                @forelse($products as $product)
                <div class="product-card bg-white border border-gray-100 rounded-2xl overflow-hidden flex flex-col transition hover:shadow-lg hover:-translate-y-0.5 shadow-sm"
                     data-name="{{ strtolower($product->name) }}"
                     data-category="{{ $product->category?->slug }}"
                     data-in-stock="true"
                     data-price="{{ $product->computed_tiers[0]['price_per_unit'] ?? 0 }}"
                     data-moq="{{ $product->computed_moq }}">

                    <div class="relative bg-gray-100 aspect-video flex items-center justify-center overflow-hidden">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <svg class="w-16 h-16 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                            </svg>
                        @endif

                        {{-- MOQ Badge --}}
                        <span class="absolute top-2.5 right-2.5 bg-white/95 border border-gray-100 rounded-md text-[10px] font-bold px-2 py-0.5 text-gray-700 shadow-sm">
                            MOQ: {{ number_format($product->computed_moq) }}
                        </span>

                        {{-- Turnaround Badge --}}
                        <span class="absolute top-2.5 left-2.5 bg-white/90 rounded-md text-[10px] px-2 py-0.5 flex items-center gap-1 text-gray-600 shadow-sm">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5v5.25l4.5 2.67-.75 1.23L11 13V7h1.5z"/>
                            </svg>
                            {{ $product->turnaround_days }} days
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 flex-1 flex flex-col">
                        {{-- Category label --}}
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#9eccb3] mb-1">
                            {{ strtoupper($product->category?->name ?? '') }}
                        </div>

                        <h3 class="text-[14px] font-bold text-gray-900 mb-1 leading-snug">
                            {{ $product->name }}
                        </h3>
                        <p class="text-[11px] text-gray-500 leading-relaxed mb-3 line-clamp-2">
                            {{ $product->description }}
                        </p>

                        {{-- Pricing Tiers Table --}}
                        <table class="w-full text-[11px] mb-4">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="text-left text-gray-400 font-semibold pb-1.5">Quantity</th>
                                    <th class="text-left text-gray-400 font-semibold pb-1.5">Price/ea</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($product->computed_tiers) > 0)
                                    @foreach($product->computed_tiers as $tier)
                                    <tr>
                                        <td class="py-0.5 text-gray-600">{{ number_format($tier['min_qty']) }}+</td>
                                        <td class="py-0.5 font-bold text-[#9eccb3]">₹{{ number_format($tier['price_per_unit'], 2) }}</td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="2" class="py-1 text-gray-400 text-[10px]">Contact for pricing</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        <div class="mt-auto">
                            <button
                                onclick="selectProduct({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->computed_moq }}, {{ json_encode($product->computed_tiers) }})"
                                class="w-full flex items-center justify-center gap-2 bg-[#9eccb3] hover:bg-[#8fbaA3] text-white rounded-xl py-2.5 text-[12px] font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                                {{ count($product->computed_tiers) > 0 ? 'Calculate Price' : 'Request Quote' }}
                            </button>
                        </div>
                    </div>
                </div>

                @empty
                <div class="col-span-full text-center py-16 text-gray-400">
                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p class="text-[13px] font-medium">No bulk products available at the moment.</p>
                </div>
                @endforelse

            </div>

            {{-- ── Sample Banner (full-width below grid) ───────────────── --}}
            <div class="mt-10 rounded-2xl bg-gray-900 p-8 relative overflow-hidden flex flex-col md:flex-row md:items-center gap-6">
                <div class="absolute -top-10 right-10 w-48 h-48 rounded-full bg-[#9eccb3] opacity-10 blur-3xl pointer-events-none"></div>

                <div class="flex-1">
                    <span class="inline-flex items-center gap-1.5 bg-[#9eccb3]/15 border border-[#9eccb3]/30 text-[#9eccb3] text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md mb-3">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        Quality Guaranteed
                    </span>
                    <h3 class="text-white font-extrabold text-[20px] mb-2 leading-snug">Need to see it first?</h3>
                    <p class="text-white/60 text-[13px] leading-relaxed max-w-md">Order our physical sample pack to experience the weight, texture, and color accuracy of our premium materials before placing your bulk order.</p>
                </div>

                <div class="flex gap-3 flex-wrap shrink-0">
                    <form action="{{ route('bulk-orders.sample') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="bg-[#9eccb3] hover:bg-[#8fbaA3] text-white px-6 py-3 rounded-xl font-bold text-[13px] transition shadow-md shadow-[#9eccb3]/30">
                            Request Sample Pack
                        </button>
                    </form>
                    <a href="#"
                       class="border border-white/20 text-white/80 hover:bg-white/10 px-6 py-3 rounded-xl font-bold text-[13px] transition">
                        View Digital Catalog
                    </a>
                </div>
            </div>

            {{-- ── FAQ Section ───────────────────────────────────────── --}}
            <div class="mt-12">
                <div class="text-center mb-8">
                    <h2 class="text-[22px] font-extrabold text-gray-900 tracking-tight mb-1">Frequently Asked Bulk Questions</h2>
                    <p class="text-gray-500 text-sm">Everything you need to know about high-volume printing with us.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($faqs as $faq)
                    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-start gap-2 mb-2">
                            <svg class="w-3.5 h-3.5 text-[#9eccb3] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/>
                            </svg>
                            <h4 class="text-[12px] font-bold text-gray-900 leading-snug">{{ $faq['question'] }}</h4>
                        </div>
                        <p class="text-[11px] text-gray-500 leading-relaxed pl-5">{{ $faq['answer'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ── Right Column: Estimator Sidebar ───────────────────────── --}}
        <div class="w-full lg:w-[40%] hidden md:block">
            <div class="sticky top-24 space-y-5">

                {{-- Estimator Card --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                    <div class="flex items-center gap-2.5 mb-6">
                        <span class="w-7 h-7 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-2v-4H8v-2h4V8h2v4h4v2z"/>
                            </svg>
                        </span>
                        <h2 class="text-[15px] font-bold text-gray-900">Bulk Estimator</h2>
                    </div>

                    {{-- Product Select --}}
                    <div class="mb-4">
                        <label class="block text-[12px] font-bold text-gray-700 mb-1.5">Select Product</label>
                        <select id="est-product" onchange="updateEstimator()"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[13px] focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none cursor-pointer">
                            <option value="">Choose from listing…</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                    data-moq="{{ $product->computed_moq }}"
                                    data-name="{{ $product->name }}"
                                    data-tiers="{{ json_encode($product->computed_tiers) }}">
                                {{ $product->name }} (MOQ: {{ $product->computed_moq }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Quantity Slider --}}
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-[12px] font-bold text-gray-700">Order Quantity</label>
                            <strong id="qty-display" class="text-[13px] text-[#9eccb3] font-black">1,000 units</strong>
                        </div>
                        <input type="range" id="qty-slider"
                               min="100" max="10000" step="100" value="1000"
                               oninput="updateQtyDisplay(this.value); updateEstimator()"
                               class="w-full accent-[#9eccb3] cursor-pointer h-1.5 rounded-full">
                        <div class="flex justify-between text-[10px] text-gray-400 mt-1.5" id="qty-labels">
                            <span>MOQ: 300</span>
                            <span>10,000+</span>
                        </div>
                    </div>

                    {{-- Result Box --}}
                    <div class="bg-[#f2fbfa] rounded-xl p-4 mb-4 border border-[#9eccb3]/20">
                        <div class="flex justify-between items-center mb-2">
                            <div>
                                <p class="text-[10px] text-gray-400 font-medium">Estimated Price/Unit</p>
                                <p class="text-[22px] font-black text-[#9eccb3] leading-tight" id="est-price-per-unit">—</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-gray-400 font-medium" id="savings-label">Bulk Savings Applied</p>
                                <p class="text-[13px] font-bold text-gray-700" id="est-savings">—</p>
                            </div>
                        </div>
                        <div class="border-t border-[#9eccb3]/20 pt-3 mt-2 flex justify-between items-center">
                            <span class="text-[12px] font-semibold text-gray-600">Estimated Total</span>
                            <span class="text-[18px] font-black text-[#9eccb3]" id="est-total">—</span>
                        </div>
                        <p id="est-note" class="text-[10px] text-gray-400 text-center mt-2 hidden">Excludes shipping &amp; taxes. Standard turnaround applies.</p>
                    </div>

                    <form action="{{ route('bulk-orders.quote') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="hidden" name="product_id" id="quote-product-id">
                        <input type="hidden" name="quantity"   id="quote-quantity">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <input type="text" name="contact_name" placeholder="Your Name *" required
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[12px] outline-none focus:border-[#9eccb3] focus:ring-1 focus:ring-[#9eccb3]/30 transition">
                            </div>
                            <div>
                                <input type="text" name="phone" placeholder="Phone"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[12px] outline-none focus:border-[#9eccb3] focus:ring-1 focus:ring-[#9eccb3]/30 transition">
                            </div>
                        </div>
                        <input type="email" name="business_email" placeholder="Business Email *" required
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-[12px] outline-none focus:border-[#9eccb3] focus:ring-1 focus:ring-[#9eccb3]/30 transition">
                        <button type="submit" onclick="return prepareQuoteForm()"
                                class="w-full bg-[#9eccb3] hover:bg-[#8fbaA3] text-white py-3.5 rounded-xl font-bold text-[14px] transition shadow-md shadow-[#9eccb3]/25">
                            Request Official Quote
                        </button>
                    </form>

                    <div class="mt-3 flex items-center justify-center gap-1.5 text-[11px] text-gray-400">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Secure &amp; verified submissions
                    </div>
                </div>

                {{-- Wholesale Benefits --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h3 class="text-[13px] font-bold text-gray-900 flex items-center gap-2 mb-3">
                        <svg class="w-3.5 h-3.5 text-[#9eccb3]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                        </svg>
                        Wholesale Benefits
                    </h3>
                    <div class="space-y-2">
                        @foreach(['Tax-exempt ordering for resellers', 'Priority production scheduling', 'Dedicated logistics support', 'Custom fulfillment options'] as $benefit)
                        <div class="flex gap-2 items-center">
                            <svg class="w-3 h-3 text-[#9eccb3] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-[11px] text-gray-600">{{ $benefit }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="#"
                       class="inline-flex items-center gap-1 text-[11px] font-bold text-[#9eccb3] hover:underline mt-3">
                        Learn about Business Pro
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- ─── Mobile Sticky Bottom Bar ────────────────────────────────────────── --}}
<div class="fixed bottom-16 left-0 right-0 bg-white border-t border-gray-100 px-4 py-3 md:hidden flex justify-between items-center z-50 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
    <div>
        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wide">Products</p>
        <p class="text-[15px] font-extrabold text-gray-900 leading-tight">{{ $products->count() }} Items Available</p>
    </div>
    <button onclick="document.getElementById('est-product') && document.getElementById('est-product').scrollIntoView({behavior:'smooth'})"
            class="bg-[#9eccb3] hover:bg-[#8fbaA3] text-white px-6 py-3 rounded-xl font-bold text-[13px] shadow-sm transition">
        Get a Quote
    </button>
</div>

<script>
// ─── FILTER & SEARCH ───────────────────────────────────────────────────────
let activeCategory = 'all';

function filterCategory(cat, btn) {
    activeCategory = cat;
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('bg-gray-900', 'text-white', 'active-tab');
        b.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-500');
    });
    btn.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-500');
    btn.classList.add('bg-gray-900', 'text-white', 'active-tab');
    filterProducts();
}

function filterProducts() {
    const query   = document.getElementById('bulkSearch').value.toLowerCase().trim();
    const inStock = document.getElementById('inStockOnly').checked;

    document.querySelectorAll('.product-card').forEach(card => {
        const name     = (card.dataset.name     || '').toLowerCase();
        const category = (card.dataset.category || '').toLowerCase();
        const stock    = card.dataset.inStock === 'true';

        const matchQ = !query || name.includes(query);
        const matchC = activeCategory === 'all' || category === activeCategory;
        const matchS = !inStock || stock;

        card.style.display = (matchQ && matchC && matchS) ? '' : 'none';
    });
}

// ─── SORT ──────────────────────────────────────────────────────────────────
function sortProducts(value) {
    const grid  = document.getElementById('productsGrid');
    const cards = Array.from(grid.querySelectorAll('.product-card'));

    cards.sort((a, b) => {
        if (value === 'price_asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        if (value === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
        if (value === 'moq_asc')    return parseInt(a.dataset.moq)     - parseInt(b.dataset.moq);
        return 0;
    });

    cards.forEach(c => grid.appendChild(c));
}

// ─── ESTIMATOR ─────────────────────────────────────────────────────────────
function updateQtyDisplay(val) {
    document.getElementById('qty-display').textContent =
        parseInt(val).toLocaleString('en-IN') + ' units';
}

function updateEstimator() {
    const select  = document.getElementById('est-product');
    const option  = select.options[select.selectedIndex];
    const slider  = document.getElementById('qty-slider');

    const priceEl   = document.getElementById('est-price-per-unit');
    const savingsEl = document.getElementById('est-savings');
    const totalEl   = document.getElementById('est-total');
    const noteEl    = document.getElementById('est-note');
    const labelsEl  = document.getElementById('qty-labels');

    if (!option || !option.dataset.tiers || option.value === '') {
        priceEl.textContent   = '—';
        savingsEl.textContent = '—';
        totalEl.textContent   = '—';
        noteEl.classList.add('hidden');
        return;
    }

    let tiers;
    try { tiers = JSON.parse(option.dataset.tiers); } catch(e) { return; }

    const moq = parseInt(option.dataset.moq) || 100;

    // Update slider min to respect MOQ
    slider.min = moq;
    if (parseInt(slider.value) < moq) {
        slider.value = moq;
        updateQtyDisplay(moq);
    }

    labelsEl.innerHTML = '<span>MOQ: ' + moq.toLocaleString('en-IN') + '</span><span>10,000+</span>';

    const currentQty = parseInt(slider.value);

    // Find applicable tier
    tiers.sort((a, b) => a.min_qty - b.min_qty);
    let price = null;
    tiers.forEach(t => { if (currentQty >= t.min_qty) price = parseFloat(t.price_per_unit); });

    if (!price) {
        priceEl.textContent   = 'Below MOQ';
        savingsEl.textContent = '—';
        totalEl.textContent   = '—';
        noteEl.classList.add('hidden');
        return;
    }

    const basePrice  = parseFloat(tiers[0].price_per_unit);
    const savingsPct = basePrice > price ? Math.round((1 - price / basePrice) * 100) : 0;
    const total      = price * currentQty;

    priceEl.textContent   = '₹' + price.toFixed(2);
    savingsEl.textContent = savingsPct > 0 ? 'Save ' + savingsPct + '%' : 'Base price';
    totalEl.textContent   = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    noteEl.classList.remove('hidden');
}

function selectProduct(id, name, moq, tiers) {
    const select = document.getElementById('est-product');
    select.value = id;

    const slider = document.getElementById('qty-slider');
    slider.min   = moq;
    slider.value = Math.max(moq, parseInt(slider.value));
    updateQtyDisplay(slider.value);
    updateEstimator();

    // Scroll to sidebar
    const sidebar = document.querySelector('.sticky');
    if (sidebar) sidebar.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function prepareQuoteForm() {
    const productId = document.getElementById('est-product').value;
    const qty       = document.getElementById('qty-slider').value;

    if (!productId) {
        alert('Please select a product from the estimator first.');
        return false;
    }

    document.getElementById('quote-product-id').value = productId;
    document.getElementById('quote-quantity').value   = qty;
    return true;
}

// Init
updateQtyDisplay(document.getElementById('qty-slider').value);
</script>

@endsection