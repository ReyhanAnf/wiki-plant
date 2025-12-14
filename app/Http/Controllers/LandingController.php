<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;
use App\Models\ArTarget;

class LandingController extends Controller
{
    public function index()
    {
        $totalPlants = Plant::count();
        $totalTargets = ArTarget::count();

        return view('landing', compact('totalPlants', 'totalTargets'));
    }
}
