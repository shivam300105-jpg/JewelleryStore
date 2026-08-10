<x-layouts.shop :title="'Customize — ' . $product->name">

    <section class="max-w-3xl mx-auto px-6 py-16" x-data="customDesignForm()">
        <a href="{{ route('shop.product.show', $product) }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-brand mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Back to Product
        </a>

        <div class="flex items-center gap-4 mb-8">
            @if ($product->primaryImage)
                <img src="{{ image_url($product->primaryImage->image_path) }}" class="w-16 h-16 rounded-lg object-cover border border-gray-100">
            @endif
            <div>
                <h1 class="font-royal text-2xl font-bold text-gray-800">Customize This Design</h1>
                <p class="text-sm text-gray-500">{{ $product->name }}</p>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 text-blue-800 text-sm rounded-lg p-4 mb-6">
            Share your design details below. Our jewellers will review your request and send you a personalized price quote by email — no price is calculated automatically here.
        </div>

        <form action="{{ route('custom-design.store', $product) }}" method="POST" enctype="multipart/form-data" @submit="submitting = true" class="bg-white border border-gray-100 rounded-2xl p-6">
            @csrf

            <label class="block text-sm font-medium text-gray-700 mb-1">Design Title</label>
            <input type="text" name="title" x-model="title" placeholder="e.g. My Custom Rose Gold Ring" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-4" required maxlength="255">

            <label class="block text-sm font-medium text-gray-700 mb-1">Describe your design changes</label>
            <textarea name="notes" rows="3" x-model="notes" placeholder="e.g. Rose gold ki jagah yellow gold chahiye..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-4"></textarea>

            <label class="block text-sm font-medium text-gray-700 mb-1">Upload reference images (optional, up to 6)</label>
            <input type="file" name="reference_images[]" accept="image/*" multiple @change="previewImages($event)" class="w-full text-sm mb-4">
            <div class="flex flex-wrap gap-3 mb-4" x-show="imagePreviews.length">
                <template x-for="(src, idx) in imagePreviews" :key="idx">
                    <img :src="src" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                </template>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gross Weight (grams)</label>
                <input type="number" step="any" min="0.1" name="gross_weight" x-model="grossWeight" placeholder="e.g. 6.0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Metal Type</label>
                    <select name="metal_type" x-model="metalType" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="gold">Gold</option>
                        <option value="platinum">Platinum</option>
                        <option value="silver">Silver</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Karat / Purity</label>
                    <select name="purity" x-model="purity" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="14K">14K</option>
                        <option value="18K">18K</option>
                        <option value="22K">22K</option>
                        <option value="24K">24K</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Size</label>
                    <input type="text" name="size" x-model="size" placeholder="e.g. 14 (ring), 16 (bangle)" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select name="gender" x-model="gender" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="Women">Women</option>
                        <option value="Men">Men</option>
                        <option value="Unisex">Unisex</option>
                        <option value="Kids">Kids</option>
                    </select>
                </div>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 mb-4">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="wants_diamond" value="1" x-model="wantsDiamond" class="rounded border-gray-300">
                    Add Diamond?
                </label>

                <div x-show="wantsDiamond" x-cloak class="grid grid-cols-2 gap-3 mt-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Total Diamond Weight (carat)</label>
                        <input type="number" step="0.01" min="0" name="diamond_carat" x-model="diamondCarat" placeholder="e.g. 0.21" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Number of Diamonds</label>
                        <input type="number" min="1" name="diamond_count" x-model="diamondCount" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Diamond Shape</label>
                        <select name="diamond_shape" x-model="diamondShape" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="round">Round</option>
                            <option value="princess">Princess</option>
                            <option value="oval">Oval</option>
                            <option value="emerald">Emerald</option>
                            <option value="pear">Pear</option>
                            <option value="cushion">Cushion</option>
                            <option value="marquise">Marquise</option>
                            <option value="heart">Heart</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Diamond Setting</label>
                        <select name="diamond_setting" x-model="diamondSetting" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="prong">Prong</option>
                            <option value="bezel">Bezel</option>
                            <option value="pave">Pave</option>
                            <option value="channel">Channel</option>
                            <option value="halo">Halo</option>
                            <option value="tension">Tension</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Diamond Clarity</label>
                        <input type="text" name="diamond_clarity" x-model="diamondClarity" placeholder="e.g. VS1, SI2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Diamond Colour</label>
                        <input type="text" name="diamond_colour" x-model="diamondColour" placeholder="e.g. G, H" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="border border-gray-200 rounded-lg p-4 mb-6">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="wants_stone" value="1" x-model="wantsStone" class="rounded border-gray-300">
                    Add Gemstone?
                </label>

                <div x-show="wantsStone" x-cloak class="grid grid-cols-2 gap-3 mt-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Stone Type</label>
                        <select name="stone_type" x-model="stoneType" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="ruby">Ruby</option>
                            <option value="emerald">Emerald</option>
                            <option value="sapphire">Sapphire</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Total Carat</label>
                        <input type="number" step="0.01" min="0" name="stone_carat" x-model="stoneCarat" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" :disabled="!title || !grossWeight || submitting" class="btn-gold w-full py-3 rounded-full font-medium disabled:opacity-50">
                <span x-show="!submitting">Submit Design Request</span>
                <span x-show="submitting">Please wait...</span>
            </button>
        </form>
    </section>

    <script>
        function customDesignForm() {
            return {
                title: '',
                notes: '',
                grossWeight: '',
                metalType: 'gold',
                purity: '18K',
                size: '',
                gender: 'Women',
                wantsDiamond: false,
                diamondCarat: '',
                diamondCount: 1,
                diamondShape: 'round',
                diamondSetting: 'prong',
                diamondClarity: '',
                diamondColour: '',
                wantsStone: false,
                stoneType: 'ruby',
                stoneCarat: '',
                submitting: false,
                imagePreviews: [],

                previewImages(event) {
                    const files = Array.from(event.target.files).slice(0, 6);
                    this.imagePreviews = files.map(f => URL.createObjectURL(f));
                }
            }
        }
    </script>
</x-layouts.shop>