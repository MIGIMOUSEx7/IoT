<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WaterLevelController;
use App\Models\WaterLevel;

// --- Dashboard routes ---
Route::get('/dashboard', [WaterLevelController::class, 'dashboard'])->name('dashboard');
Route::get('/', [WaterLevelController::class, 'dashboard']); // optional, same dashboard


Route::post('/store-water-level', [WaterLevelController::class, 'store']);

// --- GET test endpoint for browser ---
Route::get('/store-water-level', function () {
    $levels = WaterLevel::orderBy('created_at', 'desc')->take(5)->get();

    $html = '<!DOCTYPE html>
    <html>
    <head>
        <title>ESP32 Water Level Test</title>
        <style>
            table { border-collapse: collapse; width: 50%; margin: 20px auto; }
            th, td { border: 1px solid #333; padding: 8px; text-align: center; }
            .low { background-color: #8BC34A; }
            .medium { background-color: #FFC107; }
            .high { background-color: #F44336; }
        </style>
    </head>
    <body>
        <h2 style="text-align:center;">ESP32 Water Level Test</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Value</th>
                <th>Level</th>
                <th>Timestamp</th>
            </tr>';

    foreach ($levels as $level) {
        $status = '';
        if ($level->value <= 500) { $status = 'low'; }
        elseif ($level->value <= 800) { $status = 'medium'; }
        else { $status = 'high'; }

        $html .= '<tr class="'.$status.'">
                    <td>'.$level->id.'</td>
                    <td>'.$level->value.'</td>
                    <td>'.strtoupper($status).'</td>
                    <td>'.$level->created_at.'</td>
                  </tr>';
    }

    $html .= '</table></body></html>';

    return $html;
});