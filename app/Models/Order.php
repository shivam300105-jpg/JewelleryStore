<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',

        'subtotal_amount',
        'coupon_id',
        'discount_amount',

        'total_amount',
        'status',
        'payment_status',
        'shipping_address',
        'phone',

        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}