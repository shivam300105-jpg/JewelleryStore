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

        <div class="text-left bg-white border border-gray-100 rounded-xl p-5 space-y-3 mb-8">
            @foreach ($order->items as $item)
                <div class="flex justify-between items-start text-sm">
                    <div>
                        <span>{{ ($item->custom_design_request_id && $item->customDesignRequest) ? ($item->customDesignRequest->title ?? $item->product->name) : ($item->product->name ?? 'Product') }} x {{ $item->quantity }}</span>
                        @if ($item->custom_design_request_id && $item->customDesignRequest)
                            <div class="mt-1">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Custom Design</span>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $item->customDesignRequest->weight_grams }}g {{ ucfirst($item->customDesignRequest->metal_type) }} {{ $item->customDesignRequest->purity }}
                                    @if ($item->customDesignRequest->size) &middot; Size {{ $item->customDesignRequest->size }} @endif
                                    @if ($item->customDesignRequest->wants_diamond) &middot; {{ $item->customDesignRequest->diamond_count }}×{{ $item->customDesignRequest->diamond_carat }}ct {{ ucfirst($item->customDesignRequest->diamond_shape) }} Diamond @endif
                                    @if ($item->customDesignRequest->wants_stone) &middot; {{ $item->customDesignRequest->stone_carat }}ct {{ ucfirst($item->customDesignRequest->stone_type) }} @endif
                                </p>
                            </div>
                        @endif
                    </div>
                    <span class="whitespace-nowrap">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('shop.orders.invoice', $order) }}" class="px-8 py-3 rounded-full font-medium inline-block border-2 border-brand text-brand hover:bg-brand hover:text-white transition">Download Invoice</a>
            <a href="{{ route('shop.home') }}" class="btn-gold px-8 py-3 rounded-full font-medium inline-block">Continue Shopping</a>
        </div>
    </section>
</x-layouts.shop>