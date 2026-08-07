<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div>
                <p class="text-sm text-gray-500">Welcome back,</p>
                <h1 class="text-2xl font-bold text-gray-800">Admin</h1>
            </div>

            {{-- STAT CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Products</p>
                            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</p>
                        </div>
                        <div class="w-14 h-14 rounded-xl bg-[#832729]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-[#832729]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41L11 3.83A2 2 0 009.59 3.24L3.24 9.59A2 2 0 003.24 12l9.58 9.58a2 2 0 002.83 0l6.35-6.35a2 2 0 000-2.83z"/>
                                <circle cx="7.5" cy="7.5" r="1.2" fill="currentColor" stroke="none"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-[#832729] hover:gap-2 transition-all">
                        View all products <span>→</span>
                    </a>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#832729] to-[#C9A227]"></div>
                </div>

                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Orders</p>
                            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
                        </div>
                        <div class="w-14 h-14 rounded-xl bg-[#832729]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-[#832729]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 2l1 4h4l1-4M5 6h14l-1.5 13.5a1.5 1.5 0 01-1.5 1.5H8a1.5 1.5 0 01-1.5-1.5L5 6z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-[#832729] hover:gap-2 transition-all">
                        View all orders <span>→</span>
                    </a>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#832729] to-[#C9A227]"></div>
                </div>

                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Categories</p>
                            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalCategories }}</p>
                        </div>
                        <div class="w-14 h-14 rounded-xl bg-[#832729]/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-[#832729]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('admin.categories.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-[#832729] hover:gap-2 transition-all">
                        View all categories <span>→</span>
                    </a>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#832729] to-[#C9A227]"></div>
                </div>

            </div>

            {{-- QUICK ACTIONS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-[#832729]/30 hover:bg-[#832729]/5 transition-colors group">
                        <div class="w-10 h-10 rounded-lg bg-[#832729] text-white flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Add New Product</span>
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-[#832729]/30 hover:bg-[#832729]/5 transition-colors group">
                        <div class="w-10 h-10 rounded-lg bg-[#832729] text-white flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Add New Category</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 hover:border-[#832729]/30 hover:bg-[#832729]/5 transition-colors group">
                        <div class="w-10 h-10 rounded-lg bg-[#832729] text-white flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Manage Orders</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>