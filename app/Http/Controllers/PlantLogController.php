<?php

namespace App\Http\Controllers;

use App\Models\PlantLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlantLogController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'activity_type' => 'required|string|in:Siram,Pupuk,Panen,Sakit',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $log = PlantLog::create($request->all());

        return response()->json(['success' => true, 'message' => 'Log perawatan berhasil ditambahkan.', 'log' => $log]);
    }
}
