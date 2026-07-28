<x-layouts.shop :title="'Our Collection — Jewellery Store'">

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">
                {{ $currentCategory ? 'Category' : 'Our Collection' }}
            </p>

            <h1 class="font-royal text-4xl font-bold text-gray-800">
                {{ $currentCategory ? $currentCategory : 'Explore Jewellery' }}
            </h1>

            @if($currentCategory)
                <p class="text-gray-500 mt-2">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} found
                </p>
            @endif
        </div>

        <div x-data="{ filterOpen: false }" class="relative mb-12">

            {{-- FILTER TRIGGER — just the icon/button, no category pills --}}
            <div class="flex items-center justify-center">
                <button @click="filterOpen = !filterOpen"
                        class="flex items-center gap-2 px-6 py-2.5 rounded-full btn-gold shadow-sm hover:shadow-md hover:scale-[1.02] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12M10 20h4"/>
                    </svg>
                    <span class="text-sm font-medium">Filters</span>
                    @if(request('category') || request('metal_type') || request('min_price') || request('max_price') || (request('sort') && request('sort') != 'newest'))
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                    @endif
                </button>
            </div>

            {{-- INLINE DROPDOWN PANEL --}}
            <div x-show="filterOpen"
     @click.outside="filterOpen = false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 -translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-2"
     class="mt-5 bg-white border border-gray-100 shadow-lg rounded-2xl p-6 max-w-4xl mx-auto"
     style="display:none;">

    <form method="GET"
          action="{{ route('shop.products') }}"
          onsubmit="return cleanEmptyFilterFields(this)"
          class="flex flex-wrap items-end justify-center gap-5">

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Category</label>
                        <select name="category" class="text-sm border-gray-300 rounded-lg">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Metal Type</label>
                        <select name="metal_type" class="text-sm border-gray-300 rounded-lg">
                            <option value="">All Metals</option>
                            @foreach ($metalTypes as $type)
                                <option value="{{ $type }}" {{ request('metal_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Sort By</label>
                        <select name="sort" class="text-sm border-gray-300 rounded-lg">
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="₹ Min" class="text-sm border-gray-300 rounded-lg w-24">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="₹ Max" class="text-sm border-gray-300 rounded-lg w-24">
                    </div>

                    <button type="submit" class="btn-gold px-6 py-2 rounded-lg text-sm">Apply</button>

                    @if(request('category') || request('metal_type') || request('min_price') || request('max_price') || request('purity') || (request('sort') && request('sort') != 'newest'))
                        <a href="{{ route('shop.products') }}" class="text-sm text-gray-400 hover:text-brand underline">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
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
                    <span class="block text-2xl font-semibold text-gray-800">
                        No Products Available
                    </span>

                    <span class="block mt-3 text-gray-500 text-base">
                        We couldn't find any products in this collection at the moment.
                        Please explore our other collections or check back later.
                    </span>
                </p>
            @endforelse
        </div>

        <div class="mt-12">{{ $products->links() }}</div>
    </section>

    <script>
        function cleanEmptyFilterFields(form) {
            form.querySelectorAll('select, input').forEach(function (field) {
                if (!field.value) {
                    field.removeAttribute('name');
                }
            });
            return true;
        }
    </script>

</x-layouts.shop>