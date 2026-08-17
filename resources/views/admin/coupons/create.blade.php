<x-admin-layout header="Create Coupon">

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
                    Create Coupon
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Create a discount offer for your customers.
                </p>

            </div>


            <form
                action="{{ route('admin.coupons.store') }}"
                method="POST"
                class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6"
            >

                @csrf


                {{-- COUPON CODE --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Coupon Code
                    </label>

                    <input
                        type="text"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="WELCOME10"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 uppercase focus:border-[#832729] focus:ring-[#832729]"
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
                            id="coupon-type"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:border-[#832729] focus:ring-[#832729]"
                        >

                            <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>
                                Percentage (%)
                            </option>

                            <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>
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
                            value="{{ old('value') }}"
                            min="0.01"
                            step="0.01"
                            placeholder="10"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:border-[#832729] focus:ring-[#832729]"
                        >

                        @error('value')
                            <p class="text-red-500 text-xs mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                {{-- MINIMUM + MAX DISCOUNT --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Minimum Order Amount
                        </label>

                        <input
                            type="number"
                            name="min_order_amount"
                            value="{{ old('min_order_amount') }}"
                            min="0"
                            step="0.01"
                            placeholder="5000"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Leave empty if there is no minimum.
                        </p>

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Discount
                        </label>

                        <input
                            type="number"
                            name="max_discount"
                            value="{{ old('max_discount') }}"
                            min="0"
                            step="0.01"
                            placeholder="2000"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Mainly useful for percentage coupons.
                        </p>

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
                            value="{{ old('usage_limit') }}"
                            min="1"
                            placeholder="100"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Leave empty for unlimited usage.
                        </p>

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Expiry Date
                        </label>

                        <input
                            type="datetime-local"
                            name="expires_at"
                            value="{{ old('expires_at') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Leave empty for no expiry.
                        </p>

                    </div>

                </div>


                {{-- ACTIVE --}}
                <div class="border-t border-gray-100 pt-5">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]"
                        >

                        <span>
                            <span class="block text-sm font-medium text-gray-700">
                                Active Coupon
                            </span>

                            <span class="block text-xs text-gray-400 mt-1">
                                Customers can use this coupon when active.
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
                        Create Coupon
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