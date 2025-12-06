<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WaterLevel;

class WaterLevelController extends Controller
{
    // --- 1. Dashboard Page (View data) ---
    public function dashboard()
    {
        // Fetch all data, newest first
        $levels = WaterLevel::orderBy('created_at', 'desc')->get();

        return view('dashboard', ['levels' => $levels]);
    }

    // --- 2. Store Data (IoT Device sends data here) ---
    public function store(Request $request)
    {
        // Validate incoming JSON payload
        $request->validate([
            'waterLevel' => 'required|numeric'
        ]);

        // Save to database
        $data = new WaterLevel();
        $data->value = $request->input('waterLevel');
        $data->save();

        return response()->json([
            'status' => 'saved',
            'id' => $data->id,
            'value' => $data->value,
            'timestamp' => $data->created_at
        ], 200);
    }
}