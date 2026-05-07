@extends('layouts.app')

@section('content')

@php
    $estimatedDelivery = now()->addDays(5)->format('D, d M Y');
    $items = $order->items ?? collect();
@endphp

<div class="min-h-screen bg-[#f5f7fa] py-8 px-4">
<div class="max-w-2xl mx-auto">

    {{-- Success Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-5">
        <div class="bg-gradient-to-r from-teal-400 to-teal-500 px-8 py-10 text-center">
            <div class="h-16 w-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-white mb-1">Order Placed! 🎉</h1>
            <p class="text-teal-100 text-sm">Your print order is confirmed and being processed.</p>
        </div>

        <div class="px-8 py-6 border-b border-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Order Number</p>
                    <p class="text-xl font-extrabold text-gray-900 tracking-tight">#{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Amount</p>
                    <p class="text-xl font-extrabold text-teal-600">₹{{ number_format((float) $order->grand_total, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        @if($items->isNotEmpty())
        <div class="px-8 py-5 border-b border-gray-50">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Items Ordered</h2>
            <div class="space-y-3">
                @foreach($items as $item)
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->product_name ?? ($item->product->name ?? 'Product') }}</p>
                        <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                    </div>
                    <p class="text-sm font-bold text-gray-800 shrink-0">₹{{ number_format((float)$item->total_price, 0) }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Delivery Info --}}
        <div class="px-8 py-5 border-b border-gray-50">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Delivery Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Deliver To</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $order->customer_name }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $order->address_line_1 }}, {{ $order->city }}, {{ $order->state }}</p>
                </div>
                <div class="bg-teal-50 rounded-xl p-3">
                    <p class="text-[10px] font-bold text-teal-500 uppercase mb-1">Est. Delivery</p>
                    <p class="text-sm font-semibold text-teal-800">{{ $estimatedDelivery }}</p>
                    <p class="text-xs text-teal-600 mt-0.5">🚚 Free Shipping</p>
                </div>
            </div>
        </div>

        {{-- Design Upload Reminder --}}
        @if($items->isNotEmpty())
        <div class="px-8 py-5 bg-orange-50 border-b border-orange-100">
            <div class="flex items-start gap-3">
                <div class="h-9 w-9 rounded-full bg-orange-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-orange-800 mb-0.5">Upload Your Artwork</p>
                    <p class="text-xs text-orange-600">If you haven't uploaded your design files yet, please do so from your order details page to avoid delays.</p>
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-orange-600 underline underline-offset-2">
                        Go to My Orders →
                    </a>
                </div>
            </div>
        </div>
        @endif

        {{-- CTAs --}}
        <div class="px-8 py-6 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('orders.show', $order) }}"
               class="flex-1 text-center bg-teal-500 hover:bg-teal-600 text-white font-bold text-sm py-3 px-5 rounded-xl transition shadow-sm">
                View Order Details
            </a>
            <a href="{{ route('home') }}"
               class="flex-1 text-center bg-white hover:bg-gray-50 text-gray-700 font-bold text-sm py-3 px-5 rounded-xl border border-gray-200 transition">
                Continue Shopping
            </a>
        </div>
    </div>

    {{-- Trust badges --}}
    <div class="grid grid-cols-3 gap-3 text-center">
        @foreach([
            ['🔒', 'Secure Order', 'SSL encrypted'],
            ['🖨️', 'Quality Print', 'CMYK process'],
            ['📞', 'Support 24/7', 'We\'re here to help'],
        ] as $badge)
        <div class="bg-white rounded-xl border border-gray-100 px-3 py-4 shadow-sm">
            <p class="text-2xl mb-1.5">{{ $badge[0] }}</p>
            <p class="text-[11px] font-bold text-gray-800">{{ $badge[1] }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">{{ $badge[2] }}</p>
        </div>
        @endforeach
    </div>

</div>
</div>

@endsection