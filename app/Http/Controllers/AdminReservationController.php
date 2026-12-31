<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminReservationController extends Controller
{
    public function index(): View
    {
        return view('admin.reservations.index', [
            'reservations' => Reservation::with('menu')->latest()->get(),
        ]);
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index');
    }
}
