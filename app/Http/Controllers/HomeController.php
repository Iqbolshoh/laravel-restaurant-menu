<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\Slide;

class HomeController extends Controller
{

    public function index()
    {
        $slides = Slide::all();
        $features = Feature::all();
        return view('home', [
            'slides' => $slides,
            'features' => $features,
        ]);
    }
}
