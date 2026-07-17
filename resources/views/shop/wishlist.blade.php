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
                @php $product = $item->product; @endphp
                <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block border border-gray-100 relative">

                    <form action="{{ route('shop.wishlist.toggle', $product) }}" method="POST" class="absolute top-3 right-3 z-10">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-full bg-white/90 shadow flex items-center justify-center text-brand hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21s-6.716-4.35-9.428-8.485C.353 9.02 1.5 5 5 4c2.2-.63 4 .5 5 2.09C11 4.5 12.8 3.37 15 4c3.5 1 4.647 5.02 2.428 8.515C18.716 16.65 12 21 12 21z"/>
                            </svg>
                        </button>
                    </form>

                    <a href="{{ route('shop.product.show', $product) }}">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if ($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-sm">No Image</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-500 mb-2">{{ $product->metal_type }} &middot; {{ $product->purity }}</p>
                            <p class="text-brand font-semibold">₹{{ number_format($product->discount_price ?? $product->price, 2) }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <p class="col-span-4 text-center text-gray-400">Abhi tak wishlist khaali hai. Products browse karke heart icon pe click karo.</p>
            @endforelse
        </div>
    </section>

</x-layouts.shop>