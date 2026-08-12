<?php

namespace App\Services;

use App\Mail\PhoneOtpMail;
use App\Models\PhoneOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class PhoneOtpService
{
    const OTP_LENGTH = 6;
    const EXPIRY_MINUTES = 10;
    const MAX_ATTEMPTS = 3;

    /**
     * OTP generate karke user ke registered email pe bhejta hai (phone SMS ki jagah,
     * kyunki SMS ke liye India me DLT registration zaroori hai). Rate-limited: 1 phone
     * number 1 minute me sirf ek OTP request kar sakta hai (spam/abuse rokne ke liye).
     */
    public function sendOtp(string $phone): array
    {
        $normalizedPhone = preg_replace('/\s+/', '', $phone);

        $rateLimitKey = 'otp-send:' . $normalizedPhone;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return ['success' => false, 'message' => "Please wait {$seconds} seconds before requesting another OTP."];
        }

        $user = User::where('phone', $normalizedPhone)->first();
        if (!$user) {
            // Security: generic success jaisa response, taaki attacker registered numbers guess na kar sake
            RateLimiter::hit($rateLimitKey, 60);
            return ['success' => true, 'message' => 'If this number is registered, an OTP has been sent.'];
        }

        $otp = (string) random_int(100000, 999999);

        // Purane unused OTPs hata do isi number ke liye
        PhoneOtp::where('phone', $normalizedPhone)->delete();

        PhoneOtp::create([
            'phone' => $normalizedPhone,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        try {
            Mail::to($user->email)->send(new PhoneOtpMail($otp, self::EXPIRY_MINUTES));
        } catch (\Exception $e) {
            \Log::error('OTP email failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Could not send OTP. Please try again.'];
        }

        RateLimiter::hit($rateLimitKey, 60);

        return ['success' => true, 'message' => 'OTP sent to your registered email.'];
    }

    /**
     * OTP verify karta hai. 3 galat attempts ke baad OTP invalidate ho jata hai —
     * taaki koi brute-force se guess na kar sake.
     */
    /**
     * OTP check karta hai bina record delete kiye — sirf "is this correct?" ka
     * jawab deta hai, taaki UI is se aage step (password form) dikha sake.
     * Final verifyOtp() actual reset ke waqt phir se poora validate karega.
     */
    public function peekOtp(string $phone, string $otp): array
    {
        $phone = preg_replace('/\s+/', '', $phone);
        $record = PhoneOtp::where('phone', $phone)->latest('id')->first();

        if (!$record) {
            return ['success' => false, 'message' => 'No OTP request found. Please request a new one.'];
        }

        if (now()->greaterThan($record->expires_at)) {
            return ['success' => false, 'message' => 'This OTP has expired. Please request a new one.'];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return ['success' => false, 'message' => 'Too many incorrect attempts. Please request a new OTP.'];
        }

        if (!Hash::check($otp, $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = self::MAX_ATTEMPTS - $record->attempts;
            return ['success' => false, 'message' => "Incorrect OTP. {$remaining} attempt(s) remaining."];
        }

        return ['success' => true, 'message' => 'OTP verified.'];
    }

    public function verifyOtp(string $phone, string $otp): array
    {
        $phone = preg_replace('/\s+/', '', $phone);
        $record = PhoneOtp::where('phone', $phone)->latest('id')->first();

        if (!$record) {
            return ['success' => false, 'message' => 'No OTP request found. Please request a new one.'];
        }

        if (now()->greaterThan($record->expires_at)) {
            $record->delete();
            return ['success' => false, 'message' => 'This OTP has expired. Please request a new one.'];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->delete();
            return ['success' => false, 'message' => 'Too many incorrect attempts. Please request a new OTP.'];
        }

        if (!Hash::check($otp, $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = self::MAX_ATTEMPTS - $record->attempts;
            return ['success' => false, 'message' => "Incorrect OTP. {$remaining} attempt(s) remaining."];
        }

        $record->delete(); // ek baar use hote hi OTP hamesha ke liye khatam
        return ['success' => true, 'message' => 'OTP verified.'];
    }
}