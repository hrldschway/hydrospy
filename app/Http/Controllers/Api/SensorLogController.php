<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SensorLogController extends Controller
{
  public function create(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'sensor_id' => ['required', 'exists:sensors,id'],
        'message' => ['required', 'string'],
        'log_at' => ['required', 'date'],
        'wind_direction' => ['nullable', 'numeric'],
        'wind_speed' => ['nullable', 'numeric'],
        'rainfall_rate' => ['nullable', 'numeric'],
        'soil_moisture' => ['nullable', 'numeric'],
        'temperature' => ['nullable', 'numeric'],
        'humidity' => ['nullable', 'numeric'],
        'pressure' => ['nullable', 'numeric'],
        'lightning_count' => ['nullable', 'numeric'],
        'lightning_distance' => ['nullable', 'numeric'],
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      DB::beginTransaction();
      $sensorLog = new SensorLog($validator->validated());
      $sensorLog->save();
      DB::commit();

      return response()->json([
        'message' => 'The sensor log has been created.'
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Something went wrong. Please try again.'
      ], 500);
    }
  }
}
