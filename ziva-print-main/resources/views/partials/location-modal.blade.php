@php
    $customerLocation = session('customer_location');
@endphp

<div id="locationModal"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Choose your location</h3>
                <p class="text-sm text-gray-500 mt-1">We use this to show services available near you.</p>
            </div>
            <button type="button"
                    onclick="window.ZivaLocation.closeModal()"
                    class="rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-800">
                ✕
            </button>
        </div>

        <div class="p-5 space-y-5">
            <button type="button"
                    id="useCurrentLocationBtn"
                    class="w-full rounded-xl bg-black px-4 py-3 text-sm font-medium text-white hover:opacity-90">
                Use current location
            </button>

            <div>
                <label for="google_places_input" class="mb-2 block text-sm font-medium text-gray-700">
                    Search location
                </label>
                <input type="text"
                       id="google_places_input"
                       placeholder="Search your delivery location"
                       class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-black focus:ring-0">
                <p class="mt-2 text-xs text-gray-500">
                    Search with Google Places for accurate serviceability.
                </p>
            </div>

            <div id="locationStatusBox"
                 class="hidden rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700">
            </div>

            @if($customerLocation)
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    Current location:
                    <span class="font-medium">{{ $customerLocation['city'] ?? 'Saved location' }}</span>
                    @if(!empty($customerLocation['formatted_address']))
                        <div class="mt-1 text-xs text-green-700">{{ $customerLocation['formatted_address'] }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center justify-between border-t bg-gray-50 px-5 py-4">
            <button type="button"
                    onclick="window.ZivaLocation.clearLocation()"
                    class="text-sm font-medium text-red-600 hover:text-red-700">
                Clear location
            </button>

            <button type="button"
                    onclick="window.ZivaLocation.closeModal()"
                    class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Close
            </button>
        </div>
    </div>
</div>