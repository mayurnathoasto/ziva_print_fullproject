<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ZivaPrint' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Main Nav Row --}}
            <div class="flex items-center justify-between h-16 relative">

                {{-- Mobile Hamburger --}}
                <button onclick="toggleAppMobileSidebar()" class="md:hidden flex items-center justify-center h-9 w-9 rounded-full hover:bg-gray-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- Left Group (Logo + Desktop Nav) --}}
                <div class="flex items-center gap-8">
                    {{-- Logo: Centered on mobile, left on desktop --}}
                    <a href="{{ route('home') }}" class="absolute left-1/2 -translate-x-1/2 md:static md:translate-x-0 shrink-0">
                        <img src="/logo.png" alt="ZivaPrint" class="h-20 w-auto object-contain">
                    </a>

                    {{-- Desktop Nav Links --}}
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                        <a href="{{ route('customize.index') }}" class="hover:text-teal-600 transition-colors">Customize Orders</a>
                        <!-- <a href="{{ route('pages.support') }}" class="hover:text-teal-600 transition-colors">Design Services</a> -->
                        <a href="{{ route('bulk-orders.index') }}" class="hover:text-teal-600 transition-colors">Bulk Order</a>
                        <a href="{{ route('corporate.index') }}" class="hover:text-teal-600 transition-colors">Corporate Order</a>
                    </nav>
                </div>

                {{-- Right Icons --}}
                <div class="flex items-center gap-3 shrink-0">


                    @php
                        $customerLocation = session('customer_location');
                        
                        $cartItemCount = 0;
                        if(auth()->check()) {
                            $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                            if($cart) {
                                $cartItemCount = $cart->items()->count();
                            }
                        }
                    @endphp


                    {{-- Location (desktop only) --}}
                    <button type="button" onclick="window.ZivaLocation.openModal()"
                        class="hidden md:inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-teal-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $customerLocation['city'] ?? 'Set location' }}</span>
                    </button>

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative flex items-center justify-center h-9 w-9 rounded-full hover:bg-gray-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @if($cartItemCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 h-4 w-4 rounded-full bg-teal-500 text-[10px] font-bold text-white flex items-center justify-center">{{ $cartItemCount }}</span>
                        @else
                            <span class="absolute -top-0.5 -right-0.5 h-4 w-4 rounded-full bg-teal-500 text-[10px] font-bold text-white flex items-center justify-center">0</span>
                        @endif
                    </a>

                    {{-- Profile Dropdown --}}
                    <div class="relative hidden md:block" id="profileDropdownContainer">
                        @auth
                            <button type="button" onclick="toggleProfileDropdown()" class="flex items-center justify-center h-9 w-9 rounded-full bg-teal-100 hover:bg-teal-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </button>
                        @else
                            <button type="button" onclick="toggleProfileDropdown()" class="flex items-center justify-center h-9 w-9 rounded-full bg-gray-100 hover:bg-gray-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </button>
                        @endauth

                        {{-- Dropdown Menu --}}
                        <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-52 bg-white border border-gray-100 rounded-xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] z-50 py-2.5 overflow-hidden animate-in fade-in slide-in-from-top-2 duration-200">
                            @auth
                                <div class="px-4 py-2 border-b border-gray-50 mb-1">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Account</p>
                                    <p class="text-xs font-bold text-gray-900 truncate">{{ auth()->user()->name ?? 'Customer' }}</p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    My Dashboard
                                </a>
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                    Track Orders
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-bold text-gray-900 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                                    Login / Sign Up
                                </a>
                            @endauth

                            <hr class="my-1.5 border-gray-50">
                            <p class="px-4 py-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Browse</p>
                            
                            <a href="{{ route('customize.index') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                                Customize Orders
                            </a>
                            <a href="{{ route('pages.support') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                Design Services
                            </a>
                            <a href="{{ route('bulk-orders.index') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                Bulk Order
                            </a>
                            <a href="{{ route('corporate.index') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                Corporate Order
                            </a>

                            @auth
                                <hr class="my-1.5 border-gray-50">
                                <button type="button" onclick="document.getElementById('logout-form').submit()" class="flex items-center gap-3 w-full text-left px-4 py-2 text-xs font-bold text-red-500 hover:bg-red-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                    Logout
                                </button>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                    @csrf
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile Search Bar (below nav) --}}
            <div class="md:hidden pb-3">
                <div class="flex items-center rounded-xl bg-gray-50 border border-gray-200 px-3 py-2.5 gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Search cards, t-shirts, mugs..."
                        class="flex-1 text-sm bg-transparent outline-none text-gray-600 placeholder-gray-400">
                    <div class="flex items-center gap-1 text-xs text-gray-500 shrink-0 border-l border-gray-200 pl-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        <span>{{ $customerLocation['city'] ?? 'Karol Bagh, ND' }}</span>
                    </div>
                </div>
            </div>

        </div>
    </header>

    {{-- ========== MOBILE SIDEBAR OVERLAY ========== --}}
    <div id="appMobileSidebarOverlay" onclick="closeAppMobileSidebar()" class="fixed inset-0 bg-black/40 z-[60] hidden md:hidden"></div>

    {{-- ========== MOBILE SIDEBAR DRAWER (opens from LEFT) ========== --}}
    <div id="appMobileSidebar" class="fixed top-0 left-0 h-full w-[270px] bg-white z-[70] transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col shadow-2xl">

        {{-- Dark Header --}}
        <div class="bg-[#1a1a2e] px-5 pt-6 pb-5 relative">
            <button onclick="closeAppMobileSidebar()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
            <div class="flex items-center gap-4">
                @auth
                <div class="h-14 w-14 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white font-bold text-lg ring-2 ring-white/20">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                </div>
                <div>
                    <p class="text-[12px] text-gray-400 font-medium">Hello,</p>
                    <h3 class="text-white font-bold text-sm leading-tight">{{ auth()->user()->name ?? 'Customer' }}</h3>
                    <a href="{{ route('account.settings') }}" class="text-teal-400 text-[11px] font-semibold hover:text-teal-300 transition">View Profile</a>
                </div>
                @else
                <div class="h-14 w-14 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 ring-2 ring-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <div>
                    <h3 class="text-white font-bold text-sm leading-tight">Welcome</h3>
                    <a href="{{ route('login') }}" class="text-teal-400 text-[11px] font-semibold hover:text-teal-300 transition">Sign inn to access</a >
                </div>
                @endauth
            </div>
        </div>

        {{-- Scrollable Body --}}
        <div class="flex-1 overflow-y-auto scrollbar-hide py-3 px-2">
            <nav class="space-y-0.5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('home') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Home
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('categories.*') || request()->routeIs('category.*') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" /></svg>
                    All Categories
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('products.*') || request()->routeIs('product.*') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    Products
                </a>
                <a href="{{ route('corporate.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    Corporate Order
                </a>
                
                @auth
                <hr class="mx-3 my-2 border-gray-100">
                <p class="px-3 py-1 text-[10px] font-bold text-gray-400 uppercase tracking-widest">My Account</p>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    Dashboard
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    Order History
                </a>
                <a href="{{ route('account.designs') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Saved Designs
                </a>
                <a href="{{ route('account.addresses') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Address Book
                </a>
                @endauth
            </nav>
        </div>

        {{-- Footer --}}
        <div class="border-t border-gray-100 px-5 py-4 space-y-1">
            <a href="{{ route('pages.support') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.1rem] w-[1.1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Support & FAQ
            </a>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition text-left">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.1rem] w-[1.1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Sign Out
                </button>
            </form>
            @endauth
        </div>

    </div>

    {{-- Main content: extra bottom padding on mobile for tab bar --}}
    <main class="pb-20 md:pb-0">
        @yield('content')
    </main>

    {{-- MOBILE BOTTOM TAB BAR --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 shadow-lg safe-area-pb">
        <div class="grid grid-cols-4 h-16">
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 text-teal-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[10px] font-semibold">Home</span>
            </a>
            <a href="#" class="flex flex-col items-center justify-center gap-1 text-gray-400 hover:text-teal-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="text-[10px] font-medium">Shop</span>
            </a>
            <a href="#" class="flex flex-col items-center justify-center gap-1 text-gray-400 hover:text-teal-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span class="text-[10px] font-medium">Orders</span>
            </a>
            @auth
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-1 text-gray-400 hover:text-teal-500 transition-colors">
            @else
            <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-1 text-gray-400 hover:text-teal-500 transition-colors">
            @endauth
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-[10px] font-medium">Profile</span>
            </a>
        </div>
    </nav>

    {{-- FOOTER: Full on desktop, simplified on mobile --}}

    {{-- Mobile Footer --}}
    <footer class="md:hidden bg-white border-t border-gray-100 py-6 px-4 text-center">
        <div class="flex flex-col items-center gap-1">
            <div class="h-10 w-10 rounded-full bg-teal-50 flex items-center justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <p class="text-xs text-gray-500">© {{ date('Y') }} Ziva Print Solutions.</p>
            <p class="text-xs text-gray-400">Premium quality, delivered to your doorstep.</p>
        </div>
    </footer>

    {{-- Desktop Footer --}}
    <footer class="hidden md:block bg-white border-t border-gray-100 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">

                {{-- Company --}}
                <div>
                    <h5 class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-4">COMPANY</h5>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="{{ route('pages.about') }}" class="hover:text-teal-600 transition-colors">About Us</a></li>
                        <li><a href="{{ route('pages.careers') }}" class="hover:text-teal-600 transition-colors">Careers</a></li>
                        <li><a href="{{ route('pages.support') }}" class="hover:text-teal-600 transition-colors">Support/FAQ</a></li>
                        <li><a href="#" class="hover:text-teal-600 transition-colors">Affiliates</a></li>
                    </ul>
                </div>

                {{-- Help --}}
                <div>
                    <h5 class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-4">HELP</h5>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-teal-600 transition-colors">Contact Us</a></li>
                        <li><a href="{{ route('pages.shipping') }}" class="hover:text-teal-600 transition-colors">Shipping Policy</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-teal-600 transition-colors">Privacy</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-teal-600 transition-colors">Terms & Conditions</a></li>
                    </ul>
                </div>

                {{-- Services --}}
                <div>
                    <h5 class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-4">SERVICES</h5>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="{{ route('customize.index') }}" class="hover:text-teal-600 transition-colors">Customize Orders</a></li>
                        <li><a href="{{ route('bulk-orders.index') }}" class="hover:text-teal-600 transition-colors">Bulk Orders</a></li>
                        <li><a href="{{ route('corporate.index') }}" class="hover:text-teal-600 transition-colors">Corporate Orders</a></li>
                        <li><a href="#" class="hover:text-teal-600 transition-colors">White Labelling</a></li>
                        <li><a href="{{ route('pages.vendor') }}" class="hover:text-teal-600 transition-colors">Vendor Shipping</a></li>
                    </ul>
                </div>

                {{-- Brand & Social --}}
                <div class="col-span-2 md:col-span-1 lg:col-span-2">
                    <a href="{{ route('home') }}" class="inline-block mb-3">
                        <img src="/logo.png" alt="ZivaPrint" class="h-24 w-auto object-contain">
                    </a>
                    <p class="text-sm text-gray-500 mb-5 max-w-xs">
                        We connect customers with high-quality print providers, making custom print simple, professional.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="#" class="flex items-center justify-center h-8 w-8 rounded-full bg-gray-100 text-gray-500 hover:bg-teal-100 hover:text-teal-600 transition-colors text-xs font-bold">f</a>
                        <a href="#" class="flex items-center justify-center h-8 w-8 rounded-full bg-gray-100 text-gray-500 hover:bg-teal-100 hover:text-teal-600 transition-colors text-xs font-bold">in</a>
                        <a href="#" class="flex items-center justify-center h-8 w-8 rounded-full bg-gray-100 text-gray-500 hover:bg-teal-100 hover:text-teal-600 transition-colors text-xs font-bold">t</a>
                        <a href="#" class="flex items-center justify-center h-8 w-8 rounded-full bg-gray-100 text-gray-500 hover:bg-teal-100 hover:text-teal-600 transition-colors text-xs font-bold">in</a>
                    </div>
                </div>

            </div>

            <div class="border-t border-gray-100 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-400">
                <p>© {{ date('Y') }} Ziva Print Solutions. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-gray-600 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-600 transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-gray-600 transition-colors">Cookies</a>
                </div>
            </div>

        </div>
    </footer>

    @stack('scripts')
    @include('partials.location-modal')

    <script>
        window.ZIVA_GOOGLE_MAPS_API_KEY = @json(config('services.google_maps.api_key'));
        window.ZIVA_LOCATION_SAVE_URL = @json(route('location.save'));
        window.ZIVA_LOCATION_CLEAR_URL = @json(route('location.clear'));
        window.ZIVA_LOCATION_CURRENT_URL = @json(route('location.current'));
        window.ZIVA_CSRF_TOKEN = @json(csrf_token());
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profileDropdownContainer');
            const dropdown = document.getElementById('profileDropdown');
            if (container && dropdown && !container.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

    </script>
    <script>
        (function () {
            const modal = document.getElementById('locationModal');
            const statusBox = document.getElementById('locationStatusBox');
            const input = document.getElementById('google_places_input');
            const useCurrentBtn = document.getElementById('useCurrentLocationBtn');

            let autocompleteInstance = null;
            let placesInitialized = false;

            function resetStatus() {
                if (!statusBox) return;
                statusBox.classList.add('hidden');
                statusBox.textContent = '';
                statusBox.classList.remove(
                    'border-red-200', 'bg-red-50', 'text-red-700',
                    'border-green-200', 'bg-green-50', 'text-green-700',
                    'border-gray-200', 'bg-gray-50', 'text-gray-700'
                );
            }

            function showStatus(message, type = 'info') {
                if (!statusBox) return;

                resetStatus();

                if (type === 'error') {
                    statusBox.classList.add('border-red-200', 'bg-red-50', 'text-red-700');
                } else if (type === 'success') {
                    statusBox.classList.add('border-green-200', 'bg-green-50', 'text-green-700');
                } else {
                    statusBox.classList.add('border-gray-200', 'bg-gray-50', 'text-gray-700');
                }

                statusBox.textContent = message;
                statusBox.classList.remove('hidden');
            }

            function setTemporaryDismissFlag() {
                sessionStorage.setItem('ziva_location_modal_dismissed', '1');
            }

            function clearTemporaryDismissFlag() {
                sessionStorage.removeItem('ziva_location_modal_dismissed');
            }

            async function saveLocation(payload) {
                const response = await fetch(window.ZIVA_LOCATION_SAVE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.ZIVA_CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok || !data.ok) {
                    throw new Error(data.message || 'Unable to save location.');
                }

                localStorage.setItem('ziva_customer_location', JSON.stringify(data.location));
                clearTemporaryDismissFlag();
                showStatus(data.message || 'Location saved successfully.', 'success');

                setTimeout(() => {
                    window.location.reload();
                }, 700);
            }

            async function clearLocation() {
                try {
                    const response = await fetch(window.ZIVA_LOCATION_CLEAR_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.ZIVA_CSRF_TOKEN,
                            'Accept': 'application/json',
                        },
                    });

                    const data = await response.json();

                    localStorage.removeItem('ziva_customer_location');
                    setTemporaryDismissFlag();
                    showStatus(data.message || 'Location cleared successfully.', 'success');

                    setTimeout(() => {
                        window.ZivaLocation.closeModal();
                        window.location.reload();
                    }, 500);
                } catch (error) {
                    showStatus(error.message || 'Unable to clear location.', 'error');
                }
            }

            function extractFromComponents(components, type) {
                const found = (components || []).find(component =>
                    (component.types || []).includes(type)
                );
                return found ? found.long_name : '';
            }

            function normalizeDetectedCity(city) {
                const raw = (city || '').trim().toLowerCase();

                const aliases = {
                    'new delhi': 'Delhi',
                    'delhi': 'Delhi',
                    'gurgaon': 'Gurugram',
                    'gurugram': 'Gurugram',
                    'greater noida': 'Greater Noida',
                    'noida': 'Noida',
                    'ghaziabad': 'Ghaziabad',
                    'lucknow': 'Lucknow',
                    'bangalore': 'Bengaluru',
                    'bengaluru': 'Bengaluru',
                    'bangaluru': 'Bengaluru',
                };

                return aliases[raw] || city || '';
            }

            function detectCityFromAddressComponents(components) {
                const possible =
                    extractFromComponents(components, 'locality') ||
                    extractFromComponents(components, 'postal_town') ||
                    extractFromComponents(components, 'administrative_area_level_2') ||
                    extractFromComponents(components, 'administrative_area_level_3') ||
                    extractFromComponents(components, 'sublocality_level_1');

                return normalizeDetectedCity(possible);
            }

            function buildPayloadFromPlace(place, source) {
                if (!place || !place.geometry || !place.geometry.location) {
                    throw new Error('Please select a valid Google location.');
                }

                const components = place.address_components || [];
                const city = detectCityFromAddressComponents(components);

                if (!city) {
                    throw new Error('Could not detect city from selected location.');
                }

                return {
                    source,
                    latitude: typeof place.geometry.location.lat === 'function'
                        ? place.geometry.location.lat()
                        : place.geometry.location.lat,
                    longitude: typeof place.geometry.location.lng === 'function'
                        ? place.geometry.location.lng()
                        : place.geometry.location.lng,
                    formatted_address: place.formatted_address || '',
                    city,
                    state: extractFromComponents(components, 'administrative_area_level_1'),
                    pincode: extractFromComponents(components, 'postal_code'),
                    place_id: place.place_id || '',
                };
            }

            function loadGoogleMapsScript() {
                return new Promise((resolve, reject) => {
                    if (window.google && window.google.maps && window.google.maps.places) {
                        resolve();
                        return;
                    }

                    const existing = document.getElementById('ziva-google-maps-script');
                    if (existing) {
                        existing.addEventListener('load', resolve, { once: true });
                        existing.addEventListener('error', reject, { once: true });
                        return;
                    }

                    const script = document.createElement('script');
                    script.id = 'ziva-google-maps-script';
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${window.ZIVA_GOOGLE_MAPS_API_KEY}&libraries=places`;
                    script.async = true;
                    script.defer = true;
                    script.onload = resolve;
                    script.onerror = reject;
                    document.head.appendChild(script);
                });
            }

            async function initPlacesAutocomplete() {
                if (!input || placesInitialized) return;

                await loadGoogleMapsScript();

                autocompleteInstance = new google.maps.places.Autocomplete(input, {
                    fields: ['place_id', 'formatted_address', 'geometry', 'address_components'],
                    componentRestrictions: { country: 'in' },
                });

                autocompleteInstance.addListener('place_changed', async function () {
                    try {
                        resetStatus();

                        const place = autocompleteInstance.getPlace();
                        const payload = buildPayloadFromPlace(place, 'google_places');
                        await saveLocation(payload);
                    } catch (error) {
                        showStatus(error.message || 'Unable to save selected location.', 'error');
                    }
                });

                placesInitialized = true;
            }

            async function reverseGeocodeLatLng(lat, lng) {
                await loadGoogleMapsScript();

                return new Promise((resolve, reject) => {
                    const geocoder = new google.maps.Geocoder();

                    geocoder.geocode({ location: { lat, lng } }, (results, status) => {
                        if (status !== 'OK' || !results || !results.length) {
                            reject(new Error('Unable to detect address from current location.'));
                            return;
                        }

                        let bestResult = results.find(result => {
                            const components = result.address_components || [];
                            return !!detectCityFromAddressComponents(components);
                        });

                        if (!bestResult) {
                            bestResult = results[0];
                        }

                        try {
                            const payload = buildPayloadFromPlace(bestResult, 'current_location');
                            resolve(payload);
                        } catch (error) {
                            reject(new Error(error.message || 'Unable to detect address from current location.'));
                        }
                    });
                });
            }

            async function useCurrentLocation() {
                if (!navigator.geolocation) {
                    showStatus('Your browser does not support current location.', 'error');
                    return;
                }

                showStatus('Fetching your current location...');

                navigator.geolocation.getCurrentPosition(
                    async (position) => {
                        try {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            const payload = await reverseGeocodeLatLng(lat, lng);
                            await saveLocation(payload);
                        } catch (error) {
                            showStatus(error.message || 'Unable to use current location.', 'error');
                        }
                    },
                    (error) => {
                        let msg = 'Location access failed.';
                        if (error.code === 1) msg = 'Location permission denied.';
                        if (error.code === 2) msg = 'Location unavailable.';
                        if (error.code === 3) msg = 'Location request timed out.';
                        showStatus(msg, 'error');
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 15000,
                        maximumAge: 300000,
                    }
                );
            }

            window.ZivaLocation = {
                openModal() {
                    if (!modal) return;

                    resetStatus();
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    initPlacesAutocomplete().catch(() => {
                        showStatus('Google Places could not be loaded.', 'error');
                    });
                },

                closeModal() {
                    if (!modal) return;
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                    setTemporaryDismissFlag();
                },

                clearLocation,
            };

            if (useCurrentBtn) {
                useCurrentBtn.addEventListener('click', function () {
                    useCurrentLocation();
                });
            }

            window.addEventListener('load', function () {
                const hasSessionLocation = @json((bool) session('customer_location'));
                const localLocation = localStorage.getItem('ziva_customer_location');
                const dismissed = sessionStorage.getItem('ziva_location_modal_dismissed');

                if (!hasSessionLocation && !localLocation && !dismissed) {
                    setTimeout(() => {
                        window.ZivaLocation.openModal();
                    }, 700);
                }
            });
        })();
        // Mobile Sidebar Toggle functions for Main Application 
        function toggleAppMobileSidebar() {
            const sidebar = document.getElementById('appMobileSidebar');
            const overlay = document.getElementById('appMobileSidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        function closeAppMobileSidebar() {
            document.getElementById('appMobileSidebar').classList.add('-translate-x-full');
            document.getElementById('appMobileSidebarOverlay').classList.add('hidden');
        }

    </script>
</body>

</html>
