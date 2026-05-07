<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard – ZivaPrint' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen bg-[#f5f7fa] text-gray-900">

    {{-- ========== MOBILE TOP BAR ========== --}}
    <div class="md:hidden flex items-center justify-between px-4 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}">
                <img src="/logo.png" alt="ZivaPrint" class="h-11 w-auto object-contain">
            </a>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 bg-teal-400 text-white text-xs font-bold px-3.5 py-2 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                New Order
            </a>
            <button id="mobileSidebarBtn" onclick="toggleMobileSidebar()" class="h-9 w-9 rounded-xl bg-gray-100 flex items-center justify-center text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </div>
    </div>

    {{-- ========== MOBILE SIDEBAR OVERLAY ========== --}}
    <div id="mobileSidebarOverlay" onclick="closeMobileSidebar()" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden"></div>

    {{-- ========== MOBILE SIDEBAR DRAWER (opens from LEFT) ========== --}}
    <div id="mobileSidebar" class="fixed top-0 left-0 h-full w-[270px] bg-white z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col shadow-2xl">

        {{-- Dark Profile Header --}}
        <div class="bg-[#1a1a2e] px-5 pt-6 pb-5 relative">
            <button onclick="closeMobileSidebar()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="h-14 w-14 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white font-bold text-lg ring-2 ring-white/20">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <span class="absolute bottom-0.5 right-0.5 h-3 w-3 bg-green-400 border-2 border-[#1a1a2e] rounded-full"></span>
                </div>
                <div>
                    <p class="text-[12px] text-gray-400 font-medium">Hello,</p>
                    <h3 class="text-white font-bold text-sm leading-tight">{{ auth()->user()->name ?? 'Customer' }}</h3>
                    <a href="{{ route('account.settings') }}" onclick="closeMobileSidebar()" class="text-teal-400 text-[11px] font-semibold hover:text-teal-300 transition">View Profile</a>
                </div>
            </div>
        </div>

        {{-- Scrollable Body --}}
        <div class="flex-1 overflow-y-auto scrollbar-hide">

            <nav class="py-4 px-2.5 space-y-0.5">

                <a href="{{ route('dashboard') }}" onclick="closeMobileSidebar()"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('orders.index') }}" onclick="closeMobileSidebar()"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('orders.*') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Order History
                </a>

                <a href="{{ route('account.designs') }}" onclick="closeMobileSidebar()"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('account.designs') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Saved Designs
                </a>

                <a href="{{ route('account.addresses') }}" onclick="closeMobileSidebar()"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('account.addresses') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Address Book
                </a>

                <a href="{{ route('account.settings') }}" onclick="closeMobileSidebar()"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('account.settings') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-600 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.05rem] w-[1.05rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Account Settings
                </a>

            </nav>

        </div>

        {{-- Footer --}}
        <div class="border-t border-gray-100 px-5 py-4 space-y-1">
            <a href="#" onclick="closeMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.1rem] w-[1.1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Support & FAQ
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition text-left">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1.1rem] w-[1.1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Sign Out
                </button>
            </form>
        </div>

    </div>

    {{-- ========== DESKTOP LAYOUT ========== --}}
    <div class="hidden md:flex h-screen overflow-hidden">

        {{-- Desktop Sidebar --}}
        <aside class="w-[190px] bg-white flex flex-col border-r border-gray-100 overflow-y-auto shrink-0 z-20 h-full">

            <div class="flex items-center gap-3 px-4 pt-5 pb-4 border-b border-gray-50">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600 transition -ml-0.5 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                </a>
                <a href="{{ route('home') }}" class="shrink-0 flex-1 flex justify-center">
                    <img src="/logo.png" alt="ZivaPrint" class="h-14 w-auto object-contain ml-3">
                </a>
            </div>

            <div class="flex flex-col items-center px-4 py-6 border-b border-gray-50">
                <div class="relative mb-3">
                    <div class="h-16 w-16 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white font-bold text-xl overflow-hidden ring-2 ring-white ring-offset-2">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <span class="absolute bottom-0.5 right-0.5 h-3.5 w-3.5 bg-green-400 border-2 border-white rounded-full"></span>
                </div>
                <h3 class="text-sm font-bold text-gray-900 text-center leading-tight">{{ auth()->user()->name ?? 'Customer' }}</h3>
                <p class="text-[11px] text-gray-400 font-medium mt-0.5">Free Plan</p>
            </div>

            <nav class="flex-1 py-4 px-2.5 space-y-0.5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-500 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    Dashboard
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('orders.*') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-500 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    Order History
                </a>
                <a href="{{ route('account.designs') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('account.designs') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-500 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Saved Designs
                </a>
                <a href="{{ route('account.addresses') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('account.addresses') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-500 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Address Book
                </a>
                <a href="{{ route('account.settings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-semibold transition-all {{ request()->routeIs('account.settings') ? 'bg-teal-400/10 text-teal-600' : 'text-gray-500 hover:bg-gray-50 hover:text-teal-600' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Account Settings
                </a>
            </nav>

            <div class="px-2.5 py-4 border-t border-gray-50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2.5 w-full px-3 py-2.5 rounded-xl text-[13px] font-semibold text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[1rem] w-[1rem] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Sign Out
                    </button>
                </form>
            </div>

        </aside>

        {{-- Desktop Content --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            @yield('content')
        </div>

    </div>

    {{-- ========== MOBILE CONTENT ========== --}}
    <div class="md:hidden">
        @yield('content')
    </div>

    {{-- ========== SCRIPTS ========== --}}
    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('mobileSidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        function closeMobileSidebar() {
            document.getElementById('mobileSidebar').classList.add('-translate-x-full');
            document.getElementById('mobileSidebarOverlay').classList.add('hidden');
        }
    </script>

    @stack('scripts')

</body>
</html>
