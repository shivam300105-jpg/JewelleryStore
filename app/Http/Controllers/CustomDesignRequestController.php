<?php

namespace App\Http\Controllers;

use App\Models\CustomDesignRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class CustomDesignRequestController extends Controller
{
    public function create(Product $product)
    {
        return view('custom-design.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'notes'                => 'nullable|string|max:1000',
            'reference_images'     => 'nullable|array|max:6',
            'reference_images.*'   => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'gross_weight'          => 'required|numeric|min:0.1',
            'metal_type'            => 'nullable|string',
            'purity'                => 'nullable|string|max:20',
            'size'                  => 'nullable|string|max:20',
            'gender'                => 'nullable|string|in:Men,Women,Unisex,Kids',
            'wants_diamond'         => 'nullable|boolean',
            'diamond_carat'         => 'nullable|numeric|min:0',
            'diamond_count'         => 'nullable|integer|min:1',
            'diamond_clarity'       => 'nullable|string|max:20',
            'diamond_colour'        => 'nullable|string|max:20',
            'diamond_shape'         => 'nullable|string|max:30',
            'diamond_setting'       => 'nullable|string|max:30',
            'wants_stone'           => 'nullable|boolean',
            'stone_type'            => 'nullable|string',
            'stone_carat'           => 'nullable|numeric|min:0',
        ]);

        $customRequest = CustomDesignRequest::create([
            'product_id'      => $product->id,
            'title'           => $validated['title'],
            'user_id'         => auth()->id(),
            'notes'           => $validated['notes'] ?? null,
            'weight_grams'    => $validated['gross_weight'],
            'gross_weight'    => $validated['gross_weight'],
            'metal_type'      => $validated['metal_type'] ?? 'gold',
            'purity'          => $validated['purity'] ?? null,
            'size'            => $validated['size'] ?? null,
            'gender'          => $validated['gender'] ?? null,
            'wants_diamond'   => $validated['wants_diamond'] ?? false,
            'diamond_carat'   => $validated['diamond_carat'] ?? null,
            'diamond_count'   => $validated['diamond_count'] ?? null,
            'diamond_clarity' => $validated['diamond_clarity'] ?? null,
            'diamond_colour'  => $validated['diamond_colour'] ?? null,
            'diamond_shape'   => $validated['diamond_shape'] ?? null,
            'diamond_setting' => $validated['diamond_setting'] ?? null,
            'wants_stone'     => $validated['wants_stone'] ?? false,
            'stone_type'      => $validated['stone_type'] ?? null,
            'stone_carat'     => $validated['stone_carat'] ?? null,
            'status'          => 'pending_review',
        ]);

        if ($request->hasFile('reference_images')) {
            foreach ($request->file('reference_images') as $index => $file) {
                $path = $file->store('custom-designs', 'public');
                $customRequest->images()->create([
                    'image_path' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('custom-design-requests.show', $customRequest)
            ->with('success', 'Your custom design request has been submitted! Our team will review it and send you a personalized quote soon.');
    }

    public function show(CustomDesignRequest $customDesignRequest)
    {
        abort_unless($customDesignRequest->user_id === auth()->id(), 403);

        return view('custom-design.show', [
            'customRequest' => $customDesignRequest,
        ]);
    }

    public function index()
    {
        $requests = CustomDesignRequest::where('user_id', auth()->id())
            ->latest()
            ->with('product')
            ->paginate(10);

        return view('custom-design.index', compact('requests'));
    }
}