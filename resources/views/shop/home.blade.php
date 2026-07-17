<x-layouts.shop :title="'Jewellery Store — Timeless Elegance'">

    {{-- HERO SLIDER (5 slides, real heavy Indian jewellery) --}}
    <section x-data="{ slide: 0, images: [
                'https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=1600',
                'https://images.pexels.com/photos/30171219/pexels-photo-30171219.jpeg?w=1600',
                'https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=1600',
                'https://images.pexels.com/photos/19891768/pexels-photo-19891768.jpeg?w=1600',
                'https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=1600'
              ], texts: [
                { tag: 'This Wedding Season', title: 'Shine With Timeless Elegance', sub: 'Up to 30% off on making charges of diamond & gold jewellery.' },
                { tag: 'Celebrate Together', title: 'Jewellery For Every Union', sub: 'Heavy traditional pieces crafted for life\'s biggest moments.' },
                { tag: 'Bridal Collection 2026', title: 'Heritage Craft, Modern Grace', sub: 'Handcrafted pieces designed for your most precious moments.' },
                { tag: 'Festive Edit', title: 'Vibrant Traditions, Timeless Gold', sub: 'Celebrate every occasion in radiant heritage jewellery.' },
                { tag: 'Traditional Craft', title: 'Heirloom Pieces, Reimagined', sub: 'Timeless designs rooted in Indian tradition.' }
              ] }"
             x-init="setInterval(() => slide = (slide + 1) % images.length, 5000)"
             class="relative h-[560px] overflow-hidden bg-[#3d0a1c]">

        <template x-for="(img, index) in images" :key="index">
            <div x-show="slide === index"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="absolute inset-0 flex items-center bg-cover bg-center"
                 :style="`background: linear-gradient(90deg, rgba(30,8,18,0.75), rgba(30,8,18,0.2)), url('${img}') center/cover;`">
                <div class="max-w-7xl mx-auto px-6 w-full">
                    <div class="max-w-lg text-white">
                        <p class="text-gold tracking-[0.25em] text-xs uppercase mb-4" x-text="texts[index].tag"></p>
                        <h1 class="font-royal text-5xl font-bold leading-tight mb-6" x-text="texts[index].title"></h1>
                        <p class="text-white/80 mb-8" x-text="texts[index].sub"></p>
                        <a href="{{ route('shop.products') }}" class="btn-gold px-8 py-3 rounded-full inline-block font-medium tracking-wide">Explore Collection</a>
                    </div>
                </div>
            </div>
        </template>

        <button @click="slide = (slide - 1 + images.length) % images.length"
                class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="slide = (slide + 1) % images.length"
                class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
            <template x-for="(img, index) in images" :key="index">
                <button @click="slide = index" :class="slide === index ? 'bg-[#d4af37] w-8' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all"></button>
            </template>
        </div>
    </section>

    {{-- TRUST BADGES --}}
    <section class="bg-white border-b border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <p class="font-royal text-lg font-bold text-brand mb-1">BIS Hallmarked</p>
                <p class="text-xs text-gray-500">100% Certified Purity</p>
            </div>
            <div>
                <p class="font-royal text-lg font-bold text-brand mb-1">Free Shipping</p>
                <p class="text-xs text-gray-500">On All Orders</p>
            </div>
            <div>
                <p class="font-royal text-lg font-bold text-brand mb-1">Easy Returns</p>
                <p class="text-xs text-gray-500">15 Day Exchange</p>
            </div>
            <div>
                <p class="font-royal text-lg font-bold text-brand mb-1">Lifetime Care</p>
                <p class="text-xs text-gray-500">Free Maintenance</p>
            </div>
        </div>
    </section>

    {{-- COLLECTIONS GRID --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Explore</p>
            <h2 class="font-royal text-3xl font-bold text-gray-800">Our Collections</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('shop.products', ['max_price' => 50000, 'sort' => 'price_low']) }}" class="relative h-[420px] rounded-xl overflow-hidden group">
                <img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                    <h3 class="font-royal text-2xl font-bold text-white">Sub ₹50k Collection</h3>
                </div>
            </a>
            <div class="grid grid-rows-2 gap-6">
                <a href="{{ route('shop.products', ['category' => optional($categories->firstWhere('name', 'Earrings'))->id]) }}" class="relative h-48 rounded-xl overflow-hidden group">
                    <img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                        <h3 class="font-royal text-xl font-bold text-white">Stunning Earrings</h3>
                    </div>
                </a>
                <a href="{{ route('shop.products', ['purity' => '18K']) }}" class="relative h-48 rounded-xl overflow-hidden group">
                    <img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                        <h3 class="font-royal text-xl font-bold text-white">18Kt Jewellery</h3>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- SHOP BY CATEGORY --}}
    <section class="bg-[#FBF3E9] py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Find Your Perfect Match</p>
                <h2 class="font-royal text-3xl font-bold text-gray-800">Shop by Categories</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($categories->take(7) as $category)
                    <a href="{{ route('shop.products', ['category' => $category->id]) }}" class="group">
                        <div class="aspect-square rounded-xl overflow-hidden bg-white mb-3 shadow-sm group-hover:shadow-lg transition">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @endif
                        </div>
                        <h4 class="text-center text-xs tracking-wider uppercase font-medium text-gray-700 group-hover:text-brand transition">{{ $category->name }}</h4>
                    </a>
                @endforeach

                <a href="{{ route('shop.products') }}" class="aspect-square rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center hover:border-brand transition group">
                    <p class="text-3xl font-royal font-bold text-brand mb-1">{{ $categories->count() }}+</p>
                    <p class="text-xs text-gray-500 text-center px-2">Categories to choose from</p>
                </a>
            </div>
        </div>
    </section>

    {{-- BEST SELLERS --}}
    @if ($featuredProducts->count())
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Handpicked</p>
                    <h2 class="font-royal text-3xl font-bold text-gray-800">Best Sellers</h2>
                </div>
                <a href="{{ route('shop.products') }}" class="text-sm font-medium text-brand hover:underline hidden md:block">View All →</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($featuredProducts as $product)
                    <a href="{{ route('shop.product.show', $product) }}" class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition block relative border border-gray-100">
                        <span class="absolute top-3 left-3 z-10 bg-brand text-white text-[10px] font-medium px-2 py-1 rounded-full tracking-wide">BESTSELLER</span>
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

    {{-- WORLD / OCCASION TILES --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">A Companion For Every Occasion</p>
            <h2 class="font-royal text-3xl font-bold text-gray-800">Jewellery World</h2>
        </div>
        <div class="grid grid-cols-2 gap-6">
            <a href="{{ route('shop.products', ['category' => optional($categories->firstWhere('name', 'Mangalsutra'))->id]) }}" class="relative aspect-[4/3] rounded-xl overflow-hidden group">
                <img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                    <h3 class="font-royal text-2xl font-bold text-white">Wedding</h3>
                </div>
            </a>
            <a href="{{ route('shop.search', ['q' => 'diamond']) }}" class="relative aspect-[4/3] rounded-xl overflow-hidden group">
                <img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                    <h3 class="font-royal text-2xl font-bold text-white">Diamond</h3>
                </div>
            </a>
            <a href="{{ route('shop.products', ['metal_type' => 'Gold']) }}" class="relative aspect-[4/3] rounded-xl overflow-hidden group">
                <img src="https://images.pexels.com/photos/19891768/pexels-photo-19891768.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                    <h3 class="font-royal text-2xl font-bold text-white">Gold</h3>
                </div>
            </a>
            <a href="{{ route('shop.products', ['sort' => 'price_low']) }}" class="relative aspect-[4/3] rounded-xl overflow-hidden group">
                <img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                    <h3 class="font-royal text-2xl font-bold text-white">Dailywear</h3>
                </div>
            </a>
        </div>
    </section>

    {{-- ASSURANCE BADGES --}}
    <section class="bg-dark-luxe py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Crafted By Experts, Cherished By You</p>
            <h2 class="font-royal text-3xl font-bold text-white mb-12">Our Assurance</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <p class="font-royal text-lg text-gold font-semibold mb-2">Quality Craftsmanship</p>
                    <p class="text-sm text-gray-300">Every piece handcrafted with precision by master artisans.</p>
                </div>
                <div>
                    <p class="font-royal text-lg text-gold font-semibold mb-2">Ethically Sourced</p>
                    <p class="text-sm text-gray-300">Responsibly sourced materials, following ethical practices.</p>
                </div>
                <div>
                    <p class="font-royal text-lg text-gold font-semibold mb-2">100% Transparency</p>
                    <p class="text-sm text-gray-300">Clear pricing with no hidden charges, ever.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- NEW ARRIVALS BANNER --}}
    <section class="bg-dark-luxe py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="relative rounded-xl overflow-hidden h-64 mb-6"
                 style="background: linear-gradient(90deg, rgba(61,10,28,0.9), rgba(61,10,28,0.5)), url('https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=1200') center/cover;">
                <div class="h-full flex items-center px-10">
                    <div class="text-white">
                        <div class="inline-block bg-white/10 border border-gold/40 rounded-full px-4 py-1 text-xs text-gold mb-4">500+ New Items</div>
                        <h2 class="font-royal text-3xl font-bold mb-2">New Arrivals</h2>
                        <p class="text-white/70 text-sm max-w-sm">New Arrivals Dropping Daily, Monday through Friday. Explore the Latest Launches Now!</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('shop.search', ['q' => 'festive']) }}" class="relative h-48 rounded-xl overflow-hidden group">
                    <img src="https://images.pexels.com/photos/29038006/pexels-photo-29038006.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-end p-6">
                        <h3 class="font-royal text-xl font-bold text-white">Festive Collection</h3>
                    </div>
                </a>
                <a href="{{ route('shop.products', ['category' => optional($categories->firstWhere('name', 'Mangalsutra'))->id]) }}" class="relative h-48 rounded-xl overflow-hidden group">
                    <img src="https://images.pexels.com/photos/32081723/pexels-photo-32081723.jpeg?w=800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-end p-6">
                        <h3 class="font-royal text-xl font-bold text-white">Statement Mangalsutra</h3>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- STYLING CAROUSEL --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Trendsetting Picks</p>
            <h2 class="font-royal text-3xl font-bold text-gray-800">Styling 101 With Diamonds</h2>
        </div>
        <div class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory scrollbar-hide">
            @foreach ([
                ['img' => 'https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=500', 'link' => route('shop.products', ['purity' => '18K'])],
                ['img' => 'https://images.pexels.com/photos/35059564/pexels-photo-35059564.jpeg?w=500', 'link' => route('shop.products', ['metal_type' => 'Gold'])],
                ['img' => 'https://images.pexels.com/photos/29037987/pexels-photo-29037987.jpeg?w=500', 'link' => route('shop.search', ['q' => 'bridal'])],
                ['img' => 'https://images.pexels.com/photos/12320902/pexels-photo-12320902.jpeg?w=500', 'link' => route('shop.search', ['q' => 'diamond'])],
            ] as $item)
                <a href="{{ $item['link'] }}" class="flex-shrink-0 w-56 h-72 rounded-xl overflow-hidden snap-start relative group">
                    <img src="{{ $item['img'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </a>
            @endforeach
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="bg-white py-20 border-t border-gray-100">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Customer Love</p>
            <h2 class="font-royal text-3xl font-bold text-gray-800 mb-14">What Our Customers Say</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-[#FBF3E9] rounded-xl p-6">
                    <p class="text-gold mb-3">★★★★★</p>
                    <p class="text-sm text-gray-600 mb-4">"Beautiful craftsmanship and excellent quality. The necklace exceeded my expectations for my wedding day."</p>
                    <p class="font-medium text-gray-800 text-sm">Priya Sharma</p>
                </div>
                <div class="bg-[#FBF3E9] rounded-xl p-6">
                    <p class="text-gold mb-3">★★★★★</p>
                    <p class="text-sm text-gray-600 mb-4">"Genuine hallmark jewellery with transparent pricing. Delivery was quick and packaging was premium."</p>
                    <p class="font-medium text-gray-800 text-sm">Anjali Mehta</p>
                </div>
                <div class="bg-[#FBF3E9] rounded-xl p-6">
                    <p class="text-gold mb-3">★★★★★</p>
                    <p class="text-sm text-gray-600 mb-4">"Loved the daily wear collection — lightweight, elegant, and perfect for office wear."</p>
                    <p class="font-medium text-gray-800 text-sm">Ritu Kapoor</p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.shop>