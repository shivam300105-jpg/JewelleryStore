<x-layouts.shop :title="'My Cart — Jewellery Store'">

    <section class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="font-royal text-3xl font-bold text-gray-800 mb-10">My Shopping Cart</h1>

        @if ($cartItems->isEmpty())
            <p class="text-gray-500 mb-6">Your cart is empty.</p>
            <a href="{{ route('shop.products') }}" class="btn-gold px-6 py-3 rounded-full inline-block font-medium">Continue Shopping</a>
        @else
            <div class="space-y-4">
                @foreach ($cartItems as $item)
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 bg-white border border-gray-100 shadow-sm rounded-xl p-4">
                        <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-50 flex-shrink-0">
                            @if ($item->custom_design_request_id && $item->customDesignRequest && $item->customDesignRequest->images->count())
                                <img src="{{ asset('storage/' . $item->customDesignRequest->images->first()->image_path) }}" class="w-full h-full object-cover">
                            @elseif ($item->product->primaryImage)
                                <img src="{{ image_url($item->product->primaryImage->image_path) }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <div class="flex-1 min-w-[140px]">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-gray-800 font-medium">{{ ($item->custom_design_request_id && $item->customDesignRequest) ? ($item->customDesignRequest->title ?? $item->product->name) : $item->product->name }}</h3>
                                @if ($item->custom_design_request_id)
                                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Custom Design</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500">₹{{ number_format($item->display_price, 2) }}</p>
                            @if ($item->custom_design_request_id && $item->customDesignRequest)
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $item->customDesignRequest->weight_grams }}g {{ ucfirst($item->customDesignRequest->metal_type) }} {{ $item->customDesignRequest->purity }}
                                    @if ($item->customDesignRequest->size) &middot; Size {{ $item->customDesignRequest->size }} @endif
                                    @if ($item->customDesignRequest->wants_diamond) &middot; {{ $item->customDesignRequest->diamond_count }}×{{ $item->customDesignRequest->diamond_carat }}ct {{ ucfirst($item->customDesignRequest->diamond_shape) }} Diamond @endif
                                    @if ($item->customDesignRequest->wants_stone) &middot; {{ $item->customDesignRequest->stone_carat }}ct {{ ucfirst($item->customDesignRequest->stone_type) }} @endif
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto justify-start">
                            <form action="{{ route('shop.cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 border border-gray-300 rounded px-2 py-1 text-sm">
                                <button
                                    type="submit"
                                    class="text-xs text-brand border border-brand px-3 py-1.5 rounded-full transition duration-300 hover:text-[#C9A227] hover:border-[#C9A227] whitespace-nowrap">
                                    Update
                                </button>
                            </form>

                            <p class="text-brand font-semibold whitespace-nowrap">₹{{ number_format($item->display_price * $item->quantity, 2) }}</p>

                            <form action="{{ route('shop.cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm whitespace-nowrap">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="max-w-md ml-auto mt-10">

                {{-- COUPON BOX --}}
                <div class="bg-white border border-gray-100 rounded-xl p-5 mb-6">

                    @if ($couponResult && $couponResult['success'])

                        {{-- Applied Coupon --}}
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">
                                    Coupon Applied
                                </p>

                                <p class="text-brand font-semibold">
                                    {{ $couponResult['code'] }}
                                </p>

                                <p class="text-xs text-green-600 mt-1">
                                    You saved ₹{{ number_format($discount, 2) }}
                                </p>
                            </div>

                            <form
                                action="{{ route('shop.cart.coupon.remove') }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="text-sm text-red-500 hover:text-red-600 font-medium"
                                >
                                    Remove
                                </button>
                            </form>
                        </div>

                    @else

                        {{-- Manual Coupon Input --}}
                        <div>
                            <p class="text-sm font-medium text-gray-800 mb-3">
                                Have a coupon code?
                            </p>

                            <form
                                action="{{ route('shop.cart.coupon.apply') }}"
                                method="POST"
                                class="flex items-center gap-2"
                            >
                                @csrf

                                <input
                                    type="text"
                                    name="code"
                                    placeholder="Enter coupon code"
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase"
                                    style="text-transform: uppercase;"
                                >

                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-lg border border-brand text-brand text-sm font-medium hover:bg-brand hover:text-white transition"
                                >
                                    Apply
                                </button>
                            </form>
                        </div>

                    @endif

                </div>


                {{-- AVAILABLE COUPONS --}}
                @if (!$couponResult && $availableCoupons->count())

                    <div class="bg-white border border-gray-100 rounded-xl p-5 mb-6">

                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Available Coupons
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Save more on your order with these offers
                                </p>
                            </div>

                            <span class="text-xs text-brand font-medium">
                                {{ $availableCoupons->count() }}
                                {{ $availableCoupons->count() == 1 ? 'Offer' : 'Offers' }}
                            </span>
                        </div>


                        <div class="space-y-3">

                            @foreach ($availableCoupons as $coupon)

                                <div class="border border-gray-200 rounded-lg p-4">

                                    <div class="flex items-start justify-between gap-4">

                                        <div class="flex-1">

                                            {{-- Coupon Code --}}
                                            <div class="flex items-center gap-2 flex-wrap">

                                                <span class="inline-block border border-dashed border-brand text-brand font-semibold text-sm px-3 py-1 rounded">
                                                    {{ $coupon->code }}
                                                </span>

                                                @if ($coupon->type === 'percentage')

                                                    <span class="text-xs text-green-600 font-medium">
                                                        {{ number_format($coupon->value, 0) }}% OFF
                                                    </span>

                                                @else

                                                    <span class="text-xs text-green-600 font-medium">
                                                        ₹{{ number_format($coupon->value, 0) }} OFF
                                                    </span>

                                                @endif

                                            </div>


                                            {{-- Coupon Description --}}
                                            <p class="text-sm text-gray-700 mt-2">

                                                @if ($coupon->type === 'percentage')

                                                    Get
                                                    <strong>
                                                        {{ number_format($coupon->value, 0) }}% OFF
                                                    </strong>

                                                    @if ($coupon->max_discount)
                                                        up to
                                                        <strong>
                                                            ₹{{ number_format($coupon->max_discount, 0) }}
                                                        </strong>
                                                    @endif

                                                @else

                                                    Get
                                                    <strong>
                                                        ₹{{ number_format($coupon->value, 0) }} OFF
                                                    </strong>

                                                @endif

                                            </p>


                                            {{-- Minimum Order --}}
                                            @if ($coupon->min_order_amount)

                                                <p class="text-xs text-gray-500 mt-1">
                                                    Minimum order:
                                                    ₹{{ number_format($coupon->min_order_amount, 0) }}
                                                </p>

                                            @endif


                                            {{-- Expiry --}}
                                            @if ($coupon->expires_at)

                                                <p class="text-xs text-gray-400 mt-1">
                                                    Valid until
                                                    {{ $coupon->expires_at->format('d M Y') }}
                                                </p>

                                            @endif

                                        </div>


                                        {{-- Apply Button --}}
                                        <form
                                            action="{{ route('shop.cart.coupon.apply') }}"
                                            method="POST"
                                            class="flex-shrink-0"
                                        >
                                            @csrf

                                            <input
                                                type="hidden"
                                                name="code"
                                                value="{{ $coupon->code }}"
                                            >

                                            <button
                                                type="submit"
                                                class="px-4 py-2 rounded-lg border border-brand text-brand text-sm font-medium hover:bg-brand hover:text-white transition"
                                            >
                                                Apply
                                            </button>
                                        </form>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif

                {{-- TOTALS --}}
                <div class="border-t border-gray-200 pt-4 space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Discount</span>
                            <span>-₹{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-xl font-semibold pt-2 border-t border-gray-100">
                        <span class="text-gray-800">Total</span>
                        <span class="text-brand">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('shop.checkout') }}" class="btn-gold w-full text-center px-8 py-3 rounded-full font-medium inline-block mt-6">Proceed to Checkout</a>
            </div>
        @endif
    </section>

</x-layouts.shop>