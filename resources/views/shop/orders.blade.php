<x-layouts.shop :title="'My Orders — Jewellery Store'">
    <section class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="font-royal text-3xl font-bold text-gray-800 mb-10">My Orders</h1>

        @if ($orders->isEmpty())
            <p class="text-gray-500">You haven't placed any orders yet.</p>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <a href="{{ route('shop.orders.show', $order) }}" class="flex justify-between items-center bg-white border border-gray-100 shadow-sm rounded-xl p-5 hover:shadow-md transition">
                        <div>
                            <p class="font-medium text-gray-800">Order #{{ $order->id }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-brand font-semibold">₹{{ number_format($order->total_amount, 2) }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ $order->status }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.shop>