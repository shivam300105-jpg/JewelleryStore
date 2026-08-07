<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center gap-1.5 bg-[#832729] hover:bg-[#6b1f21] text-white px-5 py-2.5 rounded-full text-sm font-medium shadow-sm hover:shadow-md transition-all">
                + Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <h3 class="text-lg font-semibold text-gray-800">All Products</h3>
                <p class="text-sm text-gray-400">{{ $products->count() }} total products</p>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[180px]">Name</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[140px]">Category</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[110px]">Metal/Purity</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[110px]">Price</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                <th class="px-4 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[140px]">Status</th>
                                <th class="px-4 py-3.5 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $product)
                                <tr class="align-middle hover:bg-gray-50/60 transition-colors">
                                    <td class="px-4 py-4 align-middle whitespace-nowrap">
                                        @if ($product->primaryImage)
                                            <img src="{{ image_url($product->primaryImage->image_path) }}" class="h-12 w-12 object-cover rounded-xl border border-gray-100">
                                        @else
                                            <div class="h-12 w-12 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-[10px] text-gray-400">No Image</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-middle text-sm font-medium text-gray-900" title="{{ $product->name }}">{{ $product->name }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-500">{{ $product->category->name ?? '-' }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-500">{{ $product->metal_type }} {{ $product->purity }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-900">
                                        ₹{{ number_format($product->price, 2) }}
                                        @if ($product->discount_price)
                                            <span class="text-xs text-green-600 block">₹{{ number_format($product->discount_price, 2) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-sm text-gray-500">{{ $product->stock }}</td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap">
                                        @if ($product->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-green-50 text-green-700 ring-1 ring-green-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-500">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Inactive
                                            </span>
                                        @endif
                                        @if ($product->is_featured)
                                            <span class="px-2.5 py-1 text-xs rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200 ml-1 mt-1 inline-block">Featured</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-middle whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-gray-200 text-gray-600 hover:border-[#832729]/40 hover:text-[#832729] hover:bg-[#832729]/5 transition-colors text-xs font-medium mr-2">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3.5 py-1.5 rounded-full border border-red-200 text-red-600 hover:bg-red-50 transition-colors text-xs font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                            </svg>
                                            <p class="text-sm text-gray-400">No products found.</p>
                                            <a href="{{ route('admin.products.create') }}" class="text-sm text-[#832729] font-medium hover:underline">+ Add New Product</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>