<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->get();

        return view('admin.coupons.index', compact('coupons'));
    }


    public function create()
    {
        return view('admin.coupons.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:coupons,code',
            ],

            'type' => [
                'required',
                Rule::in(['percentage', 'fixed']),
            ],

            'value' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'min_order_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'usage_limit' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'expires_at' => [
                'nullable',
                'date',
            ],
        ]);

        if (
            $validated['type'] === 'percentage' &&
            $validated['value'] > 100
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'value' => 'Percentage discount cannot be greater than 100%.'
                ]);
        }

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        Coupon::create($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }


    public function show(Coupon $coupon)
    {
        return redirect()->route('admin.coupons.edit', $coupon);
    }


    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }


    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'code')->ignore($coupon->id),
            ],

            'type' => [
                'required',
                Rule::in(['percentage', 'fixed']),
            ],

            'value' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'min_order_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'usage_limit' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'expires_at' => [
                'nullable',
                'date',
            ],
        ]);

        if (
            $validated['type'] === 'percentage' &&
            $validated['value'] > 100
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'value' => 'Percentage discount cannot be greater than 100%.'
                ]);
        }

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $coupon->update($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }


    public function destroy(Coupon $coupon)
    {
        /*
        |--------------------------------------------------------------------------
        | Don't delete coupon if orders already use it.
        | This keeps order history safe.
        |--------------------------------------------------------------------------
        */

        if ($coupon->orders()->exists()) {
            return back()->with(
                'error',
                'This coupon cannot be deleted because it has already been used in an order.'
            );
        }

        $coupon->delete();

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }
}