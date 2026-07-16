<x-layouts.shop :title="'Checkout — Jewellery Store'">

    <section class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="font-royal text-3xl font-bold text-gray-800 mb-10">Checkout</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                <h3 class="font-medium text-gray-800 mb-4">Shipping Details</h3>
                <form action="{{ route('shop.checkout.place') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Full Address</label>
                        <textarea name="shipping_address" rows="3" class="w-full border border-gray-300 rounded px-3 py-2" required></textarea>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Contact Number</label>
<input type="text" name="phone" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>
                    <button type="submit" class="btn-gold px-8 py-3 rounded-full font-medium">Place Order</button>
                </form>
            </div>

            <div>
                <h3 class="font-medium text-gray-800 mb-4">Order Summary</h3>
                <div class="bg-white border border-gray-100 rounded-xl p-5 space-y-3">
                    @foreach ($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $item->product->name }} x {{ $item->quantity }}</span>
                            <span class="text-gray-800">₹{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                    <div class="border-t border-gray-200 pt-3 flex justify-between font-semibold">
                        <span>Total</span>
                        <span class="text-brand">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.shop>