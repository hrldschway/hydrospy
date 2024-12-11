<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use App\Models\SensorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SensorLogController extends Controller
{
  public function create(Request $request)
  {
    try {
      $sensorCode = $request->input('code');
      if ($sensor = Sensor::where('code', $sensorCode)->first()) {
        $sensorLog = new SensorLog();
        $sensorLog->log_at = isset($data['log_at']) && strtotime($data['log_at']) ? $data['log_at'] : Carbon::now();
        $sensorLog->fill([
          'sensor_id' => $sensor->id,
          'barometric_pressure' => $request->input('barometric_pressure'),
          'disturber_count' => $request->input('disturber_count'),
          'gust_kph' => $request->input('wind_gust'),
          'heat_index' => $request->input('heat_index'),
          'humidity' => $request->input('humidity'),
          'lightning_event_count' => $request->input('lightning_count'),
          'lightning_distance_km' => $request->input('lightning_distance'),
          'message' => json_encode($request->all()),
          'noise_count' => $request->input('noise_count'),
          'precipitation_rate_mm_per_hour' => $request->input('precipitation_rate_mm_per_hour'),
          'precipitation_percentage' => $request->input('precipitation_percentage'),
          'rainfall_label' => $request->input('rainfall_label'),
          'rainfall_mm' => $request->input('rainfall_mm'),
          'sea_level_pressure' => $request->input('sea_level_pressure'),
          'solar_radiation' => $request->input('solar_radiation'),
          'soil_moisture' => $request->input('soil_moisture'),
          'temperature' => $request->input('temperature'),
          'vapor_pressure' => $request->input('vapor_pressure'),
          'water_level' => $request->input('water_level'),
          'wind_direction_degrees' => $request->input('wind_direction_degrees'),
          'wind_direction_label' => $request->input('wind_direction_label'),
          'wind_speed_kph' => $request->input('wind_speed_kph'),
          'wind_speed_label' => $request->input('wind_speed_label'),
        ]);
        $sensorLog->save();

        DB::commit();

        return response()->json([
          'message' => 'The sensor log has been created successfully.',
          'data' => $sensorLog
        ]);
      } else {
        return response()->json([
          'message' => 'The sensor code is invalid.',
        ], 422);
      }
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'message' => 'Something went wrong. Please try again.',
        'error' => $th->getMessage()
      ], 500);
    }
  }
}
