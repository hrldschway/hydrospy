<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SensorLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SensorLogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $awsId = 16;
        $armsId = 17;
        $now = Carbon::now();

        // Helper function for wind direction label
        function getWindDirectionLabel($degrees) {
            if ($degrees >= 337.5 || $degrees < 22.5) return 'N';
            if ($degrees >= 22.5 && $degrees < 67.5) return 'NE';
            if ($degrees >= 67.5 && $degrees < 112.5) return 'NE';
            if ($degrees >= 112.5 && $degrees < 157.5) return 'SE';
            if ($degrees >= 157.5 && $degrees < 202.5) return 'S';
            if ($degrees >= 202.5 && $degrees < 247.5) return 'SW';
            if ($degrees >= 247.5 && $degrees < 292.5) return 'NW';
            if ($degrees >= 292.5 && $degrees < 337.5) return 'N';
            return 'N';
        }
        // Helper function for wind speed label
        function getWindSpeedLabel($speed) {
            if ($speed < 1) return 'Calm';
            if ($speed <= 5) return 'Light Air';
            if ($speed <= 11) return 'Light Breeze';
            if ($speed <= 19) return 'Gentle Breeze';
            if ($speed <= 28) return 'Moderate Breeze';
            if ($speed <= 38) return 'Fresh Breeze';
            if ($speed <= 49) return 'Strong Breeze';
            if ($speed <= 61) return 'Near Gale';
            if ($speed <= 74) return 'Gale';
            if ($speed <= 88) return 'Severe Gale';
            if ($speed <= 102) return 'Storm';
            if ($speed <= 117) return 'Violent Storm';
            return 'Hurricane Force';
        }

        // Generate dummy logs for AWS
        for ($i = 0; $i < 20; $i++) {
            $windDegrees = rand(0, 360);
            $windSpeed = rand(0, 100);
            $gust = rand($windSpeed, 120); // gust always >= wind speed
            SensorLog::create([
                'sensor_id' => $awsId,
                'message' => 'AWS Dummy Log #' . ($i+1),
                'log_at' => $now->copy()->subMinutes(rand(0, 1440)),
                'water_level' => rand(100, 200) / 10,
                'wind_direction_degrees' => $windDegrees,
                'wind_direction_label' => getWindDirectionLabel($windDegrees),
                'wind_speed_kph' => $windSpeed,
                'wind_speed_label' => getWindSpeedLabel($windSpeed),
                'gust_kph' => $gust,
                'rainfall_mm' => rand(0, 50) / 10,
                'rainfall_label' => 'Light',
                'precipitation_percentage' => rand(0, 100),
                'precipitation_rate_mm_per_hour' => rand(0, 100) / 10,
                'soil_moisture' => rand(10, 50),
                'temperature' => rand(200, 350) / 10,
                'humidity' => rand(30, 100),
                'barometric_pressure' => rand(950, 1050),
                'sea_level_pressure' => rand(950, 1050),
                'vapor_pressure' => rand(10, 30),
                'lightning_distance_km' => rand(0, 20),
                'lightning_event_count' => rand(0, 5),
                'solar_radiation' => rand(100, 1000),
                'irradiance_wm2' => rand(100, 1000),
                'uv_index' => rand(0, 12),
                'uva' => rand(0, 10),
                'uvb' => rand(0, 10),
                'heat_index' => rand(200, 400) / 10,
                'has_checked' => false,
            ]);
        }

        // Generate dummy logs for ARMS
        for ($i = 0; $i < 20; $i++) {
            $windDegrees = rand(0, 360);
            $windSpeed = rand(0, 50);
            $gust = rand($windSpeed, 60); // gust always >= wind speed
            SensorLog::create([
                'sensor_id' => $armsId,
                'message' => 'ARMS Dummy Log #' . ($i+1),
                'log_at' => $now->copy()->subMinutes(rand(0, 1440)),
                'water_level' => rand(50, 150) / 10,
                'wind_direction_degrees' => $windDegrees,
                'wind_direction_label' => getWindDirectionLabel($windDegrees),
                'wind_speed_kph' => $windSpeed,
                'wind_speed_label' => getWindSpeedLabel($windSpeed),
                'gust_kph' => $gust,
                'rainfall_mm' => rand(0, 100) / 10,
                'rainfall_label' => 'Moderate',
                'precipitation_percentage' => rand(0, 100),
                'precipitation_rate_mm_per_hour' => rand(0, 100) / 10,
                'soil_moisture' => rand(10, 50),
                'temperature' => rand(200, 350) / 10,
                'humidity' => rand(30, 100),
                'barometric_pressure' => rand(950, 1050),
                'sea_level_pressure' => rand(950, 1050),
                'vapor_pressure' => rand(10, 30),
                'lightning_distance_km' => rand(0, 20),
                'lightning_event_count' => rand(0, 5),
                'solar_radiation' => rand(100, 1000),
                'irradiance_wm2' => rand(100, 1000),
                'uv_index' => rand(0, 12),
                'uva' => rand(0, 10),
                'uvb' => rand(0, 10),
                'heat_index' => rand(200, 400) / 10,
                'has_checked' => false,
            ]);
        }
    }
}
