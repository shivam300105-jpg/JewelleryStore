<x-admin-layout header="Orders">

    <div class="pt-4 pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ORDER SUMMARY / ACTION BAR --}}
            <div class="mb-6 bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5
                        transition-all duration-300 ease-in-out
                        hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">

                <div class="flex items-center justify-between">

                    {{-- LEFT: ORDER COUNT --}}
                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-xl bg-[#832729]/10 flex items-center justify-center text-[#832729]">

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 2l1 4h4l1-4M5 6h14l-1.5 13.5a1.5 1.5 0 01-1.5 1.5H8a1.5 1.5 0 01-1.5-1.5L5 6z"
                                />
                            </svg>

                        </div>

                        <div>

                            <p class="text-xl font-semibold text-gray-800 leading-tight">
                                {{ $orders->count() }}
                            </p>

                            <p class="text-sm text-gray-500 mt-0.5">
                                Total Orders
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order #</th>
                                <th class="px-6 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3.5 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $order->order_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $order->user->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        ₹{{ number_format($order->total_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $colors = [
                                                'pending' => 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200',
                                                'processing' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
                                                'shipped' => 'bg-purple-50 text-purple-700 ring-1 ring-purple-200',
                                                'delivered' => 'bg-green-50 text-green-700 ring-1 ring-green-200',
                                                'cancelled' => 'bg-red-50 text-red-700 ring-1 ring-red-200',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full capitalize {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="inline-flex items-center px-4 py-1.5 rounded-full border border-gray-200 text-gray-600 hover:border-[#832729]/40 hover:text-[#832729] hover:bg-[#832729]/5 transition-colors text-xs font-medium">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            <p class="text-sm text-gray-400">No orders yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if (method_exists($orders, 'links'))
                <div>{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</x-admin-layout>