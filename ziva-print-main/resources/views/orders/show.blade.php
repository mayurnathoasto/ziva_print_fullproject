@extends('layouts.dashboard')

@section('content')

<header class="flex items-center justify-between px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0 gap-4">
    <div class="flex items-center gap-3">
        <a href="{{ route('orders.index') }}" class="text-gray-400 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
        </a>
        <div>
            <h1 class="text-sm font-bold text-gray-900">Order #{{ $order->order_number ?? str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-[11px] text-gray-400 mt-0.5">{{ $order->created_at->format('M d, Y · h:i A') }}</p>
        </div>
    </div>
    @php
        $statusMap = [
            'pending'    => 'bg-yellow-50 text-yellow-600 border-yellow-200',
            'processing' => 'bg-blue-50 text-blue-600 border-blue-200',
            'assigned'   => 'bg-indigo-50 text-indigo-600 border-indigo-200',
            'shipped'    => 'bg-teal-50 text-teal-600 border-teal-200',
            'delivered'  => 'bg-green-50 text-green-600 border-green-200',
            'completed'  => 'bg-green-50 text-green-600 border-green-200',
            'on_hold'    => 'bg-orange-50 text-orange-600 border-orange-200',
            'cancelled'  => 'bg-red-50 text-red-500 border-red-200',
        ];
        $sCls = $statusMap[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
    @endphp
    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold border {{ $sCls }} capitalize">
        {{ str_replace('_', ' ', $order->status) }}
    </span>
</header>

<main class="flex-1 px-8 pt-8 pb-6 overflow-y-auto">

    <div class="grid grid-cols-3 gap-6">

        {{-- Left: Items --}}
        <div class="col-span-2 space-y-4">

            <h2 class="text-[15px] font-bold text-gray-900 mb-1">Order Items</h2>

            @foreach($order->items as $item)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start gap-4">
                    <div class="h-16 w-16 rounded-xl bg-teal-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-bold text-gray-900 mb-1">{{ $item->product_name_snapshot ?? 'Product' }}</h3>
                        <p class="text-xs text-gray-500 mb-2">Quantity: {{ $item->quantity }}</p>

                        @if($item->selectedOptions->count())
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach($item->selectedOptions as $opt)
                            <span class="inline-flex items-center px-2.5 py-1 bg-gray-50 border border-gray-200 rounded-lg text-[10px] font-semibold text-gray-600">
                                {{ $opt->group_name_snapshot }}: {{ $opt->value_label_snapshot }}
                            </span>
                            @endforeach
                        </div>
                        @endif

                        @if($item->uploads->count())
                        <div class="flex gap-2 mt-2">
                            @foreach($item->uploads as $upload)
                            @php
                                $viewUrl = $upload->design_preview_url ?: $upload->file_url;
                            @endphp
                            <a href="{{ $viewUrl }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-600 hover:text-teal-700 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 13l-3 3m0 0l-3-3m3 3V8m0 13a9 9 0 110-18 9 9 0 010 18z" /></svg>
                                View Design
                            </a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <p class="text-sm font-bold text-gray-900 shrink-0">₹{{ number_format($item->line_total, 2) }}</p>
                </div>
            </div>
            @endforeach

        </div>

        {{-- Right: Summary + Shipping --}}
        <div class="space-y-4">

            {{-- Order Summary --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-bold text-gray-900 mb-4">Order Summary</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->shipping_amount > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span class="font-semibold">₹{{ number_format($order->shipping_amount, 2) }}</span>
                    </div>
                    @endif
                    @if($order->tax_amount > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>GST / Tax</span>
                        <span class="font-semibold">₹{{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="border-t border-gray-100 pt-2.5 flex justify-between text-gray-900 font-bold text-base">
                        <span>Grand Total</span>
                        <span>₹{{ number_format($order->grand_total, 2) }}</span>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Payment Status</p>
                    @php $pMap = ['paid'=>'bg-green-50 text-green-600','pending'=>'bg-yellow-50 text-yellow-600','failed'=>'bg-red-50 text-red-500']; @endphp
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold {{ $pMap[$order->payment_status ?? 'pending'] ?? 'bg-gray-100 text-gray-600' }} capitalize">
                        {{ ucfirst($order->payment_status ?? 'pending') }}
                    </span>
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-bold text-gray-900 mb-4">Shipping Address</h2>
                <div class="text-xs text-gray-600 space-y-1 leading-relaxed">
                    <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                    <p>{{ $order->customer_phone }}</p>
                    <p>{{ $order->address_line_1 }}{{ $order->address_line_2 ? ', ' . $order->address_line_2 : '' }}</p>
                    <p>{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} – {{ $order->pincode }}</p>
                    <p>{{ $order->country ?? 'India' }}</p>
                </div>
            </div>

        </div>

    </div>

</main>

@endsection
