<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SensorLogDataController extends Controller
{
    public function create(Request $request)
    {
        $payload = $request->getContent();
        $data = json_decode($payload, true);
        $sensorCode = isset($data['config']['code']) ? $data['config']['code'] : null;
        $sensor = Sensor::where('code', $sensorCode)->first();
        
        DB::table('sensor_logs')->insert([
            'sensor_id' => $sensor->id,
            'message'     => $payload,
            'water_level' => null,
            'wind_direction_degrees' => $data['wind']['direction_deg'],
            'wind_direction_label' => $data['wind']['direction_cardinal'],
            'wind_speed_kph' => $data['wind']['speed_current_kph'],
            'wind_speed_label' => $this->getWindSpeedLabel($data['wind']['speed_current_kph']),
            'gust_kph' => $data['wind']['gust_max_kph'],
            'rainfall_mm' => $data['rain']['mm'],
            'rainfall_label' => null,
            'precipitation_percentage' => null,
            'precipitation_rate_mm_per_hour' => null,
            'soil_moisture' => $data['soil']['moisture_percent'],
            'temperature' => $data['environment']['temperature_C'],
            'humidity' => $data['environment']['humidity_percent'],
            'barometric_pressure' => $data['pressure']['barometric_hPa'],
            'sea_level_pressure' => $data['pressure']['sea_level_hPa'],
            'vapor_pressure' => $data['pressure']['vapor_hPa'],
            'lightning_distance_km' => null,
            'lightning_event_count' => null,
            'solar_radiation' => null,
            'uv_radiation' => $data['uv']['solar_radiation'],
            'heat_index' => $data['environment']['heat_index_C'],
            'log_at' => $data['config']['datetime'],
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json(['message' => 'Data stored successfully'], 201);
    }

    protected function getWindSpeedLabel($windSpeed)
    {
        if ($windSpeed < 1) {
            return "Calm";
        } elseif ($windSpeed <= 5) {
            return "Light Air";
        } elseif ($windSpeed <= 11) {
            return "Light Breeze";
        } elseif ($windSpeed <= 19) {
            return "Gentle Breeze";
        } elseif ($windSpeed <= 28) {
            return "Moderate Breeze";
        } elseif ($windSpeed <= 38) {
            return "Fresh Breeze";
        } elseif ($windSpeed <= 49) {
            return "Strong Breeze";
        } elseif ($windSpeed <= 61) {
            return "Near Gale";
        } elseif ($windSpeed <= 74) {
            return "Gale";
        } elseif ($windSpeed <= 88) {
            return "Severe Gale";
        } elseif ($windSpeed <= 102) {
            return "Storm";
        } elseif ($windSpeed <= 117) {
            return "Violent Storm";
        } else {
            return "Hurricane Force";
        }
    }
}
