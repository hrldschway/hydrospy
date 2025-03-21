<?php

namespace App\Services;

use App\Models\Sensor;
use App\Models\SensorThreshold;
use App\Models\WeatherConfiguration;
use App\Enums\SensorTypeEnum;
use App\Enums\WeatherParameterType;
use Illuminate\Support\Facades\DB;

class SensorService
{
  /**
   * Create or update a sensor and handle its associated configurations or thresholds.
   */
  public function createOrUpdateSensor(array $attributes, ?int $sensorId = null): Sensor
  {
    return DB::transaction(function () use ($attributes, $sensorId) {
      $sensor = Sensor::updateOrCreate(['id' => $sensorId], $attributes);

      if ($sensor->type === SensorTypeEnum::AUTOMATED_WEATHER_STATION && !$sensorId) {
        $this->createWeatherConfigurations($sensor);
      }

      if ($sensor->type === SensorTypeEnum::FLOOD_EARLY_WARNING_SYSTEM) {
        $this->ensureSensorThresholdsExist($sensor);
      }

      return $sensor;
    });
  }

  /**
   * Create default WeatherConfiguration entries for AWS.
   */
  protected function createWeatherConfigurations(Sensor $sensor): void
  {
    $excluded = [
      WeatherParameterType::WATER_LEVEL,
      WeatherParameterType::UV_INDEX,
      WeatherParameterType::SOLAR_IRRADIANCE,
    ];

    $order = 1;

    foreach (WeatherParameterType::getValues() as $parameterType) {
      WeatherConfiguration::create([
        'sensor_id' => $sensor->id,
        'name' => $parameterType,
        'is_displayed' => !in_array($parameterType, $excluded),
        'order' => $order++,
      ]);
    }
  }

  /**
   * Ensure SensorThresholds (Level One to Six) exist for the sensor.
   * If missing, create them with default values.
   */
  protected function ensureSensorThresholdsExist(Sensor $sensor): void
  {
    $thresholds = [
      'Level One',
      'Level Two',
      'Level Three',
      'Level Four',
      'Level Five',
      'Level Six',
    ];

    foreach ($thresholds as $index => $label) {
      SensorThreshold::firstOrCreate(
        [
          'sensor_id' => $sensor->id,
          'label' => $label,
        ],
        [
          'priority' => $index + 1,
          'value' => null,
        ]
      );
    }
  }
}
