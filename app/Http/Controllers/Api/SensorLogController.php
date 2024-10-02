<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use App\Models\SensorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SensorLogController extends Controller
{
  public function create(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [
        'sensor_code' => ['required', 'exists:sensors,code'],
        'message' => ['required'],
        'log_at' => ['nullable'],
        'wind_direction_degrees' => ['nullable', 'numeric'],
        'wind_direction_label' => ['nullable', 'string'],
        'wind_speed_kph' => ['nullable', 'numeric'],
        'wind_speed_label' => ['nullable', 'string'],
        'rainfall_mm' => ['nullable', 'numeric'],
        'rainfall_label' => ['nullable', 'string'],
        'soil_moisture' => ['nullable', 'numeric'],
        'temperature' => ['nullable', 'numeric'],
        'humidity' => ['nullable', 'numeric'],
        'pressure' => ['nullable', 'numeric'],
        'lightning_distance_km' => ['nullable', 'numeric'],
        'lightning_event_count' => ['nullable', 'numeric'],
      ]);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }

      DB::beginTransaction();
      $sensorLog = new SensorLog($validator->validated());
      $sensorLog->sensor_id = Sensor::select('id')->where('code', $request->sensor_code)->pluck('id')->first();
      $sensorLog->message = json_encode($request->message);
      $sensorLog->log_at = strtotime($request->log_at) ? $request->log_at : Carbon::now();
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
