<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount',
        'max_discount', 'usage_limit', 'used_count',
        'expires_at', 'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Check karta hai ki coupon abhi valid hai ya nahi — sab conditions ek jagah.
     * Returns ['valid' => bool, 'message' => string]
     */
    public function checkValidity(float $orderAmount): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'This coupon is no longer active.'];
        }

        if ($this->expires_at && now()->greaterThan($this->expires_at)) {
            return ['valid' => false, 'message' => 'This coupon has expired.'];
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon has reached its usage limit.'];
        }

        if ($this->min_order_amount && $orderAmount < $this->min_order_amount) {
            return ['valid' => false, 'message' => 'Minimum order amount of ₹' . number_format($this->min_order_amount, 2) . ' required.'];
        }

        return ['valid' => true, 'message' => 'Coupon applied successfully.'];
    }

    /**
     * Discount amount calculate karta hai order total ke hisab se.
     */
    public function calculateDiscount(float $orderAmount): float
    {
        if ($this->type === 'percentage') {
            $discount = $orderAmount * ($this->value / 100);
            if ($this->max_discount) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = $this->value;
        }

        // Discount kabhi order amount se zyada nahi ho sakta
        return min($discount, $orderAmount);
    }
}