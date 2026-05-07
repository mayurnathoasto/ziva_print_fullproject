@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12 md:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">Support & FAQ</h1>
            <div class="prose prose-teal max-w-none text-gray-600">
                <p class="text-lg mb-8">Find answers to the most commonly asked questions below. If you can't find what you're looking for, please contact our support team.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">How long does shipping take?</h3>
                <p class="mb-6">Standard shipping usually takes 3-5 business days. Express shipping options are available at checkout.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">What file formats do you accept for custom designs?</h3>
                <p class="mb-6">We recommend uploading high-resolution (300dpi) PDF, PNG, or JPEG files. For vector graphics, PDF is preferred.</p>

                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">Can I cancel my order?</h3>
                <p class="mb-6">Orders can be canceled within 1 hour of placement before they enter the production queue. Please contact support immediately.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">Do you offer bulk discounts?</h3>
                <p class="mb-6">Yes! Please visit our Bulk Orders page or contact our sales team for custom quotes on large volume orders.</p>
            </div>
        </div>
    </div>
</div>
@endsection
