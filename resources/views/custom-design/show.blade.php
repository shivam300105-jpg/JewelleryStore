<x-layouts.shop title="Your Custom Design">
    <section class="max-w-3xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <div class="w-14 h-14 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="font-royal text-2xl font-bold text-gray-800">Your Custom Design is Ready</h1>
            <p class="text-gray-500 text-sm mt-2">Based on {{ $customRequest->product->name }}, customized to your preferences.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100 mb-4">
                    @if ($customRequest->images->count())
                        <img src="{{ asset('storage/' . $customRequest->images->first()->image_path) }}" class="w-full h-full object-cover">
                    @elseif ($customRequest->product->primaryImage)
                        <img src="{{ image_url($customRequest->product->primaryImage->image_path) }}" class="w-full h-full object-cover">
                    @endif

                    @auth
                        @php
                            $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('custom_design_request_id', $customRequest->id)->exists();
                        @endphp
                        <form action="{{ route('shop.wishlist.toggle-custom', $customRequest) }}" method="POST" class="absolute top-4 right-4">
                            @csrf
                            <button type="submit" class="w-11 h-11 rounded-full bg-white/95 shadow-md flex items-center justify-center hover:scale-110 transition {{ $inWishlist ? 'text-brand' : 'text-gray-400' }}">
                                <svg class="w-5 h-5" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>

                @if ($customRequest->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2 mb-4">
                        @foreach ($customRequest->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="aspect-square object-cover rounded-lg border border-gray-100">
                        @endforeach
                    </div>
                @endif

                @if ($customRequest->notes)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Your Notes</p>
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $customRequest->notes }}</p>
                    </div>
                @endif
            </div>

            <div>
                <h2 class="font-royal text-xl font-bold text-gray-800 mb-4">{{ $customRequest->title ?? $customRequest->product->name }}</h2>

                <div class="flex flex-wrap gap-2 mb-6">
                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">{{ $customRequest->weight_grams }}g {{ ucfirst($customRequest->metal_type) }} {{ $customRequest->purity }}</span>
                    @if ($customRequest->size)
                        <span class="text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">Size {{ $customRequest->size }}</span>
                    @endif
                    @if ($customRequest->gender)
                        <span class="text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">{{ $customRequest->gender }}</span>
                    @endif
                    @if ($customRequest->wants_diamond)
                        <span class="text-xs font-medium px-3 py-1 rounded-full bg-blue-50 text-blue-700">{{ $customRequest->diamond_count }} × {{ $customRequest->diamond_carat }}ct {{ ucfirst($customRequest->diamond_shape) }} Diamond</span>
                        @if ($customRequest->diamond_clarity)
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-blue-50 text-blue-700">{{ $customRequest->diamond_clarity }} / {{ $customRequest->diamond_colour }}</span>
                        @endif
                    @endif
                    @if ($customRequest->wants_stone)
                        <span class="text-xs font-medium px-3 py-1 rounded-full bg-red-50 text-red-700">{{ $customRequest->stone_carat }}ct {{ ucfirst($customRequest->stone_type) }}</span>
                    @endif
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 text-sm space-y-2">
                    <div class="flex justify-between"><span class="text-gray-500">Metal Value</span><span class="text-gray-800">₹{{ number_format($customRequest->metal_value, 2) }}</span></div>
                    @if ($customRequest->wants_diamond)
                        <div class="flex justify-between"><span class="text-gray-500">Diamond Value</span><span class="text-gray-800">₹{{ number_format($customRequest->diamond_value, 2) }}</span></div>
                    @endif
                    @if ($customRequest->wants_stone)
                        <div class="flex justify-between"><span class="text-gray-500">Stone Value</span><span class="text-gray-800">₹{{ number_format($customRequest->stone_value, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span class="text-gray-500">Making Charges</span><span class="text-gray-800">₹{{ number_format($customRequest->making_charges, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">GST</span><span class="text-gray-800">₹{{ number_format($customRequest->gst_amount, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-brand text-base pt-2 border-t border-gray-200">
                        <span>Total Price</span><span>₹{{ number_format($customRequest->grand_total, 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('shop.cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $customRequest->product_id }}">
                    <input type="hidden" name="custom_design_request_id" value="{{ $customRequest->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-gold w-full py-3 rounded-full font-medium">Add to Cart</button>
                </form>

                <a href="{{ route('shop.product.show', $customRequest->product) }}" class="block text-center text-sm text-gray-500 mt-4 hover:text-brand">
                    Back to Product
                </a>
            </div>
        </div>
    </section>
</x-layouts.shop>