<x-layouts.shop :title="'Order #' . $order->order_number">
    <section class="max-w-3xl mx-auto px-6 py-16">

        <div class="text-center mb-10">
            <p class="text-sm text-gray-500">Order Number</p>
            <h1 class="font-royal text-2xl font-bold text-gray-800 mb-1">{{ $order->order_number }}</h1>
            <p class="text-sm text-gray-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>

        @if ($order->status === 'cancelled')
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-5 text-center mb-10">
                <p class="font-semibold">This order has been cancelled.</p>
            </div>
        @else
            @php
                $steps = ['pending' => 'Placed', 'processing' => 'Confirmed', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
                $statusOrder = array_keys($steps);
                $currentIndex = array_search($order->status, $statusOrder);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp

            <div class="mb-12">
                <div class="flex items-center">
                    @foreach ($steps as $key => $label)
                        @php $i = $loop->index; @endphp

                        <div class="flex flex-col items-center flex-shrink-0">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold border-2 transition-all
                                {{ $i <= $currentIndex ? 'bg-brand border-brand text-white' : 'bg-white border-gray-200 text-gray-400' }}">
                                @if ($i < $currentIndex)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    {{ $i + 1 }}
                                @endif
                            </div>
                            <p class="text-xs mt-2 font-medium text-center {{ $i <= $currentIndex ? 'text-brand' : 'text-gray-400' }}" style="width: 80px;">
                                {{ $label }}
                            </p>
                        </div>

                        @if (!$loop->last)
                            <div class="flex-1 h-0.5 mx-1 -mt-5 {{ $i < $currentIndex ? 'bg-brand' : 'bg-gray-200' }}"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex justify-between text-sm text-gray-600 mb-6 px-1">
            <span>Total Amount</span>
            <strong class="text-gray-800">₹{{ number_format($order->total_amount, 2) }}</strong>
        </div>

        <div class="text-left bg-white border border-gray-100 rounded-xl p-5 space-y-3 mb-8">
            @foreach ($order->items as $item)
                <div class="flex justify-between items-start text-sm border-b border-gray-50 last:border-0 pb-3 last:pb-0">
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

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('shop.orders') }}" class="text-center px-8 py-3 rounded-full font-medium border border-brand/30 text-brand hover:bg-brand hover:text-white transition-all">
                Back to My Orders
            </a>
            <a href="{{ route('shop.products') }}" class="btn-gold px-8 py-3 rounded-full font-medium text-center">
                Continue Shopping
            </a>
        </div>

    </section>
</x-layouts.shop>