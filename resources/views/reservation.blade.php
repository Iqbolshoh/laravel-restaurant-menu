@extends('layouts.app')

@section('title', 'My Orders | Restaurant Menu')

@section('content')

<section class="bg-stone-100 py-20">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-14">
            <h1 class="text-5xl font-bold text-gray-900">
                My Orders
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-gray-600">
                The reservations you made from this browser.
            </p>
        </div>

        @if(count($reservations) > 0)
        <!-- Reservations List -->
        <div class="space-y-6">

            @foreach ($reservations as $reservation )
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition">
                <div class="flex flex-wrap items-center justify-between gap-6">

                    <!-- Order Info -->
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 rounded-xl overflow-hidden">
                            <img
                                src="{{ Str::startsWith($reservation['menu']['image'], 'http')
        ? $reservation['menu']['image']
        : asset('storage/' . $reservation['menu']['image']) }}"
                                alt="Food"
                                class="h-full w-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $reservation['menu']['name'] }}</h3>
                            <p class="text-sm text-gray-500 mt-1">Order #{{ $reservation['id']}}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-sm text-gray-500">Quantity: {{ $reservation['quantity'] }}</span>
                            </div>
                        </div>
                    </div>


                    <div class="text-right">
                        <p class="text-2xl font-bold text-yellow-500">${{ number_format($reservation['menu']['price'] * $reservation['quantity'], 2) }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $reservation['created_at'] }}</p>
                        <form action="{{ route('reservation.destroy', $reservation->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="mt-3 text-sm text-red-500 hover:text-red-700 font-semibold">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        @else
        <!-- Empty State (Show when no orders) -->
        <div class="text-center py-20">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <h3 class="mt-4 text-xl font-semibold text-gray-900">No Orders Available</h3>
            <p class="mt-2 text-gray-500">You haven't placed any orders yet.</p>
            <a
                href="{{ route('menu.index') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-lg bg-yellow-500 px-6 py-3 font-semibold text-gray-900 hover:bg-yellow-600 transition">
                View Menu
            </a>
        </div>
        @endif

    </div>
</section>

@endsection