<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareInstruction;
use App\Models\Plant;
use Illuminate\Http\Request;

class CareInstructionController extends Controller
{
    public function index(Plant $plant)
    {
        $careInstructions = $plant->careInstructions()->latest()->get();
        return view('admin.plants.care.index', compact('plant', 'careInstructions'));
    }

    public function store(Request $request, Plant $plant)
    {
        $request->validate([
            'action_type' => 'required|string|max:255',
            'frequency_value' => 'required|integer|min:1',
            'frequency_unit' => 'required|in:days,times_daily',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'instruction' => 'nullable|string',
            'icon_url' => 'nullable|url',
        ]);

        $plant->careInstructions()->create($request->all());

        return redirect()->route('admin.plants.care.index', $plant->id)
            ->with('success', 'Care instruction added successfully.');
    }

    public function edit(Plant $plant, CareInstruction $careInstruction)
    {
        return view('admin.plants.care.edit', compact('plant', 'careInstruction'));
    }

    public function update(Request $request, Plant $plant, CareInstruction $careInstruction)
    {
        $request->validate([
            'action_type' => 'required|string|max:255',
            'frequency_value' => 'required|integer|min:1',
            'frequency_unit' => 'required|in:days,times_daily',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'instruction' => 'nullable|string',
            'icon_url' => 'nullable|url',
        ]);

        $careInstruction->update($request->all());

        return redirect()->route('admin.plants.care.index', $plant->id)
            ->with('success', 'Care instruction updated successfully.');
    }

    public function destroy(Plant $plant, CareInstruction $careInstruction)
    {
        $careInstruction->delete();
        return redirect()->route('admin.plants.care.index', $plant->id)
            ->with('success', 'Care instruction deleted successfully.');
    }
}
