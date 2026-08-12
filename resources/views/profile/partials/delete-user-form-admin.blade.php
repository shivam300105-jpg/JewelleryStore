<section class="space-y-6" x-data="{ confirmingDeletion: false }">
    <header>
        <h2 class="text-lg font-medium text-gray-800">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button
        @click="confirmingDeletion = true"
        class="px-5 py-2.5 rounded-xl bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all">
        {{ __('Delete Account') }}
    </button>

    {{-- Modal --}}
    <div x-show="confirmingDeletion" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div x-show="confirmingDeletion" x-transition.opacity @click="confirmingDeletion = false" class="fixed inset-0 bg-black/50"></div>

        <div x-show="confirmingDeletion" x-transition
             class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">

            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-800">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>

                <div class="mt-6">
                    <label for="password" class="sr-only">{{ __('Password') }}</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="{{ __('Password') }}"
                        class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm">

                    @error('password', 'userDeletion')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="confirmingDeletion = false"
                            class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-all">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all">
                        {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>