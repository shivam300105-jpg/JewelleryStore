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
            'admin_metal_weight'        => 'required|numeric|min:0',
            'admin_metal_rate_per_gram' => 'required|numeric|min:0',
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

        return back()->with('success', 'Pricing saved. Review the total and click "Send Quote to Customer" when ready.');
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