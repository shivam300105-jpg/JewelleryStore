<x-admin-layout header="Edit Coupon">

    <div class="pt-4 pb-10">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">

                <a
                    href="{{ route('admin.coupons.index') }}"
                    class="text-sm text-gray-500 hover:text-[#832729]"
                >
                    ← Back to Coupons
                </a>

                <h1 class="text-2xl font-semibold text-gray-800 mt-3">
                    Edit Coupon
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Update this coupon's discount and availability.
                </p>

            </div>


            <form
                action="{{ route('admin.coupons.update', $coupon) }}"
                method="POST"
                class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6"
            >

                @csrf
                @method('PUT')


                {{-- COUPON CODE --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Coupon Code
                    </label>

                    <input
                        type="text"
                        name="code"
                        value="{{ old('code', $coupon->code) }}"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 uppercase"
                    >

                    @error('code')
                        <p class="text-red-500 text-xs mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- TYPE + VALUE --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Discount Type
                        </label>

                        <select
                            name="type"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                            <option
                                value="percentage"
                                {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}
                            >
                                Percentage (%)
                            </option>

                            <option
                                value="fixed"
                                {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}
                            >
                                Fixed Amount (₹)
                            </option>

                        </select>

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Discount Value
                        </label>

                        <input
                            type="number"
                            name="value"
                            value="{{ old('value', $coupon->value) }}"
                            min="0.01"
                            step="0.01"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        @error('value')
                            <p class="text-red-500 text-xs mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                {{-- MINIMUM + MAX --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Minimum Order Amount
                        </label>

                        <input
                            type="number"
                            name="min_order_amount"
                            value="{{ old('min_order_amount', $coupon->min_order_amount) }}"
                            min="0"
                            step="0.01"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Discount
                        </label>

                        <input
                            type="number"
                            name="max_discount"
                            value="{{ old('max_discount', $coupon->max_discount) }}"
                            min="0"
                            step="0.01"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                    </div>

                </div>


                {{-- USAGE + EXPIRY --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Usage Limit
                        </label>

                        <input
                            type="number"
                            name="usage_limit"
                            value="{{ old('usage_limit', $coupon->usage_limit) }}"
                            min="1"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Used: {{ $coupon->used_count }}
                        </p>

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Expiry Date
                        </label>

                        <input
                            type="datetime-local"
                            name="expires_at"
                            value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                    </div>

                </div>


                {{-- ACTIVE --}}
                <div class="border-t border-gray-100 pt-5">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]"
                        >

                        <span>
                            <span class="block text-sm font-medium text-gray-700">
                                Active Coupon
                            </span>

                            <span class="block text-xs text-gray-400 mt-1">
                                Turn this off to temporarily disable the coupon.
                            </span>
                        </span>

                    </label>

                </div>


                {{-- ACTIONS --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2">

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-6 py-2.5 rounded-full bg-[#832729] text-white font-medium hover:bg-[#6d2022] transition"
                    >
                        Update Coupon
                    </button>

                    <a
                        href="{{ route('admin.coupons.index') }}"
                        class="inline-flex justify-center items-center px-6 py-2.5 rounded-full border border-gray-300 text-gray-600 hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-admin-layout>