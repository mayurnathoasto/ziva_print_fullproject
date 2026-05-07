<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OtpLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function requestOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required'
        ]);

        $identifier = $request->identifier;

        $channel = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $otp = rand(100000, 999999);

        OtpCode::create([
            'identifier' => $identifier,
            'channel' => $channel,
            'otp_code' => $otp,
            'expires_at' => now()->addMinutes(5)
        ]);

        // DEV MODE: show OTP on screen
        return redirect()->route('auth.verify.form')->with([
            'identifier' => $identifier,
            'otp' => $otp
        ]);
    }

    public function showVerify()
    {
        return view('auth.verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required',
            'otp' => 'required'
        ]);

        $record = OtpCode::where('identifier', $request->identifier)
            ->where('otp_code', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        $record->update([
            'is_used' => true,
            'verified_at' => now()
        ]);

        $identifier = $request->identifier;

        $channel = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $user = User::where($channel, $identifier)->first();

        if (!$user) {

            $user = User::create([
                $channel => $identifier,
                'role' => 'customer',
                'login_type' => $channel,
                'is_profile_completed' => false
            ]);

        }

        Auth::login($user);

        if (!$user->is_profile_completed) {
            return redirect()->route('profile.complete');
        }

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}