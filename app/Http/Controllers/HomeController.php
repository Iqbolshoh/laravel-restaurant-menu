<?php

namespace App\Http\Controllers;

use App\Models\feature;
use App\Models\Feature as ModelsFeature;
use App\Models\Slide;
use Illuminate\Http\Request;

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
