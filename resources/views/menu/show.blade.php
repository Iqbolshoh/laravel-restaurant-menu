@extends('layouts.app')

@section('title', 'Menu Details | Restaurant Menu')

@section('content')

<section class="bg-stone-100 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid gap-12 lg:grid-cols-2 items-start">

            <!-- Image Section -->
            <div class="sticky top-8">
                <div class="relative h-[500px] overflow-hidden rounded-2xl shadow-xl group">
                    <img
                        src="{{ Str::startsWith($menu['image'], 'http')
        ? $menu['image']
        : asset('storage/' . $menu['image']) }}"
                        alt="{{ $menu['name'] }}"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-full bg-yellow-500 px-4 py-2 text-sm font-semibold text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $menu['cooking_time'] }}
                    </span>
                </div>
            </div>

            <!-- Details & Reservation Section -->
            <div class="space-y-8">

                <!-- Menu Info Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-block rounded-full bg-yellow-500 px-4 py-2 text-sm font-semibold text-white">
                            {{ $menu['category'] }}
                        </span>
                        <span class="text-sm text-gray-500">|</span>
                        <span class="inline-flex items-center gap-1 text-sm text-gray-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $menu['cooking_time'] }}
                        </span>
                    </div>

                    <h1 class="text-4xl font-bold text-gray-900 mb-4">
                        {{ $menu['name'] }}
                    </h1>

                    <p class="text-lg leading-relaxed text-gray-600 mb-6">
                        {{ $menu['description'] }}
                    </p>

                    <div class="flex items-center justify-between border-t border-gray-200 pt-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Price</p>
                            <h2 class="text-4xl font-bold text-yellow-500">
                                ${{ number_format($menu['price'], 2) }}
                            </h2>
                        </div>
                        <a
                            href="{{ route('menu.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg border-2 border-gray-900 px-6 py-3 font-semibold text-gray-900 transition hover:bg-gray-900 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Menu
                        </a>
                    </div>
                </div>

                <!-- Reservation Form Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Make a Reservation</h3>
                        <p class="text-gray-500 mt-1">Fill in your details to reserve this dish</p>
                    </div>

                    <form action="{{ route('reservation.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu['id'] }}">

                        @if ($errors->any())
                        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                            Please check the highlighted fields and try again.
                        </div>
                        @endif

                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="mb-2 block text-sm font-semibold text-gray-700">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    name="full_name"
                                    id="full_name"
                                    value="{{ old('full_name') }}"
                                    placeholder="John Doe"
                                    required
                                    class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-3 outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200">
                            </div>
                            @error('full_name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone Number (Optional) -->
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-gray-700">
                                Phone Number
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </span>
                                <input
                                    type="tel"
                                    name="phone"
                                    id="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="+998 90 123 45 67"
                                    class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-3 outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            </div>
                            @error('phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="mb-2 block text-sm font-semibold text-gray-700">
                                Quantity <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                                    </svg>
                                </span>
                                <input
                                    type="number"
                                    name="quantity"
                                    id="quantity"
                                    value="{{ old('quantity', 1) }}"
                                    min="1"
                                    max="20"
                                    placeholder="Enter quantity"
                                    required
                                    class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-3 outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            </div>
                            @error('quantity')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-yellow-500 py-4 text-lg font-bold text-gray-900 transition hover:bg-yellow-600 hover:shadow-lg flex items-center justify-center gap-2">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Confirm Reservation
                        </button>

                        <p class="text-center text-sm text-gray-500">
                            Your reservation appears in My Orders right away
                        </p>
                    </form>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection