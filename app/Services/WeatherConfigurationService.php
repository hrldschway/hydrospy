<?php

namespace App\Services;

use App\Models\Sensor;
use Illuminate\Support\Carbon;
use App\Enums\WeatherParameterType;

class WeatherConfigurationService
{
  public function getDisplayedWeatherConfigurations(Sensor $sensor)
  {
    return $sensor->weatherConfigurations()
      ->select('name')
      ->where('is_displayed', true)
      ->whereIn('name', WeatherParameterType::getValues())
      ->orderBy('order')
      ->get()
      ->pluck('name');
  }

  public function getSensorMonitoringData(Sensor $sensor)
  {
    $weatherConfigurations = $this->getDisplayedWeatherConfigurations($sensor);
    $latestLog = $sensor->sensorLogs()->latest()->first();

    $parameterMapping = [
      WeatherParameterType::RAINFALL => ['key' => 'rainfall_mm', 'measurement' => 'mm', 'image' => "https://ucarecdn.com/e37c8f9e-d56b-4a7f-ae5a-b3b3f7711cbc/"],
      WeatherParameterType::PRECIPITATION => ['key' => 'precipitation_percentage', 'measurement' => '%', 'image' => "https://ucarecdn.com/6a77366f-ffd0-4a4d-8da5-a95df94618d4/"],
      WeatherParameterType::WIND_DIRECTION => ['key' => 'wind_direction_degrees', 'measurement' => '°', 'image' => "https://ucarecdn.com/bcaa9f3c-6446-47e0-9cab-9b1ac402a2db/"],
      WeatherParameterType::WIND_SPEED => ['key' => 'wind_speed_kph', 'measurement' => 'kph', 'image' => "https://ucarecdn.com/5c555ad0-b003-4f49-8f49-c639193b3476/"],
      WeatherParameterType::WIND_GUST => ['key' => 'gust_kph', 'measurement' => 'kph', 'image' => "https://ucarecdn.com/5b82db0c-f272-4b23-9a06-bf74169f5f02/"],
      WeatherParameterType::TEMPERATURE => ['key' => 'temperature', 'measurement' => '°C', 'image' => "https://ucarecdn.com/b8809796-f623-44ab-9a65-f3a83f6e3de5/"],
      WeatherParameterType::HUMIDITY => ['key' => 'humidity', 'measurement' => '%', 'image' => "https://ucarecdn.com/d39f0e37-f77b-4310-816f-a9c62b6152f2/"],
      WeatherParameterType::HEAT_INDEX => ['key' => 'heat_index', 'measurement' => '°C', 'image' => "https://ucarecdn.com/75bac159-fa7e-4998-8737-22cbdbf31ef8/"],
      WeatherParameterType::SOLAR_RADIATION => ['key' => 'solar_radiation', 'measurement' => 'W/m²', 'image' => "https://ucarecdn.com/b35cdce1-f8a8-4a59-a5d2-84cce372f8b9/"],
      WeatherParameterType::SOLAR_IRRADIANCE => ['key' => 'solar_irradiance', 'measurement' => 'W/m²', 'image' => "https://ucarecdn.com/64f51c69-acb4-49dc-a789-d8893745f61f/"],
      WeatherParameterType::SOIL_MOISTURE => ['key' => 'soil_moisture', 'measurement' => '%', 'image' => "https://ucarecdn.com/da319abd-4cff-400c-bdef-640753e674f9/"],
      WeatherParameterType::BAROMETRIC_PRESSURE => ['key' => 'barometric_pressure', 'measurement' => 'hPa', 'image' => "https://ucarecdn.com/9db71a54-1a47-43b5-ad9a-ad7877b5b410/"],
      WeatherParameterType::SEA_LEVEL_PRESSURE =>  ['key' => 'sea_level_pressure', 'measurement' => 'hPa', 'image' => "https://ucarecdn.com/21a001c2-5f8a-4d86-8b43-2019c2929855/"],
      WeatherParameterType::VAPOR_PRESSURE =>  ['key' => 'vapor_pressure', 'measurement' => 'hPa', 'image' => "https://ucarecdn.com/7f8352ee-4727-439c-87a1-891ee90bd86e/"],
      WeatherParameterType::LIGHTNING_DISTANCE =>  ['key' => 'lightning_distance', 'measurement' => 'hPa', 'image' => "https://ucarecdn.com/0d825905-d6ec-48ac-905d-2b8423f77446/"],
      WeatherParameterType::LIGHTNING_EVENT_COUNT =>  ['key' => 'lightning_event_count', "image" => "https://ucarecdn.com/b7e53c75-b24b-40c8-9ad7-4f53d3baf6dd/"],
      WeatherParameterType::UV_INDEX => ['key' => 'uv_index', "image" => "https://ucarecdn.com/249e6b7c-7359-45aa-802b-c8c65df2b79c/"]
    ];

    $sensorData = collect();

    foreach ($weatherConfigurations as $configName) {
      $enumKey = WeatherParameterType::tryFrom($configName);
      if (!$enumKey || !isset($parameterMapping[$enumKey])) continue;

      $param = $parameterMapping[$enumKey];
      $value = formatWeatherData($latestLog->{$param['key']} ?? null);

      $data = [
        'label' => $configName,
        'value' => $value,
        'measurement' => $param['measurement'] ?? null,
        'image' => $param['image']
      ];

      if ($enumKey === WeatherParameterType::SOIL_MOISTURE) {
        $data['description'] = $this->getSoilMoistureStatus($latestLog->soil_moisture ?? 0);
      } elseif ($enumKey === WeatherParameterType::BAROMETRIC_PRESSURE) {
        $data['description'] = $this->getBarometricPressureStatus($latestLog->barometric_pressure ?? 0);
      }

      $sensorData->push($data);
    }

    return [
      'weatherData' => $sensorData,
      'recordedDate' => Carbon::parse($latestLog->created_at)->toIso8601String()
    ];
  }

  protected function getSoilMoistureStatus(float $soilMoisture): string
  {
    return match (true) {
      $soilMoisture <= 25 => 'Critical - Needs Water',
      $soilMoisture <= 40 => 'Monitor Closely',
      $soilMoisture <= 80 => 'Healthy Zone',
      $soilMoisture <= 100 => 'Critical - Too Wet',
      default => 'No Data',
    };
  }

  protected function getBarometricPressureStatus(float $barometricPressure): string
  {
    return match (true) {
      $barometricPressure > 1020 => "Fair Weather (Clear Skies)",
      $barometricPressure > 1010 => "Mostly Clear or Mild",
      $barometricPressure > 1000 => "Cloudy or Unsettled",
      $barometricPressure > 990 => "Rainy or Stormy Weather",
      default => "Severe Storm Warning",
    };
  }
}
