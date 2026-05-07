@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('checkout.placeOrder') }}">
    @csrf
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10 lg:py-14 pb-32 md:pb-14">

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                {{ $errors->first() }}
            </div>
        @endif
        
        <!-- Desktop Header -->
        <div class="mb-10 hidden md:block">
            <h1 class="text-3xl sm:text-[34px] font-extrabold text-gray-900 tracking-tight mb-2">Checkout</h1>
            <p class="text-gray-500 text-sm sm:text-base font-medium">Please complete the information below to finalize your order.</p>
        </div>

        <!-- Mobile Header (Visible only on mobile) -->
        <div class="flex items-center justify-between mb-8 md:hidden px-2">
            <a href="javascript:history.back()" class="text-gray-900 hover:text-gray-600 transition p-2 -ml-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-[17px] font-bold text-gray-900 tracking-tight">Checkout</h1>
            <div class="w-9"></div> <!-- Spacer for centering -->
        </div>

        <div class="flex flex-col lg:flex-row gap-6 md:gap-10 items-start">
            
            <!-- Left Column: Form Sections -->
            <div class="w-full lg:w-[58%] space-y-6">
                
                <!-- Section 1: Shipping Address -->
                <div class="bg-white border md:border-gray-100 md:shadow-[0_2px_24px_rgba(0,0,0,0.03)] border-transparent shadow-none md:rounded-2xl overflow-visible md:overflow-hidden">
                    <!-- Section Header -->
                    <div class="flex items-center justify-between py-2 md:p-6 md:border-b border-gray-50 mb-2 md:mb-0">
                        <div class="flex items-center gap-3 md:gap-4">
                            <!-- Desktop bold blue ring, Mobile filled black circle -->
                            <span class="w-6 h-6 md:w-7 md:h-7 rounded-full bg-gray-900 md:bg-transparent text-white md:text-[#3b82f6] border-0 md:border-[1.5px] md:border-[#3b82f6] flex items-center justify-center font-bold text-[11px] md:text-xs md:ring-4 md:ring-blue-50 cursor-pointer">1</span>
                            <h2 class="text-[16px] md:text-[17px] font-bold text-gray-900">Shipping Address</h2>
                        </div>
                        <svg class="w-5 h-5 text-gray-400 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                    </div>
                    
                    <!-- Section Content (Form Fields) -->
                    <div class="py-2 md:p-6 md:sm:p-7 space-y-4 md:space-y-5 flex flex-col">
                        
                        <!-- Full Name -->
                        <div class="order-1">
                            <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">Full Name</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-400 md:hidden flex items-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </span>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                       class="w-full rounded-xl md:rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 pl-11 md:pl-4 pr-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400"
                                       placeholder="Johnathan Doe">
                            </div>
                        </div>

                        <!-- Address Line 1 -->
                        <div class="order-2">
                            <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">Address Line 1</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-400 md:hidden flex items-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </span>
                                <input type="text" name="address_line_1" value="{{ old('address_line_1') }}" required
                                       class="w-full rounded-xl md:rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 pl-11 md:pl-4 pr-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400"
                                       placeholder="123 Luxury Avenue">
                            </div>
                        </div>

                        <!-- Address Line 2 -->
                        <div class="order-3">
                            <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">Address Line 2 (Optional)</label>
                            <input type="text" name="address_line_2" value="{{ old('address_line_2') }}"
                                   class="w-full rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 px-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400"
                                   placeholder="Suite 405">
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-5 order-4">
                            <!-- City -->
                            <div>
                                <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">City</label>
                                <input type="text" name="city" value="{{ old('city') }}" required
                                       class="w-full rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 px-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400"
                                       placeholder="Lucknow">
                            </div>
                            <!-- State -->
                            <div>
                                <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">State</label>
                                <input type="text" name="state" value="{{ old('state') }}" required
                                       class="w-full rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 px-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400"
                                       placeholder="UP">
                            </div>

                            <!-- Zip/Pincode (Full width on mobile below city/state, inside grid in desktop) -->
                            <div class="hidden md:block">
                                <label class="block text-[13px] font-bold text-gray-800 mb-1.5">Zip Code</label>
                                <input type="text" name="pincode" value="{{ old('pincode') }}" required
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/30 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition">
                            </div>
                        </div>

                        <!-- Mobile Zip Code & Phone Row -->
                        <div class="grid grid-cols-2 gap-4 md:hidden order-5">
                            <!-- Zip Code -->
                            <div>
                                <label class="block text-[11px] font-bold text-gray-600 mb-1.5">Zip Code</label>
                                <input type="text" name="pincode" value="{{ old('pincode') }}" required
                                       class="w-full rounded-xl border border-gray-100 bg-white px-4 py-3.5 text-[13px] focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] placeholder-gray-400"
                                       placeholder="236009">
                            </div>
                            <!-- Phone -->
                            <div>
                                <label class="block text-[11px] font-bold text-gray-600 mb-1.5">Phone Number</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-4 text-gray-400 flex items-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    </span>
                                    <input type="text" name="customer_phone" id="mobile_phone" value="{{ old('customer_phone') }}" required
                                           class="w-full rounded-xl border border-gray-100 bg-white pl-10 pr-2 py-3.5 text-[13px] focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] placeholder-gray-400"
                                           placeholder="+91 (555) 000-">
                                </div>
                            </div>
                        </div>

                        <!-- Desktop Phone -->
                        <div class="hidden md:block order-6">
                            <label class="block text-[13px] font-bold text-gray-800 mb-1.5">Phone Number</label>
                            <input type="text" oninput="document.getElementById('mobile_phone').value = this.value" value="{{ old('customer_phone') }}" required
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/30 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition">
                        </div>

                        <!-- Email Address -->
                        <div class="order-7">
                            <label class="block text-[11px] md:text-[13px] font-bold text-gray-600 md:text-gray-800 mb-1.5 md:mb-1.5">Email Address</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 text-gray-400 md:hidden flex items-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </span>
                                <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}" required
                                    class="w-full rounded-xl md:rounded-xl border border-gray-100 md:border-gray-200 bg-white md:bg-gray-50/30 pl-11 md:pl-4 pr-4 py-3.5 md:py-3 text-[13px] md:text-sm focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent transition shadow-[0_2px_10px_rgba(0,0,0,0.02)] md:shadow-none placeholder-gray-400">
                            </div>
                        </div>

                        <!-- Button inside form (optional visual match for desktop) -->
                        <div class="pt-3 hidden md:block order-8">
                            <button type="button" class="bg-[#9eccb3] hover:bg-[#8fbaA3] text-white px-7 py-3.5 rounded-xl font-bold text-[13px] tracking-wide transition shadow-sm flex items-center gap-2">
                                Continue to Delivery <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Section 2: Delivery Method (Collapsed on Desktop, Expanded Mock on Mobile) -->
                <div>
                    <!-- Desktop Collapsed View -->
                    <div class="hidden md:flex bg-white border border-gray-100 shadow-[0_2px_14px_rgba(0,0,0,0.02)] rounded-3xl p-7 items-center justify-between opacity-80 cursor-not-allowed">
                        <div class="flex items-center gap-5">
                            <span class="w-8 h-8 rounded-full bg-gray-100/80 text-gray-500 border border-gray-200 flex items-center justify-center font-bold text-xs ring-4 ring-gray-50">2</span>
                            <h2 class="text-[17px] font-bold text-gray-600">Delivery Method</h2>
                        </div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>

                    <!-- Mobile Expanded View -->
                    <div class="md:hidden mt-6 pb-2">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-6 h-6 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-[11px]">2</span>
                            <h2 class="text-[16px] font-bold text-gray-900">Shipping Method</h2>
                        </div>
                        <div class="space-y-3">
                            <!-- Standard Delivery Array mock -->
                            <label class="flex items-center justify-between bg-[#f2fbfa] border border-[#9eccb3] p-4 rounded-[14px] cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#9eccb3]/30 flex items-center justify-center text-[#9eccb3]">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8n-2 2h-6l-2-4H6L4 10m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-[13px] font-bold text-gray-900">Standard Delivery</h3>
                                        <p class="text-[10px] text-gray-500 mt-0.5">3-5 business days</p>
                                    </div>
                                </div>
                                <div class="text-right flex items-center gap-2">
                                    <span class="text-[13px] font-bold text-gray-900">Free</span>
                                    <svg class="w-4 h-4 text-[#3b82f6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            </label>

                            <!-- Express Delivery Array mock -->
                            <label class="flex items-center justify-between bg-white border border-gray-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] p-4 rounded-[14px] cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-[13px] font-bold text-gray-900">Express Shipping</h3>
                                        <p class="text-[10px] text-gray-500 mt-0.5">1-2 business days</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[13px] font-bold text-gray-900">+$14.99</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Payment Information (Collapsed on Desktop, Expanded Mock on Mobile) -->
                <div>
                     <!-- Desktop Collapsed View -->
                     <div class="hidden md:flex bg-white border border-gray-100 shadow-[0_2px_14px_rgba(0,0,0,0.02)] rounded-3xl p-7 items-center justify-between opacity-80 cursor-not-allowed">
                        <div class="flex items-center gap-5">
                            <span class="w-8 h-8 rounded-full bg-gray-100/80 text-gray-500 border border-gray-200 flex items-center justify-center font-bold text-xs ring-4 ring-gray-50">3</span>
                            <h2 class="text-[17px] font-bold text-gray-600">Payment Information</h2>
                        </div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>

                    <!-- Mobile Expanded View -->
                    <div class="md:hidden mt-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-[11px]">3</span>
                                <h2 class="text-[16px] font-bold text-gray-900">Payment Details</h2>
                            </div>
                            <div class="flex gap-2 text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                        </div>

                        <!-- Payment Card Mock -->
                        <div class="rounded-2xl border border-gray-100 bg-white p-5 space-y-4 shadow-[0_2px_14px_rgba(0,0,0,0.02)]">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Cardholder Name</label>
                                <input type="text" disabled class="w-full rounded-xl border border-gray-100 bg-white px-4 py-3 text-[13px] text-gray-800 placeholder-gray-500 focus:outline-none shadow-[0_2px_10px_rgba(0,0,0,0.02)]" placeholder="Ravi Doe">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Card Number</label>
                                <div class="relative">
                                    <input type="text" disabled class="w-full rounded-xl border border-gray-100 bg-white px-4 py-3 text-[13px] text-gray-800 placeholder-gray-500 focus:outline-none shadow-[0_2px_10px_rgba(0,0,0,0.02)]" placeholder="0000 0000 0000 0000">
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-1">
                                        <div class="w-5 h-5 rounded-full bg-gray-200"></div>
                                        <div class="w-5 h-5 rounded-full bg-gray-200 -ml-2 mix-blend-multiply"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Expiry Date</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </span>
                                        <input type="text" disabled class="w-full rounded-xl border border-gray-100 bg-white pl-10 pr-3 py-3 text-[13px] text-gray-800 placeholder-gray-500 focus:outline-none shadow-[0_2px_10px_rgba(0,0,0,0.02)]" placeholder="MM/YY">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 mb-1.5 uppercase tracking-wide">CVV</label>
                                    <div class="relative">
                                         <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        </span>
                                        <input type="text" disabled class="w-full rounded-xl border border-gray-100 bg-white pl-10 pr-3 py-3 text-[13px] text-gray-800 placeholder-gray-500 focus:outline-none shadow-[0_2px_10px_rgba(0,0,0,0.02)]" placeholder="***">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 flex items-center gap-2 text-[10px] font-bold text-gray-500 mt-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Your payment is encrypted and secure
                            </div>
                        </div>

                        <!-- Mobile Order Summary Mini -->
                        <div class="mt-8 rounded-3xl bg-gray-50/70 p-6 space-y-3.5 border border-gray-100">
                            <div class="flex justify-between items-center text-[13px] font-medium text-gray-500">
                                <span>Subtotal</span>
                                <span class="text-gray-900 font-bold">₹{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[13px] font-medium text-gray-500">
                                <span>Shipping</span>
                                <span class="text-gray-900 font-bold text-[12px]">Free</span>
                            </div>
                            <!-- Estimated Tax -->
                            <div class="flex justify-between items-center text-[13px] font-medium text-gray-500">
                                <span>Estimated Tax</span>
                                <span class="text-gray-900 font-bold text-[12px]">₹{{ number_format($tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[14px] font-bold text-gray-900 pt-3 border-t border-gray-200/50 mt-3">
                                <span>Estimated Total</span>
                                <span class="text-[#9eccb3] font-black tracking-tight">₹{{ number_format($grandTotal, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Order Summary (Hidden on Mobile) -->
            <div class="w-full lg:w-[42%] hidden md:block">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-[0_4px_30px_rgba(0,0,0,0.04)] p-7 sm:p-8 relative">
                    
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-[17px] font-bold text-gray-900">Order Summary</h2>
                        <span class="bg-gray-50 text-gray-600 text-[11px] font-bold px-3 py-1.5 rounded-full border border-gray-100">{{ $cart->items->count() }} Items</span>
                    </div>

                    <!-- Items List -->
                    <div class="space-y-6 mb-7">
                        @foreach($cart->items as $item)
                        <div class="flex gap-4">
                            <div class="w-[72px] h-[72px] sm:w-[84px] sm:h-[84px] rounded-2xl bg-[#f4f4f4] flex items-center justify-center shrink-0 overflow-hidden mix-blend-multiply border border-black/5">
                                @if($item->product && $item->product->images && $item->product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                <h3 class="text-[13px] font-bold text-gray-900 truncate tracking-tight">{{ $item->product_name_snapshot }}</h3>
                                <p class="text-[11px] font-medium text-gray-500 truncate mt-0.5">
                                    @php
                                        $optionsText = $item->selectedOptions->pluck('value_label_snapshot')->implode(' / ');
                                    @endphp
                                    {{ $optionsText ?: 'Standard' }}
                                </p>
                                <p class="text-[13px] font-bold text-gray-900 mt-1.5">₹{{ number_format((float)$item->final_unit_price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-6 space-y-4">
                        <div class="flex justify-between items-center text-[13.5px] font-medium text-gray-500">
                            <span>Subtotal</span>
                            <span class="text-gray-900 font-bold">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-[13.5px] font-medium text-gray-500">
                            <span>Shipping</span>
                            <span class="text-gray-900 font-bold">₹{{ number_format($shipping, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-[13.5px] font-medium text-gray-500">
                            <span>Estimated Tax</span>
                            <span class="text-gray-900 font-bold">₹{{ number_format($tax, 2) }}</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 mt-6 pt-6 flex items-center justify-between mb-8">
                        <span class="text-[17px] font-bold text-gray-900">Total</span>
                        <span class="text-[22px] font-black text-[#9eccb3] tracking-tight">₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <!-- Main Submit Button -->
                    <button type="submit" class="w-full bg-[#9eccb3] hover:bg-[#8fbaA3] text-white py-[17px] rounded-xl font-bold text-[15px] tracking-wide transition shadow-md shadow-[#9eccb3]/30">
                        Authorize Payment
                    </button>
                    
                    <div class="mt-5 flex items-center justify-center gap-2 text-[11px] font-semibold text-gray-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        SSL Encrypted & Secure Checkout
                    </div>
                </div>

                <!-- Bottom Trust Badges -->
                <div class="mt-8 space-y-6 px-4">
                    <div class="flex gap-4 items-start">
                        <div class="mt-0.5">
                            <svg class="w-[22px] h-[22px] text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8n-2 2h-6..."></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-bold text-gray-800">Fast Delivery</h4>
                            <p class="text-[11px] text-gray-500 mt-1 leading-relaxed font-medium">Reliable shipping partners ensuring your order arrives on time and in perfect condition.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-0.5">
                            <svg class="w-[22px] h-[22px] text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-bold text-gray-800">Easy Returns</h4>
                            <p class="text-[11px] text-gray-500 mt-1 leading-relaxed font-medium">Not satisfied? We offer a 30-day return policy for a full refund on all office furniture.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-0.5">
                            <svg class="w-[22px] h-[22px] text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-bold text-gray-800">Sustainability First</h4>
                            <p class="text-[11px] text-gray-500 mt-1 leading-relaxed font-medium">Our packaging is 100% recyclable and made from FSC-certified sustainable materials.</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        
        <!-- Mobile Sticky Bottom Bar Submit -->
        <div class="fixed bottom-16 left-0 right-0 bg-white border-t border-gray-100 p-4 md:hidden flex justify-between items-center z-50 shadow-[0_-4px_24px_rgba(0,0,0,0.06)]">
            <div>
                <p class="text-[9px] font-bold text-gray-500 uppercase tracking-wide">Total Price</p>
                <p class="text-[19px] font-extrabold text-gray-900 leading-tight">₹{{ number_format($grandTotal, 2) }}</p>
            </div>
            <button type="submit" class="bg-[#9eccb3] hover:bg-[#8fbaA3] text-white px-9 py-3.5 rounded-xl font-bold text-[13.5px] shadow-sm shadow-[#9eccb3]/30 transition">
                Place Order
            </button>
        </div>

    </div>
</form>

@endsection