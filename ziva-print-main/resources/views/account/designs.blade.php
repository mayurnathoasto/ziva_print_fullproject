@extends('layouts.dashboard')

@section('content')

<header class="flex items-center justify-between px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0">
    <div>
        <h1 class="text-lg font-bold text-gray-900">Saved Designs</h1>
        <p class="text-[11px] text-gray-400 mt-0.5">Your design library — all uploaded artwork from your orders.</p>
    </div>
    <a href="{{ route('products.index') }}"
        class="inline-flex items-center gap-2 bg-teal-400 hover:bg-teal-500 transition text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
        New Order
    </a>
</header>

<main class="flex-1 px-8 pt-8 pb-6 overflow-y-auto">

    @if($designs->isEmpty())
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="h-20 w-20 rounded-full bg-gray-100 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="text-lg font-bold text-gray-800 mb-2">No Designs Yet</h2>
            <p class="text-sm text-gray-500 mb-6 max-w-sm">Your uploaded artwork from orders will appear here. Place an order to upload your first design.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-teal-400 hover:bg-teal-500 text-white text-sm font-bold px-6 py-3 rounded-xl transition shadow-sm">
                Browse Products
            </a>
        </div>

    @else

        {{-- Design Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-8">

            @foreach($designs as $design)
            <div class="group cursor-pointer">
                <div class="aspect-[3/4] rounded-xl bg-gray-100 overflow-hidden mb-2.5 group-hover:shadow-lg transition-all relative border border-gray-100">

                    {{-- Preview Image or PDF Icon --}}
                    @if($design->design_preview_url)
                        <img src="{{ $design->design_preview_url }}" alt="{{ $design->original_name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @elseif($design->file_type === 'application/pdf')
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-red-50 to-red-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-[10px] font-bold text-red-400 uppercase tracking-wide">PDF</span>
                        </div>
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-50 to-teal-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-teal-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif

                    {{-- Design Type Badge --}}
                    <div class="absolute top-2 left-2">
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wide
                            {{ $design->design_type === 'online' ? 'bg-teal-400 text-white' : 'bg-gray-800 text-white' }}">
                            {{ $design->design_type === 'online' ? 'Online' : 'Uploaded' }}
                        </span>
                    </div>

                    {{-- Hover Actions --}}
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center gap-2">
                        @if($design->file_url)
                            <a href="{{ $design->file_url }}" target="_blank"
                                class="h-8 w-8 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-teal-50 transition" title="Download">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </a>
                        @endif
                        <a href="{{ route('orders.show', $design->orderItem->order->id) }}"
                            class="h-8 w-8 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-teal-50 transition" title="View Order">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Design Name --}}
                <p class="text-[12px] font-semibold text-gray-800 truncate group-hover:text-teal-600 transition">
                    {{ $design->original_name ?? 'Design File' }}
                </p>
                <p class="text-[10px] text-gray-400 mt-0.5">
                    {{ $design->orderItem->order->order_number ?? '' }} · {{ $design->created_at->diffForHumans() }}
                </p>
            </div>
            @endforeach

        </div>
    @endif

</main>

@endsection
