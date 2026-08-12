<x-admin-layout header="Categories">

    <div class="pt-4 pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- CATEGORY SUMMARY / ACTION BAR --}}
            <div class="mb-6 bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5
                transition-all duration-300 ease-in-out
                hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">

                <div class="flex items-center justify-between">

                    {{-- LEFT: CATEGORY COUNT --}}
                    <div class="flex items-center gap-4">

                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-xl bg-[#832729]/10 flex items-center justify-center text-[#832729]">
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                viewBox="0 0 24 24"
                            >
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xl font-semibold text-gray-800 leading-tight">
                                {{ $categories->count() }}
                            </p>

                            <p class="text-sm text-gray-500 mt-0.5">
                                Total Categories
                            </p>
                        </div>

                    </div>


                    {{-- RIGHT: ADD CATEGORY --}}
                    <a
                        href="{{ route('admin.categories.create') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all"
                    >
                        <span class="text-lg leading-none">+</span>
                        Add Category
                    </a>

                </div>

            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg
                        class="w-4 h-4 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    {{ session('success') }}
                </div>
            @endif

            {{-- CATEGORIES — MOBILE CARDS --}}
            <div class="sm:hidden space-y-3">
                @forelse($categories as $category)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex items-start gap-3">
                            @if($category->image)
                                <img src="{{ image_url($category->image) }}" class="w-16 h-16 object-cover rounded-xl border border-gray-100 flex-shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center text-gray-300 text-xs flex-shrink-0">No image</div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 mb-1.5">{{ $category->name }}</p>
                                @if($category->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Inactive
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200
                                    text-gray-600 hover:border-[#832729]/40 hover:text-[#832729]
                                    hover:bg-[#832729]/5 transition-colors text-xs font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-full
                                        border border-red-200 text-red-600
                                        hover:bg-red-50 transition-colors
                                        text-xs font-medium">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center text-gray-400 text-sm">
                        No categories found.
                        <a href="{{ route('admin.categories.create') }}" class="text-[#832729] hover:underline block mt-1">Add your first category</a>
                    </div>
                @endforelse
            </div>

            {{-- CATEGORIES TABLE — DESKTOP --}}
            <div class="hidden sm:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>

                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Image
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Name
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">
                                Actions
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($categories as $category)

                            <tr class="hover:bg-gray-50/50 transition-colors">

                                {{-- IMAGE --}}
                                <td class="px-6 py-4">

                                    @if($category->image)

                                        <img
                                            src="{{ image_url($category->image) }}"
                                            class="w-14 h-14 object-cover rounded-xl border border-gray-100"
                                        >

                                    @else

                                        <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center text-gray-300 text-xs">
                                            No image
                                        </div>

                                    @endif

                                </td>

                                {{-- NAME --}}
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $category->name }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">

                                    @if($category->is_active)

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Active
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                {{-- ACTIONS --}}
                                <td class="px-6 py-4 text-right space-x-4">

                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="text-[#832729] font-medium hover:underline"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-500 font-medium hover:underline"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="px-6 py-16 text-center text-gray-400"
                                >

                                    No categories found.

                                    <a
                                        href="{{ route('admin.categories.create') }}"
                                        class="text-[#832729] hover:underline"
                                    >
                                        Add your first category
                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-admin-layout>