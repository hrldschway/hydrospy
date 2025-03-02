<?php

namespace App\Services;

use App\Models\Sensor;
use Illuminate\Support\Carbon;

class WeatherConfigurationService
{
  public function getDisplayedWeatherConfigurations(Sensor $sensor)
  {
    return $sensor->weatherConfigurations()
      ->select('name')->where('is_displayed', true)->orderBy('order')->get()->pluck('name');
  }

  public function getSensorMonitoringData(Sensor $sensor)
  {
    $weatherConfigurations = $this->getDisplayedWeatherConfigurations($sensor);

    $latestLog = $sensor->sensorLogs()->latest()->first();

    $sensorData = collect();
    foreach ($weatherConfigurations as $weatherConfiguration) {
      switch ($weatherConfiguration) {
        case 'Rainfall':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->rainfall_mm),
            'description' => $latestLog->rainfall_label,
            'measurement' => 'mm',
            'image' => "https://ucarecdn.com/e37c8f9e-d56b-4a7f-ae5a-b3b3f7711cbc/"
          ]);
          break;
        case 'Precipitation':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->precipitation_percentage),
            'measurement' => '%',
            'image' => "https://ucarecdn.com/6a77366f-ffd0-4a4d-8da5-a95df94618d4/"
          ]);
          break;
        case 'Wind Direction':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->wind_direction_degrees),
            'description' => $latestLog->wind_direction_label,
            'measurement' => '°',
            'image' => "https://ucarecdn.com/bcaa9f3c-6446-47e0-9cab-9b1ac402a2db/"
          ]);
          break;
        case 'Wind Speed':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->wind_speed_kph),
            'description' => $latestLog->wind_speed_label,
            'measurement' => 'kph',
            'image' => "https://ucarecdn.com/5c555ad0-b003-4f49-8f49-c639193b3476/"
          ]);
          break;
        case 'Wind Gust':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->gust_kph),
            'image' => "https://ucarecdn.com/5b82db0c-f272-4b23-9a06-bf74169f5f02/"
          ]);
          break;
        case 'Temperature':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->temperature),
            'measurement' => '°C',
            'image' => "https://ucarecdn.com/b8809796-f623-44ab-9a65-f3a83f6e3de5/"
          ]);
          break;
        case 'Humidity':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->humidity),
            'measurement' => '%',
            'image' => "https://ucarecdn.com/d39f0e37-f77b-4310-816f-a9c62b6152f2/"
          ]);
          break;
        case 'Heat Index':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->heat_index),
            'measurement' => '°C',
            'image' => "https://ucarecdn.com/75bac159-fa7e-4998-8737-22cbdbf31ef8/"
          ]);
          break;
        case 'Solar Radiation':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->solar_radiation),
            'measurement' => 'W/m²',
            'image' => "https://ucarecdn.com/b35cdce1-f8a8-4a59-a5d2-84cce372f8b9/"
          ]);
          break;
        case 'Solar Irradiance':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->irradiance_wm2),
            'measurement' => 'W/m²',
            'image' => "https://ucarecdn.com/64f51c69-acb4-49dc-a789-d8893745f61f/"
          ]);
          break;
        case 'Soil Moisture':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->soil_moisture),
            'description' => $this->getSoilMoistureStatus($latestLog->soil_moisture),
            'measurement' => '%',
            'image' => "https://ucarecdn.com/da319abd-4cff-400c-bdef-640753e674f9/"
          ]);
          break;
        case 'Barometric Pressure':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->barometric_pressure),
            'description' => $this->getBarometricPressureStatus($latestLog->barometric_pressure),
            'measurement' => 'hPa',
            'image' => "https://ucarecdn.com/9db71a54-1a47-43b5-ad9a-ad7877b5b410/"
          ]);
          break;
        case 'Sea Level Pressure':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->sea_level_pressure),
            'measurement' => 'hPa',
            'image' => "https://ucarecdn.com/21a001c2-5f8a-4d86-8b43-2019c2929855/"
          ]);
          break;
        case 'Vapor Pressure':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->vapor_pressure),
            'measurement' => 'hPa',
            'image' => "https://ucarecdn.com/7f8352ee-4727-439c-87a1-891ee90bd86e/"
          ]);
          break;
        case 'Lightning Distance':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->lightning_distance),
            'measurement' => 'km',
            'image' => "https://ucarecdn.com/0d825905-d6ec-48ac-905d-2b8423f77446/"
          ]);
          break;
        case 'Lightning Event Count':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->lightning_event_count),
            'image' => "https://ucarecdn.com/b7e53c75-b24b-40c8-9ad7-4f53d3baf6dd/"
          ]);
          break;
        case 'UV Index':
          $sensorData->push([
            'label' => $weatherConfiguration,
            'value' => formatWeatherData($latestLog->uv_index),
            'image' => "https://ucarecdn.com/249e6b7c-7359-45aa-802b-c8c65df2b79c/"
          ]);
          break;
      }
    }
    return [
      'weatherData' =>  $sensorData,
      'recordedDate' => Carbon::parse($latestLog->created_at)->toIso8601String()
    ];
  }

  protected function getSoilMoistureStatus(float $soilMoisture): string
  {
    if ($soilMoisture <= 25) {
      return 'Critical - Needs Water';
    } elseif ($soilMoisture <= 40) {
      return 'Monitor Closely';
    } elseif ($soilMoisture <= 80) {
      return 'Healthy Zone';
    } elseif ($soilMoisture <= 100) {
      return 'Critical - Too Wet';
    } else {
      return 'No Data';
    }
  }

  protected function getBarometricPressureStatus(float $barometricPressure): string
  {
    if ($barometricPressure > 1020) {
      return "Fair Weather (Clear Skies)";
    } elseif ($barometricPressure > 1010) {
      return "Mostly Clear or Mild";
    } elseif ($barometricPressure > 1000) {
      return "Cloudy or Unsettled";
    } elseif ($barometricPressure > 990) {
      return "Rainy or Stormy Weather";
    } else {
      return "Severe Storm Warning";
    }
  }
}
