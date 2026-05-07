@extends('layouts.dashboard')

@section('content')

<header class="flex items-center px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0">
    <div>
        <h1 class="text-lg font-bold text-gray-900">Account Settings</h1>
        <p class="text-[11px] text-gray-400 mt-0.5">Manage your profile and preferences.</p>
    </div>
</header>

<main class="flex-1 px-8 pt-8 pb-6 overflow-y-auto">
    <div class="max-w-2xl space-y-6">

        {{-- Flash Success --}}
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Profile Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-[13px] font-bold text-gray-900 mb-5">Profile Information</h2>

            {{-- Avatar --}}
            <div class="flex items-center gap-5 mb-6">
                <div class="relative">
                    <div class="h-16 w-16 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white font-bold text-xl">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">{{ $user->name ?? 'Your Name' }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $user->email ?? ($user->mobile ?? '—') }}</p>
                    <span class="inline-flex items-center px-2 py-0.5 bg-teal-50 text-teal-600 text-[10px] font-bold rounded-full mt-1.5">Customer</span>
                </div>
            </div>

            <form method="POST" action="{{ route('account.settings.update') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Mobile</label>
                        <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}" placeholder="+91 XXXXX XXXXX"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Email Address</label>
                    <input type="email" value="{{ $user->email ?? '—' }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-gray-50 outline-none" readonly>
                    <p class="text-[10px] text-gray-400 mt-1">Email cannot be changed. Contact support if needed.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Business Name</label>
                        <input type="text" name="business_name" value="{{ old('business_name', $user->profile?->business_name) }}"
                            placeholder="Your company name"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">GST Number</label>
                        <input type="text" name="gst_number" value="{{ old('gst_number', $user->profile?->gst_number) }}"
                            placeholder="22AAAAA0000A1Z5"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-teal-400 hover:bg-teal-500 text-white text-sm font-bold px-6 py-2.5 rounded-xl transition shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Account Info (read-only) --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="text-[13px] font-bold text-gray-900 mb-4">Account Information</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Member Since</span>
                    <span class="font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Login Type</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ $user->login_type ?? 'Mobile OTP' }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Last Login</span>
                    <span class="font-semibold text-gray-900">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'N/A' }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Account Status</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold
                        {{ $user->status === 'active' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-6">
            <h2 class="text-[13px] font-bold text-red-500 mb-1">Danger Zone</h2>
            <p class="text-xs text-gray-400 mb-4">These actions are permanent and cannot be undone.</p>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="border border-gray-200 text-sm font-bold text-gray-600 hover:bg-gray-50 px-4 py-2.5 rounded-xl transition">
                        Sign Out
                    </button>
                </form>
                <button onclick="document.getElementById('deleteAccountModal').classList.remove('hidden')"
                    class="border border-red-200 text-sm font-bold text-red-500 hover:bg-red-50 px-4 py-2.5 rounded-xl transition">
                    Delete Account
                </button>
            </div>
        </div>

    </div>
</main>

@endsection
