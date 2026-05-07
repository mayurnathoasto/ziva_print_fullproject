<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    public function showCompleteForm()
    {
        return view('account.complete-profile');
    }

    public function saveProfile(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'city'      => 'required',
            'state'     => 'required',
            'pincode'   => 'required'
        ]);

        $user = Auth::user();

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $request->full_name,
                'city'      => $request->city,
                'state'     => $request->state,
                'pincode'   => $request->pincode,
            ]
        );

        $user->update(['is_profile_completed' => true]);

        return redirect()->route('dashboard');
    }

    public function showSettings()
    {
        $user = Auth::user()->load('profile');
        return view('account.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'          => 'required|string|max:200',
            'mobile'        => 'nullable|string|max:20',
            'business_name' => 'nullable|string|max:200',
            'gst_number'    => 'nullable|string|max:50',
        ]);

        $user->update(['name' => $request->name]);

        // Update or create profile
        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name'     => $request->name,
                'business_name' => $request->business_name,
                'gst_number'    => $request->gst_number,
            ]
        );

        // Update mobile only if changed and not taken
        if ($request->filled('mobile') && $request->mobile !== $user->mobile) {
            $exists = \App\Models\User::where('mobile', $request->mobile)
                ->where('id', '!=', $user->id)->exists();

            if ($exists) {
                return back()->withErrors(['mobile' => 'This mobile number is already registered.'])->withInput();
            }

            $user->update(['mobile' => $request->mobile]);
        }

        return redirect()->route('account.settings')->with('success', 'Profile updated successfully.');
    }
}