<x-admin-layout header="Coupons">

    <div class="pt-4 pb-10">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- FLASH MESSAGES --}}
            @if (session('success') || session('error') || $errors->any())

                <div class="mb-6 space-y-3">

                    @if (session('success'))
                        <div class="rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                </div>

            @endif


            {{-- HEADER --}}
            <div class="mb-6 bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-5">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h1 class="text-xl font-semibold text-gray-800">
                            Coupons
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Create and manage discount coupons for customers.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.coupons.create') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#832729] text-white text-sm font-medium hover:bg-[#6d2022] transition"
                    >
                        + Create Coupon
                    </a>

                </div>

            </div>


            {{-- COUPONS --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                @if ($coupons->isEmpty())

                    <div class="px-6 py-12 text-center">

                        <p class="text-gray-500">
                            No coupons created yet.
                        </p>

                        <a
                            href="{{ route('admin.coupons.create') }}"
                            class="inline-block mt-4 text-[#832729] font-medium hover:underline"
                        >
                            Create your first coupon
                        </a>

                    </div>

                @else

                    {{-- DESKTOP TABLE --}}
                    <div class="hidden md:block overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead class="bg-gray-50 border-b border-gray-100">

                                <tr>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Coupon
                                    </th>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Discount
                                    </th>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Min. Order
                                    </th>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Usage
                                    </th>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Expiry
                                    </th>

                                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                                        Status
                                    </th>

                                    <th class="text-right px-6 py-4 font-semibold text-gray-600">
                                        Actions
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100">

                                @foreach ($coupons as $coupon)

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="px-6 py-4">

                                            <div class="font-semibold text-gray-800">
                                                {{ $coupon->code }}
                                            </div>

                                            @if ($coupon->max_discount)
                                                <div class="text-xs text-gray-400 mt-1">
                                                    Max discount:
                                                    ₹{{ number_format($coupon->max_discount, 0) }}
                                                </div>
                                            @endif

                                        </td>


                                        <td class="px-6 py-4 text-gray-700">

                                            @if ($coupon->type === 'percentage')

                                                {{ number_format($coupon->value, 0) }}%

                                            @else

                                                ₹{{ number_format($coupon->value, 2) }}

                                            @endif

                                        </td>


                                        <td class="px-6 py-4 text-gray-600">

                                            @if ($coupon->min_order_amount)
                                                ₹{{ number_format($coupon->min_order_amount, 2) }}
                                            @else
                                                No minimum
                                            @endif

                                        </td>


                                        <td class="px-6 py-4 text-gray-600">

                                            {{ $coupon->used_count }}

                                            @if ($coupon->usage_limit)
                                                / {{ $coupon->usage_limit }}
                                            @else
                                                / Unlimited
                                            @endif

                                        </td>


                                        <td class="px-6 py-4 text-gray-600">

                                            @if ($coupon->expires_at)
                                                {{ $coupon->expires_at->format('d M Y') }}
                                            @else
                                                No expiry
                                            @endif

                                        </td>


                                        <td class="px-6 py-4">

                                            @if ($coupon->is_active)

                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                                    Active
                                                </span>

                                            @else

                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                                    Inactive
                                                </span>

                                            @endif

                                        </td>


                                        <td class="px-6 py-4">

                                            <div class="flex justify-end items-center gap-2">

                                                <a
                                                    href="{{ route('admin.coupons.edit', $coupon) }}"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200 text-gray-600 hover:border-[#832729]/40 hover:text-[#832729] hover:bg-[#832729]/5 transition text-xs font-medium"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('admin.coupons.destroy', $coupon) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this coupon?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-full border border-red-200 text-red-500 hover:bg-red-50 transition text-xs font-medium"
                                                    >
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- MOBILE CARDS --}}
                    <div class="md:hidden divide-y divide-gray-100">

                        @foreach ($coupons as $coupon)

                            <div class="p-5">

                                <div class="flex items-start justify-between gap-3">

                                    <div>

                                        <div class="font-semibold text-gray-800">
                                            {{ $coupon->code }}
                                        </div>

                                        <div class="text-sm text-gray-500 mt-1">

                                            @if ($coupon->type === 'percentage')
                                                {{ number_format($coupon->value, 0) }}% OFF
                                            @else
                                                ₹{{ number_format($coupon->value, 2) }} OFF
                                            @endif

                                        </div>

                                    </div>


                                    @if ($coupon->is_active)

                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                            Active
                                        </span>

                                    @else

                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                            Inactive
                                        </span>

                                    @endif

                                </div>


                                <div class="grid grid-cols-2 gap-3 mt-4 text-xs">

                                    <div class="bg-gray-50 rounded-lg p-3">

                                        <p class="text-gray-400">
                                            Minimum Order
                                        </p>

                                        <p class="font-medium text-gray-700 mt-1">

                                            @if ($coupon->min_order_amount)
                                                ₹{{ number_format($coupon->min_order_amount, 0) }}
                                            @else
                                                No minimum
                                            @endif

                                        </p>

                                    </div>


                                    <div class="bg-gray-50 rounded-lg p-3">

                                        <p class="text-gray-400">
                                            Usage
                                        </p>

                                        <p class="font-medium text-gray-700 mt-1">

                                            {{ $coupon->used_count }}

                                            @if ($coupon->usage_limit)
                                                / {{ $coupon->usage_limit }}
                                            @else
                                                / Unlimited
                                            @endif

                                        </p>

                                    </div>

                                </div>


                                <div class="mt-3 text-xs text-gray-500">

                                    @if ($coupon->expires_at)

                                        Expires:
                                        {{ $coupon->expires_at->format('d M Y') }}

                                    @else

                                        No expiry

                                    @endif

                                </div>


                                <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-100">

                                    <a
                                        href="{{ route('admin.coupons.edit', $coupon) }}"
                                        class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200 text-gray-600 hover:border-[#832729]/40 hover:text-[#832729] hover:bg-[#832729]/5 transition text-xs font-medium"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.coupons.destroy', $coupon) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this coupon?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-full border border-red-200 text-red-500 hover:bg-red-50 transition text-xs font-medium"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-admin-layout>