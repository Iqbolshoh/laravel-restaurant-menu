@extends('admin.dashboard')

@section('title', 'Reservations')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Reservations</h1>
        <p class="text-gray-500 mt-1">Every reservation guests made on the website, newest first</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">Reservations</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $reservations->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">Portions</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $reservations->sum('quantity') }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">Total</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">${{ number_format($reservations->sum(fn ($r) => $r->menu->price * $r->quantity), 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Guest</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Dish</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="text-left py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-right py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($reservations as $reservation)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 text-sm font-medium text-gray-400">#{{ $reservation->id }}</td>
                        <td class="py-4 px-6 text-sm font-semibold text-gray-800">{{ $reservation->full_name }}</td>
                        <td class="py-4 px-6 text-sm text-gray-600">{{ $reservation->phone ?: '—' }}</td>
                        <td class="py-4 px-6 text-sm text-gray-800">{{ $reservation->menu->name }}</td>
                        <td class="py-4 px-6 text-sm text-gray-600">{{ $reservation->quantity }}</td>
                        <td class="py-4 px-6 text-sm font-bold text-gray-800">${{ number_format($reservation->menu->price * $reservation->quantity, 2) }}</td>
                        <td class="py-4 px-6 text-sm text-gray-500">{{ $reservation->created_at->format('Y-m-d H:i') }}</td>
                        <td class="py-4 px-6">
                            <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" class="flex justify-end"
                                onsubmit="return confirm('Haqiqatan ham öçirmoqçimisiz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-gray-500">No reservations yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
