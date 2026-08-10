<x-layouts.shop :title="'Order #' . $order->id">
    <section class="max-w-3xl mx-auto px-6 py-16 text-center">
        <h1 class="font-royal text-3xl font-bold text-green-600 mb-4">Order Placed Successfully! 🎉</h1>
        <p class="text-gray-600 mb-1">Order ID: <strong>#{{ $order->id }}</strong></p>
        <p class="text-gray-600 mb-1">Total: <strong>₹{{ number_format($order->total_amount, 2) }}</strong></p>
        <p class="text-gray-600 mb-8">Status: <strong class="capitalize">{{ $order->status }}</strong></p>

        <div class="text-left bg-white border border-gray-100 rounded-xl p-5 space-y-3 mb-8">
            @foreach ($order->items as $item)
                <div class="flex justify-between items-start text-sm">
                    <div>
                        <span>{{ $item->product->name ?? 'Product' }} x {{ $item->quantity }}</span>
                        @if ($item->custom_design_request_id && $item->customDesignRequest)
                            <div class="mt-1">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Custom Design</span>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $item->customDesignRequest->weight_grams }}g {{ ucfirst($item->customDesignRequest->metal_type) }}
                                    @if ($item->customDesignRequest->wants_diamond) &middot; {{ $item->customDesignRequest->diamond_count }}×{{ $item->customDesignRequest->diamond_carat }}ct Diamond @endif
                                    @if ($item->customDesignRequest->wants_stone) &middot; {{ $item->customDesignRequest->stone_carat }}ct {{ ucfirst($item->customDesignRequest->stone_type) }} @endif
                                </p>
                            </div>
                        @endif
                    </div>
                    <span class="whitespace-nowrap">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>

        <a href="{{ route('shop.products') }}" class="btn-gold px-8 py-3 rounded-full font-medium inline-block">Continue Shopping</a>
    </section>
</x-layouts.shop>