<?php

namespace App\Http\Controllers\Verified;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\UserCareLog;
use App\Models\UserPlant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GardenController extends Controller
{
    /**
     * Display the user's garden.
     */
    public function index()
    {
        $userPlants = UserPlant::with('plant')->where('user_id', Auth::id())
            ->latest('adopted_at')
            ->get();

        return view('garden.index', compact('userPlants'));
    }

    /**
     * Adopt a plant into My Garden.
     */
    public function adopt(Request $request)
    {
        $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'nickname' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        // Check availability (optional unique check)
        $existing = UserPlant::where('user_id', $user->id)
            ->where('plant_id', $request->plant_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'You already own this plant!',
                'data' => $existing
            ]);
        }

        $userPlant = UserPlant::create([
            'user_id' => $user->id,
            'plant_id' => $request->plant_id,
            'nickname' => $request->nickname,
            'adopted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Plant adopted successfully!',
            'data' => $userPlant
        ]);
    }

    /**
     * Log a care action (Watering, Fertilizing, etc.)
     */
    public function logCare(Request $request)
    {
        $request->validate([
            'user_plant_id' => 'required|exists:user_plants,id',
            'action_type' => 'required|string',
            'care_instruction_id' => 'nullable|exists:care_instructions,id',
            'notes' => 'nullable|string',
        ]);

        // Verify ownership
        $userPlant = UserPlant::findOrFail($request->user_plant_id);
        if ($userPlant->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $log = UserCareLog::create([
            'user_plant_id' => $userPlant->id,
            'care_instruction_id' => $request->care_instruction_id,
            'action_type' => $request->action_type,
            'performed_at' => now(),
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Care action logged!',
            'data' => $log
        ]);
    }

    /**
     * Show care history for the user.
     */
    public function history(Request $request)
    {
        $query = UserCareLog::with(['userPlant.plant', 'careInstruction'])
            ->whereHas('userPlant', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->latest('performed_at');

        if ($request->has('user_plant_id')) {
            $query->where('user_plant_id', $request->user_plant_id);
        }

        $logs = $query->paginate(20);

        return view('garden.history', compact('logs'));
    }

    public function show(UserPlant $userPlant)
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403);
        }

        $userPlant->load('plant');

        // Generate QR Code
        // Ideally this logic should be reusable, but for now duplicating for speed as requested
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->merge(public_path('img/logo.png'), .3, true)
            ->generate($userPlant->plant->arTarget->id);

        return response()->json([
            'html' => view('garden.partials.detail-modal', compact('userPlant', 'qrCode'))->render()
        ]);
    }

    public function printAllQr()
    {
        $userPlants = UserPlant::with(['plant.arTarget'])
            ->where('user_id', Auth::id())
            ->latest('adopted_at')
            ->get();

        return view('garden.print-all', compact('userPlants'));
    }

    public function destroy(UserPlant $userPlant)
    {
        if ($userPlant->user_id !== Auth::id()) {
            abort(403);
        }

        $userPlant->delete();

        return back()->with('success', 'Tanaman berhasil dihapus dari kebun Anda.');
    }
}
