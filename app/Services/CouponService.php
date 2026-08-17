<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CouponService
{
    /**
     * Coupon code validate karke discount details return karta hai.
     */
    public function apply(string $code, float $orderAmount): array
    {
        $coupon = Coupon::whereRaw(
            'UPPER(code) = ?',
            [strtoupper(trim($code))]
        )->first();

        if (!$coupon) {
            return [
                'success' => false,
                'message' => 'Invalid coupon code.'
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Normal coupon validity check
        |--------------------------------------------------------------------------
        */

        $check = $coupon->checkValidity($orderAmount);

        if (!$check['valid']) {
            return [
                'success' => false,
                'message' => $check['message']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Check if current user already used this coupon
        |--------------------------------------------------------------------------
        */

        if (Auth::check()) {

            $alreadyUsed = $coupon->orders()
                ->where('user_id', Auth::id())
                ->where('payment_status', 'paid')
                ->exists();

            if ($alreadyUsed) {
                return [
                    'success' => false,
                    'message' => 'You have already used this coupon.'
                ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Calculate discount
        |--------------------------------------------------------------------------
        */

        $discount = $coupon->calculateDiscount($orderAmount);


        return [
            'success' => true,
            'message' => $check['message'],
            'coupon_id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => round($discount, 2),
            'final_total' => round($orderAmount - $discount, 2),
        ];
    }
}