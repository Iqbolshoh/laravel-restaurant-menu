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
        $menu_id = $request->input('menu_id');
        $full_name = $request->input('full_name');
        $phone = $request->input('phone');
        $quantity = $request->input('quantity');

        Reservation::create([
            'menu_id' => $menu_id,
            'full_name' => $full_name,
            'phone' => $phone,
            'quantity' => $quantity
        ]);

        return redirect()->route('reservation.index');
    }

    public function destroy(int $id)
    {
        Reservation::destroy($id);
        return redirect()->route('reservation.index');
    }
}
