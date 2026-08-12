<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PhoneOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PhonePasswordResetController extends Controller
{
    public function showRequestForm()
    {
        return view('auth.phone-forgot-password');
    }

    public function sendOtp(Request $request, PhoneOtpService $otpService)
    {
        \Log::info('Controller sendOtp HIT. Phone: ' . $request->phone);
        $request->validate(['phone' => 'required|string']);

        // Security: hum generic message dete hain chahe number registered ho ya na ho,
        // taaki attacker ko pata na chale konse numbers system me registered hain.
        $user = User::where('phone', $request->phone)->first();

        if ($user) {
            $result = $otpService->sendOtp($request->phone);
            if (!$result['success']) {
                return back()->withErrors(['phone' => $result['message']]);
            }
        }

        return redirect()->route('phone-password.verify-form', ['phone' => $request->phone])
            ->with('status', 'If this number is registered, an OTP has been sent.');
    }

    public function showVerifyForm(Request $request)
    {
        return view('auth.phone-verify-otp', ['phone' => $request->query('phone')]);
    }

    public function checkOtp(Request $request, PhoneOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        // Sirf validate karta hai — OTP record ko delete nahi karta, taaki
        // final verifyAndReset() step usko phir se confirm kar sake.
        $result = $otpService->peekOtp($request->phone, $request->otp);

        return response()->json($result);
    }

    public function verifyAndReset(Request $request, PhoneOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $result = $otpService->verifyOtp($request->phone, $request->otp);

        if (!$result['success']) {
            return back()->withErrors(['otp' => $result['message']])->withInput($request->only('phone'));
        }

        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return back()->withErrors(['phone' => 'No account found with this phone number.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('login')->with('status', 'Password reset successfully. Please log in.');
    }
}