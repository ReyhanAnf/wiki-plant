<?php

namespace App\Http\Controllers;

use App\Models\ArTarget;
use App\Models\UserPlant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;

class VisionController extends Controller
{
    public function index()
    {
        return view('vision.index');
    }

    public function scan($id)
    {
        try {
            // Find AR Target with Plant
            $target = ArTarget::with('plant.careInstructions')->findOrFail($id);

            // Check Ownership if Logged In
            $isOwned = false;
            $userPlantId = null;
            $careInstructions = [];

            if (Auth::check() && $target->plant) {
                $userPlant = UserPlant::where('user_id', Auth::id())
                    ->where('plant_id', $target->plant->id)
                    ->first();

                if ($userPlant) {
                    $isOwned = true;
                    $userPlantId = $userPlant->id;
                    $careInstructions = $target->plant->careInstructions->map(function($instruction) use ($userPlant) {
                        $logsQuery = \App\Models\UserCareLog::where('user_plant_id', $userPlant->id)
                            ->where('care_instruction_id', $instruction->id);

                        $lastLog = (clone $logsQuery)->latest('performed_at')->first();

                        // Count logs for today
                        $todayLogCount = (clone $logsQuery)
                            ->whereDate('performed_at', \Carbon\Carbon::today())
                            ->count();

                        $isDoneToday = false;
                        if ($instruction->frequency_unit == 'times_daily') {
                            $isDoneToday = $todayLogCount >= $instruction->frequency_value;
                        } else {
                            // Default 'days': done if any log exists today (usually frequency_value is just interval)
                            $isDoneToday = $todayLogCount > 0;
                        }

                        // Calculate if due
                        $isDue = true;
                        if ($lastLog) {
                           if ($instruction->frequency_unit == 'times_daily') {
                               // Always due if not reached daily target
                               $isDue = $todayLogCount < $instruction->frequency_value;
                           } else {
                               // Every X days
                               $nextDueDate = $lastLog->performed_at->addDays($instruction->frequency_value); // Use frequency_value (days)
                               // Note: Use startOfDay to compare dates only
                               $isDue = $nextDueDate->startOfDay()->lte(now()->startOfDay());

                               // If done today, then not due anymore for today
                               if ($isDoneToday) $isDue = false;
                           }
                        }

                        $instruction->setAttribute('user_status', [
                            'is_done_today' => $isDoneToday,
                            'today_log_count' => $todayLogCount,
                            'is_due' => $isDue,
                            'last_performed_at' => $lastLog ? $lastLog->performed_at : null
                        ]);

                        return $instruction;
                    });
                }
            }

            // Increment View Count
            $target->increment('views_count');

            // Render Partial with new data
            $html = view('vision.partials.overlay-card', compact('target', 'isOwned', 'userPlantId', 'careInstructions'))->render();

            return response()->json([
                'success' => true,
                'html' => $html,
                'data' => array_merge([
                    'title' => $target->title,
                    'image' => $target->image_url,
                ], $isOwned ? [
                    'is_owned' => $isOwned,
                    'user_plant_id' => $userPlantId,
                    'care_instructions' => $careInstructions,
                ] : [])
            ]);

        } catch (\Exception $e) {
            Log::error('ArTarget scan error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Target not found or invalid QR code.'
            ], 404);
        }
    }

    public function scanPlant($id)
    {
        try {
            // Find AR Target by Plant ID
            $target = ArTarget::where('plant_id', $id)->with('plant.careInstructions')->firstOrFail();

            // Redirect to main scan logic
            return $this->scan($target->id);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'This plant does not have an AR Target linked.'
            ], 404);
        }
    }
}
