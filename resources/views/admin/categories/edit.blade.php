<x-admin-layout header="Edit Category">

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($category->image)
                    <div class="mb-6 flex items-center gap-4">
                        <img
                            src="{{ image_url($category->image) }}"
                            class="h-20 w-20 object-cover rounded-xl border border-gray-100"
                        >

                        <div>
                            <p class="text-sm font-medium text-gray-700">
                                Current Image
                            </p>

                            <p class="text-xs text-gray-400">
                                Upload a new file below to replace it
                            </p>
                        </div>
                    </div>
                @endif

                <form
                    action="{{ route('admin.categories.update', $category) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >

                    @csrf
                    @method('PUT')

                    {{-- Category Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Category Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            class="w-full rounded-xl border-gray-200 shadow-sm focus:border-[#832729] focus:ring-[#832729]/20 text-sm py-2.5"
                            required
                        >
                    </div>

                    {{-- Change Image --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Change Image
                        </label>

                        <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-gray-200 rounded-xl p-8 cursor-pointer hover:border-[#832729]/40 hover:bg-[#832729]/5 transition-colors">

                            <svg
                                class="w-8 h-8 text-gray-400"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                />
                            </svg>

                            <span class="text-sm text-gray-500">
                                Click to upload or drag and drop
                            </span>

                            <input
                                type="file"
                                name="image"
                                accept="image/*"
                                class="hidden"
                            >

                        </label>
                    </div>

                    {{-- Active --}}
                    <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-4">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                            id="is_active"
                            class="rounded border-gray-300 text-[#832729] focus:ring-[#832729]/30"
                        >

                        <label for="is_active" class="text-sm text-gray-700">
                            Active
                            <span class="text-gray-400">
                                (visible on site)
                            </span>
                        </label>

                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="px-5 py-2.5 rounded-full border border-gray-200 text-gray-600 text-sm font-medium hover:bg-gray-50 transition-colors"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#832729] hover:bg-[#6b1f21] text-white text-sm font-medium shadow-sm hover:shadow-md transition-all"
                        >
                            Update Category
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

    <script>
        document.querySelector('input[name="image"]').addEventListener('change', function (e) {
            const label = e.target.closest('label').querySelector('span');

            if (e.target.files.length) {
                label.textContent = e.target.files[0].name;
            }
        });
    </script>

</x-admin-layout>