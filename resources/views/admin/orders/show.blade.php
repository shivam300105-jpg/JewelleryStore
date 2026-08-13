<x-admin-layout header="Order Details">

   <div class="pt-4 pb-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-6
                    transition-all duration-300
                    hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Customer</p>
                    <p class="font-medium text-gray-800">{{ $order->user->name ?? '-' }}</p>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $order->user->email ?? '-' }}</p>
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-6
                    transition-all duration-300
                    hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Shipping Address</p>
                    <p class="font-medium text-gray-800">{{ $order->shipping_address }}</p>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $order->phone }}</p>
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-6
                    transition-all duration-300
                    hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Update Status</p>
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2">
                            @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="shrink-0 px-4 py-2 rounded-xl bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all">
                            Update
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden
                transition-all duration-300
                hover:shadow-lg hover:border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-800">Items</h3>
                </div>
                <div class="overflow-x-auto">
                <table class="min-w-[640px] w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/70">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($item->custom_design_request_id && $item->customDesignRequest && $item->customDesignRequest->images->count())
                                            <img src="{{ asset('storage/' . $item->customDesignRequest->images->first()->image_path) }}"
                                                 class="h-11 w-11 object-cover rounded-xl border border-gray-100">
                                        @elseif ($item->product?->primaryImage)
                                            <img src="{{ image_url($item->product->primaryImage->image_path) }}"
                                                 class="h-11 w-11 object-cover rounded-xl border border-gray-100">
                                        @else
                                            <div class="h-11 w-11 rounded-xl bg-gray-100 flex items-center justify-center text-gray-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 6h16v12H4V6z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-sm font-medium text-gray-800">
                                                    {{ ($item->custom_design_request_id && $item->customDesignRequest) ? ($item->customDesignRequest->title ?? $item->product->name) : ($item->product->name ?? 'Deleted Product') }}
                                                </span>
                                                @if ($item->custom_design_request_id)
                                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Custom</span>
                                                @endif
                                            </div>
                                            @if ($item->custom_design_request_id && $item->customDesignRequest)
                                                <p class="text-xs text-gray-400 mt-0.5">
                                                    {{ $item->customDesignRequest->weight_grams }}g {{ ucfirst($item->customDesignRequest->metal_type) }} {{ $item->customDesignRequest->purity }}
                                                    @if ($item->customDesignRequest->wants_diamond) &middot; {{ $item->customDesignRequest->diamond_count }}×{{ $item->customDesignRequest->diamond_carat }}ct {{ ucfirst($item->customDesignRequest->diamond_shape) }} @endif
                                                </p>
                                                <a href="{{ route('admin.custom-design-requests.show', $item->customDesignRequest) }}" class="text-[11px] text-[#832729] hover:underline mt-0.5 inline-block">
                                                    View Full Design Details →
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">₹{{ number_format($item->price, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50/70">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-600">Total</td>
                            <td class="px-6 py-4 text-base font-semibold text-gray-900">₹{{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('admin.orders.index') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full
                        border border-[#832729]/30
                        bg-white text-[#832729]
                        text-sm font-medium
                        shadow-sm
                        hover:bg-[#832729] hover:text-white
                        hover:shadow-md
                        hover:-translate-y-0.5
                        transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/>
                    </svg>
                    Back to Orders
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>