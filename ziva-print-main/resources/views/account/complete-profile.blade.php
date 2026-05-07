@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Complete Profile</h2>

        <form method="POST" action="{{ route('profile.complete.save') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input
                    name="full_name"
                    placeholder="Full Name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                <input
                    name="city"
                    placeholder="City"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                <input
                    name="state"
                    placeholder="State"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pincode</label>
                <input
                    name="pincode"
                    placeholder="Pincode"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-xl bg-teal-400 hover:bg-teal-500 text-white font-semibold py-3 transition"
                >
                    Save Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection