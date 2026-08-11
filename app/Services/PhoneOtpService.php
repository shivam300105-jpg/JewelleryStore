<?php

namespace App\Services;

use App\Models\PhoneOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Twilio\Rest\Client;

class PhoneOtpService
{
    const OTP_LENGTH = 6;
    const EXPIRY_MINUTES = 10;
    const MAX_ATTEMPTS = 3;

    /**
     * OTP generate karke Twilio se bhejta hai. Rate-limited: 1 phone number
     * 1 minute me sirf ek OTP request kar sakta hai (spam/abuse rokne ke liye).
     */
    public function sendOtp(string $phone): array
    {
        $rateLimitKey = 'otp-send:' . $phone;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return ['success' => false, 'message' => "Please wait {$seconds} seconds before requesting another OTP."];
        }

        $otp = (string) random_int(100000, 999999);

        // Purane unused OTPs hata do isi number ke liye
        PhoneOtp::where('phone', $phone)->delete();

        PhoneOtp::create([
            'phone' => $phone,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        try {
            $client = new Client(config('services.twilio.sid'), config('services.twilio.auth_token'));
            $client->messages->create($phone, [
                'from' => config('services.twilio.from'),
                'body' => "Your A.S Jewellers verification code is: {$otp}. It expires in " . self::EXPIRY_MINUTES . " minutes. Do not share this code with anyone.",
            ]);
        } catch (\Exception $e) {
            \Log::error('Twilio SMS failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Could not send SMS. Please check the phone number and try again.'];
        }

        RateLimiter::hit($rateLimitKey, 60);

        return ['success' => true, 'message' => 'OTP sent successfully.'];
    }

    /**
     * OTP verify karta hai. 3 galat attempts ke baad OTP invalidate ho jata hai —
     * taaki koi brute-force se guess na kar sake.
     */
    public function verifyOtp(string $phone, string $otp): array
    {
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