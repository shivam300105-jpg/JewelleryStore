<x-guest-layout title="enter otp">
    <div x-data="otpVerifyPage()">

        <div x-show="step === 'otp'">
            <div class="text-center mb-8">
                <h1 class="font-royal text-2xl font-bold text-gray-800">Enter OTP</h1>
                <p class="text-sm text-gray-500 mt-2">We've sent a 6-digit code to {{ $phone }}</p>
            </div>

            <div>
                <label for="otp" class="block text-sm font-medium text-gray-700 mb-1">OTP Code</label>
                <input id="otp" type="text" x-model="otp" inputmode="numeric" maxlength="6" required autofocus
                    class="auth-input w-full border border-gray-300 rounded-lg px-4 py-2.5 text-center text-lg tracking-[0.5em] focus:outline-none focus:border-[#832729] transition-all duration-200">
                <p x-show="verifyError" x-text="verifyError" class="text-red-600 text-sm mt-2"></p>
            </div>

            <button type="button" @click="verifyOtpCode()" :disabled="verifying" class="btn-gold w-full py-3 rounded-full font-medium text-sm mt-5 disabled:opacity-50">
                <span x-show="!verifying">Verify OTP</span>
                <span x-show="verifying">Verifying...</span>
            </button>
        </div>

        <div x-show="step === 'password'" x-cloak>
            <div class="text-center mb-8">
                <h1 class="font-royal text-2xl font-bold text-gray-800">Set New Password</h1>
                <p class="text-sm text-gray-500 mt-2">OTP verified. Now choose your new password.</p>
            </div>

            <form method="POST" action="{{ route('phone-password.verify') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="phone" value="{{ $phone }}">
                <input type="hidden" name="otp" :value="otp">

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input id="password" type="password" name="password" required
                        class="auth-input w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#832729] transition-all duration-200">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="auth-input w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#832729] transition-all duration-200">
                </div>

                <button type="submit" class="btn-gold w-full py-3 rounded-full font-medium text-sm">
                    Reset Password
                </button>
            </form>
        </div>
    </div>

    <script>
        function otpVerifyPage() {
            return {
                otp: '',
                step: 'otp',
                verifying: false,
                verifyError: '',

                async verifyOtpCode() {
                    this.verifyError = '';

                    if (this.otp.length !== 6) {
                        this.verifyError = 'Please enter a valid 6-digit OTP.';
                        return;
                    }

                    this.verifying = true;
                    try {
                        const response = await fetch("{{ route('phone-password.check-otp') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({ phone: '{{ $phone }}', otp: this.otp }),
                        });
                        const data = await response.json();

                        if (data.success) {
                            this.step = 'password';
                        } else {
                            this.verifyError = data.message || 'Incorrect OTP.';
                        }
                    } catch (e) {
                        this.verifyError = 'Something went wrong. Please try again.';
                    } finally {
                        this.verifying = false;
                    }
                }
            }
        }
    </script>
</x-guest-layout>