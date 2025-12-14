<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArTarget;
use App\Models\Plant;
use App\Models\PlantLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPlants = Plant::count();
        $totalArTargets = ArTarget::count();
        $totalLogs = PlantLog::count();

        $latestLogs = PlantLog::with('plant')->latest()->take(5)->get();
        $popularTargets = ArTarget::orderByDesc('views_count')->take(5)->get();

        return view('admin.dashboard', compact('totalPlants', 'totalArTargets', 'totalLogs', 'latestLogs', 'popularTargets'));
    }
}
