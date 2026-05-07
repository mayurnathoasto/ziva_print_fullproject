@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12 md:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">Shipping Policy</h1>
            <div class="prose prose-teal max-w-none text-gray-600">
                <p class="mb-4">Thank you for visiting and shopping at ZivaPrint. Following are the terms and conditions that constitute our Shipping Policy.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Shipment Processing Time</h3>
                <p>All orders are processed within 1-2 business days. Orders are not shipped or delivered on weekends or holidays.</p>
                <p>If we are experiencing a high volume of orders, shipments may be delayed by a few days. Please allow additional days in transit for delivery. If there will be a significant delay in shipment of your order, we will contact you via email or telephone.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Shipping Rates & Delivery Estimates</h3>
                <p>Shipping charges for your order will be calculated and displayed at checkout.</p>
                <ul class="list-disc pl-5 mt-4 space-y-2">
                    <li><strong>Standard Delivery:</strong> 3-5 business days</li>
                    <li><strong>Express Delivery:</strong> 1-2 business days</li>
                </ul>
                
                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Shipment Confirmation & Order Tracking</h3>
                <p>You will receive a Shipment Confirmation email once your order has shipped containing your tracking number(s). The tracking number will be active within 24 hours.</p>
            </div>
        </div>
    </div>
</div>
@endsection
