@extends('admin.dashboard')

@section('title', 'Create Menu')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Create New Menu Item</h1>
            <p class="text-gray-500 mt-1">Add a new dish to your restaurant menu</p>
        </div>
        <a href="{{ route('admin.menu.index') }}"
            class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 font-medium transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Menu
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        @csrf

        <div class="p-8 space-y-8">
            {{-- Basic Information Section --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Basic Information
                </h3>
                <p class="text-sm text-gray-500 mt-1 mb-6">Enter the basic details of the menu item</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Item Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="e.g., Grilled Salmon"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all @error('name') border-red-300 @enderror">
                        @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category"
                            id="category"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all @error('category') border-red-300 @enderror">
                            <option value="">Select Category</option>
                            <option value="Appetizer" {{ old('category') == 'Appetizer' ? 'selected' : '' }}>Appetizer</option>
                            <option value="Main Course" {{ old('category') == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                            <option value="Dessert" {{ old('category') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                            <option value="Beverage" {{ old('category') == 'Beverage' ? 'selected' : '' }}>Beverage</option>
                            <option value="Salad" {{ old('category') == 'Salad' ? 'selected' : '' }}>Salad</option>
                            <option value="Soup" {{ old('category') == 'Soup' ? 'selected' : '' }}>Soup</option>
                        </select>
                        @error('category')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Price ($) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">$</span>
                            <input type="number"
                                name="price"
                                id="price"
                                value="{{ old('price') }}"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="w-full pl-8 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all @error('price') border-red-300 @enderror">
                        </div>
                        @error('price')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Cooking Time --}}
                    <div>
                        <label for="cooking_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Cooking Time <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            name="cooking_time"
                            id="cooking_time"
                            value="{{ old('cooking_time') }}"
                            placeholder="e.g., 20-25 min"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all @error('cooking_time') border-red-300 @enderror">
                        @error('cooking_time')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rating --}}
                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                            Rating
                        </label>
                        <select name="rating"
                            id="rating"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all @error('rating') border-red-300 @enderror">
                            <option value="">Select Rating</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                                @endfor
                        </select>
                        @error('rating')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Divider --}}
            <hr class="border-gray-100">

            {{-- Image Upload Section --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Item Image
                </h3>
                <p class="text-sm text-gray-500 mt-1 mb-6">Upload a high-quality image of the dish</p>

                <div class="flex items-center justify-center w-full">
                    <label for="image"
                        class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer hover:border-orange-400 hover:bg-orange-50/50 transition-all group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <div class="w-16 h-16 bg-gray-100 group-hover:bg-orange-100 rounded-full flex items-center justify-center mb-4 transition-colors">
                                <svg class="w-8 h-8 text-gray-400 group-hover:text-orange-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                            <p class="mb-2 text-sm text-gray-500">
                                <span class="font-semibold text-orange-500">Click to upload</span> or drag and drop
                            </p>
                            <p class="text-xs text-gray-400">PNG, JPG, JPEG (Max. 2MB)</p>
                        </div>
                        <input type="file"
                            name="image"
                            id="image"
                            accept="image/*"
                            class="hidden"
                            onchange="previewImage(this)">
                    </label>
                </div>
                @error('image')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

                {{-- Image Preview --}}
                <div id="imagePreview" class="mt-4 hidden">
                    <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                    <img id="preview" src="#" alt="Preview" class="w-40 h-40 object-cover rounded-xl border border-gray-200">
                </div>
            </div>

            {{-- Divider --}}
            <hr class="border-gray-100">

            {{-- Description Section --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Description
                </h3>
                <p class="text-sm text-gray-500 mt-1 mb-6">Provide a detailed description of the menu item</p>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description"
                        id="description"
                        rows="4"
                        placeholder="Describe the dish, ingredients, and any special notes..."
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all resize-none @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="border-t border-gray-100 px-8 py-5 bg-gray-50/50 rounded-b-2xl">
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.menu.index') }}"
                    class="px-6 py-2.5 text-gray-700 font-medium border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-medium rounded-xl hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-lg shadow-orange-500/20">
                    Create Menu Item
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Image Preview Script --}}
<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const previewDiv = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                previewDiv.classList.remove('hidden');
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection