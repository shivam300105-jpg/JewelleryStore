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
                            @if ($item->product->primaryImage)
                                <img src="{{ image_url($item->product->primaryImage->image_path) }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <div class="flex-1 min-w-[140px]">
                            <h3 class="text-gray-800 font-medium">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500">₹{{ number_format($item->product->price, 2) }}</p>
                        </div>

                        <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-start">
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

                            <p class="text-brand font-semibold text-right whitespace-nowrap">₹{{ number_format($item->product->price * $item->quantity, 2) }}</p>

                            <form action="{{ route('shop.cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm whitespace-nowrap">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end items-center gap-6 mt-10 border-t border-gray-200 pt-6">
                <p class="text-xl text-gray-800">Total: <span class="text-brand font-bold">₹{{ number_format($total, 2) }}</span></p>
                <a href="{{ route('shop.checkout') }}" class="btn-gold px-8 py-3 rounded-full font-medium">Proceed to Checkout</a>
            </div>
        @endif
    </section>

</x-layouts.shop>