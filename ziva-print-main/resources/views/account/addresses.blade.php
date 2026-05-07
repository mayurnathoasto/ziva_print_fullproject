@extends('layouts.dashboard')

@section('content')

<header class="flex items-center justify-between px-8 py-3.5 bg-white border-b border-gray-100 sticky top-0 z-10 shrink-0">
    <div>
        <h1 class="text-lg font-bold text-gray-900">Address Book</h1>
        <p class="text-[11px] text-gray-400 mt-0.5">Manage your saved delivery addresses.</p>
    </div>
    <button onclick="openAddressModal()"
        class="inline-flex items-center gap-2 bg-teal-400 hover:bg-teal-500 transition text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Add Address
    </button>
</header>

<main class="flex-1 px-8 pt-8 pb-6 overflow-y-auto">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        @forelse($addresses as $address)
        <div class="bg-white rounded-2xl border-2 {{ $address->is_default ? 'border-teal-300' : 'border-gray-100' }} shadow-sm p-5 relative">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-2">
                    @if($address->is_default)
                        <span class="inline-flex items-center px-2 py-0.5 bg-teal-50 text-teal-600 text-[10px] font-bold rounded-full">Default</span>
                    @endif
                    <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $address->label }}</span>
                </div>
                <div class="flex items-center gap-2">
                    {{-- Edit --}}
                    <button onclick="openEditModal({{ $address->id }}, '{{ addslashes($address->label) }}', '{{ addslashes($address->full_name) }}', '{{ addslashes($address->phone) }}', '{{ addslashes($address->address_line_1) }}', '{{ addslashes($address->address_line_2) }}', '{{ addslashes($address->city) }}', '{{ addslashes($address->state) }}', '{{ addslashes($address->pincode) }}', {{ $address->is_default ? 'true' : 'false' }})"
                        class="text-gray-400 hover:text-teal-500 transition" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                    </button>
                    {{-- Delete --}}
                    @if(!$address->is_default || $addresses->count() === 1)
                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('Delete this address?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-400 transition" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <h3 class="text-sm font-bold text-gray-900 mb-1">{{ $address->full_name }}</h3>
            <div class="text-xs text-gray-500 space-y-0.5 leading-relaxed">
                <p>{{ $address->address_line_1 }}{{ $address->address_line_2 ? ', ' . $address->address_line_2 : '' }}</p>
                <p>{{ $address->city }}, {{ $address->state }} – {{ $address->pincode }}</p>
                <p>{{ $address->country }}</p>
                <p class="mt-1.5 font-semibold text-gray-700">{{ $address->phone }}</p>
            </div>
            @if(!$address->is_default)
                <form method="POST" action="{{ route('account.addresses.setDefault', $address) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="text-[10px] font-bold text-teal-500 hover:text-teal-600 transition">Set as Default</button>
                </form>
            @endif
        </div>
        @empty
        @endforelse

        {{-- Add New Address Card --}}
        <button onclick="openAddressModal()"
            class="group flex flex-col items-center justify-center bg-gray-50 hover:bg-teal-50/40 border-2 border-dashed border-gray-200 hover:border-teal-300 rounded-2xl p-5 transition-all min-h-[160px]">
            <div class="h-10 w-10 rounded-full bg-gray-100 group-hover:bg-teal-100 flex items-center justify-center mb-2 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            </div>
            <p class="text-sm font-bold text-gray-600 group-hover:text-teal-600 transition">Add New Address</p>
            <p class="text-xs text-gray-400 mt-0.5">Home, Office or custom</p>
        </button>

    </div>
</main>

{{-- ===== ADD ADDRESS MODAL ===== --}}
<div id="addressModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 id="modalTitle" class="text-base font-bold text-gray-900">Add New Address</h2>
            <button onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="addressForm" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            {{-- Label --}}
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Address Type</label>
                <div class="flex gap-2">
                    @foreach(['Home','Office','Other'] as $lbl)
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="label" value="{{ $lbl }}" class="peer sr-only" {{ $lbl === 'Home' ? 'checked' : '' }}>
                        <span class="block text-center text-xs font-semibold border border-gray-200 rounded-lg py-2 peer-checked:border-teal-400 peer-checked:bg-teal-50 peer-checked:text-teal-700 transition">{{ $lbl }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Name & Phone --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Full Name *</label>
                    <input type="text" name="full_name" id="f_full_name" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Phone *</label>
                    <input type="text" name="phone" id="f_phone" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                </div>
            </div>

            {{-- Address Lines --}}
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Address Line 1 *</label>
                <input type="text" name="address_line_1" id="f_addr1" required placeholder="House no, Street, Area" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Address Line 2</label>
                <input type="text" name="address_line_2" id="f_addr2" placeholder="Landmark (optional)" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
            </div>

            {{-- City, State, Pincode --}}
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">City *</label>
                    <input type="text" name="city" id="f_city" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">State *</label>
                    <input type="text" name="state" id="f_state" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Pincode *</label>
                    <input type="text" name="pincode" id="f_pincode" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition">
                </div>
            </div>

            {{-- Default checkbox --}}
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="is_default" id="f_is_default" value="1" class="rounded border-gray-300 text-teal-500 focus:ring-teal-400">
                <span class="text-sm text-gray-700 font-medium">Set as default address</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeAddressModal()" class="flex-1 border border-gray-200 text-sm font-semibold text-gray-600 rounded-xl py-2.5 hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" class="flex-1 bg-teal-400 hover:bg-teal-500 text-white text-sm font-bold rounded-xl py-2.5 transition">Save Address</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const addUrl   = "{{ route('account.addresses.store') }}";
    const updateBaseUrl = "{{ url('account/addresses') }}";

    function openAddressModal() {
        document.getElementById('modalTitle').innerText = 'Add New Address';
        document.getElementById('addressForm').action = addUrl;
        document.getElementById('formMethod').value = 'POST';
        // Clear fields
        ['f_full_name','f_phone','f_addr1','f_addr2','f_city','f_state','f_pincode'].forEach(id => {
            document.getElementById(id).value = '';
        });
        document.getElementById('f_is_default').checked = false;
        document.querySelector('input[name="label"][value="Home"]').checked = true;
        document.getElementById('addressModal').classList.remove('hidden');
    }

    function openEditModal(id, label, full_name, phone, addr1, addr2, city, state, pincode, isDefault) {
        document.getElementById('modalTitle').innerText = 'Edit Address';
        document.getElementById('addressForm').action = updateBaseUrl + '/' + id;
        document.getElementById('formMethod').value = 'PUT';
        // Set fields
        document.getElementById('f_full_name').value = full_name;
        document.getElementById('f_phone').value = phone;
        document.getElementById('f_addr1').value = addr1;
        document.getElementById('f_addr2').value = addr2;
        document.getElementById('f_city').value = city;
        document.getElementById('f_state').value = state;
        document.getElementById('f_pincode').value = pincode;
        document.getElementById('f_is_default').checked = isDefault;
        // Set label radio
        const radio = document.querySelector(`input[name="label"][value="${label}"]`);
        if (radio) radio.checked = true;
        document.getElementById('addressModal').classList.remove('hidden');
    }

    function closeAddressModal() {
        document.getElementById('addressModal').classList.add('hidden');
    }

    // Close on backdrop click
    document.getElementById('addressModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddressModal();
    });
</script>
@endpush

@endsection
