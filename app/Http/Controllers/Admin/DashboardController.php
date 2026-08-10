<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Services\MetalPriceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(MetalPriceService $metalPriceService)
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCategories = Category::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        $statusBreakdown = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Order::whereDate('created_at', $date->toDateString())->count();
            $salesTrend[] = [
                'date' => $date->format('D'),
                'count' => $count,
            ];
        }

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        $goldPrice = Cache::remember('gold_price_inr', now()->addHours(6), fn () => $metalPriceService->fetchMetalPrice('XAU'));
        $silverPrice = Cache::remember('silver_price_inr', now()->addHours(6), fn () => $metalPriceService->fetchMetalPrice('XAG'));

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCategories',
            'totalRevenue',
            'statusBreakdown',
            'salesTrend',
            'recentOrders',
            'goldPrice',
            'silverPrice'
        ));
    }
}