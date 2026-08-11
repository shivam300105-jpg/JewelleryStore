<x-layouts.shop :title="$product->name . ' — Jewellery Store'">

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