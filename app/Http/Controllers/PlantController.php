<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PlantController extends Controller
{
    private function generateQrCode(Plant $plant, $size = 50)
    {
        // For AR Scanning, we need the ArTarget ID
        // If the plant has an AR Target, use its ID.
        // Otherwise, fallback to the plant's public URL (though not scannable by AR Scanner)
        $targetId = $plant->arTarget?->id;

        if ($targetId) {
             return (string) QrCode::format('svg')
                ->size($size)
                ->errorCorrection('H')
                ->merge(public_path('img/logo.png'), .3, true)
                ->generate($targetId);
        }

        return (string) QrCode::format('svg')
            ->size($size)
            ->errorCorrection('H')
            ->merge(public_path('img/logo.png'), .3, true)
            ->generate(route('plants.public', $plant));
    }

    private function formatPlantData(Plant $plant)
    {
        $plant->qr_code_svg = $this->generateQrCode($plant, 50);
        $plant->formatted_planted_at = Carbon::parse($plant->planted_at)->format('d M Y');
        if ($plant->photo_path) {
            $plant->photo_url = Storage::url($plant->photo_path);
        }
        return $plant;
    }

    public function index(Request $request)
    {
        $searchQuery = $request->input('search');
        $category = $request->input('category');
        $careLevel = $request->input('care_level');

        $plantsQuery = Plant::query()
            ->when($searchQuery, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                     $q->where('name', 'like', "%{$search}%")
                       ->orWhere('species', 'like', "%{$search}%")
                       ->orWhere('family', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query, $cat) {
                 return $query->where('category', $cat);
            })
            ->when($careLevel, function ($query, $level) {
                 return $query->where('care_level', $level);
            });

        $plants = $plantsQuery->with('arTarget')->latest()->paginate(10)->through(function ($plant) {
            return $this->formatPlantData($plant);
        });

        // Statistics
        $totalPlants = Plant::count();
        $latestPlant = Plant::latest('planted_at')->first();
        $oldestPlant = Plant::oldest('planted_at')->first();

        // Filter Options
        $categories = Plant::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('plants.index', compact(
            'plants',
            'totalPlants',
            'latestPlant',
            'oldestPlant',
            'searchQuery',
            'category',
            'careLevel',
            'categories'
        ));
    }

    public function create()
    {
        return view('plants.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'family' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'planted_at' => 'nullable|date',
            'care_level' => 'required|in:easy,medium,hard',
            'sunlight' => 'required|in:full_sun,partial_shade,shade',
            'watering' => 'required|in:frequent,moderate,sparse',
            'temperature' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('public/plants');
            $data['photo_path'] = $path;
        }

        $plant = Plant::create($data);

        return redirect()->route('plants.index')->with('success', 'Plant added successfully.');
    }

    public function edit(Plant $plant)
    {
        return view('plants.edit', compact('plant'));
    }

    public function update(Request $request, Plant $plant)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'family' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'planted_at' => 'nullable|date',
            'care_level' => 'required|in:easy,medium,hard',
            'sunlight' => 'required|in:full_sun,partial_shade,shade',
            'watering' => 'required|in:frequent,moderate,sparse',
            'temperature' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($plant->photo_path) {
                Storage::delete($plant->photo_path);
            }
            $path = $request->file('photo')->store('public/plants');
            $data['photo_path'] = $path;
        }

        $plant->update($data);

        return redirect()->route('plants.index')->with('success', 'Plant updated successfully.');
    }

    public function destroy(Plant $plant)
    {
        // Delete photo from storage
        if ($plant->photo_path) {
            Storage::delete($plant->photo_path);
        }
        $plant->arTarget()->delete();
        $plant->delete();
        return response()->json(['success' => true, 'message' => 'Plant deleted successfully.']);
    }

    public function showPublic(Plant $plant)
    {
        // Eager load logs
        $plant->load('plantLogs');

        // Dummy Sensor Data
        $dummyData = [
            'humidity' => rand(40, 80),
            'temperature' => rand(28, 32),
        ];

        // Dummy Chart Data for the last 7 days
        $chartData = [rand(60, 65), rand(65, 70), rand(55, 65), rand(70, 80), rand(80, 85), rand(75, 80), rand(90, 95)];

        // Format plant data for the view
        $plantData = $this->formatPlantData($plant);

        return view('plants.public', ['plant' => $plantData, 'dummyData' => $dummyData, 'chartData' => $chartData]);
    }

    public function print(Plant $plant)
    {
        // Generate a larger QR code for printing
        $qrCode = $this->generateQrCode($plant, 150);
        return view('plants.print', compact('plant', 'qrCode'));
    }

    public function downloadQr(Plant $plant)
    {
        $qrCode = $this->generateQrCode($plant, 300);
        $fileName = 'qr-' . \Illuminate\Support\Str::slug($plant->name) . '.svg';

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    public function publicIndex(Request $request)
    {
        $search = $request->input('search');

        $plants = Plant::query()
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('species', 'like', "%{$search}%")
                      ->orWhere('family', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->appends(['search' => $search]) // Keep search param in pagination links
            ->through(function ($plant) {
                return $this->formatPlantData($plant);
            });

        return view('plants.public_index', compact('plants', 'search'));
    }
}
