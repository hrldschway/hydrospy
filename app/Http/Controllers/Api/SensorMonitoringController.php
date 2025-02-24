<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use App\Services\WeatherConfigurationService;
use Illuminate\Support\Arr;

class SensorMonitoringController extends Controller
{
  public function index()
  {
    $sensors = Sensor::select('id', 'code')
      ->withoutGlobalScopes()
      ->where('city_id', object_get(auth()->user(), 'city_id'))
      ->where('province_id', object_get(auth()->user(), 'province_id'))
      ->get();

    return response()->json([
      'data' => $sensors
    ]);
  }

  public function latest(WeatherConfigurationService $weatherConfigurationService, Sensor $sensor)
  {
    $sensorData = $weatherConfigurationService->getSensorMonitoringData($sensor);
    return response()->json([
      'data' => Arr::get($sensorData, 'weatherData'),
      'recorded_at' => Arr::get($sensorData, 'recordedDate')
    ]);
  }
}
