@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-8 lg:py-12 relative pb-24">

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $errors->first() }}
        </div>
    @endif
    
    <!-- Header -->
    <div class="flex items-end justify-between border-b-2 border-gray-100 pb-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Your Cart</h1>
        @if($cart && !$cart->items->isEmpty())
            <span class="text-gray-500 font-medium">{{ $cart->items->count() }} Items</span>
        @endif
    </div>

    <div class="grid lg:grid-cols-[1fr_400px] gap-12">

        {{-- CART ITEMS --}}
        <div>
            @if(!$cart || $cart->items->isEmpty())
                <div class="border border-gray-100 bg-gray-50 rounded-xl p-12 text-center text-gray-500 font-medium">
                    Your cart is currently empty.
                </div>
            @else
                <div class="flex flex-col gap-8">
                @foreach($cart->items as $item)
                    <div class="bg-white border sm:border-b-2 sm:border-x-0 sm:border-t-0 border-gray-100/80 rounded-2xl shadow-[0_2px_18px_-4px_rgba(0,0,0,0.04)] sm:shadow-none p-4 sm:p-0 sm:bg-transparent sm:rounded-none sm:pb-8 flex flex-row gap-4 sm:gap-6 lg:gap-8">

                        {{-- Product Image Placeholder --}}
                        <div class="w-24 h-24 sm:w-32 sm:h-32 shrink-0 bg-[#f4f4f4] rounded-xl flex items-center justify-center overflow-hidden mix-blend-multiply">
                            @if($item->product && $item->product->images && $item->product->images->count() > 0)
                               <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="{{ $item->product_name_snapshot }}" class="w-full h-full object-cover">
                            @else
                                <!-- Default SVG placeholder -->
                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>

                        <div class="flex-1 flex flex-col pt-0 sm:pt-1 min-w-0">
                            
                            {{-- Top Row: Name and Total Price / Trash --}}
                            <div class="flex justify-between items-start gap-3 mb-1 sm:mb-2">
                                <h3 class="text-[14px] sm:text-lg font-bold text-gray-900 tracking-tight leading-snug sm:leading-tight truncate sm:whitespace-normal">
                                    {{ $item->product_name_snapshot }}
                                </h3>
                                
                                {{-- Desktop Price --}}
                                <p class="hidden sm:block text-lg font-extrabold text-gray-900 shrink-0">
                                    ₹{{ number_format((float)$item->final_unit_price * $item->quantity, 0) }}
                                </p>

                                {{-- Mobile Trash --}}
                                <form method="POST" action="{{ route('cart.item.remove', $item->id) }}" class="block sm:hidden shrink-0 -mt-1 -mr-1">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-gray-400 hover:text-red-500 transition p-1">
                                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>

                            {{-- Options --}}
                            <div class="flex flex-wrap gap-1 sm:gap-2 mb-3">
                                @foreach($item->selectedOptions as $option)
                                    <span class="text-[11px] text-gray-500 sm:font-semibold sm:bg-gray-100 sm:px-3 sm:py-1 sm:rounded-full sm:text-gray-600 sm:tracking-wide">
                                        <span class="hidden sm:inline">{{ $option->group_name_snapshot }}: </span>{{ $option->value_label_snapshot }}<span class="sm:hidden">,</span>
                                    </span>
                                @endforeach
                            </div>

                            {{-- DESIGN STATUS (Preserved Functionality) --}}
                            <div class="mb-5 sm:mb-4">
                                @if($item->uploads->count())
                                    <div class="bg-green-50/50 border border-green-100 rounded-lg p-2.5 sm:p-3">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                <span class="text-[11px] sm:text-xs text-green-700 font-bold tracking-wide">DESIGN UPLOADED</span>
                                            </div>
                                            @php
                                                $upload = $item->uploads->first();
                                                $viewUrl = $upload->design_preview_url ?: $upload->file_url;
                                            @endphp
                                            <a href="{{ $viewUrl }}" target="_blank" class="text-[11px] sm:text-xs text-[#5eb4a1] font-bold hover:underline">View Design</a>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-[10px] font-bold text-gray-400 mb-2 uppercase tracking-wide">Design Status: Not Uploaded</p>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                        <form method="POST" action="{{ route('cart.upload.design', $item->id) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-3 border-r pr-3 border-gray-200">
                                            @csrf
                                            <div class="flex-1 w-full max-w-[180px] sm:max-w-none">
                                                <input type="file" name="design_file" required class="block w-full text-[10px] sm:text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 sm:file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-semibold file:bg-[#5eb4a1] file:text-white hover:file:bg-[#4a9f8c] cursor-pointer">
                                            </div>
                                            <div>
                                                <button type="submit" class="bg-[#5eb4a1] hover:bg-[#4a9f8c] text-white px-3 py-1.5 rounded sm:rounded-md text-[10px] sm:text-[11px] font-bold tracking-wide transition shadow-sm w-max">
                                                    Upload Design
                                                </button>
                                            </div>
                                        </form>
                                        <div>
                                            <a href="{{ route('cart.editor', $item->id) }}" class="inline-block bg-gray-800 hover:bg-gray-900 text-white px-3 py-1.5 rounded sm:rounded-md text-[10px] sm:text-[11px] font-bold tracking-wide transition shadow-sm w-max">
                                                Design Online
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Bottom Row: Actions and Unit Price --}}
                            <div class="flex items-center justify-between mt-auto">
                                <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto gap-3 sm:gap-4">
                                    {{-- Mobile Price --}}
                                    <span class="block sm:hidden text-[15px] font-bold text-gray-900 shrink-0">
                                        ₹{{ number_format((float)$item->final_unit_price * $item->quantity, 0) }}
                                    </span>

                                    <div class="flex items-center gap-3 shrink-0">
                                        {{-- Quantity Stepper --}}
                                        <div class="flex items-center bg-[#f7f7f7] bg-opacity-80 sm:bg-white sm:border border-gray-200 rounded-lg overflow-hidden h-8 sm:h-9 px-0.5 sm:px-0">
                                            <button type="button" class="h-full px-2 sm:px-3 text-gray-400 hover:text-gray-600 transition font-medium pb-0.5">-</button>
                                            <span class="px-1 sm:px-2 text-xs sm:text-sm font-bold w-6 text-center text-gray-800">{{ $item->quantity }}</span>
                                            <button type="button" class="h-full px-2 sm:px-3 text-gray-400 hover:text-gray-600 transition font-medium pb-0.5">+</button>
                                        </div>
                                        
                                        {{-- Desktop Remove Form --}}
                                        <form method="POST" action="{{ route('cart.item.remove', $item->id) }}" class="hidden sm:flex items-center h-9">
                                            @csrf
                                            @method('DELETE')
                                            <button class="flex items-center gap-1.5 text-[13px] font-medium text-gray-500 hover:text-red-500 transition px-2">
                                                <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="hidden sm:block text-[11px] text-gray-400 font-medium italic sm:text-right shrink-0">
                                    Unit price: ₹{{ number_format((float)$item->final_unit_price, 0) }}
                                </div>
                            </div>
                            
                        </div>
                    </div>
                @endforeach
                </div>
            @endif

            {{-- Trust Badges (Below items) --}}
            @if($cart && !$cart->items->isEmpty())
            <div class="grid sm:grid-cols-2 gap-4 mt-8 pt-8 border-t-2 border-gray-100">
                <div class="border border-gray-100 rounded-xl p-5 flex items-center gap-4 bg-gray-50/50">
                    <div class="h-10 w-10 shrink-0 rounded-full bg-[#f0f7f9] flex items-center justify-center text-[#8bc3cf]">
                        {{-- Truck icon --}}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 tracking-tight">Express Shipping</h4>
                        <p class="text-xs text-gray-500 mt-0.5 font-medium">On all orders</p>
                    </div>
                </div>
                <div class="border border-gray-100 rounded-xl p-5 flex items-center gap-4 bg-gray-50/50">
                    <div class="h-10 w-10 shrink-0 rounded-full bg-[#effaf6] flex items-center justify-center text-[#8ac7b5]">
                        {{-- Shield icon --}}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 tracking-tight">Secure Payment</h4>
                        <p class="text-xs text-gray-500 mt-0.5 font-medium">Certified 256-bit SSL protection</p>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ORDER SUMMARY --}}
        <div>
            <!-- Added sticky behavior for desktop so it follows the user -->
            <div class="bg-white rounded-xl shadow-[0_4px_24px_rgba(0,0,0,0.06)] border border-gray-100 sticky top-24">
                
                <div class="p-6 sm:p-7">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 tracking-tight">Order Summary</h2>

                    @php
                        $total = $cart ? $cart->items->sum(function($item) {
                            return $item->final_unit_price * $item->quantity;
                        }) : 0;
                        $tax = $total * 0.0825; // 8.25% mock tax as visual layer
                    @endphp

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500 font-medium">Subtotal</span>
                            <span class="font-bold text-gray-900">₹{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-[13px] items-center">
                            <span class="text-gray-500 font-medium flex items-center gap-1.5">
                                Estimated Shipping 
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <span class="font-bold text-[#f76e6e] text-[11px] tracking-wider">FREE</span>
                        </div>
                        <div class="flex justify-between text-[13px]">
                            <span class="text-gray-500 font-medium">Estimated Tax (8.25%)</span>
                            <span class="font-bold text-gray-900">₹{{ number_format($tax, 2) }}</span>
                        </div>
                    </div>

                    {{-- Promo Code --}}
                    <div class="pt-6 pb-6 border-y border-dashed border-gray-200 my-6">
                        <form class="flex gap-2">
                            <input type="text" placeholder="Promo code" class="flex-1 bg-gray-50/80 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-[#9eccb3] focus:border-[#9eccb3] placeholder-gray-400 font-medium">
                            <button type="button" class="border border-gray-200 bg-white font-bold text-[13px] text-gray-700 px-5 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">Apply</button>
                        </form>
                    </div>

                    {{-- Total --}}
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-extrabold text-gray-900 text-base">Total Amount</span>
                        <span class="font-extrabold text-gray-900 text-xl tracking-tight">₹{{ number_format($total + $tax, 2) }}</span>
                    </div>

                    {{-- Proceed to Checkout Button --}}
                    <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 bg-[#9eccb3] hover:bg-[#8fbaA3] text-white py-3.5 rounded-lg font-bold text-[15px] tracking-wide transition shadow-[0_4px_14px_rgba(158,204,179,0.4)]">
                        Proceed to Checkout 
                        <svg class="w-4 h-4 ml-1 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>

                    {{-- Payment Icons Mockup --}}
                    <div class="mt-5 flex items-center justify-center gap-2 opacity-80 grayscale-[0.2]">
                        <div class="w-9 h-6 bg-[#636c7a] rounded-[3px] flex items-center justify-center text-[9px] text-white font-bold tracking-tighter italic">VISA</div>
                        <div class="w-9 h-6 bg-[#636c7a] rounded-[3px] flex items-center justify-center gap-0.5">
                            <div class="w-3 h-3 rounded-full bg-[#EA001B]/90"></div><div class="w-3 h-3 rounded-full bg-[#F79E1B]/90 -ml-1.5 mix-blend-multiply"></div>
                        </div>
                        <div class="w-9 h-6 bg-[#636c7a] rounded-[3px] flex items-center justify-center text-[11px] text-white font-serif italic">Amex</div>
                        <div class="w-9 h-6 bg-[#636c7a] rounded-[3px] flex items-center justify-center text-[9px] text-white font-bold italic tracking-tighter">𝘗𝘢𝘺𝘗𝘢𝘭</div>
                    </div>
                </div>

                {{-- Guarantee Section --}}
                <div class="border-t border-gray-100 p-6 px-7 bg-[#fafbfc] rounded-b-xl flex gap-3">
                    <svg class="w-4 h-4 text-[#4cd964] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h4 class="font-bold text-[11px] uppercase text-gray-600 tracking-widest mb-1.5">Satisfaction Guarantee</h4>
                        <p class="text-[11px] text-gray-500 leading-[1.6]">
                            Every purchase is protected by our 30-day money-back guarantee. If you are not satisfied with your purchase, we will make it right. No questions asked.
                        </p>
                    </div>
                </div>

            </div>

            <div class="text-center mt-6">
                <a href="#" class="text-[13px] font-medium text-gray-500 hover:text-gray-800 underline decoration-gray-300 underline-offset-4 transition">
                    Need help with your order? Contact Support
                </a>
            </div>

        </div>

    </div>
</div>

@endsection
