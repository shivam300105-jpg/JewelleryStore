<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('primaryImage', 'category')->where('is_active', true);

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('category_name')) {
        $category = \App\Models\Category::whereRaw('LOWER(name) = ?', [strtolower($request->category_name)])->first();
        if ($category) {
            $query->where('category_id', $category->id);
        }
    }

    if ($request->filled('category_group')) {
        $keyword = $request->category_group;
        $categoryIds = \App\Models\Category::where('name', 'like', "%{$keyword}%")->pluck('id');
        $query->whereIn('category_id', $categoryIds);
    }
    if ($request->filled('metal_type')) {
        $query->where('metal_type', $request->metal_type);
    }

    if ($request->filled('daily_wear')) {
        $query->where('is_daily_wear', true);
    }

    if ($request->filled('purity')) {
        $query->where('purity', $request->purity);
    }

    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    switch ($request->get('sort')) {
        case 'price_low':
            $query->orderBy('price', 'asc');
            break;
        case 'price_high':
            $query->orderBy('price', 'desc');
            break;
        case 'newest':
            $query->latest();
            break;
        default:
            $query->latest();
            break;
    }

    $products = $query->paginate(12)->withQueryString();

    if ($request->ajax()) {
        return response()->json([
            'html' => view('shop.partials.product-cards', compact('products'))->render(),
            'next_page_url' => $products->nextPageUrl(),
        ]);
    }

    $categories = Category::where('is_active', true)->get();

    $metalTypes = Product::where('is_active', true)
        ->whereNotNull('metal_type')
        ->distinct()
        ->pluck('metal_type');

    $currentCategory = null;

    if ($request->filled('category_name')) {
        $currentCategory = $request->category_name;
    } elseif ($request->filled('category_group') && $request->filled('daily_wear')) {
        $currentCategory = 'Dailywear ' . $request->category_group;
    } elseif ($request->filled('category_group')) {
        $currentCategory = $request->category_group;
    } elseif ($request->filled('daily_wear')) {
        $currentCategory = 'Daily Wear Jewellery';
    }

    return view(
        'shop.products',
        compact('products', 'categories', 'metalTypes', 'currentCategory')
    );
}

//     

public function search(Request $request)
{
    $request->validate([
        'q' => 'required|string|min:1'
    ]);

    $keyword = trim($request->q);

    $products = Product::with('primaryImage', 'category')
        ->where('is_active', true)
        ->where(function ($query) use ($keyword) {

            // Exact category match
            $query->whereHas('category', function ($cat) use ($keyword) {
                $cat->whereRaw('LOWER(name) = ?', [strtolower($keyword)]);
            })

            // Exact metal type
            ->orWhereRaw('LOWER(metal_type) = ?', [strtolower($keyword)])

            // Partial product name
            ->orWhere('name', 'like', "%{$keyword}%")

            // Partial description
            ->orWhere('description', 'like', "%{$keyword}%");
        })
        ->latest()
        ->paginate(12);

    return view('shop.search-results', compact('products', 'keyword'));
}
    public function show(Product $product)
    {
        $product->load([
            'images' => function ($query) {
                $query->orderBy('order');
            },
            'category',
            'reviews.user',
            'reviews.media'
        ]);
        if (auth()->check()) {
            \App\Models\RecentlyViewedProduct::updateOrCreate(
                ['user_id' => auth()->id(), 'product_id' => $product->id],
                []
            );
        }
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('primaryImage')
            ->take(4)
            ->get();

        return view('shop.product-detail', compact('product', 'relatedProducts'));
    }
}