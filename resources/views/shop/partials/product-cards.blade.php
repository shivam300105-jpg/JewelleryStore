@forelse ($products as $product)
    <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block border border-gray-100 relative">

        @auth
            @php
                $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
            @endphp
            <form action="{{ route('shop.wishlist.toggle', $product) }}" method="POST" class="absolute top-3 right-3 z-10">
                @csrf
                <button type="submit" class="w-8 h-8 rounded-full bg-white/90 shadow flex items-center justify-center hover:scale-110 transition {{ $inWishlist ? 'text-brand' : 'text-gray-400' }}">
                    <svg class="w-4 h-4" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </button>
            </form>
        @endauth

        <a href="{{ route('shop.product.show', $product) }}">
            <div class="aspect-square bg-gray-50 overflow-hidden relative">
                @if ($product->primaryImage)
                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500 {{ $product->stock == 0 ? 'grayscale opacity-60' : '' }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300 text-sm">No Image</div>
                @endif

                @if($product->stock > 0 && $product->stock <= 5)
                    <span class="absolute bottom-2 left-2 bg-white/95 text-brand text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm border border-brand/15 flex items-center gap-1">
                        <svg class="w-2.5 h-2.5 text-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l1.5 5.5L17 9l-5.5 1.5L10 16l-1.5-5.5L3 9l5.5-1.5L10 2z"/></svg>
                        Only {{ $product->stock }} left
                    </span>
                @elseif($product->stock == 0)
                    <span class="absolute inset-0 flex items-center justify-center bg-black/40">
                        <span class="bg-white text-gray-800 text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm tracking-wide uppercase">Out of Stock</span>
                    </span>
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
    <p class="col-span-4 text-center py-12">
        <span class="block text-2xl font-semibold text-gray-800">No Products Available</span>
        <span class="block mt-3 text-gray-500 text-base">
            We couldn't find any products in this collection at the moment.
            Please explore our other collections or check back later.
        </span>
    </p>
@endforelse