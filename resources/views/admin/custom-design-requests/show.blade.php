<x-admin-layout header="Custom Design Request">

    <div class="pt-4 pb-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('admin.custom-design-requests.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-[#832729] mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back to All Requests
            </a>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Customer's Reference</p>
                        <div class="aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100 mb-4">
                            @if ($customRequest->images->count())
                                <img src="{{ asset('storage/' . $customRequest->images->first()->image_path) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-sm text-gray-400">No reference image uploaded</div>
                            @endif
                        </div>

                        @if ($customRequest->images->count() > 1)
                            <div class="grid grid-cols-4 gap-2 mb-4">
                                @foreach ($customRequest->images as $img)
                                    <img src="{{ asset('storage/' . $img->image_path) }}" class="aspect-square object-cover rounded-lg border border-gray-100">
                                @endforeach
                            </div>
                        @endif

                        @if ($customRequest->notes)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Customer Notes</p>
                                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $customRequest->notes }}</p>
                            </div>
                        @endif
                    </div>

                    <div>
                        @if ($customRequest->title)
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Design Title</p>
                            <p class="text-sm text-gray-800 mb-4">{{ $customRequest->title }}</p>
                        @endif

                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Base Product</p>
                        <div class="flex items-center gap-3 mb-6">
                            @if ($customRequest->product->primaryImage)
                                <img src="{{ image_url($customRequest->product->primaryImage->image_path) }}" class="w-14 h-14 rounded-lg object-cover border border-gray-100">
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $customRequest->product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $customRequest->product->metal_type }} {{ $customRequest->product->purity }}</p>
                            </div>
                        </div>

                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Customer</p>
                        <p class="text-sm text-gray-800 mb-1">{{ $customRequest->user->name ?? '-' }}</p>
                        <p class="text-sm text-gray-500 mb-6">{{ $customRequest->user->email ?? '-' }}</p>

                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Customer's Original Request</p>
                        <p class="text-sm text-gray-800 mb-1">{{ $customRequest->weight_grams }}g (desired) &middot; {{ ucfirst($customRequest->metal_type) }} {{ $customRequest->purity }} &middot; {{ $customRequest->gender }}</p>
                        @if ($customRequest->size)
                            <p class="text-sm text-gray-500 mb-1">Size: {{ $customRequest->size }}</p>
                        @endif
                        @if ($customRequest->wants_diamond)
                            <p class="text-sm text-gray-500 mb-1">Diamond: {{ $customRequest->diamond_carat }}ct total, {{ $customRequest->diamond_count }} pcs, {{ $customRequest->diamond_shape }} / {{ $customRequest->diamond_setting }}, {{ $customRequest->diamond_clarity }} / {{ $customRequest->diamond_colour }}</p>
                        @endif
                        @if ($customRequest->wants_stone)
                            <p class="text-sm text-gray-500 mb-1">Gemstone: {{ ucfirst($customRequest->stone_type) }}, {{ $customRequest->stone_carat }}ct</p>
                        @endif

                        @if ($customRequest->is_quoted)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm space-y-2 mt-4">
                                <p class="text-xs font-semibold text-green-700 uppercase mb-2">Quote Sent — {{ $customRequest->quoted_at->format('d M Y, h:i A') }}</p>
                                <div class="flex justify-between"><span class="text-gray-500">Metal Value</span><span class="text-gray-800">₹{{ number_format($customRequest->metal_value, 2) }}</span></div>
                                @if ($customRequest->wants_diamond)
                                    <div class="flex justify-between"><span class="text-gray-500">Diamond Value</span><span class="text-gray-800">₹{{ number_format($customRequest->diamond_value, 2) }}</span></div>
                                @endif
                                @if ($customRequest->wants_stone)
                                    <div class="flex justify-between"><span class="text-gray-500">Stone Value</span><span class="text-gray-800">₹{{ number_format($customRequest->stone_value, 2) }}</span></div>
                                @endif
                                <div class="flex justify-between"><span class="text-gray-500">Making Charges</span><span class="text-gray-800">₹{{ number_format($customRequest->making_charges, 2) }}</span></div>
                                @if ($customRequest->admin_discount_amount > 0)
                                    <div class="flex justify-between"><span class="text-green-600">Discount</span><span class="text-green-600">-₹{{ number_format($customRequest->admin_discount_amount, 2) }}</span></div>
                                @endif
                                <div class="flex justify-between"><span class="text-gray-500">GST</span><span class="text-gray-800">₹{{ number_format($customRequest->gst_amount, 2) }}</span></div>
                                <div class="flex justify-between font-bold text-[#832729] text-base pt-2 border-t border-gray-200">
                                    <span>Total Price</span><span>₹{{ number_format($customRequest->grand_total, 2) }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                </div>

                <div class="border-t border-gray-100 mt-8 pt-6">
                    <h3 class="text-sm font-semibold text-gray-800 mb-1">{{ $customRequest->is_quoted ? 'Update Pricing' : 'Set Pricing' }}</h3>
                    <p class="text-xs text-gray-400 mb-4">Finalize the exact specs and pricing for this custom design — same as adding a product.</p>

                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
                    @endif

                    <datalist id="purity-options">
                        <option value="24K"><option value="22K"><option value="20K">
                        <option value="18K"><option value="14K"><option value="9K">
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

                    <form action="{{ route('admin.custom-design-requests.pricing', $customRequest) }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- METAL DETAILS --}}
                        <div>
                            <h4 class="text-xs font-semibold text-gray-800 mb-3">Metal Details</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Metal Colour</label>
                                    <input type="text" name="metal_colour" value="{{ old('metal_colour', $customRequest->metal_colour) }}" placeholder="Yellow / Rose / White" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Purity</label>
                                    <input type="text" name="purity_display" value="{{ $customRequest->purity }}" list="purity-options" disabled class="w-full rounded-lg border-gray-100 bg-gray-50 shadow-sm text-sm py-2 text-gray-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Size</label>
                                    <input type="text" name="size" value="{{ old('size', $customRequest->size) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Earring Height (mm)</label>
                                    <input type="number" step="any" name="earring_height" value="{{ old('earring_height', $customRequest->earring_height) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Earring Width (mm)</label>
                                    <input type="number" step="any" name="earring_width" value="{{ old('earring_width', $customRequest->earring_width) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                            </div>
                        </div>

                        {{-- DIAMOND DETAILS --}}
                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="text-xs font-semibold text-gray-800 mb-3">Diamond Details</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Diamond Clarity</label>
                                    <input type="text" name="diamond_clarity" value="{{ old('diamond_clarity', $customRequest->diamond_clarity) }}" list="diamond-clarity-options" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Diamond Colour</label>
                                    <input type="text" name="diamond_colour" value="{{ old('diamond_colour', $customRequest->diamond_colour) }}" list="diamond-colour-options" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">No. of Diamonds</label>
                                    <input type="number" name="diamond_count" value="{{ old('diamond_count', $customRequest->diamond_count) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Diamond Setting</label>
                                    <input type="text" name="diamond_setting" value="{{ old('diamond_setting', $customRequest->diamond_setting) }}" list="diamond-setting-options" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Diamond Shape</label>
                                    <input type="text" name="diamond_shape" value="{{ old('diamond_shape', $customRequest->diamond_shape) }}" list="diamond-shape-options" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Diamond Weight (carat)</label>
                                    <input type="number" step="any" name="diamond_carat" value="{{ old('diamond_carat', $customRequest->diamond_carat) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                            </div>
                        </div>

                        {{-- STONE DETAILS --}}
                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="text-xs font-semibold text-gray-800 mb-1">Stone Details</h4>
                            <p class="text-xs text-gray-400 mb-4">Polki, Kundan, Ruby jaise additional stones ke liye.</p>

                            <div id="stone-rows-container" class="space-y-4">
                                @php $existingStones = old('stones', $customRequest->stones->map(fn($s) => ['type' => $s->stone_type, 'count' => $s->stone_count])->toArray()); @endphp
                                @foreach ($existingStones as $i => $stone)
                                    <div class="stone-row grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Stone Type</label>
                                            <input type="text" name="stones[{{ $i }}][type]" value="{{ $stone['type'] ?? '' }}" placeholder="Polki / Kundan / Ruby" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1">Stone Count</label>
                                            <input type="text" name="stones[{{ $i }}][count]" value="{{ $stone['count'] ?? '' }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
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
                            <h4 class="text-xs font-semibold text-gray-800 mb-1">Price Breakup</h4>
                            <p class="text-xs text-gray-400 mb-4">These values calculate the final quote sent to the customer.</p>
                            <input type="hidden" name="diamond_value" value="0">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Metal Weight (net, g)</label>
                                    <input type="number" step="0.001" name="admin_metal_weight" value="{{ old('admin_metal_weight', $customRequest->admin_metal_weight ?? $customRequest->gross_weight) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Metal Rate (₹/g)</label>
                                    <input type="number" step="any" name="admin_metal_rate_per_gram" value="{{ old('admin_metal_rate_per_gram', $customRequest->admin_metal_rate_per_gram) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Stone Value (₹)</label>
                                    <input type="number" step="0.01" name="stone_value" value="{{ old('stone_value', $customRequest->stone_value) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Stone Weight (carat)</label>
                                    <input type="number" step="any" name="stone_weight_carat" value="{{ old('stone_weight_carat', $customRequest->stone_weight_carat) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Discount Amount (₹)</label>
                                    <input type="number" step="0.01" name="admin_discount_amount" value="{{ old('admin_discount_amount', $customRequest->admin_discount_amount) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Making Charges (₹)</label>
                                    <input type="number" step="0.01" name="making_charges" value="{{ old('making_charges', $customRequest->making_charges) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">GST %</label>
                                    <input type="number" step="any" name="gst_percentage" value="{{ old('gst_percentage', $customRequest->gst_amount ? null : ($customRequest->product->gst_percentage ?? 3)) }}" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2" required>
                                </div>
                            </div>
                        </div>

                        {{-- LIVE PRICE PREVIEW --}}
                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="text-xs font-semibold text-gray-800 mb-1">Live Price Preview</h4>
                            <p class="text-xs text-gray-400 mb-4">Updates automatically as you fill in the fields above.</p>
                            <div class="border border-gray-100 rounded-lg overflow-hidden text-sm">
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

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Admin Remarks (optional, internal)</label>
                            <textarea name="admin_remarks" rows="2" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">{{ old('admin_remarks', $customRequest->admin_remarks) }}</textarea>
                        </div>

                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm transition-all">
                            Save Pricing
                        </button>
                    </form>

                    @if ((float) $customRequest->grand_total > 0)
                        <form action="{{ route('admin.custom-design-requests.send-quote', $customRequest) }}" method="POST" class="mt-4" onsubmit="return confirm('Send this quote to the customer via email?');">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#C9A227] hover:bg-[#b08e1f] text-white text-sm font-medium shadow-sm transition-all">
                                {{ $customRequest->is_quoted ? 'Re-send Quote to Customer' : 'Send Quote to Customer' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <script>
        (function () {
            const ids = ['admin_metal_weight', 'admin_metal_rate_per_gram', 'diamond_value', 'stone_value', 'making_charges', 'admin_discount_amount', 'gst_percentage'];

            function num(name) {
                const el = document.querySelector(`[name="${name}"]`);
                return el && el.value ? parseFloat(el.value) : 0;
            }

            function fmt(n) {
                if (isNaN(n)) n = 0;
                return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function recalc() {
                const metalWeight = num('admin_metal_weight');
                const metalRate = num('admin_metal_rate_per_gram');
                const diamondValue = 0;
                const stoneValue = num('stone_value');
                const making = num('making_charges');
                const discountAmount = num('admin_discount_amount');
                const gstPct = num('gst_percentage') || 3;

                const metalValue = metalWeight * metalRate;
                const subtotal = metalValue + diamondValue + stoneValue + making;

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
            row.className = 'stone-row grid grid-cols-1 md:grid-cols-3 gap-4 items-end';
            row.innerHTML = `
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Stone Type</label>
                    <input type="text" name="stones[${stoneIndex}][type]" placeholder="Polki / Kundan / Ruby" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Stone Count</label>
                    <input type="text" name="stones[${stoneIndex}][count]" class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2">
                </div>
                <div>
                    <button type="button" class="remove-stone-row px-4 py-2 text-sm text-red-600 border border-red-200 rounded-full hover:bg-red-50 transition-colors">Remove</button>
                </div>
            `;
            container.appendChild(row);
            stoneIndex++;
        }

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
</x-admin-layout>