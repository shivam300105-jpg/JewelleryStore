<x-admin-layout :header="'Dashboard'">

    <div class="space-y-6">

        <div>
            <p class="text-sm text-gray-500">Welcome back,</p>
            <h1 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h1>
        </div>

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">₹{{ number_format($totalRevenue, 0) }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-[#832729]/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-[#832729]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 10v2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#832729] to-[#C9A227]"></div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Products</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalProducts }}</p>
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
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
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
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalCategories }}</p>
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

        {{-- METAL PRICES --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="relative overflow-hidden bg-gradient-to-br from-[#fff8e7] to-white rounded-2xl shadow-sm border border-[#C9A227]/20 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Gold Price (24K, per gram)</p>
                        @if ($goldPrice)
                            <p class="text-3xl font-bold text-gray-800 mt-2">₹{{ number_format($goldPrice['price_gram_24k'], 2) }}</p>
                            <p class="text-xs mt-1 {{ $goldPrice['change'] >= 0 ? 'text-green-600' : 'text-red-500' }}">
                                {{ $goldPrice['change'] >= 0 ? '▲' : '▼' }} {{ number_format(abs($goldPrice['change']), 2) }} ({{ number_format($goldPrice['change_percent'], 2) }}%)
                            </p>
                        @else
                            <p class="text-sm text-gray-400 mt-2">Unavailable right now</p>
                        @endif
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-[#C9A227]/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-[#C9A227]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l2.5-8h11l2.5 8H4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 8L8 4h8l1.5 4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16h16v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Silver Price (per gram)</p>
                        @if ($silverPrice)
                            <p class="text-3xl font-bold text-gray-800 mt-2">₹{{ number_format($silverPrice['price_gram_24k'], 2) }}</p>
                            <p class="text-xs mt-1 {{ $silverPrice['change'] >= 0 ? 'text-green-600' : 'text-red-500' }}">
                                {{ $silverPrice['change'] >= 0 ? '▲' : '▼' }} {{ number_format(abs($silverPrice['change']), 2) }} ({{ number_format($silverPrice['change_percent'], 2) }}%)
                            </p>
                        @else
                            <p class="text-sm text-gray-400 mt-2">Unavailable right now</p>
                        @endif
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-gray-200/60 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l2.5-8h11l2.5 8H4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 8L8 4h8l1.5 4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16h16v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- CHARTS --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Orders — Last 7 Days</h3>
                <div style="height: 260px;">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Order Status</h3>
                <canvas id="statusChart" height="220"></canvas>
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

        {{-- RECENT ORDERS --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#832729] hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 text-xs uppercase tracking-wider bg-gray-50">
                            <th class="px-6 py-3">Order #</th>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-3 font-medium text-gray-800">{{ $order->order_number }}</td>
                                <td class="px-6 py-3 text-gray-600">{{ $order->user->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3 text-gray-600">₹{{ number_format($order->total_amount, 0) }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                                        {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-700' : ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-gray-500">{{ $order->created_at->format('d M, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-gray-400">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Custom plugin: draws a vertical crosshair line when hovering over the chart
            const crosshairPlugin = {
                id: 'crosshair',
                afterDraw: (chart) => {
                    if (chart.tooltip?._active?.length) {
                        const x = chart.tooltip._active[0].element.x;
                        const { top, bottom } = chart.scales.y;
                        const ctx = chart.ctx;
                        ctx.save();
                        ctx.beginPath();
                        ctx.setLineDash([4, 4]);
                        ctx.moveTo(x, top);
                        ctx.lineTo(x, bottom);
                        ctx.lineWidth = 1;
                        ctx.strokeStyle = '#C9A227';
                        ctx.stroke();
                        ctx.restore();
                    }
                }
            };

            // Sales trend line chart
            new Chart(document.getElementById('salesTrendChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode(collect($salesTrend)->pluck('date')) !!},
                    datasets: [{
                        label: 'Orders',
                        data: {!! json_encode(collect($salesTrend)->pluck('count')) !!},
                        borderColor: '#832729',
                        backgroundColor: 'rgba(131, 39, 41, 0.08)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#832729',
                        pointRadius: 3,
                        pointHoverRadius: 7,
                        pointHoverBackgroundColor: '#832729',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                    }]
                },
                plugins: [crosshairPlugin],
                options: {
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#2b0f14',
                            titleColor: '#C9A227',
                            bodyColor: '#fff',
                            padding: 10,
                            cornerRadius: 8,
                            displayColors: false,
                        }
                    },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });

            // Order status donut chart
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($statusBreakdown->keys()) !!},
                    datasets: [{
                        data: {!! json_encode($statusBreakdown->values()) !!},
                        backgroundColor: ['#832729', '#C9A227', '#4B5563', '#9CA3AF', '#10B981'],
                    }]
                },
                options: {
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
                }
            });
        });
    </script>
    @endpush

</x-admin-layout>