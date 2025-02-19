<?php

namespace App\Services;

use App\Models\EnvironmentData;
use App\Models\PressureData;
use App\Models\RainData;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\SoilData;
use App\Models\UvData;
use App\Models\WeatherData;
use App\Models\WindData;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SensorLogService
{
  protected function saveSensorLogInitialVersion(Sensor $sensor, array $sensorLogData)
  {
    $sensorLog = new SensorLog([
      'log_at' => Carbon::parse(Arr::get($sensorLogData, 'log_at')),
      'sensor_id' => $sensor->id,
      'barometric_pressure' => Arr::get($sensorLogData, 'barometric_pressure'),
      'disturber_count' => Arr::get($sensorLogData, 'disturber_count'),
      'gust_kph' => Arr::get($sensorLogData, 'wind_gust'),
      'heat_index' => Arr::get($sensorLogData, 'heat_index'),
      'humidity' => Arr::get($sensorLogData, 'humidity'),
      'lightning_event_count' => Arr::get($sensorLogData, 'lightning_count'),
      'lightning_distance_km' => Arr::get($sensorLogData, 'lightning_distance'),
      'message' => json_encode($sensorLogData),
      'noise_count' => Arr::get($sensorLogData, 'noise_count'),
      'precipitation_rate_mm_per_hour' => Arr::get($sensorLogData, 'precipitation_rate_mm_per_hour'),
      'precipitation_percentage' => Arr::get($sensorLogData, 'precipitation_percentage'),
      'rainfall_label' => Arr::get($sensorLogData, 'rainfall_label'),
      'rainfall_mm' => Arr::get($sensorLogData, 'rainfall_mm'),
      'sea_level_pressure' => Arr::get($sensorLogData, 'sea_level_pressure'),
      'solar_radiation' => Arr::get($sensorLogData, 'solar_radiation'),
      'soil_moisture' => Arr::get($sensorLogData, 'soil_moisture'),
      'temperature' => Arr::get($sensorLogData, 'temperature'),
      'vapor_pressure' => Arr::get($sensorLogData, 'vapor_pressure'),
      'water_level' => Arr::get($sensorLogData, 'water_level'),
      'wind_direction_degrees' => Arr::get($sensorLogData, 'wind_direction_degrees'),
      'wind_direction_label' => Arr::get($sensorLogData, 'wind_direction_label'),
      'wind_speed_kph' => Arr::get($sensorLogData, 'wind_speed_kph'),
      'wind_speed_label' => Arr::get($sensorLogData, 'wind_speed_label'),
    ]);
    $sensorLog->save();

    return $sensorLog;
  }

  protected function saveSensorLogLatestVersion(Sensor $sensor, array $sensorLogData)
  {
    $sensorLog = new SensorLog([
      'sensor_id' => $sensor->id,
      'message' => json_encode($sensorLogData),
    ]);
    $sensorLog->save();

    $weatherData = new WeatherData([
      'sensor_id' => $sensor->id,
      'recorded_at' => Carbon::parse(Arr::get($sensorLogData, 'config.datetime'))
    ]);
    $weatherData->save();

    $windData = new WindData([
      'weather_data_id' => $weatherData->id,
      'speed_current_mps' => Arr::get($sensorLogData, 'wind.speed_current_mps'),
      'speed_current_kph' => Arr::get($sensorLogData, 'wind.speed_current_kph'),
      'gust_max_mps' => Arr::get($sensorLogData, 'wind.gust_max_mps'),
      'gust_max_kph' => Arr::get($sensorLogData, 'wind.gust_max_kph'),
      'direction_deg' => Arr::get($sensorLogData, 'wind.direction_deg'),
      'direction_cardinal' => Arr::get($sensorLogData, 'wind.direction_cardinal'),
    ]);
    $windData->save();

    $uvData = new UvData([
      'weather_data_id' => $weatherData->id,
      'index' => Arr::get($sensorLogData, 'uv.index'),
      'risk_level' => Arr::get($sensorLogData, 'uv.risk_level'),
    ]);
    $uvData->save();

    $soilData = new SoilData([
      'weather_data_id' => $weatherData->id,
      'moisture' => Arr::get($sensorLogData, 'soil.moisture_percent'),
      'status' => Arr::get($sensorLogData, 'soil.status'),
      'condition' => Arr::get($sensorLogData, 'soil.condition'),
      'recommendation' => Arr::get($sensorLogData, 'soil.recommendation')
    ]);
    $soilData->save();

    $rainData = new RainData([
      'weather_data_id' => $weatherData->id,
      'mm' => Arr::get($sensorLogData, 'rain.mm')
    ]);
    $rainData->save();

    $environmentData = new EnvironmentData([
      'weather_data_id' => $weatherData->id,
      'temperature' => Arr::get($sensorLogData, 'environment.temperature_C'),
      'humidity' => Arr::get($sensorLogData, 'environment.humidity_percent'),
      'heat_index' => Arr::get($sensorLogData, 'environment.heat_index_C'),
    ]);
    $environmentData->save();

    $pressureData = new PressureData([
      'weather_data_id' => $weatherData->id,
      'barometric' => Arr::get($sensorLogData, 'pressure.barometric_hPa'),
      'sea_level' => Arr::get($sensorLogData, 'pressure.sea_level_hPa'),
      'altitude' => Arr::get($sensorLogData, 'pressure.altitude_m'),
      'vapor' => Arr::get($sensorLogData, 'pressure.vapor_hPa')
    ]);
    $pressureData->save();

    return $sensorLog;
  }

  protected function getSensorUsingSensorCode($sensorCode)
  {
    if ($sensor = Sensor::where('code', $sensorCode)->first()) {
      return $sensor;
    }
    throw ('The sensor code does not exist in the records.');
  }

  protected function saveSensorLog(Sensor $sensor, array $sensorLogData, $isInitialVersion = true)
  {
    if ($isInitialVersion) {
      return $this->saveSensorLogInitialVersion($sensor, $sensorLogData);
    }
    return $this->saveSensorLogLatestVersion($sensor, $sensorLogData);
  }

  public function processAndStore(array $sensorLogData)
  {
    try {
      DB::beginTransaction();
      $isInitialVersion = Arr::get($sensorLogData, 'code') ? true : false;
      $sensor = $this->getSensorUsingSensorCode(Arr::get($sensorLogData, 'code', Arr::get($sensorLogData, 'config.code')));
      $sensorLog = $this->saveSensorLog($sensor, $sensorLogData, $isInitialVersion);
      DB::commit();
      return $sensorLog;
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }
}
