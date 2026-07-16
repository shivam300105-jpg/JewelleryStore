<x-layouts.shop :title="'Order #' . $order->id">
    <section class="max-w-3xl mx-auto px-6 py-16 text-center">
        <h1 class="font-royal text-3xl font-bold text-green-600 mb-4">Order Placed Successfully! 🎉</h1>
        <p class="text-gray-600 mb-1">Order ID: <strong>#{{ $order->id }}</strong></p>
        <p class="text-gray-600 mb-1">Total: <strong>₹{{ number_format($order->total_amount, 2) }}</strong></p>
        <p class="text-gray-600 mb-8">Status: <strong class="capitalize">{{ $order->status }}</strong></p>

        <div class="text-left bg-white border border-gray-100 rounded-xl p-5 space-y-3 mb-8">
            @foreach ($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span>{{ $item->product->name ?? 'Product' }} x {{ $item->quantity }}</span>
                    <span>₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>

        <a href="{{ route('shop.products') }}" class="btn-gold px-8 py-3 rounded-full font-medium inline-block">Continue Shopping</a>
    </section>
</x-layouts.shop>