<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('menu')->get();
        return view('reservation', [
            'reservations' => $reservations
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|integer|exists:menus,id',
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        // The phone field is optional in the form, but the column is NOT NULL.
        $data['phone'] = $data['phone'] ?? '';

        Reservation::create($data);

        return redirect()->route('reservation.index');
    }

    public function destroy(int $id)
    {
        Reservation::destroy($id);
        return redirect()->route('reservation.index');
    }
}
