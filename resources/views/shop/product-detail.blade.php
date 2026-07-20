<x-layouts.shop :title="$product->name . ' — Jewellery Store'">

    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                    @if ($product->images->count())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300">No Image</div>
                    @endif

                    @auth
                        @php
                            $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
                        @endphp
                        <form action="{{ route('shop.wishlist.toggle', $product) }}" method="POST" class="absolute top-4 right-4">
                            @csrf
                            <button type="submit" class="w-11 h-11 rounded-full bg-white/95 shadow-md flex items-center justify-center hover:scale-110 transition {{ $inWishlist ? 'text-brand' : 'text-gray-400' }}">
                            <svg class="w-5 h-5" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            </button>
                        </form>
                    @endauth
                </div>
                @if ($product->images->count() > 1)
                    <div class="flex gap-3 mt-4">
                        @foreach ($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-16 h-16 rounded-md object-cover border border-gray-200">
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <p class="text-gold text-xs tracking-widest uppercase mb-2">{{ $product->category->name ?? '' }}</p>
                <h1 class="font-royal text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-6">
                    <span class="text-brand text-3xl font-bold">₹{{ number_format($product->discount_price ?? $product->price, 2) }}</span>
                    @if ($product->discount_price)
                        <span class="text-gray-400 line-through">₹{{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                    <div class="border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Metal Type</p>
                        <p class="text-gray-800 font-medium">{{ $product->metal_type ?? '-' }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Purity</p>
                        <p class="text-gray-800 font-medium">{{ $product->purity ?? '-' }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Weight</p>
                        <p class="text-gray-800 font-medium">{{ $product->weight_grams ?? '-' }} g</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3">
                        <p class="text-gray-500">Availability</p>
                        <p class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }} font-medium">
                            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </p>
                    </div>
                </div>

                @if ($product->description)
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">{{ $product->description }}</p>
                @endif

                @auth
                    <form action="{{ route('shop.cart.add') }}" method="POST" class="flex items-center gap-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" class="w-20 border border-gray-300 rounded px-3 py-2">
                        <button type="submit" class="btn-gold px-8 py-3 rounded-full font-medium">Add to Cart</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-gold px-8 py-3 rounded-full inline-block font-medium">Login to Purchase</a>
                @endauth
            </div>
        </div>

        @if ($relatedProducts->count())
        <div class="mt-20">
            <h2 class="font-royal text-2xl font-bold text-gray-800 mb-8">You May Also Like</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $related)
                    <a href="{{ route('shop.product.show', $related) }}" class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition block border border-gray-100">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if ($related->primaryImage)
                                <img src="{{ asset('storage/' . $related->primaryImage->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm text-gray-800 truncate">{{ $related->name }}</h3>
                            <p class="text-brand font-semibold">₹{{ number_format($related->discount_price ?? $related->price, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </section>

</x-layouts.shop>