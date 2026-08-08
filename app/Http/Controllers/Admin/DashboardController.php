<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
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

        $goldPrice = Cache::remember('gold_price_inr', now()->addHours(6), fn () => $this->fetchMetalPrice('XAU'));
        $silverPrice = Cache::remember('silver_price_inr', now()->addHours(6), fn () => $this->fetchMetalPrice('XAG'));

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

    /**
     * Fetch live metal price (per gram, 24K for gold) in INR from GoldAPI.io
     */
    private function fetchMetalPrice(string $symbol): ?array
    {
        try {
            $response = Http::withHeaders([
                'x-access-token' => config('services.goldapi.key'),
            ])->get("https://www.goldapi.io/api/{$symbol}/INR");

            if ($response->failed()) {
                Log::error("GoldAPI fetch failed for {$symbol}: " . $response->body());
                return null;
            }

            $data = $response->json();

            return [
                'price_gram_24k' => $data['price_gram_24k'] ?? null,
                'price_gram_22k' => $data['price_gram_22k'] ?? null,
                'change' => $data['ch'] ?? 0,
                'change_percent' => $data['chp'] ?? 0,
            ];
        } catch (\Exception $e) {
            Log::error("GoldAPI exception for {$symbol}: " . $e->getMessage());
            return null;
        }
    }
}