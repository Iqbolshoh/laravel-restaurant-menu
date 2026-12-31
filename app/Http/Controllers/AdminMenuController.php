<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        return view('admin.menu.index', [
            'menu' => $menu,
        ]);
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cooking_time' => 'required|string|max:50',
            'rating' => 'required|numeric|min:0|max:5',
            'description' => 'required|string|max:2000',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $name = $request->name;
        $category = $request->category;
        $price = $request->price;
        $cooking_time = $request->cooking_time;
        $rating = $request->rating;
        $description = $request->description;
        $imagePath = $request->file('image')->store('menus', 'public');

        Menu::create([
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'cooking_time' => $cooking_time,
            'rating' => $rating,
            'description' => $description,
            'image' => $imagePath
        ]);

        return redirect()->route('admin.menu.index');
    }

    public function edit(int $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menu.edit', [
            'menu' => $menu
        ]);
    }

    public function update(Request $request, int $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cooking_time' => 'required|string|max:50',
            'rating' => 'required|numeric|min:0|max:5',
            'description' => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'cooking_time' => $request->cooking_time,
            'rating' => $request->rating,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            if ($menu->image && !str_starts_with($menu->image, 'http')) {
                Storage::disk('public')->delete($menu->image);
            }

            $data['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index');
    }

    public function destroy(int $id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && !str_starts_with($menu->image, 'http')) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index');
    }
}
