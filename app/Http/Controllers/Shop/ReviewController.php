<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\ReviewMedia;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
{
    $validated = $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:1000',

        'images' => 'nullable|array|max:6',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

        'videos' => 'nullable|array|max:2',
        'videos.*' => 'mimetypes:video/mp4,video/webm,video/quicktime|max:20480',
    ]);

    // Verify user actually purchased the product
    $orderItem = OrderItem::whereHas('order', function ($q) {
        $q->where('user_id', auth()->id());
    })
        ->where('product_id', $product->id)
        ->first();

    if (!$orderItem) {
        return back()->with(
            'error',
            'You can only review products you have purchased.'
        );
    }

    // Create review
    $review = Review::create([
        'product_id' => $product->id,
        'user_id' => auth()->id(),
        'order_item_id' => $orderItem->id,
        'rating' => $validated['rating'],
        'comment' => $validated['comment'] ?? null,
    ]);

    // Store images
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {

            $path = $image->store('reviews/images', 'public');

            ReviewMedia::create([
                'review_id' => $review->id,
                'type' => 'image',
                'path' => $path,
            ]);
        }
    }

    // Store videos
    if ($request->hasFile('videos')) {
        foreach ($request->file('videos') as $video) {

            $path = $video->store('reviews/videos', 'public');

            ReviewMedia::create([
                'review_id' => $review->id,
                'type' => 'video',
                'path' => $path,
            ]);
        }
    }

    return back()->with('success', 'Thank you! Your review has been submitted.');
}

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);
        $review->delete();

        return back()->with('review_success', 'Review deleted.');
    }
}