<?php

namespace App\Services;

use App\Models\Sensor;
use App\Models\SensorLog;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SensorLogService
{
  protected function getSensorByCode(string $sensorCode)
  {
    if ($sensor = Sensor::where('code', $sensorCode)->first()) return $sensor;
    throw new Exception("The sensor code doesn't exist in the records.");
  }

  protected function saveSensorLog(Sensor $sensor, array $sensorLogData)
  {
    $sensorLog = new SensorLog([
      'sensor_id' => $sensor->id,
      'message'     => json_encode($sensorLogData),
      'water_level' => null,
      'wind_direction_degrees' => Arr::get($sensorLogData, 'wind.direction_deg'),
      'wind_direction_label' => Arr::get($sensorLogData, 'wind.direction_cardinal'),
      'wind_speed_kph' => Arr::get($sensorLogData, 'wind.speed_current_kph'),
      'wind_speed_label' => $this->getWindSpeedLabel(Arr::get($sensorLogData, 'wind.speed_current_kph')),
      'gust_kph' => Arr::get($sensorLogData, 'wind.gust_max_kph'),
      'rainfall_mm' => Arr::get($sensorLogData, 'rain.mm'),
      'rainfall_label' => Arr::get($sensorLogData, 'rain.label'),
      'precipitation_percentage' => null,
      'precipitation_rate_mm_per_hour' => null,
      'soil_moisture' => Arr::get($sensorLogData, 'soil.moisture_percent'),
      'temperature' => Arr::get($sensorLogData, 'environment.temperature_C'),
      'humidity' => Arr::get($sensorLogData, 'environment.humidity_percent'),
      'barometric_pressure' => Arr::get($sensorLogData, 'pressure.barometric_hPa'),
      'sea_level_pressure' => Arr::get($sensorLogData, 'pressure.sea_level_hPa'),
      'vapor_pressure' => Arr::get($sensorLogData, 'pressure.vapor_hPa'),
      'lightning_distance_km' => null,
      'lightning_event_count' => null,
      'solar_radiation' => null,
      'irradiance_wm2' => Arr::get($sensorLogData, 'pyranometer.irradiance_wm2'), 
      'uv_index' => null,
      'uva' => Arr::get($sensorLogData, 'uv.uva'),
      'uvb' => Arr::get($sensorLogData, 'uv.uvb'),
      'heat_index' => Arr::get($sensorLogData, 'environment.heat_index_C'),
      'log_at' => Arr::get($sensorLogData, 'config.datetime'),
    ]);
    $sensorLog->save();
    return $sensorLog;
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

  public function processAndStore(array $sensorLogData)
  {
    try {
      DB::beginTransaction();
      $sensor = $this->getSensorByCode(Arr::get($sensorLogData, 'code', Arr::get($sensorLogData, 'config.code')));
      $sensorLog = $this->saveSensorLog($sensor, $sensorLogData);
      DB::commit();
      return $sensorLog;
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }
}
