@extends('layouts.dashboard')

@section('content')

{{-- TOP BAR --}}
<header class="flex items-center justify-between px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0">
    <div>
        <h1 class="text-lg font-bold text-gray-900">Order History</h1>
        <p class="text-[11px] text-gray-400 mt-0.5">All your past and current print orders.</p>
    </div>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-teal-400 hover:bg-teal-500 transition text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
        New Order
    </a>
</header>

<main class="flex-1 px-8 pt-8 pb-6 overflow-y-auto">

    {{-- Filter Bar --}}
    <div class="flex items-center gap-3 mb-6 flex-wrap">
        <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-4 py-2.5 flex-1 max-w-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" placeholder="Search orders..." class="flex-1 bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none">
        </div>
        <select class="bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-600 outline-none cursor-pointer">
            <option>All Status</option>
            <option>Pending</option>
            <option>Processing</option>
            <option>Shipped</option>
            <option>Delivered</option>
            <option>Cancelled</option>
        </select>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        @if($orders->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="h-14 w-14 rounded-full bg-gray-50 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 mb-1">No orders placed yet</h3>
            <p class="text-xs text-gray-400 mb-5 max-w-xs">Start shopping and your orders will appear here.</p>
            <a href="{{ route('home') }}" class="bg-teal-400 hover:bg-teal-500 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition">Start Shopping</a>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-3.5">Order ID</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3.5">Date</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3.5">Items</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3.5">Total</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3.5">Payment</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-widest text-gray-400 px-4 py-3.5">Status</th>
                    <th class="text-right text-[10px] font-bold uppercase tracking-widest text-gray-400 px-6 py-3.5">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($orders as $order)
                @php
                    $statusMap = [
                        'pending'    => 'bg-yellow-50 text-yellow-600',
                        'processing' => 'bg-blue-50 text-blue-600',
                        'assigned'   => 'bg-indigo-50 text-indigo-600',
                        'shipped'    => 'bg-teal-50 text-teal-600',
                        'delivered'  => 'bg-green-50 text-green-600',
                        'completed'  => 'bg-green-50 text-green-600',
                        'on_hold'    => 'bg-orange-50 text-orange-600',
                        'cancelled'  => 'bg-red-50 text-red-500',
                    ];
                    $paymentMap = [
                        'paid'    => 'bg-green-50 text-green-600',
                        'pending' => 'bg-yellow-50 text-yellow-600',
                        'failed'  => 'bg-red-50 text-red-500',
                    ];
                    $sCls = $statusMap[$order->status] ?? 'bg-gray-100 text-gray-600';
                    $pCls = $paymentMap[$order->payment_status ?? 'pending'] ?? 'bg-yellow-50 text-yellow-600';
                @endphp
                <tr class="hover:bg-gray-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-gray-700">#{{ $order->order_number ?? 'ZP-' . str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-4 text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-4 text-xs text-gray-600">
                        {{ $order->items->count() }} {{ $order->items->count() == 1 ? 'item' : 'items' }}
                    </td>
                    <td class="px-4 py-4 text-sm font-bold text-gray-900">₹{{ number_format($order->grand_total, 2) }}</td>
                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold {{ $pCls }} capitalize">
                            {{ ucfirst($order->payment_status ?? 'pending') }}
                        </span>
                    </td>
                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold {{ $sCls }} capitalize">
                            {{ str_replace('_', ' ', $order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('orders.show', $order->id) }}" class="border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-teal-50 hover:text-teal-600 hover:border-teal-200 transition px-3 py-1.5 rounded-lg">View Details</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-50">
            {{ $orders->links() }}
        </div>
        @endif
        @endif

    </div>

</main>


@endsection