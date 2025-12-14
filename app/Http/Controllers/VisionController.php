<?php

namespace App\Http\Controllers;

use App\Models\ArTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

class VisionController extends Controller
{
    public function index()
    {
        return view('vision.index');
    }

    public function scan($id)
    {
        $arTarget = ArTarget::findOrFail($id);
        if (!$arTarget->is_active) {
            return response()->json(['success' => false, 'message' => 'This target is not active.'], 404);
        }

        $arTarget->increment('views_count');

        $html = Blade::render('vision.partials.overlay-card', ['target' => $arTarget]);

        return response()->json([
            'success' => true,
            'html' => $html,
            'data' => [
                'title' => $arTarget->title,
                'image_url' => $arTarget->image_url,
            ]
        ]);
    }
}
