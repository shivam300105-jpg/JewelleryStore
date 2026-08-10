<x-layouts.shop :title="'My Wishlist — Jewellery Store'">

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Saved For Later</p>
            <h1 class="font-royal text-4xl font-bold text-gray-800">My Wishlist</h1>
        </div>

        @if(session('success'))
            <div class="max-w-lg mx-auto mb-8 bg-green-100 text-green-800 px-4 py-3 rounded text-center text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse ($wishlistItems as $item)
                @php
                    $product = $item->product;
                    $customRequest = $item->customDesignRequest;
                    $isCustom = (bool) $customRequest;
                    $displayImage = $isCustom
                        ? ($customRequest->reference_image ? asset('storage/' . $customRequest->reference_image) : ($product->primaryImage ? image_url($product->primaryImage->image_path) : null))
                        : ($product->primaryImage ? image_url($product->primaryImage->image_path) : null);
                    $displayPrice = $isCustom ? $customRequest->grand_total : ($product->discount_price ?? $product->price);
                    $toggleRoute = $isCustom
                        ? route('shop.wishlist.toggle-custom', $customRequest)
                        : route('shop.wishlist.toggle', $product);
                    $linkRoute = $isCustom
                        ? route('custom-design-requests.show', $customRequest)
                        : route('shop.product.show', $product);
                @endphp
                <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block border border-gray-100 relative">

                    <form action="{{ $toggleRoute }}" method="POST" class="absolute top-3 right-3 z-10">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-full bg-white/90 shadow flex items-center justify-center text-brand hover:scale-110 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                        </button>
                    </form>

                    @if ($isCustom)
                        <span class="absolute top-3 left-3 z-10 text-[10px] font-semibold px-2 py-1 rounded-full bg-brand/90 text-white uppercase tracking-wide">Custom</span>
                    @endif

                    <a href="{{ $linkRoute }}">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if ($displayImage)
                                <img src="{{ $displayImage }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-sm">No Image</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-500 mb-2">{{ $product->metal_type }} &middot; {{ $product->purity }}</p>
                            <p class="text-brand font-semibold">₹{{ number_format($displayPrice, 2) }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <p class="col-span-4 text-center text-gray-400">Abhi tak wishlist khaali hai. Products browse karke heart icon pe click karo.</p>
            @endforelse
        </div>
    </section>

</x-layouts.shop>