<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="font-royal text-2xl font-bold text-gray-800">Enter OTP</h1>
        <p class="text-sm text-gray-500 mt-2">We've sent a 6-digit code to {{ $phone }}</p>
    </div>

    <form method="POST" action="{{ route('phone-password.verify') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="phone" value="{{ $phone }}">

        <div>
            <label for="otp" class="block text-sm font-medium text-gray-700 mb-1">OTP Code</label>
            <input id="otp" type="text" name="otp" inputmode="numeric" maxlength="6" required autofocus
                class="auth-input w-full border border-gray-300 rounded-lg px-4 py-2.5 text-center text-lg tracking-[0.5em] focus:outline-none focus:border-[#832729] transition-all duration-200">
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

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
            Verify & Reset Password
        </button>
    </form>
</x-guest-layout>