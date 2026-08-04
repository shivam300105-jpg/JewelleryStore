<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load('items.product', 'user');
    }

    public function build()
    {
        return $this->subject('Your Order Confirmation — ' . $this->order->order_number)
            ->view('emails.order-confirmation');
    }
}