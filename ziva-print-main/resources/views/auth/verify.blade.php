@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Verify OTP</h2>

        @if(session('otp'))
            <div class="mb-4 rounded-lg bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-800">
                DEV OTP: <strong>{{ session('otp') }}</strong>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('auth.verify.otp') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="identifier" value="{{ session('identifier') }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">OTP</label>
                <input
                    type="text"
                    name="otp"
                    placeholder="Enter OTP"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-teal-400 hover:bg-teal-500 text-white font-semibold py-3 transition"
            >
                Verify OTP
            </button>
        </form>
    </div>
</div>
@endsection