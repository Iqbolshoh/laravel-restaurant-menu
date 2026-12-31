<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Guests have no accounts, so the session remembers which reservations
     * this visitor made. Only those are listed and can be deleted.
     */
    private const SESSION_KEY = 'reservation_ids';

    public function index(Request $request)
    {
        $reservations = Reservation::with('menu')
            ->whereIn('id', $request->session()->get(self::SESSION_KEY, []))
            ->latest()
            ->get();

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

        $reservation = Reservation::create($data);
        $request->session()->push(self::SESSION_KEY, $reservation->id);

        return redirect()->route('reservation.index');
    }

    public function destroy(Request $request, int $id)
    {
        $ids = array_map('intval', $request->session()->get(self::SESSION_KEY, []));
        abort_unless(in_array($id, $ids, true), 404);

        Reservation::destroy($id);
        $request->session()->put(self::SESSION_KEY, array_values(array_diff($ids, [$id])));

        return redirect()->route('reservation.index');
    }
}
