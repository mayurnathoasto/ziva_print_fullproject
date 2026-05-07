<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->orderByDesc('created_at')->get();
        return view('account.addresses', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'         => 'nullable|string|max:50',
            'full_name'     => 'required|string|max:200',
            'phone'         => 'required|string|max:20',
            'address_line_1'=> 'required|string|max:255',
            'address_line_2'=> 'nullable|string|max:255',
            'city'          => 'required|string|max:120',
            'state'         => 'required|string|max:120',
            'pincode'       => 'required|string|max:20',
        ]);

        $user = Auth::user();

        // If this is first address or set as default
        $makeDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label'          => $request->label ?: 'Home',
            'full_name'      => $request->full_name,
            'phone'          => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city'           => $request->city,
            'state'          => $request->state,
            'pincode'        => $request->pincode,
            'country'        => 'India',
            'is_default'     => $makeDefault,
        ]);

        return redirect()->route('account.addresses')->with('success', 'Address added successfully.');
    }

    public function update(Request $request, UserAddress $address)
    {
        // Security: only own addresses
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'label'         => 'nullable|string|max:50',
            'full_name'     => 'required|string|max:200',
            'phone'         => 'required|string|max:20',
            'address_line_1'=> 'required|string|max:255',
            'address_line_2'=> 'nullable|string|max:255',
            'city'          => 'required|string|max:120',
            'state'         => 'required|string|max:120',
            'pincode'       => 'required|string|max:20',
        ]);

        if ($request->boolean('is_default')) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        $address->update([
            'label'          => $request->label ?: 'Home',
            'full_name'      => $request->full_name,
            'phone'          => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city'           => $request->city,
            'state'          => $request->state,
            'pincode'        => $request->pincode,
            'is_default'     => $request->boolean('is_default'),
        ]);

        return redirect()->route('account.addresses')->with('success', 'Address updated successfully.');
    }

    public function destroy(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, make first remaining one default
        if ($wasDefault) {
            Auth::user()->addresses()->first()?->update(['is_default' => true]);
        }

        return redirect()->route('account.addresses')->with('success', 'Address deleted.');
    }

    public function setDefault(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('account.addresses')->with('success', 'Default address updated.');
    }
}
