@extends('layouts.app')

@section('title', 'Mening Buyurtmalarim | Restaurant Menu')

@section('content')

<section class="bg-stone-100 py-20">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-14">
            <h1 class="text-5xl font-bold text-gray-900">
                Mening Buyurtmalarim
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-gray-600">
                Sizning barcha buyurtmalaringiz ro'yxati. Buyurtma holatini kuzatib boring.
            </p>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex flex-wrap gap-4 items-center justify-between">
                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-yellow-500 text-white rounded-lg font-semibold hover:bg-yellow-600 transition">
                        Barchasi
                    </button>
                    <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">
                        Jarayonda
                    </button>
                    <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">
                        Yakunlangan
                    </button>
                </div>

                <div class="relative">
                    <input
                        type="text"
                        placeholder="Buyurtma qidirish..."
                        class="w-64 rounded-lg border border-gray-300 pl-10 pr-4 py-2 outline-none focus:border-yellow-500">
                    <svg class="absolute left-3 top-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Reservations List -->
        <div class="space-y-6">

            <!-- Single Reservation Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition">
                <div class="flex flex-wrap items-center justify-between gap-6">

                    <!-- Order Info -->
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 rounded-xl overflow-hidden">
                            <img
                                src="https://picsum.photos/200/200?food=1"
                                alt="Taom"
                                class="h-full w-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Spaghetti Carbonara</h3>
                            <p class="text-sm text-gray-500 mt-1">Buyurtma #12345</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                    Jarayonda
                                </span>
                                <span class="text-sm text-gray-500">Miqdor: 2</span>
                            </div>
                        </div>
                    </div>

                    <!-- Price and Date -->
                    <div class="text-right">
                        <p class="text-2xl font-bold text-yellow-500">$24.99</p>
                        <p class="text-sm text-gray-500 mt-1">2026-07-23</p>
                        <button class="mt-3 text-sm text-red-500 hover:text-red-700 font-semibold">
                            Bekor qilish
                        </button>
                    </div>
                </div>
            </div>

            <!-- Single Reservation Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition">
                <div class="flex flex-wrap items-center justify-between gap-6">

                    <!-- Order Info -->
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 rounded-xl overflow-hidden">
                            <img
                                src="https://picsum.photos/200/200?food=2"
                                alt="Taom"
                                class="h-full w-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Margherita Pizza</h3>
                            <p class="text-sm text-gray-500 mt-1">Buyurtma #12346</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    Yakunlangan
                                </span>
                                <span class="text-sm text-gray-500">Miqdor: 1</span>
                            </div>
                        </div>
                    </div>

                    <!-- Price and Date -->
                    <div class="text-right">
                        <p class="text-2xl font-bold text-yellow-500">$12.99</p>
                        <p class="text-sm text-gray-500 mt-1">2026-07-22</p>
                    </div>
                </div>
            </div>

            <!-- Single Reservation Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition">
                <div class="flex flex-wrap items-center justify-between gap-6">

                    <!-- Order Info -->
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 rounded-xl overflow-hidden">
                            <img
                                src="https://picsum.photos/200/200?food=3"
                                alt="Taom"
                                class="h-full w-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Caesar Salad</h3>
                            <p class="text-sm text-gray-500 mt-1">Buyurtma #12347</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    Bekor qilingan
                                </span>
                                <span class="text-sm text-gray-500">Miqdor: 3</span>
                            </div>
                        </div>
                    </div>

                    <!-- Price and Date -->
                    <div class="text-right">
                        <p class="text-2xl font-bold text-yellow-500">$18.50</p>
                        <p class="text-sm text-gray-500 mt-1">2026-07-21</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-12">
            <nav class="flex items-center gap-2">
                <button class="px-4 py-2 rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50 transition">
                    Oldingi
                </button>
                <button class="px-4 py-2 rounded-lg bg-yellow-500 text-white font-semibold">1</button>
                <button class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">2</button>
                <button class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">3</button>
                <button class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                    Keyingi
                </button>
            </nav>
        </div>

        <!-- Empty State (Show when no orders) -->
        <div class="hidden text-center py-20">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <h3 class="mt-4 text-xl font-semibold text-gray-900">Buyurtmalar mavjud emas</h3>
            <p class="mt-2 text-gray-500">Siz hali hech qanday buyurtma bermadingiz.</p>
            <a
                href="{{ route('menu.index') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-lg bg-yellow-500 px-6 py-3 font-semibold text-gray-900 hover:bg-yellow-600 transition">
                Menyuni ko'rish
            </a>
        </div>

    </div>
</section>

@endsection