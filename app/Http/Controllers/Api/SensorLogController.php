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
            $data = $request->all();

            // Merge the 'message' fields into the main data array
            if (isset($data['message']) && is_array($data['message'])) {
                $data = array_merge($data, $data['message']);
            }

            $validator = Validator::make($data, [
                'sensor_code' => ['required', 'exists:sensors,code'],
                'message' => ['nullable'],
                'log_at' => ['nullable', 'date_format:Y-m-d H:i:s'],
                'wind_direction_degrees' => ['nullable', 'numeric'],
                'wind_direction_label' => ['nullable', 'string'],
                'wind_speed_kph' => ['nullable', 'numeric'],
                'wind_speed_label' => ['nullable', 'string'],
                'gust_kph' => ['nullable', 'numeric'],
                'rainfall_mm' => ['nullable', 'numeric'],
                'rainfall_label' => ['nullable', 'string'],
                'soil_moisture' => ['nullable', 'numeric'],
                'temperature' => ['nullable', 'numeric'],
                'humidity' => ['nullable', 'numeric'],
                'barometric_pressure' => ['nullable', 'numeric'],
                'sea_level_pressure' => ['nullable', 'numeric'],
                'vapor_pressure' => ['nullable', 'numeric'],
                'pressure_trend' => ['nullable', 'numeric'],
                'lightning_distance_km' => ['nullable', 'numeric'],
                'lightning_event_count' => ['nullable', 'numeric'],
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            DB::beginTransaction();

            $sensorLog = new SensorLog();
            $sensorLog->sensor_id = Sensor::where('code', $data['sensor_code'])->value('id');
            // $sensorLog->message = json_encode($data['message']);
            $sensorLog->message = '';
            $sensorLog->log_at = isset($data['log_at']) && strtotime($data['log_at']) ? $data['log_at'] : Carbon::now();

            // Assign fields only if they exist in the incoming data
            $fields = [
                'wind_direction_degrees', 'wind_direction_label', 'wind_speed_kph',
                'wind_speed_label', 'gust_kph', 'rainfall_mm', 'rainfall_label',
                'soil_moisture', 'temperature', 'humidity', 'barometric_pressure',
                'sea_level_pressure', 'vapor_pressure', 'pressure_trend',
                'lightning_distance_km', 'lightning_event_count'
            ];

            foreach ($fields as $field) {
                if (array_key_exists($field, $data)) {
                    $sensorLog->$field = $data[$field];
                }
            }

            $sensorLog->save();

            DB::commit();

            return response()->json([
                'message' => 'The sensor log has been created successfully.',
                'data' => $sensorLog
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'message' => 'Something went wrong. Please try again.',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
