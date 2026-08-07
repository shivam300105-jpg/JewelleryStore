<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <datalist id="purity-options">
                    <option value="24K"><option value="22K"><option value="20K">
                    <option value="18K"><option value="14K"><option value="9K">
                    <option value="950 Platinum"><option value="92.5% Silver">
                </datalist>
                <datalist id="diamond-clarity-options">
                    <option value="FL"><option value="IF"><option value="VVS1"><option value="VVS2">
                    <option value="VS1"><option value="VS2"><option value="SI1"><option value="SI2"><option value="I1">
                </datalist>
                <datalist id="diamond-colour-options">
                    <option value="D"><option value="E"><option value="F"><option value="G">
                    <option value="H"><option value="I"><option value="J">
                </datalist>
                <datalist id="diamond-shape-options">
                    <option value="Round"><option value="Princess"><option value="Oval"><option value="Pear">
                    <option value="Emerald"><option value="Marquise"><option value="Cushion"><option value="Heart">
                </datalist>
                <datalist id="diamond-setting-options">
                    <option value="Prong"><option value="Bezel"><option value="Pave"><option value="Channel"><option value="Halo">
                </datalist>

                @if ($product->images->count())
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Images</label>
                        <p class="text-xs text-gray-400 mb-3">Drag and drop to reorder images. The first image will be used as the primary image on the frontend.</p>
                        <div id="sortable-images" class="flex flex-wrap gap-3">
                            @foreach ($product->images as $image)
                                <div class="relative cursor-move" data-id="{{ $image->id }}">
                                    <img src="{{ image_url($image->image_path) }}" class="h-20 w-20 object-cover rounded-xl border border-gray-100 pointer-events-none {{ $image->is_primary ? 'ring-2 ring-[#832729]' : '' }}">
                                    <form action="{{ route('admin.product-images.destroy', $image) }}" method="POST" onsubmit="return confirm('Delete this image?');" class="absolute -top-2 -right-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white rounded-full h-5 w-5 text-xs flex items-center justify-center shadow-sm">×</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                        <p id="reorder-status" class="text-xs text-green-600 mt-2 hidden">Order saved.</p>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category_id" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metal Type</label>
                            <input type="text" name="metal_type" value="{{ old('metal_type', $product->metal_type) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Purity</label>
                            <input type="text" name="purity" value="{{ old('purity', $product->purity) }}" list="purity-options" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                        </div>
                    </div>

                    {{-- METAL DETAILS --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold text-gray-800 mb-4">Metal Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Metal Colour</label>
                                <input type="text" name="metal_colour" value="{{ old('metal_colour', $product->metal_colour) }}" placeholder="Yellow / Rose / White" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gross Weight</label>
                                <input type="number" step="any" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Size (Optional)</label>
                                <input type="text" name="size" value="{{ old('size', $product->size) }}" placeholder="Ring size, chain length, etc." class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Earring Height (mm) <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <input type="number" step="0.01" name="earring_height" value="{{ old('earring_height', $product->earring_height) }}" placeholder="e.g. 22.5" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Earring Width (mm) <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <input type="number" step="0.01" name="earring_width" value="{{ old('earring_width', $product->earring_width) }}" placeholder="e.g. 8.2" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                        </div>
                    </div>

                    {{-- DIAMOND DETAILS --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold text-gray-800 mb-1">Diamond Details</h3>
                        <p class="text-xs text-gray-400 mb-4">Optional — sirf diamond/stone-studded products ke liye fill karo. Khaali chhodne pe ye section frontend pe nahi dikhega.</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Diamond Clarity</label>
                                <input type="text" name="diamond_clarity" value="{{ old('diamond_clarity', $product->diamond_clarity) }}" placeholder="SI2 / VS1 / VVS2" list="diamond-clarity-options" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Diamond Colour</label>
                                <input type="text" name="diamond_colour" value="{{ old('diamond_colour', $product->diamond_colour) }}" placeholder="HI / FG / DE" list="diamond-colour-options" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. of Diamonds</label>
                                <input type="number" name="diamond_count" value="{{ old('diamond_count', $product->diamond_count) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Diamond Setting</label>
                                <input type="text" name="diamond_setting" value="{{ old('diamond_setting', $product->diamond_setting) }}" placeholder="Prong / Bezel / Pave" list="diamond-setting-options" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Diamond Shape</label>
                                <input type="text" name="diamond_shape" value="{{ old('diamond_shape', $product->diamond_shape) }}" placeholder="Round / Princess / Oval" list="diamond-shape-options" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Diamond Weight (carat)</label>
                                <input type="number" step="0.001" name="diamond_weight_carat" value="{{ old('diamond_weight_carat', $product->diamond_weight_carat) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                        </div>
                    </div>

                    {{-- STONE DETAILS --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold text-gray-800 mb-1">Stone Details</h3>
                        <p class="text-xs text-gray-400 mb-4">Optional — Polki, Kundan, Ruby jaise additional stones ke liye. Jitne stone type hai utne add karo. Khaali chhodne pe ye section frontend pe nahi dikhega.</p>

                        <div id="stone-rows-container" class="space-y-4">
                            @php
                                $existingStones = old('stones', $product->stones->map(fn ($s) => ['type' => $s->stone_type, 'count' => $s->stone_count])->toArray());
                            @endphp
                            @foreach ($existingStones as $i => $stone)
                                <div class="stone-row grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Stone Type</label>
                                        <input type="text" name="stones[{{ $i }}][type]" value="{{ $stone['type'] ?? '' }}" placeholder="Polki / Kundan / Ruby" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Stone Count</label>
                                        <input type="text" name="stones[{{ $i }}][count]" value="{{ $stone['count'] ?? '' }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                                    </div>
                                    <div>
                                        <button type="button" class="remove-stone-row px-4 py-2 text-sm text-red-600 border border-red-200 rounded-full hover:bg-red-50 transition-colors">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-stone-row" class="mt-4 px-5 py-2 text-sm rounded-full border border-[#832729]/30 text-[#832729] hover:bg-[#832729]/5 transition-colors">+ Add Stone</button>
                    </div>

                    {{-- PRICE BREAKUP --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold text-gray-800 mb-1">Price Breakup</h3>
                        <p class="text-xs text-gray-400 mb-4">Ye values frontend pe "Price Breakup" tab me automatically calculate ho ke dikhengi.</p>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">Metal Weight (net, g)</label>
                                <input type="number" step="0.001" name="metal_weight" value="{{ old('metal_weight', $product->metal_weight) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">Metal Rate (₹/g)</label>
                                <input type="number" step="0.01" name="metal_rate_per_gram" value="{{ old('metal_rate_per_gram', $product->metal_rate_per_gram) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">Stone Value (₹)</label>
                                <input type="number" step="0.01" name="stone_value" value="{{ old('stone_value', $product->stone_value) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">Stone Weight (carat)</label>
                                <input type="number" step="0.001" name="stone_weight_carat" value="{{ old('stone_weight_carat', $product->stone_weight_carat) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">Discount Amount (₹)</label>
                                <input type="number" step="0.01" name="discount_amount" value="{{ old('discount_amount', $product->discount_amount) }}" placeholder="Flat amount to subtract" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 h-10 flex items-end">GST %</label>
                                <input type="number" step="0.01" name="gst_percentage" value="{{ old('gst_percentage', $product->gst_percentage ?? 3.00) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            </div>
                        </div>
                    </div>

                    {{-- LIVE PRICE PREVIEW --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold text-gray-800 mb-1">Live Price Preview</h3>
                        <p class="text-xs text-gray-400 mb-4">Reference site se price copy karte waqt match karne ke liye — upar fields bharte hi yahan live update hoga.</p>
                        <div class="border border-gray-100 rounded-xl overflow-hidden text-sm">
                            <table class="w-full">
                                <tbody class="divide-y divide-gray-100">
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-600">Metal Value</td>
                                        <td class="px-4 py-2.5 text-right text-gray-800" id="lp-metal-value">₹0.00</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-600">Stone Value</td>
                                        <td class="px-4 py-2.5 text-right text-gray-800" id="lp-stone-value">₹0.00</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-600">Making Charges</td>
                                        <td class="px-4 py-2.5 text-right text-gray-800" id="lp-making-charges">₹0.00</td>
                                    </tr>
                                    <tr class="bg-gray-50 font-medium">
                                        <td class="px-4 py-2.5 text-gray-800">Subtotal</td>
                                        <td class="px-4 py-2.5 text-right text-gray-800" id="lp-subtotal">₹0.00</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-green-600">Discount</td>
                                        <td class="px-4 py-2.5 text-right text-green-600" id="lp-discount">-₹0.00</td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-600" id="lp-gst-label">GST (3%)</td>
                                        <td class="px-4 py-2.5 text-right text-gray-800" id="lp-gst">₹0.00</td>
                                    </tr>
                                    <tr class="bg-[#832729]/5 font-bold">
                                        <td class="px-4 py-3 text-[#832729]">Grand Total</td>
                                        <td class="px-4 py-3 text-right text-[#832729]" id="lp-grand-total">₹0.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-gray-100 pt-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Making Charges (₹) <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="number" step="0.01" name="making_charges" value="{{ old('making_charges', $product->making_charges) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price (Original / before-discount price shown to customer) <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="number" step="0.01" name="price" id="price-field" value="{{ old('price', $product->price) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                            <p class="text-xs text-gray-400 mt-1.5">If left blank, the Grand Total (Discount Price) will be shown to customers as the final price.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Discount Price (auto-filled from Grand Total)</label>
                            <input type="number" step="0.01" name="discount_price" id="discount-price-field" value="{{ old('discount_price', $product->discount_price) }}" class="w-full rounded-xl border-gray-200 shadow-sm text-sm py-2.5 bg-gray-50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Add More Images</label>
                        <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-gray-200 rounded-xl p-8 cursor-pointer hover:border-[#832729]/40 hover:bg-[#832729]/5 transition-colors">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <span class="text-sm text-gray-500">Click to upload or drag and drop</span>
                            <input type="file" name="images[]" multiple accept="image/*" class="hidden">
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 bg-gray-50 rounded-xl p-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]/30">
                            <span class="text-sm text-gray-700">Featured Product</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_daily_wear" value="1" {{ old('is_daily_wear', $product->is_daily_wear) ? 'checked' : '' }} class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]/30">
                            <span class="text-sm text-gray-700">Daily Wear</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]/30">
                            <span class="text-sm text-gray-700">Active <span class="text-gray-400">(visible on site)</span></span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-full border border-gray-200 text-gray-600 text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.2/Sortable.min.js"></script>
    <script>
        (function () {
            const el = document.getElementById('sortable-images');
            if (el) {
                new Sortable(el, {
                    animation: 150,
                    onEnd: function () {
                        const order = Array.from(el.children).map(child => child.dataset.id);
                        fetch('{{ route('admin.product-images.reorder') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({ order: order }),
                        })
                        .then(res => res.json())
                        .then(() => {
                            const status = document.getElementById('reorder-status');
                            status.classList.remove('hidden');
                            setTimeout(() => status.classList.add('hidden'), 1500);
                        });
                    },
                });
            }
        })();
    </script>
    <script>
        document.querySelector('input[name="images[]"]').addEventListener('change', function (e) {
            const label = e.target.closest('label').querySelector('span');
            if (e.target.files.length) {
                label.textContent = e.target.files.length > 1 ? `${e.target.files.length} files selected` : e.target.files[0].name;
            }
        });
    </script>
    <script>
        (function () {
            // Note: 'price' is intentionally excluded — it's the admin's manual original price,
            // not something the live preview should react to or overwrite.
            const ids = ['metal_weight', 'metal_rate_per_gram', 'stone_value', 'making_charges', 'discount_amount', 'gst_percentage'];

            function num(name) {
                const el = document.querySelector(`[name="${name}"]`);
                return el && el.value ? parseFloat(el.value) : 0;
            }

            function fmt(n) {
                if (isNaN(n)) n = 0;
                return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function recalc() {
                const metalWeight = num('metal_weight');
                const metalRate = num('metal_rate_per_gram');
                const stoneValue = num('stone_value');
                const making = num('making_charges');
                const discountAmount = num('discount_amount');
                const gstPct = num('gst_percentage') || 3;

                const metalValue = metalWeight * metalRate;
                const subtotal = metalValue + stoneValue + making;

                const subtotalAfterDiscount = Math.max(0, subtotal - discountAmount);
                const gstAmount = subtotalAfterDiscount * (gstPct / 100);
                const grandTotal = subtotalAfterDiscount + gstAmount;

                document.getElementById('lp-metal-value').textContent = fmt(metalValue);
                document.getElementById('lp-stone-value').textContent = fmt(stoneValue);
                document.getElementById('lp-making-charges').textContent = fmt(making);
                document.getElementById('lp-subtotal').textContent = fmt(subtotal);
                document.getElementById('lp-discount').textContent = '-' + fmt(discountAmount);
                document.getElementById('lp-gst-label').textContent = `GST (${gstPct}%)`;
                document.getElementById('lp-gst').textContent = fmt(gstAmount);
                document.getElementById('lp-grand-total').textContent = fmt(grandTotal);

                // Auto-fill the "Discount Price" field with the computed Grand Total
                // so it always reflects what the customer actually pays after discount.
                const discountPriceField = document.getElementById('discount-price-field');
                if (discountPriceField) discountPriceField.value = Math.round(grandTotal);
            }

            ids.forEach((name) => {
                const el = document.querySelector(`[name="${name}"]`);
                if (el) el.addEventListener('input', recalc);
            });

            recalc();
        })();
    </script>
    <script>
    (function () {
        const container = document.getElementById('stone-rows-container');
        let stoneIndex = container.querySelectorAll('.stone-row').length;

        function addStoneRow() {
            const row = document.createElement('div');
            row.className = 'stone-row grid grid-cols-1 md:grid-cols-3 gap-6 items-end';
            row.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stone Type</label>
                    <input type="text" name="stones[${stoneIndex}][type]" placeholder="Polki / Kundan / Ruby" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stone Count</label>
                    <input type="text" name="stones[${stoneIndex}][count]" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5">
                </div>
                <div>
                    <button type="button" class="remove-stone-row px-4 py-2 text-sm text-red-600 border border-red-200 rounded-full hover:bg-red-50 transition-colors">Remove</button>
                </div>
            `;
            container.appendChild(row);
            stoneIndex++;
        }

        // Event delegation on the document — works no matter when the button
        // was rendered, avoids "button does nothing" issues from load order.
        document.addEventListener('click', function (e) {
            if (e.target && e.target.id === 'add-stone-row') {
                addStoneRow();
            }
            if (e.target && e.target.classList.contains('remove-stone-row')) {
                e.target.closest('.stone-row').remove();
            }
        });
    })();
</script>
</x-app-layout>