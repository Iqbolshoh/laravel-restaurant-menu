<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class AdminMenuContoller extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('admin.menu.index', [
            'menu' => $menu,
        ]);
    }

    public function store(Request $request) {}

    public function show($id) {}

    public function destory(Request $request) {}
}
