@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12 md:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">Careers</h1>
            <div class="prose prose-teal max-w-none text-gray-600">
                <p class="text-lg mb-4">Join the team at ZivaPrint and help us revolutionize the custom printing industry!</p>
                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Open Positions</h3>
                <div class="border border-gray-100 rounded-xl p-6 mb-4 bg-gray-50">
                    <h4 class="font-bold text-gray-900">Pre-Press Technician</h4>
                    <p class="text-sm text-gray-500 mb-3">Full-time • On-site</p>
                    <p>We are looking for an experienced Pre-Press Technician to join our production team. You will be responsible for preparing customer files for print production.</p>
                </div>
                <div class="border border-gray-100 rounded-xl p-6 mb-4 bg-gray-50">
                    <h4 class="font-bold text-gray-900">Customer Support Representative</h4>
                    <p class="text-sm text-gray-500 mb-3">Full-time • Remote</p>
                    <p>Help our customers navigate their orders and resolve issues with a smile.</p>
                </div>
                <p class="mt-8">Don't see a position that fits your skills? Send your resume to <strong>careers@zivaprint.com</strong> and we'll keep you in mind for future openings.</p>
            </div>
        </div>
    </div>
</div>
@endsection
