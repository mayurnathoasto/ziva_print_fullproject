@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10 lg:py-14 pb-32 md:pb-14">

    {{-- ─── Flash Messages ──────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-700 text-[13px] font-medium flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-[13px] font-medium flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-[13px] font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ─── Mobile Header ───────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-6 md:hidden">
        <a href="javascript:history.back()" class="text-gray-900 hover:text-gray-600 transition p-2 -ml-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-[17px] font-bold text-gray-900 tracking-tight">Corporate Orders</h1>
        <div class="w-9"></div>
    </div>

    {{-- ─── Desktop Header ──────────────────────────────────────────────── --}}
    <div class="mb-10 hidden md:block">
        <h1 class="text-3xl sm:text-[34px] font-extrabold text-gray-900 tracking-tight mb-2">Corporate Orders</h1>
        <p class="text-gray-500 text-sm sm:text-base font-medium max-w-2xl">Unlock exclusive benefits for your organization. From personalized account management to flexible payment terms, we provide end-to-end printing solutions designed for scale.</p>
    </div>

    {{-- ─── Benefits Row ─────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">

        {{-- Volume Discounts --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-8 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-5 5a2 2 0 01-2.828 0l-7-7A2 2 0 013 8.172V5a2 2 0 012-2z"/>
                    </svg>
                </span>
                <h3 class="text-[14px] font-bold text-gray-900">Volume Discounts</h3>
            </div>
            <p class="text-[12px] text-gray-500 leading-relaxed">Access tiered pricing models that scale with your order volume. Save up to 40% on recurring large-scale print runs.</p>
        </div>

        {{-- Net-30 Terms --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-8 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </span>
                <h3 class="text-[14px] font-bold text-gray-900">Net-30 Terms</h3>
            </div>
            <p class="text-[12px] text-gray-500 leading-relaxed">Manage your cash flow better with Net-30 invoicing and purchase order support for qualified corporate accounts.</p>
        </div>

        {{-- Dedicated Account Management --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-8 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <h3 class="text-[14px] font-bold text-gray-900">Dedicated Account Management</h3>
            </div>
            <p class="text-[12px] text-gray-500 leading-relaxed">Get a single point of contact to handle your complex requirements, ensuring brand consistency across all products.</p>
        </div>

    </div>

    {{-- ─── Main Two-Column Layout ──────────────────────────────────────── --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start">

        {{-- ── Left Column: Inquiry Form ─────────────────────────────── --}}
        <div class="w-full lg:w-[62%]">

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 md:p-8">

                <div class="flex items-center gap-2.5 mb-1.5">
                    <span class="w-7 h-7 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </span>
                    <h2 class="text-[16px] font-bold text-gray-900">Corporate Inquiry Form</h2>
                </div>
                <p class="text-[12px] text-gray-400 mb-7 pl-[36px]">Fill out the details below and our corporate team will reach out within 4 business hours.</p>

                <form action="{{ route('corporate.inquiry') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Company Information --}}
                    <div class="mb-6">
                        <h3 class="text-[13px] font-bold text-gray-700 mb-4">Company Information</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Company Name</label>
                                <input type="text" name="company_name" value="{{ old('company_name') }}"
                                       placeholder="Enter full legal company name"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Tax ID / VAT <span class="text-gray-300 font-normal">(Optional)</span></label>
                                <input type="text" name="tax_id" value="{{ old('tax_id') }}"
                                       placeholder="e.g. 12-3456789"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Contact Name</label>
                                <input type="text" name="contact_name" value="{{ old('contact_name') }}"
                                       placeholder="Full name of procurement lead"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Business Email</label>
                                <input type="email" name="business_email" value="{{ old('business_email') }}"
                                       placeholder="email@company.com"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="border-t border-gray-100 mb-6"></div>

                    {{-- Order Requirements --}}
                    <div class="mb-6">
                        <h3 class="text-[13px] font-bold text-gray-700 mb-4">Order Requirements</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Expected Monthly Volume</label>
                                <input type="text" name="monthly_volume" value="{{ old('monthly_volume') }}"
                                       placeholder="e.g. 5,000 units/month"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       placeholder="+1 (555) 000-0000"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                            </div>

                        </div>

                        <div class="mb-4">
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Billing Address</label>
                            <input type="text" name="billing_address" value="{{ old('billing_address') }}"
                                   placeholder="Full corporate street address, City, State, ZIP"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300">
                        </div>

                        <div class="mb-4">
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Project Description &amp; Specific Needs</label>
                            <textarea name="project_description" rows="4"
                                      placeholder="Tell us about your upcoming projects, specific product needs, or any special logistical requirements..."
                                      class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[12px] text-gray-700 focus:bg-white focus:ring-2 focus:ring-[#9eccb3] focus:border-transparent outline-none transition placeholder-gray-300 resize-none">{{ old('project_description') }}</textarea>
                        </div>

                        {{-- File Upload --}}
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">Brand Assets &amp; Design Brief</label>
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer"
                                 onclick="document.getElementById('brand-assets').click()">
                                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                </svg>
                                <p class="text-[12px] font-semibold text-gray-500">Click to upload or drag and drop</p>
                                <p class="text-[10px] text-gray-400 mt-1">PDF, JPG, PNG or AI (Max 50 MB)</p>
                                <input type="file" id="brand-assets" name="brand_assets[]" multiple accept=".pdf,.jpg,.jpeg,.png,.ai" class="hidden" onchange="handleFileChange(this)">
                            </div>
                            <div id="file-list" class="mt-2 space-y-1 hidden"></div>
                        </div>

                    </div>

                    {{-- Submit Row --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 border-t border-gray-100">
                        <p class="text-[10px] text-gray-400 leading-relaxed max-w-xs">
                            By submitting this form, you agree to our <a href="#" class="underline hover:text-gray-600">Corporate Terms of Service</a> and acknowledge that your data will be handled according to our <a href="#" class="underline hover:text-gray-600">Privacy Policy</a>.
                        </p>
                        <button type="submit"
                                class="shrink-0 bg-[#9eccb3] hover:bg-[#8fbaa3] text-white px-8 py-3 rounded-xl font-bold text-[13px] transition shadow-md shadow-[#9eccb3]/25 whitespace-nowrap">
                            Submit Inquiry
                        </button>
                    </div>

                </form>
            </div>

            {{-- ── FAQ Section ───────────────────────────────────────── --}}
            <div class="mt-12">
                <div class="text-center mb-8">
                    <h2 class="text-[22px] font-extrabold text-gray-900 tracking-tight mb-1">Frequently Asked Corporate Questions</h2>
                    <p class="text-gray-500 text-sm">Everything you need to know about partnering with Ziva Print for your enterprise needs.</p>
                </div>

                <div class="space-y-3" id="faq-container">
                    @foreach($faqs as $index => $faq)
                    <div class="faq-item bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                        <button type="button"
                                onclick="toggleFaq({{ $index }})"
                                class="w-full flex items-center justify-between px-5 py-4 text-left gap-3">
                            <span class="text-[13px] font-semibold text-gray-800">{{ $faq['question'] }}</span>
                            <svg id="faq-icon-{{ $index }}" class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="faq-answer-{{ $index }}" class="hidden px-5 pb-4">
                            <p class="text-[12px] text-gray-500 leading-relaxed">{{ $faq['answer'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ── Right Column: Sidebar ──────────────────────────────────── --}}
        <div class="w-full lg:w-[38%] hidden md:block">
            <div class="sticky top-24 space-y-5">

                {{-- Direct Sales Line Card --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-7 h-7 rounded-full bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                        </span>
                        <h2 class="text-[14px] font-bold text-gray-900">Direct Sales Line</h2>
                    </div>

                    <p class="text-[12px] text-gray-500 mb-3">Speak directly with a Senior Account Executive for immediate assistance.</p>

                    <a href="tel:18009482677" class="block text-[22px] font-extrabold text-[#9eccb3] tracking-tight mb-4 hover:text-[#8fbaa3] transition">1-800-ZIVA-CORP</a>

                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-1.5 text-[11px] text-gray-500">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Response Time
                        </div>
                        <span class="text-[11px] font-bold bg-[#9eccb3]/15 text-[#9eccb3] px-2.5 py-1 rounded-full">&lt; 4 business hours</span>
                    </div>

                    <a href="#"
                       class="w-full flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-xl py-2.5 text-[12px] font-semibold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Request Virtual Meeting
                    </a>
                </div>

                {{-- What Happens Next Card --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6">
                    <h3 class="text-[14px] font-bold text-gray-900 mb-5">What happens next?</h3>
                    <div class="space-y-4">
                        @foreach([
                            ['Consultation', 'We review your volume and specific needs.'],
                            ['Pricing Proposal', 'Custom quote tailored to your business.'],
                            ['Sample Kit', 'We send you a premium corporate sample box.'],
                            ['Onboarding', 'Account setup and first order placement.'],
                        ] as $i => $step)
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full border-2 border-[#9eccb3] text-[#9eccb3] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div>
                                <span class="text-[12px] font-bold text-gray-700">{{ $step[0] }}:</span>
                                <span class="text-[12px] text-gray-500"> {{ $step[1] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Download Brochure --}}
                <a href="{{ route('corporate.brochure') }}"
                   class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4 flex items-center gap-3 hover:shadow-md transition group">
                    <span class="w-8 h-8 rounded-xl bg-[#9eccb3]/15 text-[#9eccb3] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                    <div class="flex-1">
                        <p class="text-[12px] font-bold text-gray-800 group-hover:text-[#9eccb3] transition">Download Corporate Brochure (PDF)</p>
                        <p class="text-[10px] text-gray-400">Full product catalog &amp; pricing guide</p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-[#9eccb3] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

            </div>
        </div>

    </div>
</div>

{{-- ─── Mobile Sticky Bottom Bar ────────────────────────────────────────── --}}
<div class="fixed bottom-16 left-0 right-0 bg-white border-t border-gray-100 px-4 py-3 md:hidden flex justify-between items-center z-50 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
    <div>
        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wide">Corporate</p>
        <p class="text-[15px] font-extrabold text-gray-900 leading-tight">Get in Touch</p>
    </div>
    <button onclick="document.getElementById('company_name') && document.getElementById('company_name').focus()"
            class="bg-[#9eccb3] hover:bg-[#8fbaa3] text-white px-6 py-3 rounded-xl font-bold text-[13px] shadow-sm transition">
        Start Inquiry
    </button>
</div>

<script>
// ─── FAQ ACCORDION ─────────────────────────────────────────────────────────
function toggleFaq(index) {
    const answer = document.getElementById('faq-answer-' + index);
    const icon   = document.getElementById('faq-icon-' + index);

    const isOpen = !answer.classList.contains('hidden');

    // Close all
    document.querySelectorAll('[id^="faq-answer-"]').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('[id^="faq-icon-"]').forEach(el => el.style.transform = '');

    // Open clicked (if was closed)
    if (!isOpen) {
        answer.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    }
}

// ─── FILE UPLOAD DISPLAY ───────────────────────────────────────────────────
function handleFileChange(input) {
    const fileList = document.getElementById('file-list');
    fileList.innerHTML = '';

    if (input.files.length === 0) {
        fileList.classList.add('hidden');
        return;
    }

    fileList.classList.remove('hidden');
    Array.from(input.files).forEach(file => {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2';
        div.innerHTML = `
            <svg class="w-3.5 h-3.5 text-[#9eccb3] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            <span class="text-[11px] text-gray-600 truncate flex-1">${file.name}</span>
            <span class="text-[10px] text-gray-400 shrink-0">${(file.size / 1024 / 1024).toFixed(1)} MB</span>
        `;
        fileList.appendChild(div);
    });
}
</script>

@endsection