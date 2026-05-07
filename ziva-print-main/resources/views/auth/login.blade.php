@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Login</h2>

        <form method="POST" action="{{ route('auth.request.otp') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email or Mobile</label>
                <input
                    type="text"
                    name="identifier"
                    placeholder="Enter email or mobile"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-teal-400 hover:bg-teal-500 text-white font-semibold py-3 transition"
            >
                Send OTP
            </button>
        </form>
    </div>
</div>
@endsection