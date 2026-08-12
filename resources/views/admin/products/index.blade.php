<x-admin-layout header="Products">

    <div class="pt-4 pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success') || session('error') || session('warning') || $errors->any())
                <div class="mb-6 space-y-3">
                    @if (session('success'))
                        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-xl text-sm">
                            {{ session('warning') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            {{-- PRODUCT SUMMARY / ACTION BAR --}}
            <div class="mb-6 bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5
                        transition-all duration-300 ease-in-out
                        hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">

                <div class="flex items-center justify-between">

                    {{-- LEFT: PRODUCT COUNT --}}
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
                                    d="M20 7.5L12 3 4 7.5m16 0v9L12 21l-8-4.5v-9m16 0L12 12 4 7.5M12 12v9"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xl font-semibold text-gray-800 leading-tight">
                                {{ $products->count() }}
                            </p>

                            <p class="text-sm text-gray-500 mt-0.5">
                                Total Products
                            </p>
                        </div>

                    </div>

                    {{-- RIGHT: ADD PRODUCT --}}
                    <a
                        href="{{ route('admin.products.create') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full
                            bg-[#832729] hover:bg-[#6b1f21]
                            text-white text-sm font-medium
                            shadow-sm hover:shadow-md transition-all duration-200"
                    >
                        <span class="text-lg leading-none">+</span>
                        Add Product
                    </a>

                </div>

            </div>

            {{-- products — mobile cards --}}
            <div class="sm:hidden space-y-3">
                @forelse ($products as $product)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex items-start gap-3">
                            @if ($product->primaryImage)
                                <img src="{{ image_url($product->primaryImage->image_path) }}" class="h-16 w-16 object-cover rounded-xl border border-gray-100 flex-shrink-0">
                            @else
                                <div class="h-16 w-16 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-[10px] text-gray-400 flex-shrink-0">no image</div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 mb-0.5">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 mb-1.5">{{ $product->category->name ?? '-' }} &middot; {{ $product->metal_type }} {{ $product->purity }}</p>
                                <p class="text-sm text-gray-900 font-medium">
                                    ₹{{ number_format($product->price, 2) }}
                                    @if ($product->discount_price)
                                        <span class="text-xs text-green-600">→ ₹{{ number_format($product->discount_price, 2) }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 mt-3">
                            <span class="text-xs text-gray-500">stock: {{ $product->stock }}</span>
                            @if ($product->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium rounded-full bg-green-50 text-green-700 ring-1 ring-green-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>inactive
                                </span>
                            @endif
                            @if ($product->is_featured)
                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">featured</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                            <a href="{{ route('admin.products.edit', $product) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200
                                    text-gray-600 hover:border-[#832729]/40 hover:text-[#832729]
                                    hover:bg-[#832729]/5 transition-colors text-xs font-medium">
                                edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" onsubmit="return confirm('are you sure you want to delete this product?');">
                                @csrf
                                @method('delete')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-full
                                        border border-red-200 text-red-600
                                        hover:bg-red-50 transition-colors
                                        text-xs font-medium">
                                    delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                        <p class="text-sm text-gray-400 mb-2">no products found.</p>
                        <a href="{{ route('admin.products.create') }}" class="text-sm text-[#832729] font-medium hover:underline">+ add new product</a>
                    </div>
                @endforelse
            </div>

            {{-- products table — desktop --}}
            <div class="hidden sm:block bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="w-full table-fixed divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>

                                <th class="w-[8%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Image
                                </th>

                                <th class="w-[22%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>

<th class="w-[12%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
    Category
</th>

                                <th class="w-[13%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Metal/Purity
                                </th>

                                <th class="w-[13%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Price
                                </th>

                                <th class="w-[7%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Stock
                                </th>

                                <th class="w-[13%] px-3 py-3.5 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>

<th class="w-[14%] px-3 py-3.5 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
    Actions
</th>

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
                                    <td class="px-4 py-4 align-middle whitespace-normal">
                                        <div class="flex flex-wrap items-center gap-1.5 py-0.5">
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
                                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Featured</span>
                                            @endif
                                        </div>
                                    </td>
<td class="px-2 py-4 align-middle whitespace-normal text-right text-sm font-medium">
    <div class="flex flex-wrap items-center justify-end gap-1.5">
        <a href="{{ route('admin.products.edit', $product) }}"
        class="inline-flex items-center px-2.5 py-1 rounded-full border border-gray-200
                text-gray-600 hover:border-[#832729]/40 hover:text-[#832729]
                hover:bg-[#832729]/5 transition-colors text-xs font-medium">
            Edit
        </a>
        <form action="{{ route('admin.products.destroy', $product) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to delete this product?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="inline-flex items-center px-2.5 py-1 rounded-full
                        border border-red-200 text-red-600
                        hover:bg-red-50 transition-colors
                        text-xs font-medium">
                Delete
            </button>

        </form>
    </div>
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
</x-admin-layout>