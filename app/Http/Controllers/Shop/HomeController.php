<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $featuredProducts = Product::with('primaryImage')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

            $stylingProducts = Product::with('primaryImage')
                ->where('is_active', true)
                ->latest()
                ->take(5)
                ->get();
        return view('shop.home', compact('categories', 'featuredProducts', 'stylingProducts'));
    }
}