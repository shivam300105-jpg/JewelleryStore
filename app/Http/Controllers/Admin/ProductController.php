<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'primaryImage')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|unique:products,sku',
            'metal_type' => 'nullable|string|max:100',
            'purity' => 'nullable|string|max:50',
            'weight_grams' => 'nullable|numeric|min:0',
            'making_charges' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',

            // Metal Details
            'metal_colour' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'earring_height' => 'nullable|numeric|min:0',
            'earring_width' => 'nullable|numeric|min:0',

            // Diamond Details
            'diamond_clarity' => 'nullable|string|max:50',
            'diamond_colour' => 'nullable|string|max:50',
            'diamond_count' => 'nullable|integer|min:0',
            'diamond_setting' => 'nullable|string|max:100',
            'diamond_shape' => 'nullable|string|max:100',
            'diamond_weight_carat' => 'nullable|numeric|min:0',
            'diamond_weight_carat' => 'nullable|numeric|min:0',

            // Price Breakup
            'metal_weight' => 'nullable|numeric|min:0',
            'metal_rate_per_gram' => 'nullable|numeric|min:0',
            'stone_value' => 'nullable|numeric|min:0',
            'stone_weight_carat' => 'nullable|numeric|min:0',
            'stones' => 'nullable|array',
            'stones.*.type' => 'nullable|string|max:100',
            'stones.*.count' => 'nullable|integer|min:0',
            'gst_percentage' => 'nullable|numeric|min:0',
        ]);

        if (empty($validated['price'])) {
            $validated['price'] = $validated['discount_price'] ?? 0;
        }
        
        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . uniqid(),
            'description' => $validated['description'] ?? null,
            'sku' => $validated['sku'] ?? null,
            'metal_type' => $validated['metal_type'] ?? null,
            'purity' => $validated['purity'] ?? null,
            'weight_grams' => $validated['weight_grams'] ?? null,
            'making_charges' => $validated['making_charges'] ?? 0,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'discount_amount' => $request->discount_amount,
            'stock' => $validated['stock'],
            'is_featured' => $request->has('is_featured'),
            'is_daily_wear' => $request->has('is_daily_wear'),
            'is_active' => $request->has('is_active'),

            'metal_colour' => $validated['metal_colour'] ?? null,
            'size' => $validated['size'] ?? null,
            'earring_height' => $validated['earring_height'] ?? null,
            'earring_width' => $validated['earring_width'] ?? null,

            'diamond_clarity' => $validated['diamond_clarity'] ?? null,
            'diamond_colour' => $validated['diamond_colour'] ?? null,
            'diamond_count' => $validated['diamond_count'] ?? null,
            'diamond_setting' => $validated['diamond_setting'] ?? null,
            'diamond_shape' => $validated['diamond_shape'] ?? null,

            'metal_weight' => $validated['metal_weight'] ?? null,
            'metal_rate_per_gram' => $validated['metal_rate_per_gram'] ?? null,
            'stone_value' => $validated['stone_value'] ?? null,
            'stone_weight_carat' => $validated['stone_weight_carat'] ?? null,
            'gst_percentage' => $validated['gst_percentage'] ?? 3.00,
        ]);
        // Save each stone type + count as its own row (any number of stones allowed)
        foreach ($request->input('stones', []) as $index => $stone) {
            if (!empty($stone['type'])) {
                $product->stones()->create([
                    'stone_type' => $stone['type'],
                    'stone_count' => $stone['count'] ?? null,
                    'order' => $index,
                ]);
            }
        }
        if ($request->hasFile('images')) {
            $cloudinary = new \App\Services\CloudinaryService();
            foreach ($request->file('images') as $index => $image) {
                $url = $cloudinary->upload($image, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $url,
                    'is_primary' => $index === 0,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $product->load(['images' => function ($query) {
            $query->orderBy('order');
        }, 'stones']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'metal_type' => 'nullable|string|max:100',
            'purity' => 'nullable|string|max:50',
            'weight_grams' => 'nullable|numeric|min:0',
            'making_charges' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',

            // Metal Details
            'metal_colour' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'earring_height' => 'nullable|numeric|min:0',
            'earring_width' => 'nullable|numeric|min:0',    

            // Diamond Details
            'diamond_clarity' => 'nullable|string|max:50',
            'diamond_colour' => 'nullable|string|max:50',
            'diamond_count' => 'nullable|integer|min:0',
            'diamond_setting' => 'nullable|string|max:100',
            'diamond_shape' => 'nullable|string|max:100',
            'diamond_weight_carat' => 'nullable|numeric|min:0',

            // Price Breakup
            'metal_weight' => 'nullable|numeric|min:0',
            'metal_rate_per_gram' => 'nullable|numeric|min:0',
            'stone_value' => 'nullable|numeric|min:0',
            'stones' => 'nullable|array',
            'stones.*.type' => 'nullable|string|max:100',
            'stones.*.count' => 'nullable|string|max:100',
            'gst_percentage' => 'nullable|numeric|min:0',
        ]);
        
        if (empty($validated['price'])) {
            $validated['price'] = $validated['discount_price'] ?? 0;
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sku' => $validated['sku'] ?? null,
            'metal_type' => $validated['metal_type'] ?? null,
            'purity' => $validated['purity'] ?? null,
            'weight_grams' => $validated['weight_grams'] ?? null,
            'making_charges' => $validated['making_charges'] ?? 0,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'discount_amount' => $request->discount_amount,
            'stock' => $validated['stock'],
            'is_featured' => $request->has('is_featured'),
            'is_daily_wear' => $request->has('is_daily_wear'),
            'is_active' => $request->has('is_active'),

            'metal_colour' => $validated['metal_colour'] ?? null,
            'size' => $validated['size'] ?? null,

            'diamond_clarity' => $validated['diamond_clarity'] ?? null,
            'diamond_colour' => $validated['diamond_colour'] ?? null,
            'diamond_count' => $validated['diamond_count'] ?? null,
            'diamond_setting' => $validated['diamond_setting'] ?? null,
            'diamond_shape' => $validated['diamond_shape'] ?? null,
            'diamond_weight_carat' => $validated['diamond_weight_carat'] ?? null,

            'metal_weight' => $validated['metal_weight'] ?? null,
            'metal_rate_per_gram' => $validated['metal_rate_per_gram'] ?? null,
            'stone_value' => $validated['stone_value'] ?? null,
            'gst_percentage' => $validated['gst_percentage'] ?? 3.00,
        ]);

        // Replace old stones with whatever was submitted this time
        $product->stones()->delete();
        foreach ($request->input('stones', []) as $index => $stone) {
            if (!empty($stone['type'])) {
                $product->stones()->create([
                    'stone_type' => $stone['type'],
                    'stone_count' => $stone['count'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        if ($request->hasFile('images')) {
            $cloudinary = new \App\Services\CloudinaryService();
            $hasExistingPrimary = $product->images()->where('is_primary', true)->exists();
            $maxOrder = $product->images()->max('order') ?? -1;
            foreach ($request->file('images') as $index => $image) {
                $url = $cloudinary->upload($image, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $url,
                    'is_primary' => !$hasExistingPrimary && $index === 0,
                    'order' => $maxOrder + 1 + $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            \Storage::disk('public')->delete($image->image_path);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function deleteImage(ProductImage $image)
    {
        \Storage::disk('public')->delete($image->image_path);
        $wasPrimary = $image->is_primary;
        $productId = $image->product_id;

        $image->delete();

        if ($wasPrimary) {
            $nextImage = ProductImage::where('product_id', $productId)->orderBy('order')->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Image deleted.');
    }

    public function reorderImages(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'exists:product_images,id',
        ]);

        foreach ($validated['order'] as $position => $imageId) {
            ProductImage::where('id', $imageId)->update([
                'order' => $position,
                'is_primary' => $position === 0,
            ]);
        }

        return response()->json(['success' => true]);
    }
}