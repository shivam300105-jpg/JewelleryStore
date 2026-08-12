@if (auth()->user()->isAdmin())
<x-admin-layout header="Profile">
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-8
            transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form-admin')
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-8
            transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form-admin')
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-8
            transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-gray-200">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form-admin')
            </div>
        </div>
    </div>
</x-admin-layout>
@else
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@endif