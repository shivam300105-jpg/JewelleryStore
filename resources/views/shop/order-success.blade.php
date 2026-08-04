<x-layouts.shop :title="'Order Confirmed — Jewellery Store'">
    <section class="max-w-2xl mx-auto px-6 py-24 text-center">
        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="font-royal text-3xl font-bold text-gray-800 mb-3">Order Confirmed!</h1>
        <p class="text-gray-600 mb-2">Your order <span class="font-semibold text-brand">{{ $order->order_number }}</span> has been placed successfully.</p>
        <p class="text-gray-500 text-sm mb-8">Payment status: {{ ucfirst($order->payment_status) }}</p>
        <a href="{{ route('shop.home') }}" class="btn-gold px-8 py-3 rounded-full font-medium inline-block">Continue Shopping</a>
    </section>
</x-layouts.shop>