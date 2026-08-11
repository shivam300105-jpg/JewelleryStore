<x-guest-layout>
    <div class="text-center mb-8">
        <h1 class="font-royal text-2xl font-bold text-gray-800">Reset via Phone</h1>
        <p class="text-sm text-gray-500 mt-2">Enter your registered phone number to receive an OTP</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600 text-center">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('phone-password.send-otp') }}" class="space-y-5">
        @csrf

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </span>
                <input id="phone" type="tel" name="phone" placeholder="+1 234 567 8900" required autofocus
                    class="auth-input w-full border border-gray-300 rounded-lg pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:border-[#832729] transition-all duration-200">
            </div>
            <p class="text-xs text-gray-400 mt-1">Include your country code (e.g. +1, +91, +44)</p>
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <button type="submit" class="btn-gold w-full py-3 rounded-full font-medium text-sm">
            Send OTP
        </button>

        <p class="text-center text-sm text-gray-500">
            Prefer email? <a href="{{ route('password.request') }}" class="text-[#832729] font-medium hover:underline">Reset via Email</a>
        </p>
    </form>
</x-guest-layout>