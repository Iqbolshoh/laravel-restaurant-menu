<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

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
        $menu = Menu::find($id);
        return view('menu.show', [
            'menu' => $menu,
        ]);
    }
}
