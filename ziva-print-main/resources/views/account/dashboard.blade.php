@extends('layouts.dashboard')

@section('content')

{{-- ===================== TOP BAR (Desktop only) ===================== --}}
<header class="hidden md:flex items-center justify-between px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0">
    <div class="flex-1 max-w-sm flex items-center gap-2.5 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" placeholder="Search orders or designs..." class="flex-1 bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none">
    </div>

    <div class="flex items-center gap-4 ml-4">
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>{{ now()->format('M d, Y') }}</span>
        </div>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-teal-400 hover:bg-teal-500 transition-colors text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            New Order
        </a>
    </div>
</header>

{{-- ===================== PAGE BODY ===================== --}}
<main class="flex-1 overflow-y-auto px-4 md:px-8 pt-6 md:pt-8 pb-6">


    {{-- Welcome --}}
    <div class="mb-7">
        <h1 class="text-[26px] font-extrabold text-gray-900">Welcome back, {{ explode(' ', auth()->user()->name ?? 'Customer')[0] }}!</h1>
        <p class="text-sm text-gray-500 mt-0.5">Here is what's happening with your print projects today.</p>
    </div>

    {{-- ===================== STATS ===================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-5 mb-6 md:mb-8">

        {{-- Total Orders --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Total Orders</p>
                <p class="text-[38px] font-extrabold text-gray-900 leading-none">{{ $totalOrders ?? 0 }}</p>
                <p class="text-[11px] text-gray-400 mt-2">+3 from last month</p>
            </div>
            <div class="h-10 w-10 bg-teal-50 rounded-xl flex items-center justify-center shrink-0 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>

        {{-- Pending Orders --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Pending Orders</p>
                <p class="text-[38px] font-extrabold text-gray-900 leading-none">{{ str_pad($pendingOrders ?? 0, 2, '0', STR_PAD_LEFT) }}</p>
                <p class="text-[11px] text-orange-400 font-semibold mt-2">Action required soon</p>
            </div>
            <div class="h-10 w-10 bg-orange-50 rounded-xl flex items-center justify-center shrink-0 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        {{-- Completed Orders --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Completed Orders</p>
                <p class="text-[38px] font-extrabold text-gray-900 leading-none">{{ $completedOrders ?? 0 }}</p>
                <p class="text-[11px] text-gray-400 mt-2">Lifetime projects</p>
            </div>
            <div class="h-10 w-10 bg-green-50 rounded-xl flex items-center justify-center shrink-0 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

    </div>

    {{-- ===================== RECENT ORDERS ===================== --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <div>
                <h2 class="text-[15px] font-bold text-gray-900">Recent Orders</h2>
                <p class="text-[11px] text-gray-400 mt-0.5">Track and manage your latest production requests.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-[12px] font-bold text-teal-500 hover:text-teal-600 transition">View All Orders</a>
        </div>

        @if(isset($recentOrders) && $recentOrders->count() > 0)
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-3">Order ID</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Date</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Items</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Total</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3">Status</th>
                    <th class="text-right text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($recentOrders as $order)
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-3.5 text-sm font-semibold text-gray-700">#{{ $order->order_number ?? 'ZP-' . str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-3.5 text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3.5 text-xs text-gray-600">
                        @if($order->items->first())
                            {{ $order->items->count() }}x {{ Str::limit($order->items->first()->product_name ?? 'Items', 20) }}
                        @else
                            {{ $order->items->count() }} items
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-sm font-bold text-gray-900">₹{{ number_format($order->grand_total, 2) }}</td>
                    <td class="px-4 py-3.5">
                        @php
                            $statusMap = [
                                'pending'    => ['bg-yellow-50 text-yellow-600', 'Pending'],
                                'processing' => ['bg-blue-50 text-blue-600', 'Processing'],
                                'assigned'   => ['bg-indigo-50 text-indigo-600', 'Assigned'],
                                'shipped'    => ['bg-teal-50 text-teal-600', 'Shipped'],
                                'delivered'  => ['bg-green-50 text-green-600', 'Delivered'],
                                'completed'  => ['bg-green-50 text-green-600', 'Completed'],
                                'on_hold'    => ['bg-orange-50 text-orange-600', 'On Hold'],
                                'cancelled'  => ['bg-red-50 text-red-500', 'Cancelled'],
                            ];
                            [$cls, $label] = $statusMap[$order->status] ?? ['bg-gray-100 text-gray-600', ucfirst($order->status)];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cls }}">{{ $label }}</span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('orders.show', $order->id) }}" class="border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 hover:border-teal-200 transition px-3 py-1.5 rounded-lg">
                                Track
                            </a>
                            <a href="{{ route('orders.show', $order->id) }}" class="border border-gray-200 text-gray-400 hover:text-teal-500 hover:border-teal-200 transition p-1.5 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="flex flex-col items-center justify-center py-14 text-center">
            <div class="h-12 w-12 rounded-full bg-gray-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 mb-1">No orders yet</h3>
            <p class="text-xs text-gray-400 mb-5">Once you place your first order it will appear here.</p>
            <a href="{{ route('home') }}" class="bg-teal-400 hover:bg-teal-500 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition">Start Shopping</a>
        </div>
        @endif
    </div>

    {{-- ===================== RECENT DESIGNS ===================== --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
            <div>
                <h2 class="text-[15px] font-bold text-gray-900">My Designs</h2>
                <p class="text-[11px] text-gray-400 mt-0.5">Artwork uploaded from your orders.</p>
            </div>
            <a href="{{ route('account.designs') }}" class="text-[12px] font-bold text-teal-500 hover:text-teal-600 transition">View All</a>
        </div>

        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="h-12 w-12 rounded-full bg-teal-50 flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700 mb-1">Your uploaded designs appear here</p>
            <p class="text-xs text-gray-400 mb-4">Designs from your orders are stored in your library.</p>
            <a href="{{ route('account.designs') }}" class="text-xs font-bold text-teal-500 hover:text-teal-600 underline transition">Go to Designs Library →</a>
        </div>
    </div>

</main>

{{-- Footer --}}
<footer class="shrink-0 flex items-center justify-between border-t border-gray-100 px-8 py-3.5 text-[11px] text-gray-400 bg-white">
    <div class="flex items-center gap-4">
        <p>© {{ date('Y') }} Ziva Print Solutions</p>
        <a href="#" class="hover:text-gray-600 transition">Privacy Policy</a>
        <a href="#" class="hover:text-gray-600 transition">Terms of Service</a>
        <a href="#" class="hover:text-gray-600 transition">Help Center</a>
    </div>
    <span class="flex items-center gap-1.5 text-green-500 font-semibold">
        <span class="h-1.5 w-1.5 rounded-full bg-green-400 animate-pulse"></span>
        Production Systems Online
    </span>
</footer>

@endsection