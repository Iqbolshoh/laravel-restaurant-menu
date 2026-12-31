<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('menu.index', [
            'menu' => $menu,
        ]);
    }

    public function show(int $id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu.show', [
            'menu' => $menu,
        ]);
    }
}
