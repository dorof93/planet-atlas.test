<?php

namespace App\Http\Controllers;

use App\Models\Planet;

class MainController extends Controller
{
    public function index()
    {
        $planets = Planet::get()->sortBy('dist_sun_max');
        return view('main', [
            'planets' => $planets,
        ]);
    }

}
