<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ArTargetController extends Controller
{
    public function index()
    {
        $targets = ArTarget::latest()->paginate(15);
        return view('admin.ar_targets.index', compact('targets'));
    }

    public function create(Request $request)
    {
        $plantId = $request->query('plant_id');
        $target = new ArTarget();

        // If creating for a specific plant
        if ($plantId) {
            $plant = \App\Models\Plant::find($plantId);
            if ($plant) {
                // Check if already has AR
                if ($plant->arTarget) {
                    return redirect()->route('admin.ar-targets.edit', $plant->arTarget->id)
                        ->with('warning', 'This plant already has an AR Target. You are now editing it.');
                }

                // Pre-fill data
                $target->plant_id = $plant->id;
                $target->title = $plant->name;
                $target->description = $plant->description;
                // Assuming photo_path is stored relative, we make it absolute if needed, or just null if not compatible
                // ArTarget expects absolute URL usually? The seeder uses full URLs.
                // But Plant stores relative path 'plants/xyz.jpg'.
                // Ideally we use Storage::url() in the view, but here we are prefilling a text input.
                // Let's leave image blank or try to construct it if it's a URL field.
                // Since the input type='url', a local path won't work unless it's full domain.
                // Use asset() or Storage::url() with app url.
                if ($plant->photo_path) {
                     $target->image_url = asset(\Illuminate\Support\Facades\Storage::url($plant->photo_path));
                }
            }
        }

        // Only show plants that don't have an AR target yet
        $plants = \App\Models\Plant::doesntHave('arTarget')->orderBy('name')->get();

        return view('admin.ar_targets.create', compact('plantId', 'plants', 'target'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'nullable|exists:plants,id|unique:ar_targets,plant_id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'cta_link' => 'nullable|url',
            'cta_text' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $data = $validator->validated();
        $data['is_active'] = $request->has('is_active');

        ArTarget::create($data);

        return redirect()->route('admin.ar-targets.index')->with('success', 'AR Target created successfully.');
    }

    public function show(ArTarget $arTarget)
    {
        return view('admin.ar_targets.show', ['target' => $arTarget]);
    }

    public function edit(ArTarget $arTarget)
    {
        return view('admin.ar_targets.edit', ['target' => $arTarget]);
    }

    public function update(Request $request, ArTarget $arTarget)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'cta_link' => 'nullable|url',
            'cta_text' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $data = $validator->validated();
        $data['is_active'] = $request->has('is_active');

        $arTarget->update($data);

        return redirect()->route('admin.ar-targets.index')->with('success', 'AR Target updated successfully.');
    }

    public function destroy(ArTarget $arTarget)
    {
        $arTarget->delete();
        return redirect()->route('admin.ar-targets.index')->with('success', 'AR Target deleted successfully.');
    }

    public function downloadQr(ArTarget $arTarget)
    {
        $svg = QrCode::format('svg')->size(300)->generate($arTarget->id);
        $filename = Str::slug($arTarget->title) . '-qr.svg';
        $headers = [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        return response()->make($svg, 200, $headers);
    }
}
