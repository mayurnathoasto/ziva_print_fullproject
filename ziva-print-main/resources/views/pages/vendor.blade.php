@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12 md:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">Become a Vendor (Vendor Shipping)</h1>
            <div class="prose prose-teal max-w-none text-gray-600">
                <p class="text-lg mb-4">Partner with ZivaPrint and grow your printing capabilities globally without the overhead.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Why Partner with Us?</h3>
                <p>As a verified ZivaPrint vendor, you gain access to our extensive network of clients requesting high-volume and high-quality prints. We handle the customer logistics, and you focus on what you do best: printing.</p>

                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Vendor Shipping Policy</h3>
                <p>All approved vendors must adhere to strict SLAs (Service Level Agreements) regarding output quality and shipping times. Our Vendor Portal provides seamless integration for White Label shipping directly from your facility to the customer.</p>
                
                <div class="mt-8 p-6 bg-teal-50 border border-teal-100 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 m-0">Ready to join our network?</h4>
                        <p class="text-sm text-gray-600 mt-1 m-0">Apply today and our vendor onboarding team will review your application.</p>
                    </div>
                    <a href="#" class="px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white font-bold rounded-xl transition-colors shrink-0">
                        Apply Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
