<x-layouts.shop :title="'Checkout — Jewellery Store'">

    <section class="max-w-5xl mx-auto px-6 py-16">
        <h1 class="font-royal text-3xl font-bold text-gray-800 mb-10">
            Checkout
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            {{-- SHIPPING DETAILS --}}
            <div>
                <h3 class="font-medium text-gray-800 mb-4">
                    Shipping Details
                </h3>

                <form id="checkout-form" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">
                            Full Address
                        </label>

                        <textarea
                            id="shipping_address"
                            name="shipping_address"
                            rows="3"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">
                            Contact Number
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required
                        >
                    </div>

                    <button
                        type="button"
                        id="pay-btn"
                        class="btn-gold px-8 py-3 rounded-full font-medium"
                    >
                        Pay ₹{{ number_format($total, 2) }}
                    </button>

                    <p id="checkout-error" class="text-red-600 text-sm hidden"></p>
                </form>
            </div>


            {{-- ORDER SUMMARY --}}
            <div>
                <h3 class="font-medium text-gray-800 mb-4">
                    Order Summary
                </h3>

                <div class="bg-white border border-gray-100 rounded-xl p-5 space-y-3">

                    {{-- CART ITEMS --}}
                    @foreach ($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">
                                {{ $item->product->name }} x {{ $item->quantity }}
                            </span>

                            <span class="text-gray-800">
                                ₹{{ number_format($item->display_price * $item->quantity, 2) }}
                            </span>
                        </div>
                    @endforeach


                    {{-- SUBTOTAL --}}
                    <div class="border-t border-gray-200 pt-3 flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>

                        <span>
                            ₹{{ number_format($subtotal, 2) }}
                        </span>
                    </div>


                    {{-- COUPON DISCOUNT --}}
                    @if ($discount > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>
                                Discount
                                @if (!empty($couponResult['code']))
                                    ({{ $couponResult['code'] }})
                                @endif
                            </span>

                            <span>
                                -₹{{ number_format($discount, 2) }}
                            </span>
                        </div>
                    @endif


                    {{-- FINAL TOTAL --}}
                    <div class="border-t border-gray-200 pt-3 flex justify-between font-semibold">
                        <span>Total</span>

                        <span class="text-brand">
                            ₹{{ number_format($total, 2) }}
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </section>


    {{-- RAZORPAY --}}
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        document.getElementById('pay-btn').addEventListener('click', function () {

            const address = document.getElementById('shipping_address').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const errorBox = document.getElementById('checkout-error');
            const payButton = document.getElementById('pay-btn');

            // Validate address and phone
            if (!address || !phone) {

                errorBox.textContent =
                    'Please fill in address and phone number.';

                errorBox.classList.remove('hidden');

                return;
            }

            errorBox.classList.add('hidden');

            // Disable button while creating Razorpay order
            payButton.disabled = true;
            payButton.textContent = 'Processing...';


            fetch("{{ route('payment.create') }}", {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },

                body: JSON.stringify({

                    /*
                     * Amount is sent for compatibility,
                     * but PaymentController calculates the
                     * real amount server-side from the cart.
                     */
                    amount: {{ $total }},

                    shipping_address: address,

                    phone: phone
                })

            })

            .then(res => res.json())

            .then(data => {

                if (!data.razorpay_order_id) {

                    throw new Error(
                        data.message || 'Unable to create payment order.'
                    );
                }


                var options = {

                    key: data.key,

                    amount: data.amount,

                    currency: "INR",

                    name: "A.S Jewellers",

                    description: "Jewellery Purchase",

                    order_id: data.razorpay_order_id,


                    handler: function (response) {

                        fetch("{{ route('payment.verify') }}", {

                            method: 'POST',

                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },

                            body: JSON.stringify({

                                razorpay_order_id:
                                    response.razorpay_order_id,

                                razorpay_payment_id:
                                    response.razorpay_payment_id,

                                razorpay_signature:
                                    response.razorpay_signature

                            })

                        })

                        .then(res => res.json())

                        .then(result => {

                            if (result.status === 'success') {

                                window.location.href =
                                    "/order-success/" + result.order_id;

                            } else {

                                errorBox.textContent =
                                    'Payment verification failed. Please contact support.';

                                errorBox.classList.remove('hidden');

                                payButton.disabled = false;

                                payButton.textContent =
                                    'Pay ₹{{ number_format($total, 2) }}';
                            }

                        })

                        .catch(() => {

                            errorBox.textContent =
                                'Payment verification failed. Please contact support.';

                            errorBox.classList.remove('hidden');

                            payButton.disabled = false;

                            payButton.textContent =
                                'Pay ₹{{ number_format($total, 2) }}';
                        });

                    },


                    modal: {

                        ondismiss: function () {

                            errorBox.textContent =
                                'Payment cancelled.';

                            errorBox.classList.remove('hidden');

                            payButton.disabled = false;

                            payButton.textContent =
                                'Pay ₹{{ number_format($total, 2) }}';
                        }

                    },


                    prefill: {

                        name: "{{ auth()->user()->name ?? '' }}",

                        email: "{{ auth()->user()->email ?? '' }}",

                        contact: phone

                    },


                    theme: {
                        color: "#8a1538"
                    }

                };


                var rzp = new Razorpay(options);

                rzp.open();

            })

            .catch(error => {

                console.error(error);

                errorBox.textContent =
                    'Something went wrong. Please try again.';

                errorBox.classList.remove('hidden');

                payButton.disabled = false;

                payButton.textContent =
                    'Pay ₹{{ number_format($total, 2) }}';

            });

        });
    </script>

</x-layouts.shop>