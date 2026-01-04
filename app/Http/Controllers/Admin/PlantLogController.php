<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserCareLog;
use Illuminate\Http\Request;

class PlantLogController extends Controller
{
    public function index(Request $request)
    {
        $query = UserCareLog::with(['userPlant.user', 'userPlant.plant', 'careInstruction'])->latest('performed_at');

        if ($request->has('plant_id')) {
            $query->whereHas('userPlant', function($q) use ($request) {
                $q->where('plant_id', $request->plant_id);
            });
        }

        if ($request->has('user_id')) {
            $query->whereHas('userPlant', function($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        $logs = $query->paginate(20);
        return view('admin.plant_logs.index', compact('logs'));
    }
    public function create()
    {
        $users = \App\Models\User::where('is_admin', false)->get();
        // Since we need to associate a log with a UserPlant, we might need a more dynamic selection.
        // For simplicity in this assignment, we'll let the admin pick a user, then a plant they own (handled via JS or simple selection if lists are small).
        // Or to keep it VERY simple, we list all UserPlants directly.
        $userPlants = \App\Models\UserPlant::with(['user', 'plant'])->get();
        $careInstructions = \App\Models\CareInstruction::all(); // Optional: to pre-fill action type

        return view('admin.plant_logs.create', compact('userPlants', 'careInstructions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_plant_id' => 'required|exists:user_plants,id',
            'action_type' => 'required|string|max:255',
            'performed_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        UserCareLog::create($request->all());

        return redirect()->route('admin.plant-logs.index')->with('success', 'Log added successfully.');
    }

    public function edit(UserCareLog $plantLog)
    {
        $userPlants = \App\Models\UserPlant::with(['user', 'plant'])->get();
        return view('admin.plant_logs.edit', compact('plantLog', 'userPlants'));
    }

    public function update(Request $request, UserCareLog $plantLog)
    {
        $request->validate([
            'user_plant_id' => 'required|exists:user_plants,id',
            'action_type' => 'required|string|max:255',
            'performed_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $plantLog->update($request->all());

        return redirect()->route('admin.plant-logs.index')->with('success', 'Log updated successfully.');
    }

    public function destroy(UserCareLog $plantLog)
    {
        $plantLog->delete();
        return redirect()->route('admin.plant-logs.index')->with('success', 'Log deleted successfully.');
    }
}
