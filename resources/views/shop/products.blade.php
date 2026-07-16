<x-layouts.shop :title="'Our Collection — Jewellery Store'">

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Our Collection</p>
            <h1 class="font-royal text-4xl font-bold text-gray-800">Explore Jewellery</h1>
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('shop.products') }}"
               class="px-5 py-2 rounded-full text-sm border {{ !request('category') ? 'btn-gold border-transparent' : 'border-gray-300 text-gray-600 hover:border-brand hover:text-brand' }}">
                All
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('shop.products', ['category' => $category->id]) }}"
                   class="px-5 py-2 rounded-full text-sm border {{ request('category') == $category->id ? 'btn-gold border-transparent' : 'border-gray-300 text-gray-600 hover:border-brand hover:text-brand' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse ($products as $product)
                <a href="{{ route('shop.product.show', $product) }}"
                   class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block border border-gray-100">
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
            @empty
                <p class="col-span-4 text-center text-gray-400">Is category mein abhi koi product nahi hai.</p>
            @endforelse
        </div>

        <div class="mt-12">{{ $products->links() }}</div>
    </section>

</x-layouts.shop>