<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CustomDesignQuoteMail;
use App\Models\CustomDesignRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CustomDesignRequestController extends Controller
{
    public function index()
    {
        $requests = CustomDesignRequest::with(['product.primaryImage', 'user'])
            ->where('status', '!=', 'ordered')
            ->latest()
            ->paginate(15);

        return view('admin.custom-design-requests.index', compact('requests'));
    }

    public function show(CustomDesignRequest $customDesignRequest)
    {
        $customDesignRequest->load(['product.primaryImage', 'user', 'images']);

        return view('admin.custom-design-requests.show', [
            'customRequest' => $customDesignRequest,
        ]);
    }

    public function updatePricing(Request $request, CustomDesignRequest $customDesignRequest)
    {
        $validated = $request->validate([
            'metal_colour'               => 'nullable|string|max:100',
            'size'                       => 'nullable|string|max:100',
            'earring_height'             => 'nullable|numeric|min:0',
            'earring_width'              => 'nullable|numeric|min:0',

            'diamond_clarity'            => 'nullable|string|max:50',
            'diamond_colour'             => 'nullable|string|max:50',
            'diamond_count'              => 'nullable|integer|min:0',
            'diamond_setting'            => 'nullable|string|max:100',
            'diamond_shape'              => 'nullable|string|max:100',
            'diamond_carat'              => 'nullable|numeric|min:0',

            'stones'                     => 'nullable|array',
            'stones.*.type'              => 'nullable|string|max:100',
            'stones.*.count'             => 'nullable|string|max:100',

            'admin_metal_weight'        => 'required|numeric|min:0',
            'admin_metal_rate_per_gram' => 'required|numeric|min:0',
            'stone_weight_carat'         => 'nullable|numeric|min:0',
            'diamond_value'             => 'nullable|numeric|min:0',
            'stone_value'               => 'nullable|numeric|min:0',
            'making_charges'            => 'required|numeric|min:0',
            'admin_discount_amount'     => 'nullable|numeric|min:0',
            'gst_percentage'            => 'required|numeric|min:0',
            'admin_remarks'             => 'nullable|string|max:1000',
        ]);

        $metalValue = $validated['admin_metal_weight'] * $validated['admin_metal_rate_per_gram'];
        $diamondValue = $validated['diamond_value'] ?? 0;
        $stoneValue = $validated['stone_value'] ?? 0;
        $makingCharges = $validated['making_charges'];
        $discountAmount = $validated['admin_discount_amount'] ?? 0;
        $gstPercentage = $validated['gst_percentage'];

        $subtotal = $metalValue + $diamondValue + $stoneValue + $makingCharges;
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
        $gstAmount = $subtotalAfterDiscount * ($gstPercentage / 100);
        $grandTotal = $subtotalAfterDiscount + $gstAmount;

        $customDesignRequest->update([
            'metal_colour'              => $validated['metal_colour'] ?? null,
            'size'                      => $validated['size'] ?? null,
            'earring_height'            => $validated['earring_height'] ?? null,
            'earring_width'             => $validated['earring_width'] ?? null,

            'diamond_clarity'           => $validated['diamond_clarity'] ?? null,
            'diamond_colour'            => $validated['diamond_colour'] ?? null,
            'diamond_count'             => $validated['diamond_count'] ?? null,
            'diamond_setting'           => $validated['diamond_setting'] ?? null,
            'diamond_shape'             => $validated['diamond_shape'] ?? null,
            'diamond_carat'             => $validated['diamond_carat'] ?? null,

            'stone_weight_carat'        => $validated['stone_weight_carat'] ?? null,

            'admin_metal_weight'        => $validated['admin_metal_weight'],
            'admin_metal_rate_per_gram' => $validated['admin_metal_rate_per_gram'],
            'metal_value'               => round($metalValue, 2),
            'diamond_value'             => round($diamondValue, 2),
            'stone_value'               => round($stoneValue, 2),
            'making_charges'            => round($makingCharges, 2),
            'admin_discount_amount'     => round($discountAmount, 2),
            'gst_amount'                => round($gstAmount, 2),
            'grand_total'               => round($grandTotal, 2),
            'admin_remarks'             => $validated['admin_remarks'] ?? null,
        ]);

        $customDesignRequest->stones()->delete();
        foreach ($request->input('stones', []) as $index => $stone) {
            if (!empty($stone['type'])) {
                $customDesignRequest->stones()->create([
                    'stone_type' => $stone['type'],
                    'stone_count' => $stone['count'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        return back()->with('success', 'Pricing saved. Review the total and click "Send Quote to Customer" when ready.');
    }

    public function destroy(CustomDesignRequest $customDesignRequest)
    {
        foreach ($customDesignRequest->images as $image) {
            \Storage::disk('public')->delete($image->image_path);
        }
        $customDesignRequest->delete();

        return redirect()->route('admin.custom-design-requests.index')->with('success', 'Custom design request deleted.');
    }

    public function sendQuote(CustomDesignRequest $customDesignRequest)
    {
        if ((float) $customDesignRequest->grand_total <= 0) {
            return back()->with('error', 'Please set and save the pricing before sending the quote.');
        }

        $customDesignRequest->update([
            'status' => 'quoted',
            'quoted_at' => now(),
        ]);

        $customDesignRequest->load('user', 'product');
        Mail::to($customDesignRequest->user->email)->send(new CustomDesignQuoteMail($customDesignRequest));

        return back()->with('success', 'Quote sent to customer via email!');
    }
}