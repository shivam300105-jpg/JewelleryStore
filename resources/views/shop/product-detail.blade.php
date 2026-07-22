<x-layouts.shop :title="$product->name . ' — Jewellery Store'">

    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                    @if ($product->images->count())
                        <img id="main-product-image" src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="w-full h-full object-cover">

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
                            <img src="{{ asset('storage/' . $img->image_path) }}"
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
                </div>

                @if ($product->purity || $product->diamond_weight_carat)
                    <div class="flex items-center gap-5 mb-6 text-sm text-gray-700">
                        @if ($product->purity)
                            <span class="flex items-center gap-2">
                                <svg class="bounce-icon w-6 h-6" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <radialGradient id="goldCoinGrad" cx="35%" cy="30%" r="75%">
                                            <stop offset="0%" stop-color="#fff6d5"/>
                                            <stop offset="35%" stop-color="#f5d576"/>
                                            <stop offset="70%" stop-color="#d4a72c"/>
                                            <stop offset="100%" stop-color="#a67c1c"/>
                                        </radialGradient>
                                    </defs>
                                    <circle cx="16" cy="16" r="14" fill="url(#goldCoinGrad)" stroke="#8a6410" stroke-width="1"/>
                                    <circle cx="16" cy="16" r="10.5" fill="none" stroke="#a67c1c" stroke-width="0.8" opacity="0.6"/>
                                    <text x="16" y="20" font-family="Georgia, serif" font-size="11" font-weight="bold" fill="#7a5a10" text-anchor="middle">K</text>
                                </svg>
                                <span class="font-medium">{{ $product->purity }}</span>
                            </span>
                        @endif
                        @if ($product->diamond_weight_carat)
                            <span class="flex items-center gap-2">
                                <svg class="bounce-icon w-5 h-5" style="animation-delay: 0.3s;" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="diamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#ffffff"/>
                                            <stop offset="45%" stop-color="#cdeeff"/>
                                            <stop offset="100%" stop-color="#7fc7e8"/>
                                        </linearGradient>
                                    </defs>
                                    <polygon points="16,3 24,11 16,29 8,11" fill="url(#diamondGrad)" stroke="#5fa8c9" stroke-width="0.7"/>
                                    <polygon points="8,11 24,11 16,3" fill="#eaf9ff" stroke="#5fa8c9" stroke-width="0.5"/>
                                    <polygon points="12,11 20,11 16,20" fill="#a9def0" opacity="0.7"/>
                                    <line x1="12" y1="11" x2="16" y2="3" stroke="#5fa8c9" stroke-width="0.4"/>
                                    <line x1="20" y1="11" x2="16" y2="3" stroke="#5fa8c9" stroke-width="0.4"/>
                                </svg>
                                <span class="font-medium">{{ $product->diamond_weight_carat }} ct</span>
                            </span>
                        @endif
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
                                    <p class="text-sm text-gray-800 font-medium">{{ $product->stone_type }}{{ $product->stone_count ? ' (' . $product->stone_count . ')' : '' }}</p>
                                    <p class="text-gray-500 text-xs">Gemstone 1</p>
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
                                    <p class="text-gray-600 text-sm leading-relaxed">{{ $product->description }}</p>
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

    <style>
        @keyframes gentle-bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        .bounce-icon {
            animation: gentle-bounce 1.6s ease-in-out infinite;
        }
    </style>
    @if ($product->images->count() > 1)
    <script>
        (function () {
            const images = @json($product->images->pluck('image_path'));
            const storageBase = '{{ asset('storage') }}/';
            let currentIndex = 0;

            const mainImage = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.thumbnail-img');
            const prevBtn = document.getElementById('prev-image-btn');
            const nextBtn = document.getElementById('next-image-btn');

            function showImage(index) {
                currentIndex = (index + images.length) % images.length;
                mainImage.src = storageBase + images[currentIndex];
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
    @endif

</x-layouts.shop>