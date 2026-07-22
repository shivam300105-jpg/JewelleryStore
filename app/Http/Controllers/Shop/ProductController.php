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
        if ($request->filled('metal_type')) {
            $query->where('metal_type', $request->metal_type);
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
        $categories = Category::where('is_active', true)->get();

        $metalTypes = Product::where('is_active', true)
            ->whereNotNull('metal_type')
            ->distinct()
            ->pluck('metal_type');

        return view('shop.products', compact('products', 'categories', 'metalTypes'));
    }

    public function search(Request $request)
{
    $request->validate(['q' => 'required|string|min:1']);
    $keyword = $request->q;

    $words = preg_split('/\s+/', trim($keyword));

    $products = Product::with('primaryImage', 'category')
        ->where('is_active', true)
        ->where(function ($query) use ($words) {
            foreach ($words as $word) {
                $query->where(function ($q) use ($word) {
                    $q->where('name', 'like', "%{$word}%")
                      ->orWhere('metal_type', 'like', "%{$word}%")
                      ->orWhere('description', 'like', "%{$word}%")
                      ->orWhereHas('category', function ($catQuery) use ($word) {
                          $catQuery->where('name', 'like', "%{$word}%");
                      });
                });
            }
        })
        ->latest()
        ->paginate(12);

    return view('shop.search-results', compact('products', 'keyword'));
}
    public function show(Product $product)
    {
        $product->load(['images' => function ($query) {
            $query->orderBy('order');
        }, 'category']);
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('primaryImage')
            ->take(4)
            ->get();

        return view('shop.product-detail', compact('product', 'relatedProducts'));
    }
}