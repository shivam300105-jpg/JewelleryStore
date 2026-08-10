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

                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Requested Specs</p>
                        <p class="text-sm text-gray-800 mb-1">{{ $customRequest->weight_grams }}g (Net) {{ ucfirst($customRequest->metal_type) }} {{ $customRequest->purity }}</p>
                        @if ($customRequest->gross_weight)
                            <p class="text-sm text-gray-800 mb-1">Gross Weight: {{ $customRequest->gross_weight }}g</p>
                        @endif
                        @if ($customRequest->size)
                            <p class="text-sm text-gray-800 mb-1">Size: {{ $customRequest->size }}</p>
                        @endif
                        @if ($customRequest->gender)
                            <p class="text-sm text-gray-800 mb-1">Gender: {{ $customRequest->gender }}</p>
                        @endif
                        @if ($customRequest->wants_diamond)
                            <p class="text-sm text-gray-800 mb-1">Diamond: {{ $customRequest->diamond_carat }}ct total ({{ $customRequest->diamond_count }} diamonds)</p>
                            @if ($customRequest->diamond_shape)
                                <p class="text-sm text-gray-800 mb-1">Shape: {{ ucfirst($customRequest->diamond_shape) }} &middot; Setting: {{ ucfirst($customRequest->diamond_setting) }}</p>
                            @endif
                            @if ($customRequest->diamond_clarity)
                                <p class="text-sm text-gray-800 mb-1">Clarity: {{ $customRequest->diamond_clarity }} &middot; Colour: {{ $customRequest->diamond_colour }}</p>
                            @endif
                        @endif
                        @if ($customRequest->wants_stone)
                            <p class="text-sm text-gray-800 mb-1">Gemstone: {{ ucfirst($customRequest->stone_type) }}, {{ $customRequest->stone_carat }}ct</p>
                        @endif

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm space-y-2 mt-4">
                            <div class="flex justify-between"><span class="text-gray-500">Metal Value</span><span class="text-gray-800">₹{{ number_format($customRequest->metal_value, 2) }}</span></div>
                            @if ($customRequest->wants_diamond)
                                <div class="flex justify-between"><span class="text-gray-500">Diamond Value</span><span class="text-gray-800">₹{{ number_format($customRequest->diamond_value, 2) }}</span></div>
                            @endif
                            @if ($customRequest->wants_stone)
                                <div class="flex justify-between"><span class="text-gray-500">Stone Value</span><span class="text-gray-800">₹{{ number_format($customRequest->stone_value, 2) }}</span></div>
                            @endif
                            <div class="flex justify-between"><span class="text-gray-500">Making Charges</span><span class="text-gray-800">₹{{ number_format($customRequest->making_charges, 2) }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">GST</span><span class="text-gray-800">₹{{ number_format($customRequest->gst_amount, 2) }}</span></div>
                            <div class="flex justify-between font-bold text-[#832729] text-base pt-2 border-t border-gray-200">
                                <span>Total Price</span><span>₹{{ number_format($customRequest->grand_total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-admin-layout>