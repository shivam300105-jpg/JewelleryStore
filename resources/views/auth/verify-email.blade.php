<x-guest-layout title="verify email">
    <div class="text-center mb-6">
        <div class="w-14 h-14 rounded-full bg-[#832729]/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-[#832729]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h1 class="font-royal text-2xl font-bold text-gray-800">Verify Your Email</h1>
        <p class="text-sm text-gray-500 mt-2">Thanks for signing up! Please verify your email by clicking the link we just sent you. If you didn't get it, we can send another.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm font-medium text-green-600 text-center">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-gold w-full py-3 rounded-full font-medium text-sm">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 rounded-full font-medium text-sm text-gray-500 hover:text-[#832729] transition">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>