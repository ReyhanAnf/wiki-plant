<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlantLog;
use Illuminate\Http\Request;

class PlantLogController extends Controller
{
    public function index(Request $request)
    {
        $query = PlantLog::with('plant')->latest();

        if ($request->has('plant_id')) {
            $query->where('plant_id', $request->plant_id);
        }

        $logs = $query->paginate(20);
        return view('admin.plant_logs.index', compact('logs'));
    }
}
