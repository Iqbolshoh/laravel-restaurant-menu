<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private array $features = [
        [
            'icon' => 'chef-hat',
            'title' => 'Professional Chefs',
            'description' => 'Our experienced chefs prepare every meal with passion and premium ingredients.',
        ],
        [
            'icon' => 'leaf',
            'title' => 'Fresh Ingredients',
            'description' => 'We use only fresh and carefully selected ingredients every single day.',
        ],
        [
            'icon' => 'clock-3',
            'title' => 'Fast Service',
            'description' => 'Enjoy quick and friendly service without compromising food quality.',
        ],
        [
            'icon' => 'star',
            'title' => 'Top Rated',
            'description' => 'Thousands of satisfied customers recommend our restaurant for its quality and hospitality.',
        ],
        [
            'icon' => 'utensils-crossed',
            'title' => 'Delicious Menu',
            'description' => 'Explore a wide selection of delicious dishes, desserts, and refreshing beverages.',
        ],
        [
            'icon' => 'calendar-check-2',
            'title' => 'Easy Reservation',
            'description' => 'Book your table online in just a few clicks and enjoy a seamless dining experience.',
        ],
    ];

    public function index()
    {
        $slides = Slide::all();
        return view('home', [
            'slides' => $slides,
            'features' => $this->features,
        ]);
    }
}
