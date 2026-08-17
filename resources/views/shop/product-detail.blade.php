<x-layouts.shop :title="$product->name . ' — Jewellery Store'">
    <div data-track-product-id="{{ $product->id }}" style="display:none"></div>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                    @if ($product->images->count())
                        <img id="main-product-image" src="{{ image_url($product->images->first()->image_path) }}" class="w-full h-full object-cover">

                        @if ($product->images->count() > 1)
                            <button type="button" id="prev-image-btn" class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 shadow-md flex items-center justify-center hover:bg-white">
                                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" id="next-image-btn" class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 shadow-md flex items-center justify-center hover:bg-white">
                                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        @endif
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
                    <div class="flex gap-3 mt-4" id="thumbnail-row">
                        @foreach ($product->images as $index => $img)
                            <img src="{{ image_url($img->image_path) }}"
                                 data-index="{{ $index }}"
                                 class="thumbnail-img w-16 h-16 rounded-md object-cover border-2 cursor-pointer {{ $index === 0 ? 'border-brand' : 'border-gray-200' }}">
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <p class="text-gold text-xs tracking-widest uppercase mb-2">{{ $product->category->name ?? '' }}</p>
                <h1 class="font-royal text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-4">
                    <span class="text-brand text-3xl font-bold">₹{{ number_format($product->discount_price ?? $product->price, 2) }}</span>
                    @if ($product->discount_price)
                        <span class="text-gray-400 line-through">₹{{ number_format($product->price, 2) }}</span>
                    @endif
                    @if ($product->stock <= 0)
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-red-50 text-red-600 ring-1 ring-red-200">Out of Stock</span>
                    @endif
                </div>

                @php
                    $specs = [];

                    if ($product->purity) {
                        $specs[] = [
                            'icon' => asset('images/icon-gold.png'),
                            'text' => str_replace('K', ' Karat', strtoupper($product->purity)),
                            'alt'  => 'Gold',
                        ];
                    }

                    if ($product->has_diamond_details && $product->diamond_weight_carat) {
                        $specs[] = [
                            'icon' => asset('images/icon-diamond.png'),
                            'text' => number_format($product->diamond_weight_carat, 2) . ' ct',
                            'alt'  => 'Diamond',
                        ];
                    }

                    if ($product->weight_grams) {
                        $specs[] = [
                            'icon' => asset('images/Gold icon.png'),
                            'text' => rtrim(rtrim(number_format($product->weight_grams, 3), '0'), '.') . ' gm',
                            'alt'  => 'Weight',
                        ];
                    }
                @endphp

                @if (count($specs))
                    <div class="product-specs mb-6">
                        @foreach ($specs as $index => $spec)
                            @if ($index > 0)
                                <span class="spec-divider">•</span>
                            @endif
                            <div class="spec-item">
                                @if ($spec['icon'])
                                    <img src="{{ $spec['icon'] }}" class="metal-icon {{ $index > 0 ? 'delay-icon' : '' }}" alt="{{ $spec['alt'] }}">
                                @else
                                    <svg class="metal-icon weight-icon" viewBox="0 0 24 24" fill="none" stroke="#832729" stroke-width="1.6" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 8h10l2 11a2 2 0 01-2 2H7a2 2 0 01-2-2L7 8z" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 8a3 3 0 016 0" stroke-linecap="round"/>
                                    </svg>
                                @endif
                                <span class="product-spec-text">{{ $spec['text'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div x-data="{ tab: 'details' }" class="mb-6">
                    @if ($product->has_price_breakup)
                        <div class="flex gap-2 mb-4">
                            <button @click="tab = 'details'"
                                    :class="tab === 'details' ? 'bg-brand text-white' : 'bg-white text-gray-600 border border-gray-300'"
                                    class="px-5 py-2 rounded-full text-sm font-medium transition">Product Details</button>
                            <button @click="tab = 'breakup'"
                                    :class="tab === 'breakup' ? 'bg-brand text-white' : 'bg-white text-gray-600 border border-gray-300'"
                                    class="px-5 py-2 rounded-full text-sm font-medium transition">Price Breakup</button>
                        </div>
                    @endif

                    {{-- PRODUCT DETAILS TAB --}}
                    <div x-show="tab === 'details'" x-data="{ open: 'metal' }">
                        <div class="border border-gray-200 rounded-lg mb-2 overflow-hidden">
                            <button type="button" @click="open = (open === 'metal') ? '' : 'metal'" class="w-full flex justify-between items-center px-4 py-3 text-left">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Metal Details</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === 'metal' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === 'metal'" x-collapse class="px-4 pb-4">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                                    @if ($product->purity)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->purity }}</p>
                                            <p class="text-gray-500 text-xs">Karatage</p>
                                        </div>
                                    @endif
                                    @if ($product->metal_colour)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->metal_colour }}</p>
                                            <p class="text-gray-500 text-xs">Material Colour</p>
                                        </div>
                                    @endif
                                    @if ($product->weight_grams)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->weight_grams }}g</p>
                                            <p class="text-gray-500 text-xs">Gross Weight</p>
                                        </div>
                                    @endif
                                    @if ($product->metal_type)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->metal_type }}</p>
                                            <p class="text-gray-500 text-xs">Metal</p>
                                        </div>
                                    @endif
                                    @if ($product->size)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->size }}</p>
                                            <p class="text-gray-500 text-xs">Size</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($product->has_diamond_details)
                            <div class="border border-gray-200 rounded-lg mb-2 overflow-hidden">
                                <button type="button" @click="open = (open === 'diamond') ? '' : 'diamond'" class="w-full flex justify-between items-center px-4 py-3 text-left">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Diamond Details</span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === 'diamond' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open === 'diamond'" x-collapse class="px-4 pb-4">
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                                        @if ($product->diamond_clarity)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_clarity }}</p>
                                                <p class="text-gray-500 text-xs">Diamond Clarity</p>
                                            </div>
                                        @endif
                                        @if ($product->diamond_colour)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_colour }}</p>
                                                <p class="text-gray-500 text-xs">Diamond Colour</p>
                                            </div>
                                        @endif
                                        @if ($product->diamond_count)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_count }}</p>
                                                <p class="text-gray-500 text-xs">No Of Diamonds</p>
                                            </div>
                                        @endif
                                        @if ($product->diamond_setting)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_setting }}</p>
                                                <p class="text-gray-500 text-xs">Diamond Setting</p>
                                            </div>
                                        @endif
                                        @if ($product->diamond_shape)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_shape }}</p>
                                                <p class="text-gray-500 text-xs">Diamond Shape</p>
                                            </div>
                                        @endif
                                        @if ($product->diamond_weight_carat)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $product->diamond_weight_carat }} ct</p>
                                                <p class="text-gray-500 text-xs">Diamond Weight</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($product->has_stone_details)
                            <div class="border border-gray-200 rounded-lg mb-2 overflow-hidden">
                                <button type="button" @click="open = (open === 'stone') ? '' : 'stone'" class="w-full flex justify-between items-center px-4 py-3 text-left">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Stone Details</span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === 'stone' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open === 'stone'" x-collapse class="px-4 pb-4">
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                                        @foreach ($product->stones as $index => $stone)
                                            <div>
                                                <p class="text-gray-800 font-medium">{{ $stone->stone_type }}{{ $stone->stone_count ? ' (' . $stone->stone_count . ')' : '' }}</p>
                                                <p class="text-gray-500 text-xs">Gemstone {{ $index + 1 }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="border border-gray-200 rounded-lg mb-2 overflow-hidden">
                            <button type="button" @click="open = (open === 'general') ? '' : 'general'" class="w-full flex justify-between items-center px-4 py-3 text-left">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">General Details</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === 'general' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === 'general'" x-collapse class="px-4 pb-4">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <p class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }} font-medium">{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</p>
                                        <p class="text-gray-500 text-xs">Availability</p>
                                    </div>
                                    @if ($product->sku)
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $product->sku }}</p>
                                            <p class="text-gray-500 text-xs">SKU</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($product->description)
                            <div class="border border-gray-200 rounded-lg mb-2 overflow-hidden">
                                <button type="button" @click="open = (open === 'description') ? '' : 'description'" class="w-full flex justify-between items-center px-4 py-3 text-left">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open === 'description' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open === 'description'" x-collapse class="px-4 pb-4">
                                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- PRICE BREAKUP TAB --}}
                    @if ($product->has_price_breakup)
                        <div x-show="tab === 'breakup'" style="display: none;">
                            <div class="border border-gray-200 rounded-lg overflow-hidden text-sm">
                                <table class="w-full">
                                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                                        <tr>
                                            <th class="text-left px-4 py-2">Product Details</th>
                                            <th class="text-left px-4 py-2">Rate</th>
                                            <th class="text-left px-4 py-2">Weight</th>
                                            <th class="text-right px-4 py-2">Value</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr>
                                            <td class="px-4 py-2 text-gray-700">
                                                <span class="font-medium text-gray-800">{{ $product->metal_colour ?? 'Yellow' }} {{ $product->metal_type ?? 'Gold' }}</span>
                                                <span class="block text-xs text-gray-400">{{ $product->purity ?? '-' }}</span>
                                            </td>
                                            <td class="px-4 py-2 text-gray-700">{{ $product->metal_rate_per_gram ? '₹' . number_format($product->metal_rate_per_gram, 2) . '/g' : '-' }}</td>
                                            <td class="px-4 py-2 text-gray-700">{{ $product->metal_weight ?? '-' }}g</td>
                                            <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->metal_value, 2) }}</td>
                                        </tr>
                                        @if ($product->has_stone_value)
                                            <tr>
                                                <td class="px-4 py-2 text-gray-700 font-medium">Stone</td>
                                                <td class="px-4 py-2 text-gray-700">-</td>
                                                <td class="px-4 py-2 text-gray-700">
                                                    {{ $product->stone_weight_carat ?? '-' }} ct
                                                </td>
                                                <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->stone_value, 2) }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="px-4 py-2 text-gray-700" colspan="3">Making Charges</td>
                                            <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->making_charges ?? 0, 2) }}</td>
                                        </tr>
                                        <tr class="bg-gray-50 font-medium">
                                            <td class="px-4 py-2 text-gray-800" colspan="3">Sub Total</td>
                                            <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->subtotal, 2) }}</td>
                                        </tr>
                                        @if ($product->discount_amount > 0)
                                            <tr>
                                                <td class="px-4 py-2 text-green-600" colspan="3">Discount</td>
                                                <td class="px-4 py-2 text-right text-green-600">-₹{{ number_format($product->discount_amount, 2) }}</td>
                                            </tr>
                                            <tr class="bg-gray-50 font-medium">
                                                <td class="px-4 py-2 text-gray-800" colspan="3">Subtotal after Discount</td>
                                                <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->subtotal_after_discount, 2) }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="px-4 py-2 text-gray-700" colspan="3">GST ({{ $product->gst_percentage ?? 3 }}%)</td>
                                            <td class="px-4 py-2 text-right text-gray-800">₹{{ number_format($product->gst_amount, 2) }}</td>
                                        </tr>
                                        <tr class="bg-brand/5 font-bold">
                                            <td class="px-4 py-3 text-brand" colspan="3">Grand Total</td>
                                            <td class="px-4 py-3 text-right text-brand">₹{{ number_format($product->grand_total, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>

                @auth
                    <form action="{{ route('shop.cart.add') }}" method="POST" class="flex flex-col sm:flex-row sm:items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" {{ $product->stock <= 0 ? 'disabled' : '' }} class="w-full sm:w-16 border border-gray-300 rounded px-2 py-2.5 text-sm disabled:bg-gray-100 disabled:text-gray-400">
                        <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }} class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-medium shadow-sm transition-all duration-300 w-full sm:w-auto {{ $product->stock <= 0 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-brand text-white hover:bg-[#6d102d] hover:shadow-md hover:-translate-y-0.5' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ $product->stock <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                        </button>
                        <a href="{{ route('custom-design.create', $product) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-brand text-white text-sm font-medium shadow-sm hover:bg-[#6d102d] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 w-full sm:w-auto">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            Customize This Design
                        </a>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-gold px-8 py-3 rounded-full inline-block font-medium">Login to Purchase</a>
                @endauth
            </div>
        </div>

        {{-- PREMIUM REVIEWS SECTION --}}
        <div
            class="mt-20"
            x-data="{
                lightboxOpen: false,
                lightboxSrc: '',
                lightboxType: '',
                openMedia(src, type) {
                    this.lightboxSrc = src;
                    this.lightboxType = type;
                    this.lightboxOpen = true;
                },
                closeMedia() {
                    this.lightboxOpen = false;
                    this.lightboxSrc = '';
                    this.lightboxType = '';
                }
            }"
        >
            {{-- Section Header --}}
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-10">

                <div>
                    <p class="text-xs tracking-[0.25em] uppercase text-[#b8860b] font-medium mb-2">
                        Customer Experience
                    </p>

                    <h2 class="font-royal text-3xl md:text-4xl font-bold text-gray-900">
                        Customer Reviews
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Real experiences from customers who purchased this product.
                    </p>
                </div>

                {{-- Rating Summary --}}
                @if ($product->reviews_count)
                    <div class="flex items-center gap-4 bg-[#faf8f3] border border-[#eee7d8] rounded-2xl px-5 py-4">

                        <div class="text-center">
                            <div class="text-3xl font-semibold text-gray-900">
                                {{ number_format($product->average_rating, 1) }}
                            </div>

                            <div class="flex justify-center text-[#b8860b] mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg
                                        class="w-4 h-4"
                                        fill="{{ $i <= round($product->average_rating) ? 'currentColor' : 'none' }}"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
                                        />
                                    </svg>
                                @endfor
                            </div>
                        </div>

                        <div class="h-10 w-px bg-[#e5dfd2]"></div>

                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $product->reviews_count }}
                                {{ Str::plural('Review', $product->reviews_count) }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                Customer ratings
                            </p>
                        </div>
                    </div>
                @endif
            </div>


            {{-- Flash Messages --}}
            @if (session('review_success'))
                <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    <span>{{ session('review_success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>

                    <span>{{ session('error') }}</span>
                </div>
            @endif


            {{-- WRITE REVIEW --}}
            @auth
                @if ($product->can_be_reviewed_by)

                    <div class="bg-white border border-[#e8e1d5] rounded-2xl p-6 md:p-8 mb-12 shadow-sm">

                        <div class="flex items-start justify-between gap-4 mb-7">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-[#b8860b] font-medium mb-1">
                                    Share Your Experience
                                </p>

                                <h3 class="font-royal text-2xl font-semibold text-gray-900">
                                    Write a Review
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Tell others what you think about this product.
                                </p>
                            </div>

                            <div class="hidden sm:flex w-11 h-11 rounded-full bg-[#faf7ef] items-center justify-center">
                                <svg class="w-5 h-5 text-[#b8860b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M12 20h9M12 4v12M7 8h10M5 20h2"
                                    />
                                </svg>
                            </div>
                        </div>


                        <form
                            action="{{ route('reviews.store', $product) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            x-data="{
                                rating: 0,
                                hover: 0,
                                imageNames: [],
                                videoNames: [],

                                updateImages(event) {
                                    this.imageNames = Array.from(event.target.files).map(file => file.name);
                                },

                                updateVideos(event) {
                                    this.videoNames = Array.from(event.target.files).map(file => file.name);
                                }
                            }"
                        >
                            @csrf

                            {{-- Rating --}}
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-800 mb-3">
                                    Your Rating
                                </label>

                                <div class="flex items-center gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button
                                            type="button"
                                            @click="rating = {{ $i }}"
                                            @mouseenter="hover = {{ $i }}"
                                            @mouseleave="hover = 0"
                                            class="transition-transform duration-200 hover:scale-110 focus:outline-none"
                                        >
                                            <svg
                                                class="w-8 h-8"
                                                :fill="{{ $i }} <= (hover || rating) ? '#b8860b' : 'none'"
                                                stroke="#b8860b"
                                                stroke-width="1.4"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
                                                />
                                            </svg>
                                        </button>
                                    @endfor

                                    <span
                                        class="text-sm text-gray-500 ml-3"
                                        x-text="rating ? rating + ' out of 5' : 'Select your rating'"
                                    ></span>
                                </div>

                                <input type="hidden" name="rating" x-model="rating">
                            </div>


                            {{-- Comment --}}
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    Your Review
                                </label>

                                <textarea
                                    name="comment"
                                    rows="5"
                                    maxlength="1000"
                                    placeholder="Share your experience with this product..."
                                    class="w-full border border-[#ddd6c9] rounded-xl px-4 py-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#b8860b]/20 focus:border-[#b8860b] transition resize-none"
                                >{{ old('comment') }}</textarea>
                            </div>


                            {{-- Media Upload --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-7">

                                {{-- Images --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-800 mb-2">
                                        Add Photos
                                    </label>

                                    <label class="group flex flex-col items-center justify-center min-h-[150px] border border-dashed border-[#d8cfbf] rounded-xl cursor-pointer bg-[#fcfbf8] hover:bg-[#faf7ef] hover:border-[#b8860b] transition">

                                        <svg
                                            class="w-8 h-8 text-[#b8860b] mb-2"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                            />
                                        </svg>

                                        <span class="text-sm font-medium text-gray-700">
                                            Choose Photos
                                        </span>

                                        <span class="text-xs text-gray-400 mt-1">
                                            JPG, PNG, WEBP · Up to 6 images
                                        </span>

                                        <input
                                            type="file"
                                            name="images[]"
                                            accept="image/jpeg,image/png,image/webp"
                                            multiple
                                            class="hidden"
                                            @change="updateImages($event)"
                                        >
                                    </label>

                                    <template x-if="imageNames.length">
                                        <div class="mt-2 text-xs text-gray-500">
                                            <span x-text="imageNames.length + ' photo(s) selected'"></span>
                                        </div>
                                    </template>
                                </div>


                                {{-- Videos --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-800 mb-2">
                                        Add Video
                                    </label>

                                    <label class="group flex flex-col items-center justify-center min-h-[150px] border border-dashed border-[#d8cfbf] rounded-xl cursor-pointer bg-[#fcfbf8] hover:bg-[#faf7ef] hover:border-[#b8860b] transition">

                                        <svg
                                            class="w-8 h-8 text-[#b8860b] mb-2"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.5"
                                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 6h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"
                                            />
                                        </svg>

                                        <span class="text-sm font-medium text-gray-700">
                                            Choose Video
                                        </span>

                                        <span class="text-xs text-gray-400 mt-1">
                                            MP4, WEBM, MOV · Up to 2 videos
                                        </span>

                                        <input
                                            type="file"
                                            name="videos[]"
                                            accept="video/mp4,video/webm,video/quicktime"
                                            multiple
                                            class="hidden"
                                            @change="updateVideos($event)"
                                        >
                                    </label>

                                    <template x-if="videoNames.length">
                                        <div class="mt-2 text-xs text-gray-500">
                                            <span x-text="videoNames.length + ' video(s) selected'"></span>
                                        </div>
                                    </template>
                                </div>

                            </div>


                            {{-- Submit --}}
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <p class="text-xs text-gray-400">
                                    Your review will be visible to other customers.
                                </p>

                                <button
                                    type="submit"
                                    :disabled="!rating"
                                    class="inline-flex items-center justify-center gap-2 bg-[#b8860b] text-white px-7 py-3 rounded-full text-sm font-medium hover:bg-[#9d7208] transition disabled:opacity-40 disabled:cursor-not-allowed"
                                >
                                    Submit Review

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.8"
                                            d="M5 12h14M13 6l6 6-6 6"
                                        />
                                    </svg>
                                </button>
                            </div>

                        </form>
                    </div>

                @endif
            @endauth


            {{-- REVIEWS LIST --}}
            <div class="space-y-5">

                @forelse ($product->reviews as $review)

                    <article class="bg-white border border-[#e9e3d8] rounded-2xl p-5 md:p-6 hover:shadow-md transition-shadow duration-300">

                        {{-- Reviewer Header --}}
                        <div class="flex items-start justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-full bg-[#faf5e9] border border-[#eee3cc] flex items-center justify-center shrink-0">
                                    <span class="font-royal text-lg font-semibold text-[#b8860b]">
                                        {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                                    </span>
                                </div>

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">

                                        <h4 class="font-medium text-gray-900">
                                            {{ $review->user->name ?? 'Anonymous' }}
                                        </h4>

                                        <span class="inline-flex items-center gap-1 text-[10px] uppercase tracking-wide font-medium text-green-700 bg-green-50 border border-green-100 px-2 py-1 rounded-full">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 13l4 4L19 7"
                                                />
                                            </svg>
                                            Verified Purchase
                                        </span>

                                    </div>

                                    <div class="flex items-center gap-2 mt-1">

                                        <div class="flex text-[#b8860b]">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg
                                                    class="w-4 h-4"
                                                    fill="{{ $i <= $review->rating ? 'currentColor' : 'none' }}"
                                                    stroke="currentColor"
                                                    stroke-width="1.3"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
                                                    />
                                                </svg>
                                            @endfor
                                        </div>

                                        <span class="text-xs text-gray-400">
                                            {{ $review->created_at->format('d M Y') }}
                                        </span>

                                    </div>
                                </div>

                            </div>

                            {{-- Review Number --}}
                            <span class="hidden sm:block text-xs text-gray-300">
                                #{{ $loop->iteration }}
                            </span>

                        </div>


                        {{-- Review Text --}}
                        @if ($review->comment)
                            <div class="mt-3">
                                <p class="text-sm md:text-[15px] leading-7 text-gray-600">
                                    {{ $review->comment }}
                                </p>
                            </div>
                        @endif


                        {{-- Review Media --}}
                        @if ($review->media->count())

                            <div class="mt-4 flex flex-wrap gap-3">

                                @foreach ($review->media as $media)

                                    @if ($media->type === 'image')

                                        <button
                                            type="button"
                                            @click="openMedia('{{ asset('storage/' . $media->path) }}', 'image')"
                                            class="group relative w-24 h-24 md:w-28 md:h-28 rounded-xl overflow-hidden bg-gray-100 focus:outline-none"
                                        >
                                            <img
                                                src="{{ asset('storage/' . $media->path) }}"
                                                alt="Customer review image"
                                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                            >

                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center">
                                                <svg
                                                    class="w-7 h-7 text-white opacity-0 group-hover:opacity-100 transition"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M15 15l5 5M10.5 16a5.5 5.5 0 110-11 5.5 5.5 0 010 11z"
                                                    />
                                                </svg>
                                            </div>
                                        </button>

                                    @elseif ($media->type === 'video')

                                        <div class="relative w-24 h-24 md:w-28 md:h-28 rounded-xl overflow-hidden bg-black">

                                            <video
                                                src="{{ asset('storage/' . $media->path) }}"
                                                controls
                                                preload="metadata"
                                                class="w-full h-full object-cover"
                                            ></video>

                                        </div>

                                    @endif

                                @endforeach

                            </div>

                        @endif


                        {{-- Review Footer --}}
                        @auth
                            @if ($review->user_id === auth()->id())

                                <div class="mt-5 pt-4 border-t border-gray-100">

                                    <form
                                        action="{{ route('reviews.destroy', $review) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete your review?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-xs text-red-500 hover:text-red-700 transition"
                                        >
                                            Delete Review
                                        </button>
                                    </form>

                                </div>

                            @endif
                        @endauth

                    </article>

                @empty

                    <div class="text-center py-14 border border-dashed border-[#ded7ca] rounded-2xl bg-[#fcfbf8]">

                        <div class="w-14 h-14 mx-auto rounded-full bg-[#f8f2e5] flex items-center justify-center mb-4">
                            <svg
                                class="w-6 h-6 text-[#b8860b]"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M12 17.27L18.18 21l-1.64-7.03L12 2 5.82 21 12 17.27z"
                                />
                            </svg>
                        </div>

                        <h3 class="font-royal text-xl font-semibold text-gray-800">
                            No Reviews Yet
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Be the first customer to share your experience.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- IMAGE LIGHTBOX --}}
            <div
                x-show="lightboxOpen"
                x-cloak
                x-transition.opacity
                @keydown.escape.window="closeMedia()"
                @click.self="closeMedia()"
                class="fixed inset-0 z-[9999] bg-black/90 flex items-center justify-center p-5"
            >

                <button
                    type="button"
                    @click="closeMedia()"
                    class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>

                <img
                    x-show="lightboxType === 'image'"
                    :src="lightboxSrc"
                    class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl"
                    alt="Review image preview"
                >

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
                                <img src="{{ image_url($related->primaryImage->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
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

    <style>
        @keyframes gentle-bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        @keyframes floatingIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .product-specs {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .spec-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #832729 !important;
            font-size: 18px;
            line-height: 1;
            margin: 0 2px;
        }

        .product-spec-text {
            color: #832729 !important;
            font-size: 19px;
            font-weight: 500;
            font-family: "Cormorant Garamond", serif;
            line-height: 1;
        }

        .delay-icon {
            animation-delay: .4s;
        }

        .metal-icon {
            animation: floatingIcon 1.8s ease-in-out infinite;
            transition: .3s;
        }

        .metal-icon:hover {
            transform: scale(1.15);
        }

        .weight-icon {
            width: 18px;
            height: 18px;
        }

        [x-cloak] { 
            display: none !important; 
        }
    </style>
    @if ($product->images->count() > 1)
    <script>
        (function () {
            const images = @json($product->images->pluck('image_path')->map(fn($p) => str_starts_with($p, 'http') ? $p : asset('storage/' . $p)));
            let currentIndex = 0;

            const mainImage = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.thumbnail-img');
            const prevBtn = document.getElementById('prev-image-btn');
            const nextBtn = document.getElementById('next-image-btn');

            function showImage(index) {
                currentIndex = (index + images.length) % images.length;
                mainImage.src = images[currentIndex];
                thumbnails.forEach((thumb, i) => {
                    thumb.classList.toggle('border-brand', i === currentIndex);
                    thumb.classList.toggle('border-gray-200', i !== currentIndex);
                });
            }

            if (prevBtn) prevBtn.addEventListener('click', () => showImage(currentIndex - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => showImage(currentIndex + 1));

            thumbnails.forEach((thumb) => {
                thumb.addEventListener('click', () => showImage(parseInt(thumb.dataset.index)));
            });
        })();
    </script>
    @endif<script>
    function customDesignModal() {
        return {
            open: false,
            notes: '',
            weight: '',
            price: null,
            loading: false,
            submitting: false,
            imagePreview: null,

            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    this.imagePreview = URL.createObjectURL(file);
                }
            },

            async calculatePrice() {
                if (!this.weight || this.weight <= 0) {
                    this.price = null;
                    return;
                }
                this.loading = true;
                try {
                    const response = await fetch("{{ route('custom-design.calculate', $product) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ weight_grams: this.weight }),
                    });
                    this.price = await response.json();
                } catch (e) {
                    this.price = null;
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>

</x-layouts.shop>