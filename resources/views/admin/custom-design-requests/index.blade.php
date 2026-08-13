<x-admin-layout header="Custom Design Requests">

    <div class="pt-4 pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6 bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#832729]/10 flex items-center justify-center text-[#832729]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xl font-semibold text-gray-800 leading-tight">{{ $requests->total() }}</p>
                        <p class="text-sm text-gray-500 mt-0.5">Custom Design Requests</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[880px] table-fixed divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="w-[8%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                <th class="w-[20%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th class="w-[14%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="w-[10%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Weight</th>
                                <th class="w-[13%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Final Price</th>
                                <th class="w-[10%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="w-[25%] px-3 py-3.5 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($requests as $req)
                                <tr class="align-middle hover:bg-gray-50/60 transition-colors">
                                    <td class="px-4 py-4 align-middle whitespace-nowrap">
                                        @if ($req->reference_image)
                                            <img src="{{ asset('storage/' . $req->reference_image) }}" class="h-12 w-12 object-cover rounded-xl border border-gray-100">
                                        @elseif ($req->product->primaryImage)
                                            <img src="{{ image_url($req->product->primaryImage->image_path) }}" class="h-12 w-12 object-cover rounded-xl border border-gray-100">
                                        @else
                                            <div class="h-12 w-12 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-[10px] text-gray-400">No Image</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-middle text-sm font-medium text-gray-900" title="{{ $req->product->name }}">{{ $req->product->name }}</td>
                                    <td class="px-4 py-4 align-middle text-sm text-gray-600">{{ $req->user->name ?? '-' }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-500">{{ $req->weight_grams }}g</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-900">₹{{ number_format($req->grand_total, 2) }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                                    <td class="px-2 py-4 align-middle text-right text-sm font-medium">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.custom-design-requests.show', $req) }}"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-full border border-gray-200
                                                        text-gray-600 hover:border-[#832729]/40 hover:text-[#832729]
                                                        hover:bg-[#832729]/5 transition-colors text-xs font-medium whitespace-nowrap">
                                                View
                                            </a>
                                            <form action="{{ route('admin.custom-design-requests.destroy', $req) }}" method="POST" onsubmit="return confirm('Delete this custom design request permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-full border border-red-200 text-red-600 hover:bg-red-50 transition-colors text-xs font-medium whitespace-nowrap">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <p class="text-sm text-gray-400">No custom design requests yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $requests->links() }}
            </div>

        </div>
    </div>
</x-admin-layout>