<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Total Products</h3>
                    <p class="text-3xl font-bold">{{ $totalProducts }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Total Orders</h3>
                    <p class="text-3xl font-bold">{{ $totalOrders }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Total Categories</h3>
                    <p class="text-3xl font-bold">{{ $totalCategories }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>