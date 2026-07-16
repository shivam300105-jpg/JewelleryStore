<x-layouts.shop :title="'Jewellery Store — Timeless Elegance'">

    {{-- HERO --}}
    <section class="relative h-[520px] flex items-center"
             style="background: linear-gradient(90deg, rgba(43,38,32,0.75), rgba(43,38,32,0.25)), url('https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=1600') center/cover;">
        <div class="max-w-7xl mx-auto px-6 w-full">
            <div class="max-w-lg text-white">
                <p class="text-gold tracking-[0.25em] text-xs uppercase mb-4">This Wedding Season</p>
                <h1 class="font-royal text-5xl font-bold leading-tight mb-6">Shine With Timeless Elegance</h1>
                <p class="text-white/80 mb-8">Handcrafted gold, diamond &amp; bridal jewellery designed to celebrate your most precious moments.</p>
                <a href="{{ route('shop.products') }}" class="btn-gold px-8 py-3 rounded-full inline-block font-medium tracking-wide">Explore Collection</a>
            </div>
        </div>
    </section>

    {{-- SHOP BY CATEGORY --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Curated For You</p>
            <h2 class="font-royal text-3xl font-bold text-gray-800">Shop by Category</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @forelse ($categories as $category)
                <a href="{{ route('shop.products', ['category' => $category->id]) }}" class="group text-center">
                    <div class="aspect-square rounded-full overflow-hidden bg-gray-100 mb-4 shadow-sm group-hover:shadow-lg transition">
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @endif
                    </div>
                    <h4 class="font-medium text-gray-800 group-hover:text-brand transition">{{ $category->name }}</h4>
                </a>
            @empty
                <p class="col-span-4 text-center text-gray-400">Categories jald hi add ki jayengi.</p>
            @endforelse
        </div>
    </section>

    {{-- FEATURED PRODUCTS --}}
    @if ($featuredProducts->count())
    <section class="bg-[#FBF3E9] py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Handpicked</p>
                <h2 class="font-royal text-3xl font-bold text-gray-800">Featured Pieces</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($featuredProducts as $product)
                    <a href="{{ route('shop.product.show', $product) }}" class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if ($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-sm">No Image</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h5 class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</h5>
                            <p class="text-xs text-gray-500 mb-2">{{ $product->metal_type }} &middot; {{ $product->weight_grams }}g</p>
                            <p class="text-brand font-semibold">₹{{ number_format($product->discount_price ?? $product->price, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- BANNER STRIP --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="relative h-72 rounded-xl overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center px-8">
                    <div class="text-white">
                        <h3 class="font-royal text-2xl font-bold mb-2">Bridal Collection</h3>
                        <a href="{{ route('shop.products') }}" class="text-sm underline">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1602751584547-4a4b6c7a7d81?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center px-8">
                    <div class="text-white">
                        <h3 class="font-royal text-2xl font-bold mb-2">Daily Wear Gold</h3>
                        <a href="{{ route('shop.products') }}" class="text-sm underline">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.shop>